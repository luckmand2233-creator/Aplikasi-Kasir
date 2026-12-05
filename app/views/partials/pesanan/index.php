<?php $data = $this->view_data; $items = $data->items ?? []; ?>
<section class="page">
    <div class="bg-light p-3 mb-3"><div class="container-fluid d-flex justify-content-between align-items-center flex-wrap">
        <h4 class="record-title mb-0">Keranjang Pesanan</h4>
        <a class="btn btn-outline-primary" href="<?php print_link('produk'); ?>">Lanjut pilih produk</a>
    </div></div>
    <div class="container-fluid">
        <?php if (empty($items)) { ?>
            <div class="alert alert-info">Keranjang masih kosong. Pilih barang dari katalog untuk membuat pesanan.</div>
        <?php } else { ?>
            <form method="post" action="<?php print_link('pesanan/update?csrf_token=' . Csrf::$token); ?>">
                <div class="table-responsive"><table class="table table-striped">
                    <thead><tr><th>Produk</th><th>Harga</th><th style="width: 150px">Jumlah</th><th>Stok tersedia</th><th>Subtotal</th><th></th></tr></thead>
                    <tbody><?php foreach ($items as $item) { ?>
                        <tr>
                            <td><?php echo xssafe($item['nama_barang']); ?></td>
                            <td>Rp <?php echo number_format((float) $item['harga_barang'], 0, ',', '.'); ?></td>
                            <td><input class="form-control" type="number" min="0" max="1000" name="jumlah[<?php echo (int) $item['id_barang']; ?>]" value="<?php echo (int) $item['jumlah']; ?>" aria-label="Jumlah <?php echo xssafe($item['nama_barang']); ?>" /></td>
                            <td><?php echo (int) $item['stok']; ?></td>
                            <td>Rp <?php echo number_format((float) $item['subtotal'], 0, ',', '.'); ?></td>
                            <td><button class="btn btn-sm btn-outline-danger" type="submit" form="remove-<?php echo (int) $item['id_barang']; ?>">Hapus</button></td>
                        </tr>
                    <?php } ?></tbody>
                    <tfoot><tr><th colspan="4" class="text-right">Perkiraan total</th><th colspan="2">Rp <?php echo number_format((float) $data->total, 0, ',', '.'); ?></th></tr></tfoot>
                </table></div>
                <button class="btn btn-outline-secondary" type="submit">Perbarui Keranjang</button>
            </form>
            <?php foreach ($items as $item) { ?>
                <form id="remove-<?php echo (int) $item['id_barang']; ?>" method="post" action="<?php print_link('pesanan/remove/' . (int) $item['id_barang'] . '?csrf_token=' . Csrf::$token); ?>"></form>
            <?php } ?>
            <form class="mt-3" method="post" action="<?php print_link('pesanan/checkout?csrf_token=' . Csrf::$token); ?>">
                <p class="text-muted">Stok dikonfirmasi kembali saat checkout. Pesanan akan masuk ke toko dengan status Diproses.</p>
                <button class="btn btn-primary" type="submit">Kirim Pesanan</button>
            </form>
        <?php } ?>
    </div>
</section>
