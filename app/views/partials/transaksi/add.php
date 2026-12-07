<?php
$comp_model = new SharedController();
$page_element_id = 'add-page-' . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
$show_header = $this->show_header;
$view_title = $this->view_title;
$redirect_to = $this->redirect_to;
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="add"  data-display-type="" data-page-url="<?php print_link(
    $current_page
); ?>">
    <?php if ($show_header == true) { ?>
    <div  class="bg-light p-3 mb-3">
        <div class="container">
            <div class="row ">
                <div class="col ">
                    <h4 class="record-title">Transaksi Baru</h4>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
    <div  class="">
        <div class="container">
            <div class="row ">
                <div class="col-md-7 comp-grid">
                    <?php $this::display_page_errors(); ?>
                    <div  class="bg-light p-3 animated fadeIn page-content">
                        <form id="transaksi-add-form" role="form" novalidate enctype="multipart/form-data" class="form page-form form-horizontal needs-validation" action="<?php print_link(
                            "transaksi/add?csrf_token=$csrf_token"
                        ); ?>" method="post">
                            <div>
                                <div class="form-group ">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="id_pelanggan">Pelanggan <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <select required=""  id="ctrl-id_pelanggan" name="id_pelanggan"  placeholder="Select a value ..."    class="custom-select" >
                                                    <option value="">Select a value ...</option>
                                                    <?php
                                                    $id_pelanggan_options = $comp_model->transaksi_id_pelanggan_option_list();
                                                    if (!empty($id_pelanggan_options)) {
                                                        foreach ($id_pelanggan_options as $option) {

                                                            $value = !empty($option['value']) ? $option['value'] : null;
                                                            $label = !empty($option['label'])
                                                                ? $option['label']
                                                                : $value;
                                                            $selected = $this->set_field_selected(
                                                                'id_pelanggan',
                                                                $value,
                                                                ''
                                                            );
                                                            ?>
                                                    <option <?php echo $selected; ?> value="<?php echo $value; ?>">
                                                        <?php echo $label; ?>
                                                    </option>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="tanggal">Tanggal <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="input-group">
                                                <input id="ctrl-tanggal" class="form-control datepicker  datepicker"  required="" value="<?php echo $this->set_field_value(
                                                    'tanggal',
                                                    date_now()
                                                ); ?>" type="datetime" name="tanggal" placeholder="Enter Tanggal" data-enable-time="false" data-min-date="" data-max-date="" data-date-format="Y-m-d" data-alt-format="Y-m-d" data-inline="false" data-no-calendar="false" data-mode="single" />
                                                    <div class="input-group-append">
                                                        <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                                    </div>
                                                </div>
                                            <small class="form-text text-muted">Jam transaksi dicatat otomatis saat transaksi disimpan.</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-light p-2 subform">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                                        <div><h4 class="record-title mb-1">Barang yang dibeli</h4><small class="text-muted">Tambahkan semua barang pelanggan di sini. Cukup simpan satu transaksi.</small></div>
                                    </div>
                                    <hr />
                                    <div>
                                        <table class="table table-striped table-sm" data-maxrow="50" data-minrow="1">
                                            <thead>
                                                <tr>
                                                    <th class="bg-light"><label>Produk</label></th>
                                                    <th class="bg-light"><label for="jumlah">Jumlah</label></th>
                                                    <th class="bg-light">Subtotal</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php for ($row = 1; $row <= 1; $row++) { ?>
                                                <tr class="input-row">
                                                    <td>
                                                        <div id="ctrl-id_barang-row<?php echo $row; ?>-holder" class="">
                                                            <select required=""  id="ctrl-id_barang-row<?php echo $row; ?>" name="transaksi_detail[row<?php echo $row; ?>][id_barang]"  placeholder="Select a value ..."    class="custom-select" >
                                                                <option value="">Select a value ...</option>
                                                                <?php
                                                                $id_barang_options = $comp_model->transaksi_detail_id_barang_option_list();
                                                                if (!empty($id_barang_options)) {
                                                                    foreach ($id_barang_options as $option) {

                                                                        $value = !empty($option['value'])
                                                                            ? $option['value']
                                                                            : null;
                                                                        $label = !empty($option['label'])
                                                                            ? $option['label']
                                                                            : $value;
                                                                        $selected = $this->set_field_selected(
                                                                            'id_barang',
                                                                            $value,
                                                                            ''
                                                                        );
                                                                        ?>
                                                                <option <?php echo $selected; ?> value="<?php echo $value; ?>" data-price="<?php echo xssafe($option['harga'] ?? 0); ?>">
                                                                    <?php echo xssafe($label); ?>
                                                                </option>
                                                                <?php
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div id="ctrl-jumlah-row<?php echo $row; ?>-holder" class="">
                                                            <input id="ctrl-jumlah-row<?php echo $row; ?>"  value="<?php echo $this->set_field_value(
    'jumlah',
    '',
    $row
); ?>" type="number" placeholder="Enter Jumlah" step="1"  required="" name="transaksi_detail[row<?php echo $row; ?>][jumlah]"  class="form-control " />
                                                            </div>
                                                        </td>
                                                    <td class="text-right font-weight-bold transaction-line-total">Rp 0</td>
                                                        <th class="text-center">
                                                            <button type="button" class="close btn-remove-table-row">&times;</button>
                                                        </th>
                                                    </tr>
                                                    <?php } ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="100" class="text-right">
                                                            <?php $template_id = 'table-row-' . random_str(); ?>
                                                            <button type="button" data-template="#<?php echo $template_id; ?>" class="btn btn-sm btn-outline-primary btn-add-table-row"><i class="fa fa-plus"></i> Tambah Barang</button>
                                                        </th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="form-group form-submit-btn-holder text-center mt-3">
                                        <div class="form-ajax-status"></div>
                                        <button class="btn btn-primary" type="submit">
                                            Simpan Transaksi
                                            <i class="fa fa-check"></i>
                                        </button>
                                    </div>
                                    </form><template id="<?php echo $template_id; ?>">
                                    <tr class="input-row">
                                        <?php $row = 1; ?>
                                        <td>
                                            <div id="ctrl-id_barang-row<?php echo $row; ?>-holder" class="">
                                                <select required=""  id="ctrl-id_barang-row<?php echo $row; ?>" name="transaksi_detail[row<?php echo $row; ?>][id_barang]"  placeholder="Select a value ..."    class="custom-select" >
                                                    <option value="">Select a value ...</option>
                                                    <?php
                                                    $id_barang_options = $comp_model->transaksi_detail_id_barang_option_list();
                                                    if (!empty($id_barang_options)) {
                                                        foreach ($id_barang_options as $option) {

                                                            $value = !empty($option['value']) ? $option['value'] : null;
                                                            $label = !empty($option['label'])
                                                                ? $option['label']
                                                                : $value;
                                                            $selected = $this->set_field_selected(
                                                                'id_barang',
                                                                $value,
                                                                ''
                                                            );
                                                            ?>
                                                    <option <?php echo $selected; ?> value="<?php echo $value; ?>" data-price="<?php echo xssafe($option['harga'] ?? 0); ?>">
                                                        <?php echo xssafe($label); ?>
                                                    </option>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </td>
                                        <td>
                                            <div id="ctrl-jumlah-row<?php echo $row; ?>-holder" class="">
                                                <input id="ctrl-jumlah-row<?php echo $row; ?>"  value="<?php echo $this->set_field_value(
    'jumlah',
    '',
    $row
); ?>" type="number" placeholder="Enter Jumlah" step="1"  required="" name="transaksi_detail[row<?php echo $row; ?>][jumlah]"  class="form-control " />
                                                </div>
                                            </td>
                                        <td class="text-right font-weight-bold transaction-line-total">Rp 0</td>
                                            <th class="text-center">
                                                <button type="button" class="close btn-remove-table-row">&times;</button>
                                            </th>
                                        </tr>
                                    </template>
                                    <div class="d-flex justify-content-end align-items-center border-top pt-3 mt-2">
                                        <span class="mr-3 text-muted">Total transaksi</span>
                                        <strong id="transaction-grand-total" class="h5 mb-0">Rp 0</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
<script>
(function () {
    var form = document.getElementById('transaksi-add-form');
    if (!form) return;
    var formatRupiah = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });
    function updateTransactionTotal() {
        var total = 0;
        form.querySelectorAll('tbody tr.input-row').forEach(function (row) {
            var product = row.querySelector('select[name*="[id_barang]"]');
            var quantity = row.querySelector('input[name*="[jumlah]"]');
            var option = product && product.options[product.selectedIndex];
            var price = option ? parseFloat(option.getAttribute('data-price') || '0') : 0;
            var qty = quantity ? parseInt(quantity.value || '0', 10) : 0;
            var subtotal = price * Math.max(0, qty);
            total += subtotal;
            var lineTotal = row.querySelector('.transaction-line-total');
            if (lineTotal) lineTotal.textContent = 'Rp ' + formatRupiah.format(subtotal);
        });
        var totalElement = document.getElementById('transaction-grand-total');
        if (totalElement) totalElement.textContent = 'Rp ' + formatRupiah.format(total);
    }
    form.addEventListener('change', updateTransactionTotal);
    form.addEventListener('input', updateTransactionTotal);
    form.addEventListener('click', function (event) {
        if (event.target.closest('.btn-add-table-row') || event.target.closest('.btn-remove-table-row')) {
            window.setTimeout(updateTransactionTotal, 0);
        }
    });
    updateTransactionTotal();
})();
</script>
