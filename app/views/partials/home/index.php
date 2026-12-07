<?php $stats = isset($this->view_data->stats) ? $this->view_data->stats : []; $is_staff_dashboard = !empty($this->view_data->charts); ?>
<section class="home-dashboard">
    <div class="home-dashboard-heading">
        <div><h1>Ringkasan Toko</h1><p>Pantau penjualan, pesanan, dan persediaan dalam satu tempat.</p></div>
        <?php if ($is_staff_dashboard) { ?><span class="home-dashboard-date"><i class="fa fa-calendar"></i> <?php echo xssafe(date('d/m/Y')); ?></span><?php } ?>
    </div>
    <div class="container-fluid home-dashboard-content">
        <div class="row">
            <?php foreach ($stats as $stat) { ?>
                <div class="col-sm-6 <?php echo $is_staff_dashboard ? 'col-xl-3' : 'col-xl-4'; ?> mb-3">
                    <div class="card home-stat-card h-100">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted"><?php echo xssafe($stat['label']); ?></div>
                                <div class="home-stat-count"><?php echo ($stat['format'] ?? '') === 'rupiah' ? 'Rp ' . number_format((float) $stat['count'], 0, ',', '.') : number_format((int) $stat['count']); ?></div>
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
        <?php if ((int) ($this->view_data->product_count ?? 0) === 0 && ACL::is_allowed('barang/add')) { ?>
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
                            <div class="home-chart-heading"><div><h5 class="card-title">Tren Penjualan</h5><p>Omzet harian selama 7 hari terakhir</p></div><span class="home-chart-icon sales"><i class="fa fa-line-chart"></i></span></div>
                            <?php
                            $sales_values = $charts['sales_values'] ?? [];
                            $sales_labels = $charts['sales_labels'] ?? [];
                            $sales_max = max(1, count($sales_values) ? max($sales_values) : 0);
                            $sales_points = [];
                            foreach ($sales_values as $i => $value) {
                                $x = count($sales_values) > 1 ? 54 + ($i * 590 / (count($sales_values) - 1)) : 349;
                                $y = 204 - ((float) $value / $sales_max * 158);
                                $sales_points[] = round($x, 1) . ',' . round($y, 1);
                            }
                            ?>
                            <div class="home-chart-wrap home-sales-chart">
                                <svg viewBox="0 0 680 250" role="img" aria-label="Grafik omzet harian selama tujuh hari terakhir" preserveAspectRatio="none">
                                    <?php for ($grid = 0; $grid <= 3; $grid++) { $grid_y = 46 + ($grid * 52); $grid_value = $sales_max * (3 - $grid) / 3; $grid_label = $sales_max >= 1000 ? number_format($grid_value / 1000, 1, ',', '.') . 'k' : number_format($grid_value, 0, ',', '.'); ?>
                                        <line x1="52" y1="<?php echo $grid_y; ?>" x2="650" y2="<?php echo $grid_y; ?>" class="home-chart-gridline" />
                                        <text x="46" y="<?php echo $grid_y - 5; ?>" text-anchor="end" class="home-chart-axis-label"><?php echo xssafe($grid_label); ?></text>
                                    <?php } ?>
                                    <?php if ($sales_points) { ?><polyline points="<?php echo xssafe(implode(' ', $sales_points)); ?>" class="home-sales-line" /><?php } ?>
                                    <?php foreach ($sales_values as $i => $value) { $x = count($sales_values) > 1 ? 54 + ($i * 590 / (count($sales_values) - 1)) : 349; $y = 204 - ((float) $value / $sales_max * 158); ?>
                                        <circle cx="<?php echo round($x, 1); ?>" cy="<?php echo round($y, 1); ?>" r="4" class="home-sales-point"><title><?php echo xssafe($sales_labels[$i] ?? ''); ?>: Rp <?php echo number_format((float) $value, 0, ',', '.'); ?></title></circle>
                                        <text x="<?php echo round($x, 1); ?>" y="232" text-anchor="middle" class="home-chart-axis-label"><?php echo xssafe($sales_labels[$i] ?? ''); ?></text>
                                    <?php } ?>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 mb-3">
                    <div class="card home-chart-card h-100">
                        <div class="card-body">
                            <div class="home-chart-heading"><div><h5 class="card-title">Status Pesanan</h5><p>Ringkasan seluruh pesanan</p></div><span class="home-chart-icon orders"><i class="fa fa-shopping-bag"></i></span></div>
                            <?php
                            $status_labels = $charts['status_labels'] ?? [];
                            $status_values = $charts['status_values'] ?? [];
                            $status_total = array_sum($status_values);
                            $status_colors = ['#e5a454', '#647bd1', '#41a582'];
                            $status_circumference = 389.56;
                            $status_offset = 0;
                            ?>
                            <div class="home-status-chart">
                                <svg viewBox="0 0 200 200" role="img" aria-label="Diagram status pesanan">
                                    <circle cx="100" cy="100" r="62" fill="none" stroke="#eeedf2" stroke-width="22" />
                                    <?php foreach ($status_values as $i => $value) { $segment = $status_total > 0 ? ((int) $value / $status_total * $status_circumference) : 0; if ($segment > 0) { ?>
                                        <circle cx="100" cy="100" r="62" fill="none" stroke="<?php echo $status_colors[$i] ?? '#999'; ?>" stroke-width="22" stroke-dasharray="<?php echo max(0, $segment - 3); ?> <?php echo $status_circumference; ?>" stroke-dashoffset="-<?php echo $status_offset; ?>" transform="rotate(-90 100 100)"><title><?php echo xssafe($status_labels[$i] ?? 'Status'); ?>: <?php echo (int) $value; ?></title></circle>
                                    <?php } $status_offset += $segment; } ?>
                                    <text x="100" y="96" text-anchor="middle" class="home-status-total"><?php echo (int) $status_total; ?></text>
                                    <text x="100" y="117" text-anchor="middle" class="home-status-caption">pesanan</text>
                                </svg>
                                <div class="home-status-legend">
                                    <?php foreach ($status_labels as $i => $label) { ?><div><span style="background:<?php echo $status_colors[$i] ?? '#999'; ?>"></span><?php echo xssafe($label); ?><strong><?php echo (int) ($status_values[$i] ?? 0); ?></strong></div><?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 mb-3">
                    <div class="card home-chart-card h-100">
                        <div class="card-body">
                            <div class="home-chart-heading"><div><h5 class="card-title">Produk Terlaris</h5><p>Jumlah barang terjual bulan ini</p></div><span class="home-chart-icon products"><i class="fa fa-cube"></i></span></div>
                            <?php $product_labels = $charts['product_labels'] ?? []; $product_values = $charts['product_values'] ?? []; $product_max = max(1, count($product_values) ? max($product_values) : 0); ?>
                            <div class="home-rank-chart">
                                <?php foreach ($product_labels as $i => $label) { $width = round((int) ($product_values[$i] ?? 0) / $product_max * 100, 1); ?>
                                    <div class="home-rank-row"><div class="home-rank-meta"><span title="<?php echo xssafe($label); ?>"><?php echo xssafe($label); ?></span><strong><?php echo (int) ($product_values[$i] ?? 0); ?> terjual</strong></div><div class="home-rank-track"><span style="width:<?php echo $width; ?>%"></span></div></div>
                                <?php } ?>
                                <?php if (empty($product_labels)) { ?><div class="home-chart-empty">Belum ada transaksi selesai bulan ini.</div><?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 mb-3">
                    <div class="card home-chart-card h-100">
                        <div class="card-body">
                            <div class="home-chart-heading"><div><h5 class="card-title">Stok Perlu Perhatian</h5><p>Produk dengan persediaan terendah</p></div><span class="home-chart-icon stock"><i class="fa fa-exclamation-triangle"></i></span></div>
                            <?php $stock_labels = $charts['stock_labels'] ?? []; $stock_values = $charts['stock_values'] ?? []; $stock_max = max(1, count($stock_values) ? max($stock_values) : 0); ?>
                            <div class="home-rank-chart home-stock-chart">
                                <?php foreach ($stock_labels as $i => $label) { $width = round((int) ($stock_values[$i] ?? 0) / $stock_max * 100, 1); ?>
                                    <div class="home-rank-row"><div class="home-rank-meta"><span title="<?php echo xssafe($label); ?>"><?php echo xssafe($label); ?></span><strong><?php echo (int) ($stock_values[$i] ?? 0); ?> stok</strong></div><div class="home-rank-track"><span style="width:<?php echo $width; ?>%"></span></div></div>
                                <?php } ?>
                                <?php if (empty($stock_labels)) { ?><div class="home-chart-empty">Belum ada data produk.</div><?php } ?>
                            </div>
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
