<?php $data = $this->view_data; $records = $data->records; ?>
<section class="page">
    <div class="bg-light p-3 mb-3"><div class="container-fluid"><div class="row align-items-center">
        <div class="col"><h4 class="record-title mb-0">Log Stok</h4></div>
        <div class="col-auto"><a class="btn btn-primary" href="<?php print_link('log_stok/add'); ?>"><i class="fa fa-plus"></i> Catat Perubahan Stok</a></div>
        <div class="col-sm-4"><form action="<?php print_link('log_stok'); ?>" method="get"><div class="input-group">
            <input class="form-control" name="search" value="<?php echo xssafe($data->search); ?>" placeholder="Cari produk atau keterangan" />
            <div class="input-group-append"><button class="btn btn-primary" aria-label="Cari"><i class="fa fa-search"></i></button></div>
        </div></form></div>
    </div></div></div>
    <div class="container-fluid"><div class="table-responsive"><table class="table table-striped table-sm">
        <thead class="bg-light"><tr><th>#</th><th>Waktu</th><th>Produk</th><th>Jenis</th><th>Jumlah</th><th>Stok Sebelum</th><th>Stok Sesudah</th><th>Keterangan</th><th>Petugas</th></tr></thead>
        <tbody>
        <?php foreach ($records as $index => $record) { ?>
            <tr><th><?php echo $index + 1; ?></th><td><?php echo xssafe($record['tanggal']); ?></td><td><?php echo xssafe($record['nama_barang']); ?></td>
                <td><?php echo ucfirst(xssafe($record['jenis'])); ?></td><td><?php echo (int) $record['jumlah']; ?></td>
                <td><?php echo (int) $record['stok_sebelum']; ?></td><td><?php echo (int) $record['stok_sesudah']; ?></td>
                <td><?php echo xssafe($record['keterangan']); ?></td><td><?php echo xssafe($record['nama_user'] ?: 'Sistem'); ?></td></tr>
        <?php } ?>
        <?php if (empty($records)) { ?><tr><td colspan="9" class="text-center text-muted p-4">Belum ada riwayat stok.</td></tr><?php } ?>
        </tbody></table></div><div class="text-muted small">Riwayat perubahan stok: <?php echo count($records); ?></div></div>
</section>
