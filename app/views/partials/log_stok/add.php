<?php $data = $this->view_data; $record = $data->record; ?>
<section class="page">
    <div class="bg-light p-3 mb-3"><div class="container-fluid"><h4 class="record-title mb-0">Catat Perubahan Stok</h4></div></div>
    <div class="container-fluid"><div class="row"><div class="col-lg-8"><div class="bg-light p-3">
        <?php $this::display_page_errors(); ?>
        <form method="post" action="<?php print_link('log_stok/add?csrf_token=' . Csrf::$token); ?>">
            <div class="form-group"><label for="id_barang">Produk</label><select id="id_barang" name="id_barang" class="form-control" required><option value="">Pilih produk</option>
                <?php foreach ($data->products as $product) { ?><option value="<?php echo (int) $product['id_barang']; ?>" <?php echo (string) $record->id_barang === (string) $product['id_barang'] ? 'selected' : ''; ?>><?php echo xssafe($product['nama_barang']); ?> (stok: <?php echo (int) $product['stok']; ?>)</option><?php } ?>
            </select><?php if (empty($data->products)) { ?><small class="form-text text-danger">Tambahkan produk terlebih dahulu.</small><?php } ?></div>
            <div class="form-group"><label for="jenis">Jenis Perubahan</label><select id="jenis" name="jenis" class="form-control"><option value="masuk" <?php echo $record->jenis === 'masuk' ? 'selected' : ''; ?>>Stok Masuk</option><option value="keluar" <?php echo $record->jenis === 'keluar' ? 'selected' : ''; ?>>Stok Keluar</option></select></div>
            <div class="form-group"><label for="jumlah">Jumlah</label><input id="jumlah" class="form-control" type="number" min="1" step="1" name="jumlah" required value="<?php echo xssafe($record->jumlah); ?>" /></div>
            <div class="form-group"><label for="keterangan">Keterangan</label><input id="keterangan" class="form-control" maxlength="255" name="keterangan" value="<?php echo xssafe($record->keterangan); ?>" placeholder="Contoh: restok dari pemasok" /></div>
            <button class="btn btn-primary" type="submit" <?php echo empty($data->products) ? 'disabled' : ''; ?>>Simpan Perubahan</button> <a class="btn btn-light" href="<?php print_link('log_stok'); ?>">Batal</a>
        </form>
    </div></div></div></div>
</section>
