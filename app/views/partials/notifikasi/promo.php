<section class="page">
    <div class="bg-light p-3 mb-3"><div class="container-fluid"><h4 class="record-title mb-0">Kirim Notifikasi Promo</h4></div></div>
    <div class="container-fluid"><div class="row"><div class="col-lg-8"><div class="bg-light p-3">
        <?php $this::display_page_errors(); ?>
        <form method="post" action="<?php print_link('notifikasi/promo?csrf_token=' . Csrf::$token); ?>">
            <div class="form-group"><label for="judul">Judul promo</label><input id="judul" name="judul" class="form-control" maxlength="120" required /></div>
            <div class="form-group"><label for="pesan">Pesan</label><textarea id="pesan" name="pesan" class="form-control" maxlength="1000" rows="5" required></textarea></div>
            <p class="text-muted small">Pesan akan dikirim ke semua akun dengan role Pelanggan.</p>
            <button class="btn btn-primary" type="submit">Kirim ke Pelanggan</button>
            <a class="btn btn-light" href="<?php print_link('notifikasi'); ?>">Batal</a>
        </form>
    </div></div></div></div>
</section>
