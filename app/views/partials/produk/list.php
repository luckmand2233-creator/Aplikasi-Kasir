<?php
$data = $this->view_data;
$records = $data->records;
$can_add_product = ACL::is_allowed('produk/add');
$can_edit_product = ACL::is_allowed('produk/edit');
$can_delete_product = ACL::is_allowed('produk/delete');
$can_manage_product = $can_edit_product || $can_delete_product;
?>
<section class="page">
    <div class="bg-light p-3 mb-3"><div class="container-fluid"><div class="row align-items-center">
        <div class="col"><h4 class="record-title mb-0">Produk</h4></div>
        <?php if ($can_add_product) { ?><div class="col-auto"><a class="btn btn-primary" href="<?php print_link('produk/add'); ?>"><i class="fa fa-plus"></i> Tambah Produk</a></div><?php } ?>
        <div class="col-sm-4"><form action="<?php print_link('produk'); ?>" method="get"><div class="input-group">
            <input class="form-control" name="search" value="<?php echo xssafe($data->search); ?>" placeholder="Cari produk atau kategori" />
            <div class="input-group-append"><button class="btn btn-primary" aria-label="Cari"><i class="fa fa-search"></i></button></div>
        </div></form></div>
    </div></div></div>
    <div class="container-fluid"><div class="table-responsive"><table class="table table-striped table-sm">
        <thead class="bg-light"><tr><th>#</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><?php if ($can_manage_product) { ?><th class="text-right">Aksi</th><?php } ?></tr></thead>
        <tbody>
        <?php foreach ($records as $index => $record) { ?>
            <tr><th><?php echo $index + 1; ?></th><td><?php echo xssafe($record['nama_barang']); ?></td>
                <td><?php echo xssafe($record['nama_kategori'] ?: 'Tanpa kategori'); ?></td>
                <td>Rp <?php echo number_format((float) $record['harga_barang'], 0, ',', '.'); ?></td>
                <td><?php echo (int) $record['stok']; ?></td>
                <?php if ($can_manage_product) { ?><td class="text-right">
                    <?php if ($can_edit_product) { ?><a class="btn btn-sm btn-info" href="<?php print_link('produk/edit/' . (int) $record['id_barang']); ?>"><i class="fa fa-edit"></i> Edit</a><?php } ?>
                    <?php if ($can_delete_product) { ?><a class="btn btn-sm btn-danger record-delete-btn" data-prompt-msg="Hapus produk ini? Produk yang sudah dipakai transaksi atau memiliki log stok tidak bisa dihapus." href="<?php print_link('produk/delete/' . (int) $record['id_barang'] . '?csrf_token=' . Csrf::$token); ?>"><i class="fa fa-times"></i> Hapus</a><?php } ?>
                </td><?php } ?></tr>
        <?php } ?>
        <?php if (empty($records)) { ?><tr><td colspan="<?php echo $can_manage_product ? 6 : 5; ?>" class="text-center text-muted p-4">Belum ada produk.</td></tr><?php } ?>
        </tbody></table></div><div class="d-flex justify-content-between align-items-center">
            <div class="text-muted small">Produk: <?php echo (int) $data->total_records; ?></div>
            <?php if ($data->total_pages > 1) { ?><nav aria-label="Navigasi produk"><ul class="pagination pagination-sm mb-0">
                <?php if ($data->page_number > 1) { ?><li class="page-item"><a class="page-link" href="<?php print_link('produk?limit_start=' . ($data->page_number - 1) . '&limit_count=' . $data->page_size . '&search=' . urlencode($data->search)); ?>">Sebelumnya</a></li><?php } ?>
                <li class="page-item disabled"><span class="page-link">Halaman <?php echo (int) $data->page_number; ?> / <?php echo (int) $data->total_pages; ?></span></li>
                <?php if ($data->page_number < $data->total_pages) { ?><li class="page-item"><a class="page-link" href="<?php print_link('produk?limit_start=' . ($data->page_number + 1) . '&limit_count=' . $data->page_size . '&search=' . urlencode($data->search)); ?>">Berikutnya</a></li><?php } ?>
            </ul></nav><?php } ?>
        </div></div>
</section>
