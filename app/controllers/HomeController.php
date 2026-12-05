<?php

/**
 * Home Page Controller
 * @category  Controller
 */
class HomeController extends SecureController
{
    /**
     * Index Action
     * @return View
     */
    function index()
    {
        $db = $this->GetModel();
        $data = new stdClass();
        $data->stats = [
            [
                'label' => 'Barang',
                'count' => (int) $db->getValue('barang', 'COUNT(*)'),
                'url' => 'produk',
                'icon' => 'fa-cube'
            ]
        ];

        if (ACL::is_allowed('pelanggan/list')) {
            $data->stats[] = [
                'label' => 'Pelanggan',
                'count' => (int) $db->getValue('pelanggan', 'COUNT(*)'),
                'url' => 'pelanggan',
                'icon' => 'fa-users'
            ];
        }

        if (ACL::is_allowed('transaksi/list')) {
            $data->stats[] = [
                'label' => 'Transaksi',
                'count' => (int) $db->getValue('transaksi', 'COUNT(*)'),
                'url' => 'transaksi',
                'icon' => 'fa-shopping-cart'
            ];
        }

        if (ACL::is_allowed('rekap_penjualan/list')) {
            $today = new DateTimeImmutable('today');
            $start = $today->modify('-6 days');
            $sales_rows = $db->rawQuery(
                'SELECT DATE(t.tanggal) AS tanggal, COALESCE(SUM(d.jumlah * d.harga_satuan), 0) AS total '
                    . 'FROM transaksi t INNER JOIN transaksi_detail d ON d.id_transaksi = t.id_transaksi '
                    . 'WHERE t.tanggal BETWEEN ? AND ? GROUP BY DATE(t.tanggal) ORDER BY DATE(t.tanggal)',
                [$start->format('Y-m-d'), $today->format('Y-m-d')]
            ) ?: [];
            $sales_by_day = [];
            foreach ($sales_rows as $row) {
                $sales_by_day[$row['tanggal']] = (float) $row['total'];
            }

            $sales_labels = [];
            $sales_values = [];
            for ($offset = 0; $offset < 7; $offset++) {
                $day = $start->modify('+' . $offset . ' days');
                $key = $day->format('Y-m-d');
                $sales_labels[] = $day->format('d/m');
                $sales_values[] = $sales_by_day[$key] ?? 0;
            }

            $stock_rows = $db->rawQuery(
                'SELECT nama_barang, stok FROM barang ORDER BY stok ASC, nama_barang ASC LIMIT 8'
            ) ?: [];
            $data->charts = [
                'sales_labels' => $sales_labels,
                'sales_values' => $sales_values,
                'stock_labels' => array_column($stock_rows, 'nama_barang'),
                'stock_values' => array_map('intval', array_column($stock_rows, 'stok'))
            ];
        }

        $this->render_view('home/index.php', $data, 'main_layout.php');
    }
}
