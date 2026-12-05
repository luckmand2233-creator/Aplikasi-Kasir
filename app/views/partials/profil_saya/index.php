<?php $profile = $this->view_data->profile; ?>
<section class="page">
    <div class="bg-light p-3 mb-3"><div class="container-fluid"><h4 class="record-title mb-0">Profil dan Alamat</h4></div></div>
    <div class="container-fluid"><div class="row"><div class="col-lg-8"><div class="bg-light p-3">
        <?php $this::display_page_errors(); ?>
        <form method="post" action="<?php print_link('profil_saya/update?csrf_token=' . Csrf::$token); ?>">
            <div class="form-group"><label>Nama</label><input class="form-control" value="<?php echo xssafe($profile->nama ?? ''); ?>" readonly /></div>
            <div class="form-group"><label>Email</label><input class="form-control" value="<?php echo xssafe($profile->email ?? ''); ?>" readonly /></div>
            <div class="form-group"><label for="no_telepon">Nomor telepon</label><input id="no_telepon" name="no_telepon" class="form-control" maxlength="30" autocomplete="tel" value="<?php echo xssafe($profile->no_telepon ?? ''); ?>" placeholder="08xxxxxxxxxx" /></div>
            <div class="form-group"><label for="alamat">Alamat</label><textarea id="alamat" name="alamat" class="form-control" maxlength="1000" rows="4" autocomplete="street-address" placeholder="Alamat untuk keperluan pesanan"><?php echo xssafe($profile->alamat ?? ''); ?></textarea></div>
            <button class="btn btn-primary" type="submit">Simpan Profil</button>
        </form>
    </div></div></div></div>
</section>
