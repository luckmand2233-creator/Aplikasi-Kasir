<?php $transactions = $this->view_data->transactions ?? []; ?>
<section class="page">
    <div class="bg-light p-3 mb-3">
        <div class="container-fluid"><h4 class="record-title mb-0">Riwayat Transaksi Saya</h4></div>
    </div>
    <div class="container-fluid customer-transactions">
        <?php if (empty($transactions)) { ?>
            <div class="alert alert-info">Belum ada transaksi yang terhubung dengan akunmu.</div>
        <?php } else { ?>
            <?php foreach ($transactions as $transaction) { ?>
                <article class="card mb-3 receipt-card" id="receipt-<?php echo (int) $transaction['id_transaksi']; ?>">
                    <div class="card-header d-flex justify-content-between flex-wrap">
                        <strong>Transaksi #<?php echo (int) $transaction['id_transaksi']; ?></strong>
                        <span><?php echo xssafe($transaction['tanggal']); ?> ·
                            <?php $order_status = ['diproses' => 'Diproses', 'siap_diambil' => 'Siap diambil', 'selesai' => 'Selesai']; ?>
                            <span class="badge badge-info"><?php echo xssafe($order_status[$transaction['status']] ?? 'Diproses'); ?></span>
                        </span>
                    </div>
                    <div class="receipt-print-header d-none">
                        <h2><?php echo xssafe(SITE_NAME); ?></h2>
                        <p>Struk transaksi pelanggan</p>
                        <p>Pelanggan: <?php echo xssafe(get_active_user('nama', '')); ?></p>
                        <p>Transaksi #<?php echo (int) $transaction['id_transaksi']; ?> · <?php echo xssafe($transaction['tanggal']); ?></p>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive"><table class="table table-sm mb-0">
                            <thead><tr><th>Barang</th><th>Jumlah</th><th class="text-right">Harga</th><th class="text-right">Subtotal</th></tr></thead>
                            <tbody>
                            <?php foreach ($transaction['items'] as $item) { ?>
                                <tr>
                                    <td><?php echo xssafe($item['nama_barang']); ?></td>
                                    <td><?php echo (int) $item['jumlah']; ?></td>
                                    <td class="text-right">Rp <?php echo number_format((float) $item['harga_satuan'], 0, ',', '.'); ?></td>
                                    <td class="text-right">Rp <?php echo number_format((int) $item['jumlah'] * (float) $item['harga_satuan'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php } ?>
                            <?php if (empty($transaction['items'])) { ?><tr><td colspan="4" class="text-muted text-center">Belum ada rincian barang.</td></tr><?php } ?>
                            </tbody>
                            <tfoot><tr><th colspan="3" class="text-right">Total</th><th class="text-right">Rp <?php echo number_format((float) $transaction['total'], 0, ',', '.'); ?></th></tr></tfoot>
                        </table></div>
                    </div>
                    <div class="card-footer text-right no-print">
                        <button type="button" class="btn btn-outline-primary btn-sm print-receipt" data-receipt="receipt-<?php echo (int) $transaction['id_transaksi']; ?>">
                            <i class="fa fa-print" aria-hidden="true"></i> Cetak / Simpan PDF
                        </button>
                    </div>
                </article>
            <?php } ?>
        <?php } ?>
    </div>
</section>
<script>
    (function () {
        document.querySelectorAll('.print-receipt').forEach(function (button) {
            button.addEventListener('click', function () {
                var receipt = document.getElementById(button.getAttribute('data-receipt'));
                if (!receipt) return;
                document.querySelectorAll('.receipt-card').forEach(function (card) {
                    card.classList.toggle('receipt-printing', card === receipt);
                });
                document.body.classList.add('printing-receipt');
                window.print();
            });
        });
        window.addEventListener('afterprint', function () {
            document.body.classList.remove('printing-receipt');
            document.querySelectorAll('.receipt-printing').forEach(function (card) {
                card.classList.remove('receipt-printing');
            });
        });
    }());
</script>
