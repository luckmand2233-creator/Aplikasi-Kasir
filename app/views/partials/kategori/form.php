<?php $record = $this->view_data; $editing = !empty($record->id_kategori); ?>
<section class="page">
    <div class="bg-light p-3 mb-3"><div class="container-fluid"><h4 class="record-title mb-0"><?php echo $editing ? 'Edit Kategori' : 'Tambah Kategori'; ?></h4></div></div>
    <div class="container-fluid"><div class="row"><div class="col-lg-7"><div class="bg-light p-3">
        <?php $this::display_page_errors(); ?>
        <form method="post" action="<?php print_link(($editing ? 'kategori/edit/' . (int) $record->id_kategori : 'kategori/add') . '?csrf_token=' . Csrf::$token); ?>">
            <div class="form-group"><label for="nama_kategori">Nama Kategori</label><input id="nama_kategori" class="form-control" name="nama_kategori" maxlength="100" required value="<?php echo xssafe($record->nama_kategori); ?>" /></div>
            <button class="btn btn-primary" type="submit">Simpan</button> <a class="btn btn-light" href="<?php print_link('kategori'); ?>">Batal</a>
        </form>
    </div></div></div></div>
</section>
