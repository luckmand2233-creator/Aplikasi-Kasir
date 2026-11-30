<?php $data = $this->view_data; $record = $data->record; $editing = $data->editing; ?>
<section class="page">
    <div class="bg-light p-3 mb-3"><div class="container-fluid"><h4 class="record-title mb-0"><?php echo $editing ? 'Edit Produk' : 'Tambah Produk'; ?></h4></div></div>
    <div class="container-fluid"><div class="row"><div class="col-lg-8"><div class="bg-light p-3">
        <?php $this::display_page_errors(); ?>
        <form method="post" action="<?php print_link(($editing ? 'produk/edit/' . (int) $record->id_barang : 'produk/add') . '?csrf_token=' . Csrf::$token); ?>">
            <div class="form-group"><label for="nama_barang">Nama Produk</label><input class="form-control" id="nama_barang" name="nama_barang" maxlength="150" required value="<?php echo xssafe($record->nama_barang); ?>" /></div>
            <div class="form-group"><label for="id_kategori">Kategori</label><select class="form-control" id="id_kategori" name="id_kategori" required><option value="">Pilih kategori</option>
                <?php foreach ($data->categories as $category) { ?><option value="<?php echo (int) $category['id_kategori']; ?>" <?php echo (string) $record->id_kategori === (string) $category['id_kategori'] ? 'selected' : ''; ?>><?php echo xssafe($category['nama_kategori']); ?></option><?php } ?>
            </select><?php if (empty($data->categories)) { ?><small class="form-text text-danger">Buat kategori terlebih dahulu.</small><?php } ?></div>
            <div class="form-group"><label for="harga_barang">Harga Jual (Rp)</label><input class="form-control" id="harga_barang" name="harga_barang" type="number" min="0" step="0.01" required value="<?php echo xssafe($record->harga_barang); ?>" /></div>
            <?php if (!$editing) { ?><div class="form-group"><label for="stok_awal">Stok Awal</label><input class="form-control" id="stok_awal" name="stok_awal" type="number" min="0" step="1" required value="<?php echo xssafe($record->stok_awal); ?>" /></div>
            <?php } else { ?><div class="form-group"><label>Stok Saat Ini</label><input class="form-control" readonly value="<?php echo (int) $record->stok; ?>" /><small class="form-text text-muted">Perubahan stok dicatat melalui menu Log Stok.</small></div><?php } ?>
            <button class="btn btn-primary" type="submit" <?php echo empty($data->categories) ? 'disabled' : ''; ?>>Simpan</button> <a class="btn btn-light" href="<?php print_link('produk'); ?>">Batal</a>
        </form>
    </div></div></div></div>
</section>
