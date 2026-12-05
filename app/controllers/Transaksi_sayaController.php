<?php

/** Shows only the transactions linked to the signed-in customer account. */
class Transaksi_sayaController extends SecureController
{
    function index()
    {
        $user_id = (int) get_active_user('id_user');
        $db = $this->GetModel();
        $transactions = $db->rawQuery(
            'SELECT t.id_transaksi, t.tanggal, t.status, COALESCE(SUM(d.jumlah), 0) AS jumlah_item, '
                . 'COALESCE(SUM(d.jumlah * d.harga_satuan), 0) AS total '
                . 'FROM pelanggan_akun pa '
                . 'INNER JOIN transaksi t ON t.id_pelanggan = pa.id_pelanggan '
                . 'LEFT JOIN transaksi_detail d ON d.id_transaksi = t.id_transaksi '
                . 'WHERE pa.id_user = ? '
                . 'GROUP BY t.id_transaksi, t.tanggal '
                . 'ORDER BY t.tanggal DESC, t.id_transaksi DESC',
            [$user_id]
        ) ?: [];
        $details = $db->rawQuery(
            'SELECT t.id_transaksi, b.nama_barang, d.jumlah, d.harga_satuan '
                . 'FROM pelanggan_akun pa '
                . 'INNER JOIN transaksi t ON t.id_pelanggan = pa.id_pelanggan '
                . 'INNER JOIN transaksi_detail d ON d.id_transaksi = t.id_transaksi '
                . 'INNER JOIN barang b ON b.id_barang = d.id_barang '
                . 'WHERE pa.id_user = ? '
                . 'ORDER BY t.tanggal DESC, t.id_transaksi DESC, d.id_detail ASC',
            [$user_id]
        ) ?: [];
        $items_by_transaction = [];
        foreach ($details as $detail) {
            $items_by_transaction[(int) $detail['id_transaksi']][] = $detail;
        }
        foreach ($transactions as &$transaction) {
            $transaction['items'] = $items_by_transaction[(int) $transaction['id_transaksi']] ?? [];
        }
        unset($transaction);

        $this->view->page_title = 'Riwayat Transaksi Saya';
        return $this->render_view('transaksi_saya/index.php', (object) [
            'transactions' => $transactions
        ]);
    }
}
