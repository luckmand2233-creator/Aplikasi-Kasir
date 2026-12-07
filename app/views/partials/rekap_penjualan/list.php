<?php $data = $this->view_data; $records = $data->records; ?>
<section class="page">
    <div class="bg-light p-3 mb-3"><div class="container-fluid"><div class="row align-items-center">
        <div class="col"><h4 class="record-title mb-0">Rekap Penjualan</h4></div>
        <div class="col-lg-7"><form action="<?php print_link(''); ?>" method="get" class="form-inline justify-content-lg-end">
            <input type="hidden" name="request_uri" value="rekap_penjualan" />
            <label class="mr-2" for="tanggal_mulai">Dari</label><input class="form-control mr-2 mb-2 mb-sm-0" id="tanggal_mulai" type="date" name="tanggal_mulai" value="<?php echo xssafe($data->tanggal_mulai); ?>" required />
            <label class="mr-2" for="tanggal_selesai">Sampai</label><input class="form-control mr-2 mb-2 mb-sm-0" id="tanggal_selesai" type="date" name="tanggal_selesai" value="<?php echo xssafe($data->tanggal_selesai); ?>" required />
            <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Tampilkan</button>
        </form></div>
    </div></div></div>
    <div class="container-fluid">
        <?php $this::display_page_errors(); ?>
        <div class="row mb-3">
            <div class="col-md-4 mb-2"><div class="card"><div class="card-body"><div class="text-muted">Total Penjualan</div><strong>Rp <?php echo number_format($data->total_penjualan, 0, ',', '.'); ?></strong></div></div></div>
            <div class="col-md-4 mb-2"><div class="card"><div class="card-body"><div class="text-muted">Transaksi</div><strong><?php echo (int) $data->total_transaksi; ?></strong></div></div></div>
            <div class="col-md-4 mb-2"><div class="card"><div class="card-body"><div class="text-muted">Jumlah Barang Terjual</div><strong><?php echo (int) $data->jumlah_item; ?></strong></div></div></div>
        </div>
        <div class="table-responsive"><table class="table table-striped table-sm">
            <thead class="bg-light"><tr><th>#</th><th>Tanggal</th><th>Jam</th><th>Id Transaksi</th><th>Nama Pelanggan</th><th>Jumlah Barang</th><th class="text-right">Total</th></tr></thead>
            <tbody>
            <?php foreach ($records as $index => $record) { ?>
                <tr><th><?php echo $index + 1; ?></th><td><?php echo xssafe($record['tanggal']); ?></td><td><?php echo !empty($record['waktu']) ? xssafe(substr((string) $record['waktu'], 0, 5)) : '-'; ?></td><td><?php echo (int) $record['id_transaksi']; ?></td>
                    <td><?php echo xssafe($record['nama_pelanggan']); ?></td><td><?php echo (int) $record['jumlah_item']; ?></td>
                    <td class="text-right">Rp <?php echo number_format((float) $record['total_penjualan'], 0, ',', '.'); ?></td></tr>
            <?php } ?>
            <?php if (empty($records)) { ?><tr><td colspan="7" class="text-center text-muted p-4">Belum ada penjualan pada rentang tanggal ini.</td></tr><?php } ?>
            </tbody></table></div>
    </div>
</section>
