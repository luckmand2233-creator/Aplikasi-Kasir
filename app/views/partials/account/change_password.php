<?php
$csrf_token = Csrf::$token; ?>
<div class="container">
    <?php $this->display_page_errors(); ?>
    <form class="form page-form form-horizontal" action="<?php print_link(
        'account/change_password?csrf_token=' . $csrf_token
    ); ?>" method="post">
        <div class="form-group">
            <label for="current-password">Kata sandi saat ini</label>
            <input id="current-password" class="form-control" name="current_password" type="password" required autocomplete="current-password">
        </div>
        <div class="form-group">
            <label for="new-password">Kata sandi baru</label>
            <input id="new-password" class="form-control" name="password" type="password" required minlength="6" autocomplete="new-password">
        </div>
        <div class="form-group">
            <label for="confirm-password">Ulangi kata sandi baru</label>
            <input id="confirm-password" class="form-control" name="confirm_password" type="password" required minlength="6" autocomplete="new-password">
        </div>
        <button class="btn btn-primary" type="submit">Ubah kata sandi</button>
    </form>
</div>
