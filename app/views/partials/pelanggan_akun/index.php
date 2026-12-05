<?php $data = $this->view_data; ?>
<section class="page">
    <div class="bg-light p-3 mb-3"><div class="container-fluid"><h4 class="record-title mb-0">Hubungkan Akun Pelanggan</h4></div></div>
    <div class="container-fluid">
        <div class="alert alert-info">Gunakan fitur ini untuk memasangkan akun pelanggan lama dengan data pelanggan dan transaksi yang benar. Pastikan identitasnya sudah diverifikasi.</div>
        <?php if (!empty($data->users) && !empty($data->customers)) { ?>
            <div class="row mb-4"><div class="col-lg-8"><div class="bg-light p-3">
                <form method="post" action="<?php print_link('pelanggan_akun/add?csrf_token=' . Csrf::$token); ?>">
                    <div class="form-group"><label for="id_user">Akun login pelanggan</label><select id="id_user" name="id_user" class="form-control" required><option value="">Pilih akun</option><?php foreach ($data->users as $user) { ?><option value="<?php echo (int) $user['id_user']; ?>"><?php echo xssafe($user['nama']); ?> · <?php echo xssafe($user['email']); ?></option><?php } ?></select></div>
                    <div class="form-group"><label for="id_pelanggan">Data pelanggan/transaksi</label><select id="id_pelanggan" name="id_pelanggan" class="form-control" required><option value="">Pilih data pelanggan</option><?php foreach ($data->customers as $customer) { ?><option value="<?php echo (int) $customer['id_pelanggan']; ?>"><?php echo xssafe($customer['nama_pelanggan']); ?> · #<?php echo (int) $customer['id_pelanggan']; ?></option><?php } ?></select></div>
                    <button class="btn btn-primary" type="submit">Hubungkan Akun</button>
                </form>
            </div></div></div>
        <?php } elseif (empty($data->users)) { ?>
            <div class="alert alert-secondary">Tidak ada akun pelanggan yang belum terhubung.</div>
        <?php } else { ?>
            <div class="alert alert-secondary">Tidak ada data pelanggan yang belum terhubung.</div>
        <?php } ?>
        <h5>Akun yang sudah terhubung</h5>
        <div class="table-responsive"><table class="table table-striped">
            <thead><tr><th>Akun</th><th>Email</th><th>Data pelanggan</th><th>ID pelanggan</th></tr></thead>
            <tbody><?php foreach ($data->linked as $link) { ?><tr><td><?php echo xssafe($link['nama_user']); ?></td><td><?php echo xssafe($link['email']); ?></td><td><?php echo xssafe($link['nama_pelanggan']); ?></td><td><?php echo (int) $link['id_pelanggan']; ?></td></tr><?php } ?>
                <?php if (empty($data->linked)) { ?><tr><td colspan="4" class="text-center text-muted">Belum ada akun yang terhubung.</td></tr><?php } ?>
            </tbody>
        </table></div>
    </div>
</section>
