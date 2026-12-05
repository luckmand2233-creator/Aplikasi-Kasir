<?php

class KeluhanController extends SecureController
{
    private function page_data($form = null)
    {
        $db = $this->GetModel();
        $is_staff = ACL::is_allowed('keluhan/update');
        if ($is_staff) {
            $records = $db->rawQuery(
                'SELECT k.id_keluhan, k.id_user, k.id_transaksi, k.jenis, k.pesan, k.status, '
                    . 'k.tanggapan, k.dibuat_pada, u.nama AS nama_user '
                    . 'FROM keluhan k INNER JOIN user u ON u.id_user = k.id_user '
                    . 'ORDER BY k.dibuat_pada DESC'
            ) ?: [];
        } else {
            $records = $db->rawQuery(
                'SELECT id_keluhan, id_transaksi, jenis, pesan, status, tanggapan, dibuat_pada '
                    . 'FROM keluhan WHERE id_user = ? ORDER BY dibuat_pada DESC',
                [(int) get_active_user('id_user')]
            ) ?: [];
        }
        $transactions = $db->rawQuery(
            'SELECT t.id_transaksi, t.tanggal FROM pelanggan_akun pa '
                . 'INNER JOIN transaksi t ON t.id_pelanggan = pa.id_pelanggan '
                . 'WHERE pa.id_user = ? ORDER BY t.tanggal DESC, t.id_transaksi DESC',
            [(int) get_active_user('id_user')]
        ) ?: [];
        return (object) [
            'records' => $records,
            'transactions' => $transactions,
            'form' => $form ?: (object) ['jenis' => 'komplain', 'id_transaksi' => '', 'pesan' => ''],
            'is_staff' => $is_staff
        ];
    }

    function index()
    {
        $this->view->page_title = 'Komplain dan Koreksi';
        return $this->render_view('keluhan/index.php', $this->page_data());
    }

    function add($formdata = null)
    {
        if ($formdata && is_post_request()) {
            Csrf::cross_check();
        } elseif ($formdata) {
            return $this->redirect('keluhan');
        }
        $form = (object) [
            'jenis' => isset($formdata['jenis']) && is_string($formdata['jenis']) ? $formdata['jenis'] : 'komplain',
            'id_transaksi' => isset($formdata['id_transaksi']) && is_scalar($formdata['id_transaksi']) ? (string) $formdata['id_transaksi'] : '',
            'pesan' => isset($formdata['pesan']) && is_string($formdata['pesan']) ? trim($formdata['pesan']) : ''
        ];
        if ($formdata) {
            $kind = $form->jenis;
            $message = $form->pesan;
            $transaction_id = $form->id_transaksi === '' ? null : filter_var($form->id_transaksi, FILTER_VALIDATE_INT);
            $valid = in_array($kind, ['komplain', 'koreksi'], true) && $message !== '' && strlen($message) <= 2000 &&
                ($form->id_transaksi === '' || ($transaction_id !== false && $transaction_id > 0));
            $db = $this->GetModel();
            if ($valid && $transaction_id !== null) {
                $owned = $db->rawQuery(
                    'SELECT t.id_transaksi FROM transaksi t '
                        . 'INNER JOIN pelanggan_akun pa ON pa.id_pelanggan = t.id_pelanggan '
                        . 'WHERE t.id_transaksi = ? AND pa.id_user = ? LIMIT 1',
                    [$transaction_id, (int) get_active_user('id_user')]
                );
                $valid = !empty($owned);
            }
            if (!$valid) {
                $this->set_page_error('Pilih jenis laporan yang valid, pilih transaksi milikmu, dan isi pesan maksimal 2.000 karakter.');
            } else {
                $saved = $db->insert('keluhan', [
                    'id_user' => (int) get_active_user('id_user'),
                    'id_transaksi' => $transaction_id,
                    'jenis' => $kind,
                    'pesan' => $message
                ]);
                if ($saved) {
                    $this->set_flash_msg('Laporan berhasil dikirim ke toko.', 'success');
                    return $this->redirect('keluhan');
                }
                $this->set_page_error('Laporan gagal disimpan.');
            }
        }
        $this->view->page_title = 'Ajukan Komplain atau Koreksi';
        return $this->render_view('keluhan/index.php', $this->page_data($form));
    }

    function update($id = null, $formdata = null)
    {
        Csrf::cross_check();
        $status = isset($formdata['status']) && is_string($formdata['status']) ? $formdata['status'] : '';
        $reply = isset($formdata['tanggapan']) && is_string($formdata['tanggapan']) ? trim($formdata['tanggapan']) : '';
        if (!in_array($status, ['baru', 'ditinjau', 'selesai'], true) || strlen($reply) > 2000) {
            $this->set_flash_msg('Status atau tanggapan tidak valid.', 'danger');
            return $this->redirect('keluhan');
        }
        $db = $this->GetModel();
        $db->where('id_keluhan', (int) $id);
        $complaint = $db->getOne('keluhan', ['id_user', 'jenis']);
        if (!$complaint) {
            $this->set_flash_msg('Laporan tidak ditemukan.', 'danger');
            return $this->redirect('keluhan');
        }
        $db->startTransaction();
        try {
            $db->where('id_keluhan', (int) $id);
            if (!$db->update('keluhan', ['status' => $status, 'tanggapan' => $reply !== '' ? $reply : null])) {
                throw new RuntimeException('Laporan gagal diperbarui.');
            }
            if ($reply !== '' || $status === 'selesai') {
                $title = $status === 'selesai' ? 'Laporan selesai ditangani' : 'Laporan sedang ditinjau';
                $message = $reply !== '' ? $reply : 'Laporanmu sudah selesai ditangani oleh toko.';
                if (!$db->insert('notifikasi', [
                    'id_user' => (int) $complaint['id_user'],
                    'jenis' => 'keluhan',
                    'judul' => $title,
                    'pesan' => $message,
                    'url' => 'keluhan'
                ])) {
                    throw new RuntimeException('Notifikasi tanggapan gagal disimpan.');
                }
            }
            $db->commit();
            $this->set_flash_msg('Status laporan diperbarui.', 'success');
        } catch (Throwable $e) {
            if ($db->transaction) {
                $db->rollback();
            }
            error_log('Complaint update failed: ' . $e->getMessage());
            $this->set_flash_msg('Laporan gagal diperbarui.', 'danger');
        }
        return $this->redirect('keluhan');
    }
}
