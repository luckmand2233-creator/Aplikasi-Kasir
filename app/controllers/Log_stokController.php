<?php

class Log_stokController extends SecureController
{
    private function products()
    {
        $db = $this->GetModel();
        $db->orderBy('nama_barang', 'ASC');
        return $db->get('barang', null, ['id_barang', 'nama_barang', 'stok']) ?: [];
    }

    function index()
    {
        $db = $this->GetModel();
        $search = isset($this->request->search) && is_string($this->request->search)
            ? trim($this->request->search)
            : '';
        if ($search !== '') {
            $db->where('(barang.nama_barang LIKE ? OR log_stok.jenis LIKE ? OR log_stok.keterangan LIKE ?)',
                ['%' . $search . '%', '%' . $search . '%', '%' . $search . '%']);
        }
        $db->join('barang', 'log_stok.id_barang = barang.id_barang', 'INNER');
        $db->join('user', 'log_stok.id_user = user.id_user', 'LEFT');
        $db->orderBy('log_stok.tanggal', 'DESC');
        $records = $db->get('log_stok', null, [
            'log_stok.id_log_stok', 'barang.nama_barang', 'log_stok.jenis',
            'log_stok.jumlah', 'log_stok.stok_sebelum', 'log_stok.stok_sesudah',
            'log_stok.keterangan', 'log_stok.tanggal', 'user.nama AS nama_user'
        ]);
        $this->view->page_title = 'Log Stok';
        return $this->render_view('log_stok/list.php', (object) [
            'records' => $records ?: [],
            'search' => $search
        ]);
    }

    function add($formdata = null)
    {
        $record = (object) ['id_barang' => '', 'jenis' => 'masuk', 'jumlah' => '', 'keterangan' => '', 'pemasok' => '', 'referensi' => ''];
        if ($formdata) {
            foreach (['id_barang', 'jenis', 'jumlah', 'keterangan', 'pemasok', 'referensi'] as $key) {
                $value = $formdata[$key] ?? '';
                $record->$key = is_scalar($value) ? (string) $value : '';
            }
            $barang_id = filter_var($formdata['id_barang'] ?? null, FILTER_VALIDATE_INT);
            $quantity = filter_var($formdata['jumlah'] ?? null, FILTER_VALIDATE_INT);
            $type = $formdata['jenis'] ?? '';
            $note = $formdata['keterangan'] ?? '';
            $supplier = isset($formdata['pemasok']) && is_string($formdata['pemasok']) ? trim($formdata['pemasok']) : '';
            $reference = isset($formdata['referensi']) && is_string($formdata['referensi']) ? trim($formdata['referensi']) : '';
            if (!$barang_id || $quantity === false || $quantity < 1 ||
                !in_array($type, ['masuk', 'keluar'], true) || !is_string($note) || strlen($note) > 120 ||
                strlen($supplier) > 100 || strlen($reference) > 60 || ($type === 'masuk' && $supplier === '')) {
                $this->set_page_error('Pilih produk, jenis perubahan, dan jumlah yang valid.');
            } else {
                $description = trim($note);
                if ($type === 'masuk') {
                    $description = 'Penerimaan dari ' . $supplier;
                    if ($reference !== '') {
                        $description .= ' | Ref: ' . $reference;
                    }
                    if (trim($note) !== '') {
                        $description .= ' | ' . trim($note);
                    }
                }
                $description = substr($description, 0, 255);
                $db = $this->GetModel();
                $db->startTransaction();
                try {
                    $delta = $type === 'masuk' ? $quantity : -$quantity;
                    $result = StockService::change(
                        $db,
                        $barang_id,
                        $delta,
                        $type,
                        $description,
                        get_active_user('id_user')
                    );
                    if (!$result['ok']) {
                        throw new RuntimeException($result['error']);
                    }
                    $db->commit();
                    $this->set_flash_msg('Stok berhasil diperbarui dan dicatat.', 'success');
                    return $this->redirect('log_stok');
                } catch (Throwable $e) {
                    if ($db->transaction) {
                        $db->rollback();
                    }
                    $this->set_page_error($e->getMessage());
                }
            }
        }
        $this->view->page_title = 'Tambah Log Stok';
        return $this->render_view('log_stok/add.php', (object) [
            'record' => $record,
            'products' => $this->products()
        ]);
    }
}
