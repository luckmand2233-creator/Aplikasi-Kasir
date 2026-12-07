<?php
$staff = $this->view_data;
$csrf_token = Csrf::$token;
?>
<section class="page">
    <div class="bg-light p-3 mb-3">
        <div class="container-fluid">
            <h4 class="record-title mb-1">Ganti Password Kasir</h4>
            <div class="text-muted"><?php echo xssafe($staff['nama']); ?> · <?php echo xssafe($staff['email']); ?></div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-7 col-lg-5">
                <?php $this::display_page_errors(); ?>
                <div class="page-content bg-light p-4">
                    <p>Password baru minimal 8 karakter. Berikan password tersebut secara langsung kepada Kasir.</p>
                    <form class="form page-form" action="<?php print_link('user/reset_password/' . urlencode($staff['id_user']) . '?csrf_token=' . $csrf_token); ?>" method="post" autocomplete="off">
                        <div class="form-group">
                            <label for="staff-password">Password baru</label>
                            <input id="staff-password" class="form-control" name="password" type="password" minlength="8" required autocomplete="new-password">
                        </div>
                        <div class="form-group">
                            <label for="staff-password-confirm">Ulangi password baru</label>
                            <input id="staff-password-confirm" class="form-control" name="confirm_password" type="password" minlength="8" required autocomplete="new-password">
                        </div>
                        <button class="btn btn-primary" type="submit"><i class="fa fa-key"></i> Simpan Password</button>
                        <a class="btn btn-light" href="<?php print_link('user'); ?>">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
