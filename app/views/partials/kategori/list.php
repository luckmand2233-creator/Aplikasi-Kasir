<?php
$records = $this->view_data->records;
$can_add = ACL::is_allowed('kategori/add');
$can_edit = ACL::is_allowed('kategori/edit');
$can_delete = ACL::is_allowed('kategori/delete');
?>
<section class="page">
    <div class="bg-light p-3 mb-3"><div class="container-fluid"><div class="row align-items-center">
        <div class="col"><h4 class="record-title mb-0">Kategori</h4></div>
        <?php if ($can_add) { ?><div class="col-auto"><a class="btn btn-primary" href="<?php print_link('kategori/add'); ?>"><i class="fa fa-plus"></i> Tambah Kategori</a></div><?php } ?>
        <div class="col-sm-4"><form action="<?php print_link('kategori'); ?>" method="get"><div class="input-group">
            <input class="form-control" name="search" value="<?php echo xssafe($this->view_data->search); ?>" placeholder="Search kategori" />
            <div class="input-group-append"><button class="btn btn-primary" aria-label="Cari"><i class="fa fa-search"></i></button></div>
        </div></form></div>
    </div></div></div>
    <div class="container-fluid"><div class="table-responsive"><table class="table table-striped table-sm">
        <thead class="bg-light"><tr><th>#</th><th>Id Kategori</th><th>Nama Kategori</th><?php if ($can_edit || $can_delete) { ?><th class="text-right">Aksi</th><?php } ?></tr></thead>
        <tbody>
        <?php foreach ($records as $i => $record) { ?>
            <tr><th><?php echo $i + 1; ?></th><td><?php echo (int) $record['id_kategori']; ?></td><td><?php echo xssafe($record['nama_kategori']); ?></td>
                <?php if ($can_edit || $can_delete) { ?><td class="text-right">
                    <?php if ($can_edit) { ?><a class="btn btn-sm btn-info" href="<?php print_link('kategori/edit/' . (int) $record['id_kategori']); ?>"><i class="fa fa-edit"></i> Edit</a><?php } ?>
                    <?php if ($can_delete) { ?><a class="btn btn-sm btn-danger record-delete-btn" data-prompt-msg="Hapus kategori ini? Produk terkait tidak akan dihapus." href="<?php print_link('kategori/delete/' . (int) $record['id_kategori'] . '?csrf_token=' . Csrf::$token); ?>"><i class="fa fa-times"></i> Hapus</a><?php } ?>
                </td><?php } ?></tr>
        <?php } ?>
        <?php if (empty($records)) { ?><tr><td class="text-center text-muted p-4" colspan="<?php echo ($can_edit || $can_delete) ? 4 : 3; ?>"><?php echo $can_add ? 'Belum ada kategori. Tambahkan kategori pertama.' : 'Belum ada kategori.'; ?></td></tr><?php } ?>
        </tbody></table></div><div class="text-muted small">Kategori: <?php echo count($records); ?></div></div>
</section>
