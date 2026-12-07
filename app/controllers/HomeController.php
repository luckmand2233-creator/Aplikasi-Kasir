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
        $product_count = (int) $db->getValue('barang', 'COUNT(*)');
        $data->product_count = $product_count;
        $data->stats = [[
            'label' => 'Barang',
            'count' => $product_count,
            'url' => 'produk',
            'icon' => 'fa-cube'
        ]];

        if (ACL::is_allowed('rekap_penjualan/list')) {
            $month_start = date('Y-m-01');
            $month_end = date('Y-m-t');
            $month_sales = $db->rawQuery(
                'SELECT COALESCE(SUM(d.jumlah * d.harga_satuan), 0) AS total '
                    . 'FROM transaksi t INNER JOIN transaksi_detail d ON d.id_transaksi = t.id_transaksi '
                    . "WHERE t.status = 'selesai' AND t.tanggal BETWEEN ? AND ?",
                [$month_start, $month_end]
            ) ?: [];
            $pending_orders = $db->rawQuery(
                "SELECT COUNT(*) AS total FROM transaksi WHERE status IN ('diproses', 'siap_diambil')"
            ) ?: [];
            $low_stock_rows = $db->rawQuery('SELECT COUNT(*) AS total FROM barang WHERE stok <= 5') ?: [];
            $low_stock = (int) ($low_stock_rows[0]['total'] ?? 0);
            $data->stats = [
                [
                    'label' => 'Omzet Bulan Ini',
                    'count' => (float) ($month_sales[0]['total'] ?? 0),
                    'format' => 'rupiah',
                    'url' => 'rekap_penjualan',
                    'icon' => 'fa-line-chart'
                ],
                [
                    'label' => 'Pesanan Aktif',
                    'count' => (int) ($pending_orders[0]['total'] ?? 0),
                    'url' => 'transaksi',
                    'icon' => 'fa-shopping-cart'
                ],
                [
                    'label' => 'Pelanggan',
                    'count' => (int) $db->getValue('pelanggan', 'COUNT(*)'),
                    'url' => 'pelanggan',
                    'icon' => 'fa-users'
                ],
                [
                    'label' => 'Stok Menipis (maks 5)',
                    'count' => $low_stock,
                    'url' => 'produk',
                    'icon' => 'fa-exclamation-triangle'
                ]
            ];

            $today = new DateTimeImmutable('today');
            $start = $today->modify('-6 days');
            $sales_rows = $db->rawQuery(
                'SELECT DATE(t.tanggal) AS tanggal, COALESCE(SUM(d.jumlah * d.harga_satuan), 0) AS total '
                    . 'FROM transaksi t INNER JOIN transaksi_detail d ON d.id_transaksi = t.id_transaksi '
                    . "WHERE t.status = 'selesai' AND t.tanggal BETWEEN ? AND ? GROUP BY DATE(t.tanggal) ORDER BY DATE(t.tanggal)",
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
                'SELECT nama_barang, stok FROM barang ORDER BY stok ASC, nama_barang ASC LIMIT 7'
            ) ?: [];
            $best_sellers = $db->rawQuery(
                'SELECT b.nama_barang, SUM(d.jumlah) AS jumlah '
                    . 'FROM transaksi t INNER JOIN transaksi_detail d ON d.id_transaksi = t.id_transaksi '
                    . 'INNER JOIN barang b ON b.id_barang = d.id_barang '
                    . "WHERE t.status = 'selesai' AND t.tanggal BETWEEN ? AND ? "
                    . 'GROUP BY b.id_barang, b.nama_barang ORDER BY jumlah DESC, b.nama_barang ASC LIMIT 6',
                [$month_start, $month_end]
            ) ?: [];
            $status_rows = $db->rawQuery(
                "SELECT status, COUNT(*) AS jumlah FROM transaksi WHERE sumber = 'pelanggan' GROUP BY status"
            ) ?: [];
            $status_counts = ['diproses' => 0, 'siap_diambil' => 0, 'selesai' => 0];
            foreach ($status_rows as $status_row) {
                if (isset($status_counts[$status_row['status']])) {
                    $status_counts[$status_row['status']] = (int) $status_row['jumlah'];
                }
            }
            $data->charts = [
                'sales_labels' => $sales_labels,
                'sales_values' => $sales_values,
                'stock_labels' => array_column($stock_rows, 'nama_barang'),
                'stock_values' => array_map('intval', array_column($stock_rows, 'stok')),
                'product_labels' => array_column($best_sellers, 'nama_barang'),
                'product_values' => array_map('intval', array_column($best_sellers, 'jumlah')),
                'status_labels' => ['Diproses', 'Siap diambil', 'Selesai'],
                'status_values' => array_values($status_counts)
            ];
        } else {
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
        }

        $this->render_view('home/index.php', $data, 'main_layout.php');
    }
}
