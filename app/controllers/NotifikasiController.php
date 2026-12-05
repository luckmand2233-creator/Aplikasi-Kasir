<?php

class NotifikasiController extends SecureController
{
    function index()
    {
        $db = $this->GetModel();
        $db->where('id_user', (int) get_active_user('id_user'));
        $db->orderBy('dibuat_pada', 'DESC');
        $records = $db->get('notifikasi', null, [
            'id_notifikasi', 'jenis', 'judul', 'pesan', 'url', 'dibuat_pada', 'dibaca_pada'
        ]) ?: [];
        $this->view->page_title = 'Notifikasi';
        return $this->render_view('notifikasi/index.php', (object) ['records' => $records]);
    }

    function read($id = null)
    {
        if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
            return $this->redirect('notifikasi');
        }
        Csrf::cross_check();
        $db = $this->GetModel();
        $db->where('id_notifikasi', (int) $id)->where('id_user', (int) get_active_user('id_user'));
        $db->update('notifikasi', ['dibaca_pada' => date('Y-m-d H:i:s')]);
        return $this->redirect('notifikasi');
    }

    function promo($formdata = null)
    {
        if ($formdata) {
            if (!is_post_request()) {
                return $this->redirect('notifikasi');
            }
            Csrf::cross_check();
        }
        if ($formdata) {
            $title = isset($formdata['judul']) && is_string($formdata['judul']) ? trim($formdata['judul']) : '';
            $message = isset($formdata['pesan']) && is_string($formdata['pesan']) ? trim($formdata['pesan']) : '';
            if ($title === '' || strlen($title) > 120 || $message === '' || strlen($message) > 1000) {
                $this->set_page_error('Judul wajib diisi (maksimal 120 karakter) dan pesan maksimal 1.000 karakter.');
            } else {
                $db = $this->GetModel();
                $customers = $db->rawQuery("SELECT id_user FROM user WHERE LOWER(role) = 'pelanggan'") ?: [];
                if (!$customers) {
                    $this->set_page_error('Belum ada akun pelanggan yang dapat menerima promo.');
                } else {
                    $db->startTransaction();
                    try {
                        foreach ($customers as $customer) {
                            if (!$db->insert('notifikasi', [
                                'id_user' => (int) $customer['id_user'],
                                'jenis' => 'promo',
                                'judul' => $title,
                                'pesan' => $message,
                                'url' => 'notifikasi'
                            ])) {
                                throw new RuntimeException('Notifikasi promo gagal disimpan.');
                            }
                        }
                        $db->commit();
                        $this->set_flash_msg('Promo dikirim ke ' . count($customers) . ' akun pelanggan.', 'success');
                        return $this->redirect('notifikasi');
                    } catch (Throwable $e) {
                        if ($db->transaction) {
                            $db->rollback();
                        }
                        error_log('Promo notification failed: ' . $e->getMessage());
                        $this->set_page_error('Promo gagal dikirim.');
                    }
                }
            }
        }
        $this->view->page_title = 'Kirim Promo';
        return $this->render_view('notifikasi/promo.php');
    }
}
