<?php $stats = isset($this->view_data->stats) ? $this->view_data->stats : []; ?>
<section class="home-dashboard">
    <div class="home-dashboard-heading">
        <h1>The Dashboard</h1>
    </div>
    <div class="container-fluid home-dashboard-content">
        <div class="row">
            <?php foreach ($stats as $stat) { ?>
                <div class="col-sm-6 col-xl-4 mb-3">
                    <div class="card home-stat-card h-100">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted"><?php echo xssafe($stat['label']); ?></div>
                                <div class="home-stat-count"><?php echo number_format((int) $stat['count']); ?></div>
                            </div>
                            <i class="fa <?php echo xssafe($stat['icon']); ?> home-stat-icon" aria-hidden="true"></i>
                        </div>
                        <div class="card-footer">
                            <a href="<?php print_link($stat['url']); ?>">
                                Lihat <?php echo strtolower(xssafe($stat['label'])); ?>
                                <i class="fa fa-arrow-right ml-1" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        <?php if (!empty($stats) && (int) $stats[0]['count'] === 0 && ACL::is_allowed('barang/add')) { ?>
            <div class="alert alert-info" role="status">
                Belum ada barang. Tambahkan barang pertama agar stok toko mulai tercatat.
                <a class="alert-link ml-1" href="<?php print_link('barang/add'); ?>">Tambah barang</a>
            </div>
        <?php } ?>
        <?php if (!empty($this->view_data->charts)) { ?>
            <?php $charts = $this->view_data->charts; ?>
            <div class="row mt-2">
                <div class="col-lg-7 mb-3">
                    <div class="card home-chart-card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Penjualan 7 Hari Terakhir</h5>
                            <div class="home-chart-wrap"><canvas id="sales-chart" aria-label="Grafik penjualan tujuh hari terakhir"></canvas></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 mb-3">
                    <div class="card home-chart-card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Stok Terendah</h5>
                            <div class="home-chart-wrap"><canvas id="stock-chart" aria-label="Grafik stok barang terendah"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
        <?php if (ACL::is_allowed('transaksi_saya/list')) { ?>
            <div class="alert alert-info mt-2 mb-0">
                Lihat pembelianmu di <a class="alert-link" href="<?php print_link('transaksi_saya'); ?>">Riwayat Transaksi Saya</a>.
            </div>
        <?php } ?>
    </div>
</section>
<?php if (!empty($this->view_data->charts)) { ?>
    <script src="<?php print_link('assets/js/chartjs-2.3.0.js'); ?>"></script>
    <script>
        (function () {
            var chartData = <?php echo json_encode($this->view_data->charts, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
            var salesCanvas = document.getElementById('sales-chart');
            var stockCanvas = document.getElementById('stock-chart');
            if (typeof Chart === 'undefined') return;
            if (salesCanvas) {
                new Chart(salesCanvas.getContext('2d'), {
                    type: 'line',
                    data: { labels: chartData.sales_labels, datasets: [{ label: 'Penjualan (Rp)', data: chartData.sales_values, borderColor: '#3b82f6', backgroundColor: 'rgba(59,130,246,.14)', borderWidth: 2, pointRadius: 3, fill: true, lineTension: .25 }] },
                    options: { responsive: true, maintainAspectRatio: false, legend: { display: false }, scales: { yAxes: [{ ticks: { beginAtZero: true, callback: function (value) { return 'Rp ' + Number(value).toLocaleString('id-ID'); } }] } } }
                });
            }
            if (stockCanvas) {
                new Chart(stockCanvas.getContext('2d'), {
                    type: 'bar',
                    data: { labels: chartData.stock_labels, datasets: [{ label: 'Stok', data: chartData.stock_values, backgroundColor: '#f59e0b', borderWidth: 0 }] },
                    options: { responsive: true, maintainAspectRatio: false, legend: { display: false }, scales: { yAxes: [{ ticks: { beginAtZero: true, precision: 0 } }] } }
                });
            }
        }());
    </script>
<?php } ?>
