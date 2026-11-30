<?php $role = $this->view_data; ?>
<section class="page roles-page">
    <div class="bg-light p-3 mb-3">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <h4 class="record-title mb-0">Role Details</h4>
            <a class="btn btn-outline-primary" href="<?php print_link('roles'); ?>"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back to Roles</a>
        </div>
    </div>
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Role Id</dt>
                    <dd class="col-sm-9"><?php echo (int) $role->id; ?></dd>
                    <dt class="col-sm-3">Role Name</dt>
                    <dd class="col-sm-9"><?php echo xssafe($role->name); ?></dd>
                </dl>
            </div>
        </div>
    </div>
</section>
