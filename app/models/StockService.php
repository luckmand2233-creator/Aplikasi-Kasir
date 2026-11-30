<?php

/** Maintains product stock and its audit trail inside the caller's transaction. */
class StockService
{
    public static function change($db, $barang_id, $delta, $jenis, $keterangan, $user_id = null)
    {
        $barang_id = filter_var($barang_id, FILTER_VALIDATE_INT);
        $delta = filter_var($delta, FILTER_VALIDATE_INT);
        if (!$barang_id || $delta === false || $delta === 0 ||
            !in_array($jenis, ['masuk', 'keluar', 'penyesuaian'], true)) {
            return ['ok' => false, 'error' => 'Data perubahan stok tidak valid'];
        }

        $db->where('id_barang', $barang_id)->setQueryOption('FOR UPDATE');
        $product = $db->getOne('barang', ['stok']);
        if (empty($product)) {
            return ['ok' => false, 'error' => 'Produk tidak ditemukan'];
        }

        $before = (int) $product['stok'];
        $after = $before + $delta;
        if ($after < 0) {
            return ['ok' => false, 'error' => 'Stok tidak cukup. Stok tersedia: ' . $before];
        }
        if ($after > 4294967295) {
            return ['ok' => false, 'error' => 'Jumlah stok melebihi batas'];
        }

        $db->where('id_barang', $barang_id);
        if (!$db->update('barang', ['stok' => $after])) {
            return ['ok' => false, 'error' => 'Stok produk gagal diperbarui'];
        }

        $log = $db->insert('log_stok', [
            'id_barang' => $barang_id,
            'id_user' => $user_id ?: null,
            'jenis' => $jenis,
            'jumlah' => abs($delta),
            'stok_sebelum' => $before,
            'stok_sesudah' => $after,
            'keterangan' => substr(trim((string) $keterangan), 0, 255)
        ]);
        if (!$log) {
            return ['ok' => false, 'error' => 'Riwayat stok gagal disimpan'];
        }

        return ['ok' => true, 'before' => $before, 'after' => $after];
    }
}
