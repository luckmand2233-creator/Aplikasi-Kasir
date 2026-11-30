<?php $stats = isset($this->view_data->stats) ? $this->view_data->stats : []; ?>
<section class="container-fluid py-3">
    <div class="mb-4">
        <h3 class="mb-1">Dashboard</h3>
        <p class="text-muted mb-0">Ringkasan data toko kamu.</p>
    </div>

    <div class="row">
        <?php foreach ($stats as $stat) { ?>
            <div class="col-md-6 col-xl-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted"><?php echo xssafe($stat['label']); ?></div>
                            <div class="display-4 font-weight-bold"><?php echo number_format($stat['count']); ?></div>
                        </div>
                        <i class="fa <?php echo xssafe($stat['icon']); ?> fa-2x text-primary" aria-hidden="true"></i>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="<?php print_link($stat['url']); ?>">
                            Lihat <?php echo strtolower(xssafe($stat['label'])); ?>
                            <i class="fa fa-arrow-right ml-1" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

    <?php if (!empty($stats) && $stats[0]['count'] === 0) { ?>
        <div class="alert alert-info" role="status">
            Belum ada barang. Tambahkan barang pertama supaya data toko mulai tercatat.
            <a class="alert-link ml-1" href="<?php print_link('barang/add'); ?>">Tambah barang</a>
        </div>
    <?php } ?>
</section>
