<?php

class ProdukController extends SecureController
{
    function __construct()
    {
        parent::__construct();
        $this->tablename = 'barang';
    }

    private function categories()
    {
        $db = $this->GetModel();
        $db->orderBy('nama_kategori', 'ASC');
        return $db->get('kategori', null, ['id_kategori', 'nama_kategori']) ?: [];
    }

    private function valid_product_data($formdata, $include_stock = false)
    {
        $name = isset($formdata['nama_barang']) && is_string($formdata['nama_barang'])
            ? trim($formdata['nama_barang'])
            : '';
        $price_text = isset($formdata['harga_barang']) && is_scalar($formdata['harga_barang'])
            ? trim((string) $formdata['harga_barang'])
            : '';
        $category_id = filter_var($formdata['id_kategori'] ?? null, FILTER_VALIDATE_INT);
        $price = $price_text !== '' && is_numeric($price_text) ? (float) $price_text : null;
        $stock = filter_var($formdata['stok_awal'] ?? null, FILTER_VALIDATE_INT);
        if ($name === '' || strlen($name) > 150 || $category_id === false || $category_id < 1 ||
            $price === null || $price < 0 || ($include_stock && ($stock === false || $stock < 0))) {
            return ['ok' => false, 'error' => 'Nama, kategori, harga, dan jumlah stok harus diisi dengan benar.'];
        }
        $db = $this->GetModel();
        $db->where('id_kategori', $category_id);
        if (!$db->has('kategori')) {
            return ['ok' => false, 'error' => 'Kategori yang dipilih tidak ditemukan.'];
        }
        return ['ok' => true, 'data' => [
            'nama_barang' => $name,
            'harga_barang' => number_format($price, 2, '.', ''),
            'id_kategori' => $category_id,
            'stok_awal' => $include_stock ? $stock : null
        ]];
    }

    function index()
    {
        $db = $this->GetModel();
        $search = isset($this->request->search) && is_string($this->request->search)
            ? trim($this->request->search)
            : '';
        if ($search !== '') {
            $db->where('(barang.nama_barang LIKE ? OR kategori.nama_kategori LIKE ? OR barang.id_barang = ?)',
                ['%' . $search . '%', '%' . $search . '%', ctype_digit($search) ? (int) $search : 0]);
        }
        $db->join('kategori', 'barang.id_kategori = kategori.id_kategori', 'LEFT');
        $db->orderBy('barang.nama_barang', 'ASC');
        $pagination = $this->get_pagination(MAX_RECORD_COUNT);
        $total = $db->withTotalCount();
        $records = $db->get($this->tablename, $pagination, [
            'barang.id_barang', 'barang.nama_barang', 'kategori.nama_kategori',
            'barang.harga_barang', 'barang.stok'
        ]);
        $this->view->page_title = 'Produk';
        return $this->render_view('produk/list.php', (object) [
            'records' => $records ?: [],
            'total_records' => (int) $total->totalCount,
            'search' => $search
        ]);
    }

    function add($formdata = null)
    {
        $record = (object) ['nama_barang' => '', 'harga_barang' => '', 'id_kategori' => '', 'stok_awal' => ''];
        if ($formdata) {
            foreach (['nama_barang', 'harga_barang', 'id_kategori', 'stok_awal'] as $key) {
                $record->$key = $formdata[$key] ?? '';
            }
            $result = $this->valid_product_data($formdata, true);
            if (!$result['ok']) {
                $this->set_page_error($result['error']);
            } else {
                $db = $this->GetModel();
                $db->startTransaction();
                try {
                    $product = $result['data'];
                    $initial_stock = (int) $product['stok_awal'];
                    unset($product['stok_awal']);
                    $product['stok'] = 0;
                    $product_id = $db->insert($this->tablename, $product);
                    if (!$product_id) {
                        throw new RuntimeException('Produk gagal disimpan.');
                    }
                    if ($initial_stock > 0) {
                        $stock_result = StockService::change(
                            $db,
                            $product_id,
                            $initial_stock,
                            'masuk',
                            'Stok awal produk',
                            get_active_user('id_user')
                        );
                        if (!$stock_result['ok']) {
                            throw new RuntimeException($stock_result['error']);
                        }
                    }
                    $db->commit();
                    $this->set_flash_msg('Produk berhasil ditambahkan.', 'success');
                    return $this->redirect('produk');
                } catch (Throwable $e) {
                    if ($db->transaction) {
                        $db->rollback();
                    }
                    error_log('Product create failed: ' . $e->getMessage());
                    $this->set_page_error($e->getMessage());
                }
            }
        }
        $this->view->page_title = 'Tambah Produk';
        return $this->render_view('produk/form.php', (object) [
            'record' => $record,
            'categories' => $this->categories(),
            'editing' => false
        ]);
    }

    function edit($id = null, $formdata = null)
    {
        $db = $this->GetModel();
        $db->where('id_barang', $id);
        $record = $db->getOne($this->tablename, ['id_barang', 'nama_barang', 'harga_barang', 'id_kategori', 'stok']);
        if (!$record) {
            http_response_code(404);
            return $this->redirect('produk');
        }
        if ($formdata) {
            $result = $this->valid_product_data($formdata);
            if (!$result['ok']) {
                $this->set_page_error($result['error']);
                $record = array_merge($record, $formdata);
            } else {
                $db->where('id_barang', $id);
                if ($db->update($this->tablename, $result['data'])) {
                    $this->set_flash_msg('Produk berhasil diperbarui.', 'success');
                    return $this->redirect('produk');
                }
                $this->set_page_error();
            }
        }
        $this->view->page_title = 'Edit Produk';
        return $this->render_view('produk/form.php', (object) [
            'record' => (object) $record,
            'categories' => $this->categories(),
            'editing' => true
        ]);
    }

    function delete($id = null)
    {
        Csrf::cross_check();
        $db = $this->GetModel();
        $db->where('id_barang', $id);
        if ($db->delete($this->tablename)) {
            $this->set_flash_msg('Produk berhasil dihapus.', 'success');
        } else {
            $this->set_flash_msg('Produk yang sudah tercatat di transaksi atau log stok tidak dapat dihapus.', 'danger');
        }
        return $this->redirect('produk');
    }
}
