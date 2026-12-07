<?php

/** Customer cart and checkout; submitted orders become regular store transactions. */
class PesananController extends SecureController
{
    private function cart()
    {
        $cart = get_session('customer_cart');
        if (!is_array($cart)) {
            return [];
        }
        $clean = [];
        foreach ($cart as $id => $quantity) {
            $id = filter_var($id, FILTER_VALIDATE_INT);
            $quantity = filter_var($quantity, FILTER_VALIDATE_INT);
            if ($id && $quantity && $quantity > 0) {
                $clean[(int) $id] = min((int) $quantity, 1000);
            }
        }
        return $clean;
    }

    private function page_data()
    {
        $cart = $this->cart();
        $items = [];
        $total = 0.0;
        if ($cart) {
            $db = $this->GetModel();
            $ids = array_keys($cart);
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $records = $db->rawQuery(
                'SELECT id_barang, nama_barang, harga_barang, stok FROM barang WHERE id_barang IN (' . $placeholders . ') ORDER BY nama_barang',
                $ids
            ) ?: [];
            foreach ($records as $record) {
                $id = (int) $record['id_barang'];
                $record['jumlah'] = $cart[$id];
                $record['subtotal'] = (float) $record['harga_barang'] * $record['jumlah'];
                $total += $record['subtotal'];
                $items[] = $record;
            }
        }
        return (object) ['items' => $items, 'total' => $total];
    }

    function index()
    {
        $this->view->page_title = 'Keranjang Pesanan';
        return $this->render_view('pesanan/index.php', $this->page_data());
    }

    function add($formdata = null)
    {
        if (!$formdata || !is_post_request()) {
            return $this->redirect('produk');
        }
        Csrf::cross_check();
        $id = filter_var($formdata['id_barang'] ?? null, FILTER_VALIDATE_INT);
        $quantity = filter_var($formdata['jumlah'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $quantity === false || $quantity < 1 || $quantity > 1000) {
            $this->set_flash_msg('Produk atau jumlah pesanan tidak valid.', 'danger');
            return $this->redirect('produk');
        }
        $db = $this->GetModel();
        $db->where('id_barang', $id);
        $product = $db->getOne('barang', ['stok']);
        if (!$product || (int) $product['stok'] < 1) {
            $this->set_flash_msg('Produk sedang habis.', 'danger');
            return $this->redirect('produk');
        }
        $cart = $this->cart();
        $cart[$id] = min(1000, ($cart[$id] ?? 0) + $quantity);
        set_session('customer_cart', $cart);
        $this->set_flash_msg('Produk ditambahkan ke keranjang.', 'success');
        return $this->redirect('pesanan');
    }

    function update($formdata = null)
    {
        if (!$formdata || !is_post_request()) {
            return $this->redirect('pesanan');
        }
        Csrf::cross_check();
        $quantities = $formdata['jumlah'] ?? null;
        if (!is_array($quantities)) {
            $this->set_flash_msg('Jumlah keranjang tidak valid.', 'danger');
            return $this->redirect('pesanan');
        }
        $cart = $this->cart();
        foreach ($quantities as $id => $quantity_value) {
            $id = filter_var($id, FILTER_VALIDATE_INT);
            $quantity = filter_var($quantity_value, FILTER_VALIDATE_INT);
            if (!$id || !array_key_exists($id, $cart) || $quantity === false || $quantity < 0 || $quantity > 1000) {
                $this->set_flash_msg('Jumlah keranjang tidak valid.', 'danger');
                return $this->redirect('pesanan');
            }
            if ($quantity === 0) {
                unset($cart[$id]);
            } else {
                $cart[$id] = $quantity;
            }
        }
        set_session('customer_cart', $cart);
        $this->set_flash_msg('Keranjang diperbarui.', 'success');
        return $this->redirect('pesanan');
    }

    function remove($id = null)
    {
        if (!is_post_request()) {
            return $this->redirect('pesanan');
        }
        Csrf::cross_check();
        $id = filter_var($id, FILTER_VALIDATE_INT);
        $cart = $this->cart();
        if ($id && isset($cart[$id])) {
            unset($cart[$id]);
            set_session('customer_cart', $cart);
        }
        return $this->redirect('pesanan');
    }

    function checkout($formdata = null)
    {
        if (!is_post_request()) {
            return $this->redirect('pesanan');
        }
        Csrf::cross_check();
        $cart = $this->cart();
        if (!$cart) {
            $this->set_flash_msg('Keranjang masih kosong.', 'danger');
            return $this->redirect('pesanan');
        }

        $db = $this->GetModel();
        $user_id = (int) get_active_user('id_user');
        $mapping = $db->rawQuery('SELECT id_pelanggan FROM pelanggan_akun WHERE id_user = ? LIMIT 1', [$user_id]);
        if (empty($mapping)) {
            $this->set_flash_msg('Akun belum terhubung ke data pelanggan. Hubungi staf toko.', 'danger');
            return $this->redirect('pesanan');
        }

        $db->startTransaction();
        try {
            $transaction_id = $db->insert('transaksi', [
                'id_pelanggan' => (int) $mapping[0]['id_pelanggan'],
                'tanggal' => date('Y-m-d'),
                'waktu' => date('H:i:s'),
                'status' => 'diproses',
                'sumber' => 'pelanggan'
            ]);
            if (!$transaction_id) {
                throw new RuntimeException('Pesanan gagal dibuat.');
            }

            foreach ($cart as $product_id => $quantity) {
                $stock = StockService::change(
                    $db,
                    $product_id,
                    -(int) $quantity,
                    'keluar',
                    'Pesanan pelanggan #' . (int) $transaction_id,
                    $user_id
                );
                if (!$stock['ok']) {
                    throw new RuntimeException($stock['error']);
                }
                $db->where('id_barang', (int) $product_id);
                $product = $db->getOne('barang', ['harga_barang']);
                if (!$product) {
                    throw new RuntimeException('Salah satu produk sudah tidak tersedia.');
                }
                if (!$db->insert('transaksi_detail', [
                    'id_transaksi' => (int) $transaction_id,
                    'id_barang' => (int) $product_id,
                    'jumlah' => (int) $quantity,
                    'harga_satuan' => $product['harga_barang']
                ])) {
                    throw new RuntimeException('Rincian pesanan gagal disimpan.');
                }
            }
            if (!$db->insert('notifikasi', [
                'id_user' => $user_id,
                'jenis' => 'pesanan',
                'judul' => 'Pesanan diterima',
                'pesan' => 'Pesanan #' . (int) $transaction_id . ' sudah diterima dan sedang diproses.',
                'url' => 'transaksi_saya'
            ])) {
                throw new RuntimeException('Notifikasi pesanan gagal disimpan.');
            }
            $db->commit();
            clear_session('customer_cart');
            $this->set_flash_msg('Pesanan berhasil dikirim. Nomor pesanan #' . (int) $transaction_id . '.', 'success');
            return $this->redirect('transaksi_saya');
        } catch (Throwable $e) {
            if ($db->transaction) {
                $db->rollback();
            }
            $this->set_flash_msg($e->getMessage(), 'danger');
            return $this->redirect('pesanan');
        }
    }
}
