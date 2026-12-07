<?php
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed('transaksi_detail/add');
$can_edit = ACL::is_allowed('transaksi_detail/edit');
$can_view = ACL::is_allowed('transaksi_detail/view');
$can_delete = ACL::is_allowed('transaksi_detail/delete');
?>
<?php
$comp_model = new SharedController();
$page_element_id = 'list-page-' . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token; //Page Data From Controller
$view_data = $this->view_data;
$records = $view_data->records;
$record_count = $view_data->record_count;
$total_records = $view_data->total_records;
$field_name = $this->route->field_name;
$field_value = $this->route->field_value;
$view_title = $this->view_title;
$show_header = $this->show_header;
$show_footer = $this->show_footer;
$show_pagination = $this->show_pagination;
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="list"  data-display-type="table" data-page-url="<?php print_link(
    $current_page
); ?>">
    <?php if ($show_header == true) { ?>
    <div  class="bg-light p-3 mb-3">
        <div class="container-fluid">
            <div class="row ">
                <div class="col ">
                    <h4 class="record-title">Transaksi Detail</h4>
                </div>
                <div class="col-sm-3">
                    <form action="<?php print_link(''); ?>" method="get" class="my-1">
                        <input type="hidden" name="request_uri" value="transaksi_detail" />
                        <label class="sr-only" for="transaksi-detail-periode">Periode transaksi</label>
                        <select id="transaksi-detail-periode" name="periode" class="form-control" onchange="this.form.submit()">
                            <option value="hari_ini" <?php echo $view_data->periode === 'hari_ini' ? 'selected' : ''; ?>>Hari ini saja</option>
                            <option value="tanggal" <?php echo $view_data->periode === 'tanggal' ? 'selected' : ''; ?>>Pilih tanggal</option>
                            <option value="semua" <?php echo $view_data->periode === 'semua' ? 'selected' : ''; ?>>Semua waktu</option>
                        </select>
                        <?php if ($view_data->periode !== 'tanggal') { ?><input type="hidden" name="tanggal" value="<?php echo xssafe($view_data->tanggal_filter); ?>" /><?php } ?>
                        <?php if ($view_data->periode === 'tanggal') { ?>
                        <div class="input-group mt-1">
                            <label class="sr-only" for="transaksi-detail-tanggal">Tanggal transaksi</label>
                            <input id="transaksi-detail-tanggal" type="date" name="tanggal" class="form-control" value="<?php echo xssafe($view_data->tanggal_filter); ?>" />
                            <div class="input-group-append"><button class="btn btn-secondary" type="submit">Tampilkan</button></div>
                        </div>
                        <?php } ?>
                        <noscript><button class="btn btn-secondary btn-sm mt-1" type="submit">Terapkan</button></noscript>
                    </form>
                </div>
                <div class="col-sm-4 ">
                    <form  class="search" action="<?php print_link(''); ?>" method="get">
                        <input type="hidden" name="request_uri" value="transaksi_detail" />
                        <input type="hidden" name="periode" value="<?php echo xssafe($view_data->periode); ?>" />
                        <?php if ($view_data->periode === 'tanggal') { ?><input type="hidden" name="tanggal" value="<?php echo xssafe($view_data->tanggal_filter); ?>" /><?php } ?>
                        <div class="input-group">
                            <input value="<?php echo get_value(
                                'search'
                            ); ?>" class="form-control" type="text" name="search"  placeholder="Search" />
                                <div class="input-group-append">
                                    <button class="btn btn-primary"><i class="fa fa-search"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-12 comp-grid">
                        <div class="">
                            <!-- Page bread crumbs components-->
                            <?php if (!empty($field_name) || !empty($_GET['search'])) { ?>
                            <hr class="sm d-block d-sm-none" />
                            <nav class="page-header-breadcrumbs mt-2" aria-label="breadcrumb">
                                <ul class="breadcrumb m-0 p-1">
                                    <?php if (!empty($field_name)) { ?>
                                    <li class="breadcrumb-item">
                                        <a class="text-decoration-none" href="<?php print_link('transaksi_detail'); ?>">
                                            <i class="fa fa-angle-left"></i>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <?php echo get_value('tag') ? get_value('tag') : make_readable($field_name); ?>
                                    </li>
                                    <li  class="breadcrumb-item active text-capitalize font-weight-bold">
                                        <?php echo get_value('label')
                                            ? get_value('label')
                                            : make_readable(urldecode($field_value)); ?>
                                    </li>
                                    <?php } ?>
                                    <?php if (get_value('search')) { ?>
                                    <li class="breadcrumb-item">
                                        <a class="text-decoration-none" href="<?php print_link('transaksi_detail'); ?>">
                                            <i class="fa fa-angle-left"></i>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item text-capitalize">
                                        Search
                                    </li>
                                    <li  class="breadcrumb-item active text-capitalize font-weight-bold"><?php echo get_value(
                                        'search'
                                    ); ?></li>
                                    <?php } ?>
                                </ul>
                            </nav>
                            <!--End of Page bread crumbs components-->
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
        <div  class="">
            <div class="container-fluid">
                <div class="row ">
                    <div class="col-md-12 comp-grid">
                        <?php $this::display_page_errors(); ?>
                        <div  class=" animated fadeIn page-content">
                            <div id="transaksi_detail-list-records">
                                <div id="page-report-body" class="table-responsive">
                                    <table class="table  table-striped table-sm text-left">
                                        <thead class="table-header bg-light">
                                            <tr>
                                                <?php if ($can_delete) { ?>
                                                <th class="td-checkbox">
                                                    <label class="custom-control custom-checkbox custom-control-inline">
                                                        <input class="toggle-check-all custom-control-input" type="checkbox" />
                                                        <span class="custom-control-label"></span>
                                                    </label>
                                                </th>
                                                <?php } ?>
                                                <th class="td-sno">#</th>
                                                <th>ID Transaksi</th>
                                                <th>Tanggal</th>
                                                <th>Jam</th>
                                                <th  class="td-id_barang">  Nama Barang</th>
                                                <th  class="td-jumlah"> Jumlah</th>
                                                <th  class="td-barang_harga_barang"> Barang Harga Barang</th>
                                                <th  class="td-Total"> Total</th>
                                                <th class="td-btn"></th>
                                            </tr>
                                        </thead>
                                        <?php if (!empty($records)) { ?>
                                        <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                            <!--record-->
                                            <?php
                                            $counter = 0;
                                            foreach ($records as $data) {

                                                $rec_id = !empty($data['id_detail'])
                                                    ? urlencode($data['id_detail'])
                                                    : null;
                                                $counter++;
                                                ?>
                                            <tr>
                                                <?php if ($can_delete) { ?>
                                                <th class=" td-checkbox">
                                                    <label class="custom-control custom-checkbox custom-control-inline">
                                                        <input class="optioncheck custom-control-input" name="optioncheck[]" value="<?php echo xssafe(
                                                            $data['id_detail']
                                                        ); ?>" type="checkbox" />
                                                            <span class="custom-control-label"></span>
                                                        </label>
                                                    </th>
                                                    <?php } ?>
                                                    <th class="td-sno"><?php echo $counter; ?></th>
                                                    <td>
                                                        <?php if (!empty($data['transaksi_id_transaksi'])) { ?>
                                                        <a href="<?php print_link('transaksi/view/' . urlencode($data['transaksi_id_transaksi'])); ?>"><?php echo xssafe($data['transaksi_id_transaksi']); ?></a>
                                                        <?php } else { ?>-<?php } ?>
                                                    </td>
                                                    <td><?php echo xssafe($data['transaksi_tanggal'] ?? '-'); ?></td>
                                                    <td><?php echo !empty($data['transaksi_waktu']) ? xssafe(substr((string) $data['transaksi_waktu'], 0, 5)) : '-'; ?></td>
                                                    <td class="td-id_barang">
                                                        <a size="sm" class="btn btn-sm btn-primary page-modal" href="<?php print_link(
                                                            'barang/view/' . urlencode($data['id_barang'])
                                                        ); ?>">
                                                            <i class="fa fa-eye"></i> <?php echo xssafe(
                                                                $data['barang_nama_barang']
                                                            ); ?>
                                                        </a>
                                                    </td>
                                                    <td class="td-jumlah">
                                                        <span <?php if ($can_edit) { ?> data-value="<?php echo xssafe(
     $data['jumlah']
 ); ?>"
                                                            data-pk="<?php echo xssafe($data['id_detail']); ?>"
                                                            data-url="<?php print_link(
                                                                'transaksi_detail/editfield/' .
                                                                    urlencode($data['id_detail'])
                                                            ); ?>" 
                                                            data-name="jumlah" 
                                                            data-title="Enter Jumlah" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="number" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo xssafe($data['jumlah']); ?>
                                                        </span>
                                                    </td>
                                                    <td class="td-barang_harga_barang"><?php echo xssafe(
                                                        $data['barang_harga_barang']
                                                    ); ?></td>
                                                    <td class="td-Total"> <?php echo xssafe($data['Total']); ?></td>
                                                    <th class="td-btn">
                                                        <?php if ($can_view) { ?>
                                                        <a class="btn btn-sm btn-success has-tooltip" title="View Record" href="<?php print_link("transaksi_detail/view/$rec_id"); ?>">
                                                            <i class="fa fa-eye"></i> View
                                                        </a>
                                                        <?php } ?>
                                                        <?php if ($can_edit) { ?>
                                                        <a class="btn btn-sm btn-info has-tooltip" title="Edit This Record" href="<?php print_link("transaksi_detail/edit/$rec_id"); ?>">
                                                            <i class="fa fa-edit"></i> Edit
                                                        </a>
                                                        <?php } ?>
                                                        <?php if ($can_delete) { ?>
                                                        <a class="btn btn-sm btn-danger has-tooltip record-delete-btn" title="Delete this record" href="<?php print_link("transaksi_detail/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">
                                                            <i class="fa fa-times"></i>
                                                            Delete
                                                        </a>
                                                        <?php } ?>
                                                    </th>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                                <!--endrecord-->
                                            </tbody>
                                            <tbody class="search-data" id="search-data-<?php echo $page_element_id; ?>"></tbody>
                                            <?php } ?>
                                        </table>
                                        <?php if (empty($records)) { ?>
                                        <h4 class="bg-light text-center border-top text-muted animated bounce  p-3">
                                            <i class="fa fa-ban"></i>
                                            <?php
                                            if ($view_data->periode === 'hari_ini') {
                                                echo 'Belum ada rincian transaksi hari ini.';
                                            } elseif ($view_data->periode === 'tanggal') {
                                                echo 'Belum ada rincian transaksi pada tanggal ' . xssafe($view_data->tanggal_filter) . '.';
                                            } elseif (get_value('search')) {
                                                echo 'Tidak ada rincian transaksi yang cocok dengan pencarian.';
                                            } else {
                                                echo 'Belum ada rincian transaksi.';
                                            }
                                            ?>
                                        </h4>
                                        <?php } ?>
                                    </div>
                                    <?php if ($show_footer && !empty($records)) { ?>
                                    <div class=" border-top mt-2">
                                        <div class="row justify-content-center">    
                                            <div class="col-md-auto justify-content-center">    
                                                <div class="p-3 d-flex justify-content-between">    
                                                    <?php if ($can_delete) { ?>
                                                    <button data-prompt-msg="Are you sure you want to delete these records?" data-display-style="modal" data-url="<?php print_link("transaksi_detail/delete/{sel_ids}/?csrf_token=$csrf_token&redirect=$current_page"); ?>" class="btn btn-sm btn-danger btn-delete-selected d-none">
                                                        <i class="fa fa-times"></i> Delete Selected
                                                    </button>
                                                    <?php } ?>
                                                    <div class="dropup export-btn-holder mx-1">
                                                        <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-save"></i> Export
                                                        </button>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <?php $export_print_link = $this->set_current_page_link([
                                                                'format' => 'print'
                                                            ]); ?>
                                                            <a class="dropdown-item export-link-btn" data-format="print" href="<?php print_link(
                                                                $export_print_link
                                                            ); ?>" target="_blank">
                                                                <img src="<?php print_link(
                                                                    'assets/images/print.png'
                                                                ); ?>" class="mr-2" /> PRINT
                                                                </a>
                                                                <?php $export_pdf_link = $this->set_current_page_link([
                                                                    'format' => 'pdf'
                                                                ]); ?>
                                                                <a class="dropdown-item export-link-btn" data-format="pdf" href="<?php print_link(
                                                                    $export_pdf_link
                                                                ); ?>" target="_blank">
                                                                    <img src="<?php print_link(
                                                                        'assets/images/pdf.png'
                                                                    ); ?>" class="mr-2" /> PDF
                                                                    </a>
                                                                    <?php $export_word_link = $this->set_current_page_link(
                                                                        ['format' => 'word']
                                                                    ); ?>
                                                                    <a class="dropdown-item export-link-btn" data-format="word" href="<?php print_link(
                                                                        $export_word_link
                                                                    ); ?>" target="_blank">
                                                                        <img src="<?php print_link(
                                                                            'assets/images/doc.png'
                                                                        ); ?>" class="mr-2" /> WORD
                                                                        </a>
                                                                        <?php $export_csv_link = $this->set_current_page_link(
                                                                            ['format' => 'csv']
                                                                        ); ?>
                                                                        <a class="dropdown-item export-link-btn" data-format="csv" href="<?php print_link(
                                                                            $export_csv_link
                                                                        ); ?>" target="_blank">
                                                                            <img src="<?php print_link(
                                                                                'assets/images/csv.png'
                                                                            ); ?>" class="mr-2" /> CSV
                                                                            </a>
                                                                            <?php $export_excel_link = $this->set_current_page_link(
                                                                                [
                                                                                    'format' => 'excel'
                                                                                ]
                                                                            ); ?>
                                                                            <a class="dropdown-item export-link-btn" data-format="excel" href="<?php print_link(
                                                                                $export_excel_link
                                                                            ); ?>" target="_blank">
                                                                                <img src="<?php print_link(
                                                                                    'assets/images/xsl.png'
                                                                                ); ?>" class="mr-2" /> EXCEL
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col">   
                                                                    <?php if ($show_pagination == true) {
                                                                        $pager = new Pagination(
                                                                            $total_records,
                                                                            $record_count
                                                                        );
                                                                        $pager->route = $this->route;
                                                                        $pager->show_page_count = true;
                                                                        $pager->show_record_count = true;
                                                                        $pager->show_page_limit = true;
                                                                        $pager->limit_count = $this->limit_count;
                                                                        $pager->show_page_number_list = true;
                                                                        $pager->pager_link_range = 5;
                                                                        $pager->render();
                                                                    } ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
