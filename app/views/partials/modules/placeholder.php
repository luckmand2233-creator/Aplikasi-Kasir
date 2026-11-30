<?php $title = isset($this->view_data->title) ? $this->view_data->title : ''; ?>
<section class="page">
    <div class="bg-light p-3 mb-3">
        <div class="container-fluid">
            <h4 class="record-title mb-0"><?php echo xssafe($title); ?></h4>
        </div>
    </div>
</section>
