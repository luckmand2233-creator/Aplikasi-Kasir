<?php

class Rekap_penjualanController extends SecureController
{
    private function valid_date($value)
    {
        if (!is_string($value)) {
            return false;
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $errors = DateTimeImmutable::getLastErrors();
        return $date instanceof DateTimeImmutable && $date->format('Y-m-d') === $value &&
            ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0));
    }

    function index()
    {
        $today = date('Y-m-d');
        $start = isset($this->request->tanggal_mulai) && is_string($this->request->tanggal_mulai)
            ? $this->request->tanggal_mulai
            : date('Y-m-01');
        $end = isset($this->request->tanggal_selesai) && is_string($this->request->tanggal_selesai)
            ? $this->request->tanggal_selesai
            : $today;
        if (!$this->valid_date($start) || !$this->valid_date($end) || $start > $end) {
            $start = date('Y-m-01');
            $end = $today;
            $this->set_page_error('Rentang tanggal tidak valid. Menampilkan bulan ini.');
        }

        $db = $this->GetModel();
        $records = $db->rawQuery(
            'SELECT t.id_transaksi, t.tanggal, t.waktu, p.nama_pelanggan, SUM(d.jumlah) AS jumlah_item, '
                . 'COALESCE(SUM(d.jumlah * d.harga_satuan), 0) AS total_penjualan '
                . 'FROM transaksi t '
                . 'INNER JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan '
                . 'INNER JOIN transaksi_detail d ON d.id_transaksi = t.id_transaksi '
                . 'WHERE t.tanggal >= ? AND t.tanggal <= ? '
                . 'GROUP BY t.id_transaksi, t.tanggal, t.waktu, p.nama_pelanggan '
                . 'ORDER BY t.tanggal DESC, t.waktu DESC, t.id_transaksi DESC',
            [$start, $end]
        );
        $records = $records ?: [];
        $total_sales = 0.0;
        $item_count = 0;
        foreach ($records as $record) {
            $total_sales += (float) $record['total_penjualan'];
            $item_count += (int) $record['jumlah_item'];
        }
        $this->view->page_title = 'Rekap Penjualan';
        return $this->render_view('rekap_penjualan/list.php', (object) [
            'records' => $records,
            'tanggal_mulai' => $start,
            'tanggal_selesai' => $end,
            'total_transaksi' => count($records),
            'jumlah_item' => $item_count,
            'total_penjualan' => $total_sales
        ]);
    }
}
