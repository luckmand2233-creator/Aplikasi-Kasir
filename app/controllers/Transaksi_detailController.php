<?php
/**
 * Transaksi_detail Page Controller
 * @category  Controller
 */
class Transaksi_detailController extends SecureController
{
    function __construct()
    {
        parent::__construct();
        $this->tablename = 'transaksi_detail';
    }

    private function is_valid_date($date)
    {
        if (!is_string($date)) {
            return false;
        }

        $parsed_date = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $date_errors = DateTimeImmutable::getLastErrors();

        return $parsed_date instanceof DateTimeImmutable &&
            $parsed_date->format('Y-m-d') === $date &&
            ($date_errors === false || ($date_errors['warning_count'] === 0 && $date_errors['error_count'] === 0));
    }

    private function get_current_price($db, $barang_id)
    {
        $db->where('id_barang', $barang_id);
        $price = $db->getValue('barang', 'harga_barang');
        return $price === false || $price === null ? null : $price;
    }

    private function sync_detail_stock($db, $before, $after)
    {
        $old_product = (int) $before['id_barang'];
        $new_product = (int) $after['id_barang'];
        $old_quantity = (int) $before['jumlah'];
        $new_quantity = (int) $after['jumlah'];
        $user_id = get_active_user('id_user');
        $changes = [];
        if ($old_product === $new_product) {
            $delta = $old_quantity - $new_quantity;
            if ($delta !== 0) {
                $changes[] = [$old_product, $delta, $delta > 0 ? 'masuk' : 'keluar'];
            }
        } else {
            $changes[] = [$old_product, $old_quantity, 'masuk'];
            $changes[] = [$new_product, -$new_quantity, 'keluar'];
        }
        foreach ($changes as $change) {
            $result = StockService::change(
                $db,
                $change[0],
                $change[1],
                $change[2],
                'Koreksi detail transaksi #' . (int) $before['id_detail'],
                $user_id
            );
            if (!$result['ok']) {
                throw new RuntimeException($result['error']);
            }
        }
    }
    /**
     * List page records
     * @param $fieldname (filter record by a field)
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
    function index($fieldname = null, $fieldvalue = null)
    {
        $request = $this->request;
        $db = $this->GetModel();
        $tablename = $this->tablename;
        $fields = [
            'transaksi_detail.id_detail',
            'transaksi_detail.id_transaksi AS transaksi_id_transaksi',
            'transaksi.tanggal AS transaksi_tanggal',
            'transaksi.waktu AS transaksi_waktu',
            'transaksi_detail.id_barang',
            'barang.nama_barang AS barang_nama_barang',
            'transaksi_detail.jumlah',
            'transaksi_detail.harga_satuan AS barang_harga_barang',
            'transaksi_detail.jumlah*transaksi_detail.harga_satuan AS Total'
        ];
        $requested_periode = isset($request->periode) && is_string($request->periode)
            ? $request->periode
            : 'hari_ini';
        $periode = in_array($requested_periode, ['hari_ini', 'tanggal', 'semua'], true)
            ? $requested_periode
            : 'hari_ini';
        $tanggal_filter = date('Y-m-d');
        if ($periode === 'tanggal') {
            $requested_date = isset($request->tanggal) && is_string($request->tanggal)
                ? $request->tanggal
                : '';
            if ($this->is_valid_date($requested_date)) {
                $tanggal_filter = $requested_date;
            } else {
                $this->set_page_error('Pilih tanggal transaksi yang valid.');
                $periode = 'hari_ini';
            }
        }
        if ($periode === 'hari_ini') {
            $db->where('transaksi.tanggal', date('Y-m-d'));
        } elseif ($periode === 'tanggal') {
            $db->where('transaksi.tanggal', $tanggal_filter);
        }
        $pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
        //search table record
        if (!empty($request->search)) {
            $text = trim($request->search);
            $search_condition = "(
				transaksi_detail.id_detail LIKE ? OR 
				transaksi_detail.id_transaksi LIKE ? OR 
				transaksi_detail.id_barang LIKE ? OR 
				transaksi_detail.jumlah LIKE ? OR 
				barang.id_barang LIKE ? OR 
				barang.nama_barang LIKE ? OR 
				barang.harga_barang LIKE ? OR 
				transaksi_detail.harga_satuan LIKE ?
			)";
            $search_params = ["%$text%", "%$text%", "%$text%", "%$text%", "%$text%", "%$text%", "%$text%", "%$text%"];
            //setting search conditions
            $db->where($search_condition, $search_params);
            //template to use when ajax search
            $this->view->search_template = 'transaksi_detail/search.php';
        }
        $db->join('transaksi', 'transaksi_detail.id_transaksi = transaksi.id_transaksi', 'LEFT');
        $db->join('barang', 'transaksi_detail.id_barang = barang.id_barang', 'INNER');
        $this->apply_list_order([
            'id_detail' => 'transaksi_detail.id_detail',
            'id_barang' => 'transaksi_detail.id_barang',
            'jumlah' => 'transaksi_detail.jumlah',
            'harga_satuan' => 'transaksi_detail.harga_satuan'
        ], 'transaksi_detail.id_detail');
        $field_columns = [
            'id_detail' => 'transaksi_detail.id_detail',
            'id_transaksi' => 'transaksi_detail.id_transaksi',
            'id_barang' => 'transaksi_detail.id_barang',
            'jumlah' => 'transaksi_detail.jumlah'
        ];
        if ($fieldname && isset($field_columns[$fieldname])) {
            $db->where($field_columns[$fieldname], $fieldvalue); //filter by a single field name
        }
        $tc = $db->withTotalCount();
        $records = $db->get($tablename, $pagination, $fields);
        $records_count = count($records);
        $total_records = intval($tc->totalCount);
        $page_limit = $pagination[1];
        $total_pages = ceil($total_records / $page_limit);
        $data = new stdClass();
        $data->records = $records;
        $data->record_count = $records_count;
        $data->total_records = $total_records;
        $data->total_page = $total_pages;
        $data->periode = $periode;
        $data->tanggal_filter = $tanggal_filter;
        if ($db->getLastError()) {
            $this->set_page_error();
        }
        $page_title = $this->view->page_title = 'Transaksi Detail';
        $this->view->report_filename = date('Y-m-d') . '-' . $page_title;
        $this->view->report_title = $page_title;
        $this->view->report_layout = 'report_layout.php';
        $this->view->report_paper_size = 'A4';
        $this->view->report_orientation = 'portrait';
        $this->render_view('transaksi_detail/list.php', $data); //render the full page
    }
    /**
     * View record detail
     * @param $rec_id (select record by table primary key)
     * @param $value value (select record by value of field name(rec_id))
     * @return BaseView
     */
    function view($rec_id = null, $value = null)
    {
        $request = $this->request;
        $db = $this->GetModel();
        $rec_id = $this->rec_id = urldecode($rec_id);
        $tablename = $this->tablename;
        $fields = [
            'transaksi_detail.id_detail',
            'transaksi_detail.id_transaksi',
            'transaksi.tanggal AS transaksi_tanggal',
            'transaksi.waktu AS transaksi_waktu',
            'transaksi_detail.id_barang',
            'barang.nama_barang AS barang_nama_barang',
            'transaksi_detail.jumlah',
            'barang.id_barang AS barang_id_barang',
            'barang.nama_barang AS barang_nama_barang',
            'transaksi_detail.harga_satuan AS barang_harga_barang'
        ];
        if ($value && in_array($rec_id, ['id_detail', 'id_transaksi', 'id_barang', 'jumlah'], true)) {
            $db->where($rec_id, urldecode($value)); //select record based on field name
        } else {
            $db->where('transaksi_detail.id_detail', $rec_id); //select record based on primary key
        }
        $db->join('transaksi', 'transaksi_detail.id_transaksi = transaksi.id_transaksi', 'LEFT');
        $db->join('barang', 'transaksi_detail.id_barang = barang.id_barang', 'INNER ');
        $record = $db->getOne($tablename, $fields);
        if ($record) {
            $page_title = $this->view->page_title = 'View  Transaksi Detail';
            $this->view->report_filename = date('Y-m-d') . '-' . $page_title;
            $this->view->report_title = $page_title;
            $this->view->report_layout = 'report_layout.php';
            $this->view->report_paper_size = 'A4';
            $this->view->report_orientation = 'portrait';
        } else {
            if ($db->getLastError()) {
                $this->set_page_error();
            } else {
                $this->set_page_error('No record found');
            }
        }
        return $this->render_view('transaksi_detail/view.php', $record);
    }
    /**
     * Insert multiple record into the database table
     * @param $formdata array() from $_POST
     * @return BaseView
     */
    function add($formdata = null, $parent_id = null)
    {
        if ($formdata) {
            $request = $this->request;
            $db = $this->GetModel();
            $tablename = $this->tablename;
            $request = $this->request;
            //fillable fields
            $fields = $this->fields = ['id_barang', 'jumlah'];
            $allpostdata = $this->format_multi_request_data($formdata);
            $allmodeldata = [];
            foreach ($allpostdata as &$postdata) {
                $this->rules_array = [
                    'id_barang' => 'required|integer|min_numeric,1',
                    'jumlah' => 'required|integer|min_numeric,1'
                ];
                $this->sanitize_array = [
                    'id_barang' => 'sanitize_string',
                    'jumlah' => 'sanitize_string'
                ];
                $this->filter_vals = true; //set whether to remove empty fields
                $modeldata = $this->modeldata = $this->validate_form($postdata);
                if ($parent_id) {
                    $modeldata['id_transaksi'] = $parent_id;
                }
                $price = $this->get_current_price($db, $modeldata['id_barang'] ?? null);
                if ($price === null) {
                    $this->view->page_error[] = 'Barang tidak ditemukan';
                } else {
                    $modeldata['harga_satuan'] = $price;
                }
                $allmodeldata[] = $modeldata;
            }
            if ($this->validated()) {
                $owns_transaction = !$db->transaction;
                if ($owns_transaction) {
                    $db->startTransaction();
                }
                try {
                    $last_id = null;
                    foreach ($allmodeldata as $item) {
                        $stock_result = StockService::change(
                            $db,
                            $item['id_barang'],
                            -(int) $item['jumlah'],
                            'keluar',
                            $parent_id ? 'Penjualan transaksi #' . (int) $parent_id : 'Penjualan',
                            get_active_user('id_user')
                        );
                        if (!$stock_result['ok']) {
                            throw new RuntimeException($stock_result['error']);
                        }
                        $last_id = $db->insert($tablename, $item);
                        if (!$last_id) {
                            throw new RuntimeException('Detail transaksi gagal disimpan.');
                        }
                    }
                    if ($owns_transaction) {
                        $db->commit();
                    }
                    $this->rec_id = $last_id;
                    if ($this->return_value) {
                        return $last_id;
                    }
                    $this->set_flash_msg('Transaksi detail dan perubahan stok berhasil disimpan.', 'success');
                    return $this->redirect('transaksi_detail');
                } catch (Throwable $e) {
                    if ($owns_transaction && $db->transaction) {
                        $db->rollback();
                    }
                    $this->set_page_error($e->getMessage());
                    return $this->return_value ? null : $this->render_view('transaksi_detail/add.php');
                }
            }
        }
        $page_title = $this->view->page_title = 'Add New Transaksi Detail';
        return $this->render_view('transaksi_detail/add.php');
    }
    /**
     * Update table record with formdata
     * @param $rec_id (select record by table primary key)
     * @param $formdata array() from $_POST
     * @return array
     */
    function edit($rec_id = null, $formdata = null)
    {
        $request = $this->request;
        $db = $this->GetModel();
        $this->rec_id = $rec_id;
        $tablename = $this->tablename;
        //editable fields
        $fields = ['id_detail', 'id_barang', 'jumlah'];
        $this->fields = ['id_barang', 'jumlah'];
        if ($formdata) {
            $postdata = $this->format_request_data($formdata);
            $this->rules_array = [
                'id_barang' => 'required|integer|min_numeric,1',
                'jumlah' => 'required|integer|min_numeric,1'
            ];
            $this->sanitize_array = [
                'id_barang' => 'sanitize_string',
                'jumlah' => 'sanitize_string'
            ];
            $modeldata = $this->modeldata = $this->validate_form($postdata);
            if ($this->validated() && isset($modeldata['id_barang'])) {
                $db->where('id_detail', $rec_id);
                $existing = $db->getOne($tablename, ['id_barang', 'harga_satuan']);
                if (!empty($existing) && (string) $existing['id_barang'] === (string) $modeldata['id_barang']) {
                    $modeldata['harga_satuan'] = $existing['harga_satuan'];
                } else {
                    $price = $this->get_current_price($db, $modeldata['id_barang']);
                    if ($price === null) {
                        $this->view->page_error[] = 'Barang tidak ditemukan';
                    } else {
                        $modeldata['harga_satuan'] = $price;
                    }
                }
            }
            if ($this->validated()) {
                $db->startTransaction();
                try {
                    $db->where('id_detail', $rec_id)->setQueryOption('FOR UPDATE');
                    $before = $db->getOne($tablename, ['id_detail', 'id_barang', 'jumlah']);
                    if (!$before) {
                        throw new RuntimeException('Detail transaksi tidak ditemukan.');
                    }
                    $after = [
                        'id_barang' => $modeldata['id_barang'],
                        'jumlah' => $modeldata['jumlah']
                    ];
                    $this->sync_detail_stock($db, $before, $after);
                    $db->where('id_detail', $rec_id);
                    if (!$db->update($tablename, $modeldata)) {
                        throw new RuntimeException('Detail transaksi gagal diperbarui.');
                    }
                    $db->commit();
                    $this->set_flash_msg('Detail transaksi dan stok berhasil diperbarui.', 'success');
                    return $this->redirect('transaksi_detail');
                } catch (Throwable $e) {
                    if ($db->transaction) {
                        $db->rollback();
                    }
                    $this->set_page_error($e->getMessage());
                }
            }
        }
        $db->where('transaksi_detail.id_detail', $rec_id);
        $data = $db->getOne($tablename, $fields);
        $page_title = $this->view->page_title = 'Edit  Transaksi Detail';
        if (!$data) {
            $this->set_page_error();
        }
        return $this->render_view('transaksi_detail/edit.php', $data);
    }
    /**
     * Update single field
     * @param $rec_id (select record by table primary key)
     * @param $formdata array() from $_POST
     * @return array
     */
    function editfield($rec_id = null, $formdata = null)
    {
        $db = $this->GetModel();
        $this->rec_id = $rec_id;
        $tablename = $this->tablename;
        //editable fields
        $fields = ['id_detail', 'id_barang', 'jumlah'];
        $this->fields = ['id_barang', 'jumlah'];
        $page_error = null;
        if ($formdata) {
            if (!isset($formdata['name'], $formdata['value']) ||
                !in_array($formdata['name'], ['id_barang', 'jumlah'], true)) {
                return render_error('Kolom detail transaksi tidak valid.', 400);
            }
            $postdata = [];
            $fieldname = $formdata['name'];
            $fieldvalue = $formdata['value'];
            $postdata[$fieldname] = $fieldvalue;
            $postdata = $this->format_request_data($postdata);
            $this->rules_array = [
                'id_barang' => 'required|integer|min_numeric,1',
                'jumlah' => 'required|integer|min_numeric,1'
            ];
            $this->sanitize_array = [
                'id_barang' => 'sanitize_string',
                'jumlah' => 'sanitize_string'
            ];
            $this->filter_rules = true; //filter validation rules by excluding fields not in the formdata
            $modeldata = $this->modeldata = $this->validate_form($postdata);
            if ($this->validated() && isset($modeldata['id_barang'])) {
                $price = $this->get_current_price($db, $modeldata['id_barang']);
                if ($price === null) {
                    $this->view->page_error[] = 'Barang tidak ditemukan';
                } else {
                    $modeldata['harga_satuan'] = $price;
                }
            }
            if ($this->validated()) {
                $db->startTransaction();
                try {
                    $db->where('id_detail', $rec_id)->setQueryOption('FOR UPDATE');
                    $before = $db->getOne($tablename, ['id_detail', 'id_barang', 'jumlah']);
                    if (!$before) {
                        throw new RuntimeException('Detail transaksi tidak ditemukan.');
                    }
                    $after = [
                        'id_barang' => $modeldata['id_barang'] ?? $before['id_barang'],
                        'jumlah' => $modeldata['jumlah'] ?? $before['jumlah']
                    ];
                    $this->sync_detail_stock($db, $before, $after);
                    $db->where('id_detail', $rec_id);
                    if (!$db->update($tablename, $modeldata)) {
                        throw new RuntimeException('Detail transaksi gagal diperbarui.');
                    }
                    $db->commit();
                    return render_json(['num_rows' => 1, 'rec_id' => $rec_id]);
                } catch (Throwable $e) {
                    if ($db->transaction) {
                        $db->rollback();
                    }
                    render_error($e->getMessage(), 400);
                }
            } else {
                render_error($this->view->page_error);
            }
        }
        return null;
    }
    /**
     * Delete record from the database
     * Support multi delete by separating record id by comma.
     * @return BaseView
     */
    function delete($rec_id = null)
    {
        Csrf::cross_check();
        $request = $this->request;
        $db = $this->GetModel();
        $tablename = $this->tablename;
        $this->rec_id = $rec_id;
        $arr_rec_id = array_values(array_filter(array_map('intval', explode(',', (string) $rec_id)), function ($id) {
            return $id > 0;
        }));
        if (empty($arr_rec_id)) {
            $this->set_flash_msg('Detail transaksi tidak valid.', 'danger');
            return $this->redirect('transaksi_detail');
        }
        $db->startTransaction();
        try {
            $db->where('id_detail', $arr_rec_id, 'in')->setQueryOption('FOR UPDATE');
            $details = $db->get($tablename, null, ['id_detail', 'id_barang', 'jumlah']);
            foreach ($details ?: [] as $detail) {
                $result = StockService::change(
                    $db,
                    $detail['id_barang'],
                    (int) $detail['jumlah'],
                    'masuk',
                    'Pembatalan detail transaksi #' . (int) $detail['id_detail'],
                    get_active_user('id_user')
                );
                if (!$result['ok']) {
                    throw new RuntimeException($result['error']);
                }
            }
            $db->where('id_detail', $arr_rec_id, 'in');
            if (!$db->delete($tablename)) {
                throw new RuntimeException('Detail transaksi gagal dihapus.');
            }
            $db->commit();
            $this->set_flash_msg('Detail transaksi dihapus dan stok dikembalikan.', 'success');
        } catch (Throwable $e) {
            if ($db->transaction) {
                $db->rollback();
            }
            $this->set_flash_msg($e->getMessage(), 'danger');
        }
        return $this->redirect('transaksi_detail');
    }
}
