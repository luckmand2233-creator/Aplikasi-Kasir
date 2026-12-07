<?php
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed('transaksi/add');
$can_edit = ACL::is_allowed('transaksi/edit');
$can_view = ACL::is_allowed('transaksi/view');
$can_delete = ACL::is_allowed('transaksi/delete');
$can_update_status = ACL::is_allowed('transaksi/update_status');
$status_labels = ['diproses' => 'Diproses', 'siap_diambil' => 'Siap diambil', 'selesai' => 'Selesai'];
?>
<?php
$comp_model = new SharedController();
$page_element_id = 'view-page-' . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token; //Page Data Information from Controller
$data = $this->view_data; //$rec_id = $data['__tableprimarykey'];
$page_id = $this->route->page_id; //Page id from url
$view_title = $this->view_title;
$show_header = $this->show_header;
$show_edit_btn = $this->show_edit_btn;
$show_delete_btn = $this->show_delete_btn;
$show_export_btn = $this->show_export_btn;
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="view"  data-display-type="table" data-page-url="<?php print_link(
    $current_page
); ?>">
    <?php if ($show_header == true) { ?>
    <div  class="bg-light p-3 mb-3">
        <div class="container">
            <div class="row ">
                <div class="col ">
                    <h4 class="record-title">View  Transaksi</h4>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
    <div  class="">
        <div class="container">
            <div class="row ">
                <div class="col-md-12 comp-grid">
                    <?php $this::display_page_errors(); ?>
                    <div  class="card animated fadeIn page-content">
                        <?php
                        $counter = 0;
                        if (!empty($data)) {

                            $rec_id = !empty($data['id_transaksi']) ? urlencode($data['id_transaksi']) : null;
                            $counter++;
                            ?>
                        <div id="page-report-body" class="">
                            <table class="table table-hover table-borderless table-striped">
                                <!-- Table Body Start -->
                                <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                    <tr  class="td-id_transaksi">
                                        <th class="title"> Id Transaksi: </th>
                                        <td class="value"> <?php echo xssafe($data['id_transaksi']); ?></td>
                                    </tr>
                                    <tr  class="td-id_pelanggan">
                                        <th class="title"> Nama Pelanggan: </th>
                                        <td class="value">
                                            <a size="sm" class="btn btn-sm btn-primary page-modal" href="<?php print_link(
                                                'pelanggan/view/' . urlencode($data['id_pelanggan'])
                                            ); ?>">
                                                <i class="fa fa-eye"></i> <?php echo xssafe(
                                                    $data['pelanggan_nama_pelanggan']
                                                ); ?>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr  class="td-tanggal">
                                        <th class="title"> Tanggal: </th>
                                        <td class="value">
                                            <span <?php if (
                                                $can_edit
                                            ) { ?> data-flatpickr="{altFormat: 'Y-m-d', enableTime: false, minDate: '', maxDate: ''}" 
                                                data-value="<?php echo xssafe($data['tanggal']); ?>"
                                                data-pk="<?php echo xssafe($data['id_transaksi']); ?>"
                                                data-url="<?php print_link(
                                                    'transaksi/editfield/' . urlencode($data['id_transaksi'])
                                                ); ?>" 
                                                data-name="tanggal" 
                                                data-title="Enter Tanggal" 
                                                data-placement="left" 
                                                data-toggle="click" 
                                                data-type="flatdatetimepicker" 
                                                data-mode="popover" 
                                                data-showbuttons="left" 
                                                class="is-editable" <?php } ?>>
                                                <?php echo xssafe($data['tanggal']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="title">Jam transaksi:</th>
                                        <td class="value"><?php echo !empty($data['waktu']) ? xssafe(substr((string) $data['waktu'], 0, 5)) : 'Belum tercatat'; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="title">Sumber:</th>
                                        <td class="value"><?php echo ($data['sumber'] ?? 'kasir') === 'pelanggan' ? 'Pesanan pelanggan' : 'Kasir'; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="title">Status pesanan:</th>
                                        <td class="value">
                                            <span class="badge badge-info"><?php echo xssafe($status_labels[$data['status']] ?? 'Diproses'); ?></span>
                                            <?php if ($can_update_status && $data['status'] !== 'selesai') { ?>
                                                <?php $next_status = $data['status'] === 'diproses' ? 'siap_diambil' : 'selesai'; ?>
                                                <form class="d-inline-block ml-2" method="post" action="<?php print_link('transaksi/update_status/' . (int) $data['id_transaksi'] . '?csrf_token=' . Csrf::$token); ?>">
                                                    <input type="hidden" name="status" value="<?php echo xssafe($next_status); ?>" />
                                                    <button class="btn btn-sm btn-primary" type="submit">Tandai <?php echo xssafe($status_labels[$next_status]); ?></button>
                                                </form>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                </tbody>
                                <!-- Table Body End -->
                            </table>
                        </div>
                        <div class="p-3 d-flex">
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
                                        <img src="<?php print_link('assets/images/print.png'); ?>" class="mr-2" /> PRINT
                                        </a>
                                        <?php $export_pdf_link = $this->set_current_page_link(['format' => 'pdf']); ?>
                                        <a class="dropdown-item export-link-btn" data-format="pdf" href="<?php print_link(
                                            $export_pdf_link
                                        ); ?>" target="_blank">
                                            <img src="<?php print_link('assets/images/pdf.png'); ?>" class="mr-2" /> PDF
                                            </a>
                                            <?php $export_word_link = $this->set_current_page_link([
                                                'format' => 'word'
                                            ]); ?>
                                            <a class="dropdown-item export-link-btn" data-format="word" href="<?php print_link(
                                                $export_word_link
                                            ); ?>" target="_blank">
                                                <img src="<?php print_link(
                                                    'assets/images/doc.png'
                                                ); ?>" class="mr-2" /> WORD
                                                </a>
                                                <?php $export_csv_link = $this->set_current_page_link([
                                                    'format' => 'csv'
                                                ]); ?>
                                                <a class="dropdown-item export-link-btn" data-format="csv" href="<?php print_link(
                                                    $export_csv_link
                                                ); ?>" target="_blank">
                                                    <img src="<?php print_link(
                                                        'assets/images/csv.png'
                                                    ); ?>" class="mr-2" /> CSV
                                                    </a>
                                                    <?php $export_excel_link = $this->set_current_page_link([
                                                        'format' => 'excel'
                                                    ]); ?>
                                                    <a class="dropdown-item export-link-btn" data-format="excel" href="<?php print_link(
                                                        $export_excel_link
                                                    ); ?>" target="_blank">
                                                        <img src="<?php print_link(
                                                            'assets/images/xsl.png'
                                                        ); ?>" class="mr-2" /> EXCEL
                                                        </a>
                                                    </div>
                                                </div>
                                                <?php if ($can_edit) { ?>
                                                <a class="btn btn-sm btn-info"  href="<?php print_link(
                                                    "transaksi/edit/$rec_id"
                                                ); ?>">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                <?php } ?>
                                                <?php if ($can_delete) { ?>
                                                <a class="btn btn-sm btn-danger record-delete-btn mx-1"  href="<?php print_link("transaksi/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">
                                                    <i class="fa fa-times"></i> Delete
                                                </a>
                                                <?php } ?>
                                            </div>
                                            <?php
                        } else {
                             ?>
                                            <!-- Empty Record Message -->
                                            <div class="text-muted p-3">
                                                <i class="fa fa-ban"></i> No Record Found
                                            </div>
                                            <?php
                        }
                        ?>
                                        </div>
                                    </div>
                                    <div class="col-md-12 comp-grid">
                                        <div class=" ">
                                            <?php $this->render_page(
                                                "transaksi_detail/list/transaksi_detail.id_transaksi/$data[id_transaksi]?limit_count=20",
                                                ['show_header' => false, 'show_footer' => false]
                                            ); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
