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
    </div>
</section>
