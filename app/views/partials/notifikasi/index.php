<?php $records = $this->view_data->records ?? []; ?>
<section class="page">
    <div class="bg-light p-3 mb-3"><div class="container-fluid d-flex justify-content-between align-items-center flex-wrap">
        <h4 class="record-title mb-0">Notifikasi</h4>
        <?php if (ACL::is_allowed('notifikasi/promo')) { ?><a class="btn btn-primary" href="<?php print_link('notifikasi/promo'); ?>"><i class="fa fa-bullhorn"></i> Kirim Promo</a><?php } ?>
    </div></div>
    <div class="container-fluid">
        <?php if (empty($records)) { ?><div class="alert alert-info">Belum ada notifikasi.</div><?php } ?>
        <?php foreach ($records as $record) { ?>
            <article class="card mb-2 <?php echo empty($record['dibaca_pada']) ? 'border-primary' : ''; ?>">
                <div class="card-body d-flex justify-content-between align-items-start flex-wrap">
                    <div><div class="small text-muted"><?php echo xssafe(ucfirst($record['jenis'])); ?> · <?php echo xssafe($record['dibuat_pada']); ?></div>
                        <h5 class="mb-1"><?php echo xssafe($record['judul']); ?></h5><p class="mb-0"><?php echo nl2br(xssafe($record['pesan'])); ?></p></div>
                    <div class="mt-2">
                        <?php if (!empty($record['url'])) { ?><a class="btn btn-sm btn-link p-0 mr-3" href="<?php print_link($record['url']); ?>">Lihat terkait</a><?php } ?>
                        <?php if (empty($record['dibaca_pada'])) { ?><a class="btn btn-sm btn-outline-primary" href="<?php print_link('notifikasi/read/' . (int) $record['id_notifikasi'] . '?csrf_token=' . Csrf::$token); ?>">Tandai dibaca</a><?php } ?>
                    </div>
                </div>
            </article>
        <?php } ?>
    </div>
</section>
