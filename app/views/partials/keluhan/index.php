<?php $data = $this->view_data; $records = $data->records ?? []; ?>
<section class="page">
    <div class="bg-light p-3 mb-3"><div class="container-fluid"><h4 class="record-title mb-0"><?php echo $data->is_staff ? 'Komplain dan Koreksi Pelanggan' : 'Komplain dan Koreksi'; ?></h4></div></div>
    <div class="container-fluid">
        <?php if (!$data->is_staff) { ?>
            <div class="row mb-4"><div class="col-lg-8"><div class="bg-light p-3">
                <?php $this::display_page_errors(); ?>
                <h5>Ajukan laporan</h5>
                <form method="post" action="<?php print_link('keluhan/add?csrf_token=' . Csrf::$token); ?>">
                    <div class="form-group"><label for="jenis">Jenis laporan</label><select id="jenis" name="jenis" class="form-control" required><option value="komplain" <?php echo $data->form->jenis === 'komplain' ? 'selected' : ''; ?>>Komplain</option><option value="koreksi" <?php echo $data->form->jenis === 'koreksi' ? 'selected' : ''; ?>>Koreksi transaksi</option></select></div>
                    <div class="form-group"><label for="id_transaksi">Transaksi terkait (opsional)</label><select id="id_transaksi" name="id_transaksi" class="form-control"><option value="">Tidak terkait transaksi tertentu</option><?php foreach ($data->transactions as $transaction) { ?><option value="<?php echo (int) $transaction['id_transaksi']; ?>" <?php echo (string) $data->form->id_transaksi === (string) $transaction['id_transaksi'] ? 'selected' : ''; ?>>#<?php echo (int) $transaction['id_transaksi']; ?> · <?php echo xssafe($transaction['tanggal']); ?></option><?php } ?></select></div>
                    <div class="form-group"><label for="pesan">Ceritakan masalah atau koreksi yang diperlukan</label><textarea id="pesan" name="pesan" class="form-control" maxlength="2000" rows="4" required><?php echo xssafe($data->form->pesan); ?></textarea></div>
                    <button class="btn btn-primary" type="submit">Kirim Laporan</button>
                </form>
            </div></div></div>
        <?php } else { $this::display_page_errors(); } ?>
        <h5><?php echo $data->is_staff ? 'Laporan masuk' : 'Laporan saya'; ?></h5>
        <?php if (empty($records)) { ?><div class="alert alert-info">Belum ada laporan.</div><?php } ?>
        <?php foreach ($records as $record) { ?>
            <article class="card mb-3"><div class="card-body">
                <div class="d-flex justify-content-between flex-wrap"><strong><?php echo $data->is_staff ? xssafe($record['nama_user']) . ' · ' : ''; ?><?php echo $record['jenis'] === 'koreksi' ? 'Koreksi transaksi' : 'Komplain'; ?><?php if (!empty($record['id_transaksi'])) { ?> #<?php echo (int) $record['id_transaksi']; ?><?php } ?></strong><span class="badge badge-secondary"><?php echo xssafe(ucfirst($record['status'])); ?></span></div>
                <p class="text-muted small mb-2"><?php echo xssafe($record['dibuat_pada']); ?></p>
                <p><?php echo nl2br(xssafe($record['pesan'])); ?></p>
                <?php if (!$data->is_staff && !empty($record['tanggapan'])) { ?><div class="alert alert-light mb-0"><strong>Tanggapan toko:</strong><br /><?php echo nl2br(xssafe($record['tanggapan'])); ?></div><?php } ?>
                <?php if ($data->is_staff) { ?>
                    <form class="border-top pt-3" method="post" action="<?php print_link('keluhan/update/' . (int) $record['id_keluhan'] . '?csrf_token=' . Csrf::$token); ?>">
                        <div class="form-row"><div class="form-group col-md-3"><label>Status</label><select name="status" class="form-control"><option value="baru" <?php echo $record['status'] === 'baru' ? 'selected' : ''; ?>>Baru</option><option value="ditinjau" <?php echo $record['status'] === 'ditinjau' ? 'selected' : ''; ?>>Ditinjau</option><option value="selesai" <?php echo $record['status'] === 'selesai' ? 'selected' : ''; ?>>Selesai</option></select></div><div class="form-group col-md-9"><label>Tanggapan</label><textarea name="tanggapan" class="form-control" rows="2" maxlength="2000"><?php echo xssafe($record['tanggapan'] ?? ''); ?></textarea></div></div>
                        <button class="btn btn-sm btn-primary" type="submit">Simpan Tanggapan</button>
                    </form>
                <?php } ?>
            </div></article>
        <?php } ?>
    </div>
</section>
