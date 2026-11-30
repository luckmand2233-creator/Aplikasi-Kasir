<?php
$records = isset($this->view_data->records) ? $this->view_data->records : [];
$search = isset($this->view_data->search) ? $this->view_data->search : '';
?>
<section class="page roles-page">
    <div class="bg-light p-3 mb-3">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-4">
                    <h4 class="record-title mb-0">Roles</h4>
                </div>
                <div class="col-sm-4 text-sm-center my-2 my-sm-0">
                    <span class="text-muted">Peran dan akses yang dikonfigurasi</span>
                </div>
                <div class="col-sm-4">
                    <form class="search" action="<?php print_link('roles'); ?>" method="get">
                        <div class="input-group">
                            <input class="form-control" type="search" name="search" value="<?php echo xssafe($search); ?>" placeholder="Search" aria-label="Search roles" />
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit" aria-label="Search"><i class="fa fa-search" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <?php $this::display_page_errors(); ?>
        <div class="table-responsive">
            <table class="table table-striped table-sm text-left">
                <thead class="table-header bg-light">
                    <tr>
                        <th scope="col" class="text-center">#</th>
                        <th scope="col">Role Id</th>
                        <th scope="col">Role Name</th>
                        <th scope="col" class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $index => $role) { ?>
                        <tr>
                            <th scope="row" class="text-center"><?php echo $index + 1; ?></th>
                            <td><?php echo (int) $role['id']; ?></td>
                            <td><?php echo xssafe($role['name']); ?></td>
                            <td class="text-right">
                                <a class="btn btn-sm btn-success" href="<?php print_link('roles/view/' . (int) $role['id']); ?>">
                                    <i class="fa fa-eye" aria-hidden="true"></i> View
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if (empty($records)) { ?>
                        <tr><td colspan="4" class="text-center text-muted p-4">Tidak ada role yang cocok.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="text-muted small mt-3">Records: <?php echo count($records); ?> of <?php echo (int) $this->view_data->total_records; ?></div>
    </div>
</section>
