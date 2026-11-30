<?php $records = isset($this->view_data->records) ? $this->view_data->records : []; ?>
<section class="page">
    <div class="container-fluid">
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead class="bg-light"><tr><th>#</th><th>Role</th><th>Module</th><th>Permissions</th></tr></thead>
                <tbody>
                    <?php foreach ($records as $index => $record) { ?>
                        <tr>
                            <th scope="row"><?php echo $index + 1; ?></th>
                            <td><?php echo xssafe($record['role']); ?></td>
                            <td><?php echo xssafe($record['page']); ?></td>
                            <td><?php echo xssafe($record['actions']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
