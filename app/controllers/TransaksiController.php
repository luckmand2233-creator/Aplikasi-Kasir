<?php
/**
 * Transaksi Page Controller
 * @category  Controller
 */
class TransaksiController extends SecureController
{
    function __construct()
    {
        parent::__construct();
        $this->tablename = 'transaksi';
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
            'transaksi.id_transaksi',
            'transaksi.id_pelanggan',
            'pelanggan.nama_pelanggan AS pelanggan_nama_pelanggan',
            'transaksi.tanggal',
            'transaksi.waktu',
            'transaksi.status',
            'transaksi.sumber'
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
				transaksi.id_transaksi LIKE ? OR 
				transaksi.id_pelanggan LIKE ? OR 
				transaksi.tanggal LIKE ?
			)";
            $search_params = ["%$text%", "%$text%", "%$text%"];
            //setting search conditions
            $db->where($search_condition, $search_params);
            //template to use when ajax search
            $this->view->search_template = 'transaksi/search.php';
        }
        $db->join('pelanggan', 'transaksi.id_pelanggan = pelanggan.id_pelanggan', 'INNER');
        $this->apply_list_order([
            'id_transaksi' => 'transaksi.id_transaksi',
            'id_pelanggan' => 'transaksi.id_pelanggan',
            'tanggal' => 'transaksi.tanggal'
        ], 'transaksi.id_transaksi');
        if ($fieldname && in_array($fieldname, ['id_transaksi', 'id_pelanggan', 'tanggal'], true)) {
            $db->where($fieldname, $fieldvalue); //filter by a single field name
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
        $page_title = $this->view->page_title = 'Transaksi';
        $this->view->report_filename = date('Y-m-d') . '-' . $page_title;
        $this->view->report_title = $page_title;
        $this->view->report_layout = 'report_layout.php';
        $this->view->report_paper_size = 'A4';
        $this->view->report_orientation = 'portrait';
        $this->render_view('transaksi/list.php', $data); //render the full page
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
            'transaksi.id_transaksi',
            'transaksi.id_pelanggan',
            'pelanggan.nama_pelanggan AS pelanggan_nama_pelanggan',
            'transaksi.tanggal',
            'transaksi.waktu',
            'transaksi.status',
            'transaksi.sumber'
        ];
        if ($value && in_array($rec_id, ['id_transaksi', 'id_pelanggan', 'tanggal'], true)) {
            $db->where($rec_id, urldecode($value)); //select record based on field name
        } else {
            $db->where('transaksi.id_transaksi', $rec_id); //select record based on primary key
        }
        $db->join('pelanggan', 'transaksi.id_pelanggan = pelanggan.id_pelanggan', 'INNER');
        $record = $db->getOne($tablename, $fields);
        if ($record) {
            $page_title = $this->view->page_title = 'View  Transaksi';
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
        return $this->render_view('transaksi/view.php', $record);
    }

    function update_status($id = null, $formdata = null)
    {
        Csrf::cross_check();
        $transaction_id = filter_var($id, FILTER_VALIDATE_INT);
        $next_status = isset($formdata['status']) && is_string($formdata['status']) ? $formdata['status'] : '';
        $labels = [
            'diproses' => 'sedang diproses',
            'siap_diambil' => 'siap diambil',
            'selesai' => 'selesai'
        ];
        if (!$transaction_id || !isset($labels[$next_status])) {
            $this->set_flash_msg('Status pesanan tidak valid.', 'danger');
            return $this->redirect('transaksi');
        }

        $db = $this->GetModel();
        $db->startTransaction();
        try {
            $db->where('id_transaksi', $transaction_id)->setQueryOption('FOR UPDATE');
            $transaction = $db->getOne($this->tablename, ['id_transaksi', 'id_pelanggan', 'status']);
            if (!$transaction) {
                throw new RuntimeException('Transaksi tidak ditemukan.');
            }
            $transitions = [
                'diproses' => 'siap_diambil',
                'siap_diambil' => 'selesai'
            ];
            if (($transitions[$transaction['status']] ?? null) !== $next_status) {
                throw new RuntimeException('Status hanya dapat diubah berurutan: Diproses, Siap diambil, lalu Selesai.');
            }

            $db->where('id_transaksi', $transaction_id);
            if (!$db->update($this->tablename, ['status' => $next_status])) {
                throw new RuntimeException('Status pesanan gagal diperbarui.');
            }
            $customer = $db->rawQuery(
                'SELECT id_user FROM pelanggan_akun WHERE id_pelanggan = ? LIMIT 1',
                [(int) $transaction['id_pelanggan']]
            );
            if (!empty($customer)) {
                if (!$db->insert('notifikasi', [
                    'id_user' => (int) $customer[0]['id_user'],
                    'jenis' => 'pesanan',
                    'judul' => 'Status pesanan diperbarui',
                    'pesan' => 'Transaksi #' . $transaction_id . ' ' . $labels[$next_status] . '.',
                    'url' => 'transaksi_saya'
                ])) {
                    throw new RuntimeException('Notifikasi status pesanan gagal disimpan.');
                }
            }
            $db->commit();
            $this->set_flash_msg('Status pesanan berhasil diperbarui.', 'success');
        } catch (Throwable $e) {
            if ($db->transaction) {
                $db->rollback();
            }
            $this->set_flash_msg($e->getMessage(), 'danger');
        }
        return $this->redirect('transaksi/view/' . $transaction_id);
    }
    /**
     * Insert new record to the database table
     * @param $formdata array() from $_POST
     * @return BaseView
     */
    function add($formdata = null)
    {
        if ($formdata) {
            $db = $this->GetModel();
            $tablename = $this->tablename;
            $request = $this->request;
            //fillable fields
            $fields = $this->fields = ['id_pelanggan', 'tanggal'];
            $postdata = $this->format_request_data($formdata);
            $this->rules_array = [
                'id_pelanggan' => 'required|integer|min_numeric,1',
                'tanggal' => 'required'
            ];
            $this->sanitize_array = [
                'id_pelanggan' => 'sanitize_string',
                'tanggal' => 'sanitize_string'
            ];
            $this->filter_vals = true; //set whether to remove empty fields
            $modeldata = $this->modeldata = $this->validate_form($postdata);
            // Sales entered at the cashier are completed immediately.
            $modeldata['status'] = 'selesai';
            $modeldata['sumber'] = 'kasir';
            $modeldata['waktu'] = date('H:i:s');
            if (isset($modeldata['tanggal']) && !$this->is_valid_date($modeldata['tanggal'])) {
                $this->view->page_error[] = 'Tanggal transaksi tidak valid';
            }
            if ($this->validated()) {
                if (empty($formdata['transaksi_detail']) || !is_array($formdata['transaksi_detail'])) {
                    $this->set_page_error('Detail transaksi wajib diisi');
                    return $this->render_view('transaksi/add.php');
                }
                $db->startTransaction();
                try {
                    $rec_id = $this->rec_id = $db->insert($tablename, $modeldata);
                    if ($rec_id) {
                        // insert Transaksi_detail record
                        $transaksi_detail_controller = new Transaksi_detailController();
                        $transaksi_detail_controller->return_value = true; // return value instead of view
                        $transaksi_detail_controller->db = $db;
                        $transaksi_formdata = $formdata['transaksi_detail'];
                        $transaksi_detail_controller_rec_id = $transaksi_detail_controller->add(
                            $transaksi_formdata,
                            $rec_id
                        );
                        if (!$transaksi_detail_controller_rec_id) {
                            throw new RuntimeException('Detail transaksi gagal disimpan');
                        }
                        $db->commit();
                        $this->set_flash_msg('Record added successfully', 'success');
                        return $this->redirect('transaksi');
                    }
                    throw new RuntimeException('Transaksi gagal disimpan');
                } catch (Throwable $e) {
                    if ($db->transaction) {
                        $db->rollback();
                    }
                    error_log('Transaction create failed: ' . $e->getMessage());
                    $this->set_page_error('Transaksi gagal disimpan. Tidak ada perubahan yang tersimpan.');
                }
            }
        }
        $page_title = $this->view->page_title = 'Add New Transaksi';
        $this->render_view('transaksi/add.php');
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
        $fields = ['id_transaksi', 'id_pelanggan', 'tanggal'];
        $this->fields = ['id_pelanggan', 'tanggal'];
        if ($formdata) {
            $postdata = $this->format_request_data($formdata);
            $this->rules_array = [
                'id_pelanggan' => 'required|integer|min_numeric,1',
                'tanggal' => 'required'
            ];
            $this->sanitize_array = [
                'id_pelanggan' => 'sanitize_string',
                'tanggal' => 'sanitize_string'
            ];
            $modeldata = $this->modeldata = $this->validate_form($postdata);
            if (isset($modeldata['tanggal']) && !$this->is_valid_date($modeldata['tanggal'])) {
                $this->view->page_error[] = 'Tanggal transaksi tidak valid';
            }
            if ($this->validated()) {
                $db->where('transaksi.id_transaksi', $rec_id);
                $bool = $db->update($tablename, $modeldata);
                $numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
                if ($bool && $numRows) {
                    $this->set_flash_msg('Record updated successfully', 'success');
                    return $this->redirect('transaksi');
                } else {
                    if ($db->getLastError()) {
                        $this->set_page_error();
                    } elseif (!$numRows) {
                        //not an error, but no record was updated
                        $page_error = 'No record updated';
                        $this->set_page_error($page_error);
                        $this->set_flash_msg($page_error, 'warning');
                        return $this->redirect('transaksi');
                    }
                }
            }
        }
        $db->where('transaksi.id_transaksi', $rec_id);
        $data = $db->getOne($tablename, $fields);
        $page_title = $this->view->page_title = 'Edit  Transaksi';
        if (!$data) {
            $this->set_page_error();
        }
        return $this->render_view('transaksi/edit.php', $data);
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
        $fields = ['id_transaksi', 'id_pelanggan', 'tanggal'];
        $this->fields = ['id_pelanggan', 'tanggal'];
        $page_error = null;
        if ($formdata) {
            if (!isset($formdata['name'], $formdata['value']) || !is_string($formdata['name'])) {
                return render_error('Permintaan perubahan transaksi tidak valid', 400);
            }
            $postdata = [];
            $fieldname = $formdata['name'];
            $fieldvalue = $formdata['value'];
            $postdata[$fieldname] = $fieldvalue;
            $postdata = $this->format_request_data($postdata);
            $this->rules_array = [
                'id_pelanggan' => 'required',
                'tanggal' => 'required'
            ];
            $this->sanitize_array = [
                'id_pelanggan' => 'sanitize_string',
                'tanggal' => 'sanitize_string'
            ];
            $this->filter_rules = true; //filter validation rules by excluding fields not in the formdata
            $modeldata = $this->modeldata = $this->validate_form($postdata);
            if (isset($modeldata['id_pelanggan']) &&
                (!filter_var($modeldata['id_pelanggan'], FILTER_VALIDATE_INT) || (int) $modeldata['id_pelanggan'] < 1)) {
                $this->view->page_error[] = 'Pelanggan tidak valid';
            }
            if (isset($modeldata['tanggal']) && !$this->is_valid_date($modeldata['tanggal'])) {
                $this->view->page_error[] = 'Tanggal transaksi tidak valid';
            }
            if ($this->validated()) {
                $db->where('transaksi.id_transaksi', $rec_id);
                $bool = $db->update($tablename, $modeldata);
                $numRows = $db->getRowCount();
                if ($bool && $numRows) {
                    return render_json([
                        'num_rows' => $numRows,
                        'rec_id' => $rec_id
                    ]);
                } else {
                    if ($db->getLastError()) {
                        $page_error = $db->getLastError();
                    } elseif (!$numRows) {
                        $page_error = 'No record updated';
                    }
                    render_error($page_error);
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
            $this->set_flash_msg('Transaksi tidak valid.', 'danger');
            return $this->redirect('transaksi');
        }
        $db->startTransaction();
        try {
            $db->where('id_transaksi', $arr_rec_id, 'in')->setQueryOption('FOR UPDATE');
            $details = $db->get('transaksi_detail', null, ['id_detail', 'id_barang', 'jumlah']);
            foreach ($details ?: [] as $detail) {
                $result = StockService::change(
                    $db,
                    $detail['id_barang'],
                    (int) $detail['jumlah'],
                    'masuk',
                    'Pembatalan transaksi #' . implode(',', $arr_rec_id),
                    get_active_user('id_user')
                );
                if (!$result['ok']) {
                    throw new RuntimeException($result['error']);
                }
            }
            $db->where('id_transaksi', $arr_rec_id, 'in');
            if (!$db->delete($tablename)) {
                throw new RuntimeException('Transaksi gagal dihapus.');
            }
            $db->commit();
            $this->set_flash_msg('Transaksi dihapus dan stok dikembalikan.', 'success');
        } catch (Throwable $e) {
            if ($db->transaction) {
                $db->rollback();
            }
            $this->set_flash_msg($e->getMessage(), 'danger');
        }
        return $this->redirect('transaksi');
    }
}
