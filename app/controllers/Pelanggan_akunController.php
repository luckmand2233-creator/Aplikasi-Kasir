<?php

/** Staff-only mapping of existing customer login accounts to sales records. */
class Pelanggan_akunController extends SecureController
{
    private function data()
    {
        $db = $this->GetModel();
        $unlinked_users = $db->rawQuery(
            "SELECT u.id_user, u.nama, u.email FROM user u "
                . "LEFT JOIN pelanggan_akun pa ON pa.id_user = u.id_user "
                . "WHERE LOWER(u.role) = 'pelanggan' AND pa.id_user IS NULL ORDER BY u.nama"
        ) ?: [];
        $unlinked_customers = $db->rawQuery(
            'SELECT p.id_pelanggan, p.nama_pelanggan FROM pelanggan p '
                . 'LEFT JOIN pelanggan_akun pa ON pa.id_pelanggan = p.id_pelanggan '
                . 'WHERE pa.id_pelanggan IS NULL ORDER BY p.nama_pelanggan'
        ) ?: [];
        $linked = $db->rawQuery(
            'SELECT pa.id_user, pa.id_pelanggan, u.nama AS nama_user, u.email, p.nama_pelanggan '
                . 'FROM pelanggan_akun pa INNER JOIN user u ON u.id_user = pa.id_user '
                . 'INNER JOIN pelanggan p ON p.id_pelanggan = pa.id_pelanggan ORDER BY u.nama'
        ) ?: [];
        return (object) [
            'users' => $unlinked_users,
            'customers' => $unlinked_customers,
            'linked' => $linked
        ];
    }

    function index()
    {
        $this->view->page_title = 'Hubungkan Akun Pelanggan';
        return $this->render_view('pelanggan_akun/index.php', $this->data());
    }

    function add($formdata = null)
    {
        Csrf::cross_check();
        $user_id = filter_var($formdata['id_user'] ?? null, FILTER_VALIDATE_INT);
        $customer_id = filter_var($formdata['id_pelanggan'] ?? null, FILTER_VALIDATE_INT);
        if (!$formdata || !$user_id || !$customer_id) {
            $this->set_flash_msg('Pilih akun dan data pelanggan yang valid.', 'danger');
            return $this->redirect('pelanggan_akun');
        }

        $db = $this->GetModel();
        $eligible_user = $db->rawQuery(
            "SELECT u.id_user FROM user u LEFT JOIN pelanggan_akun pa ON pa.id_user = u.id_user "
                . "WHERE u.id_user = ? AND LOWER(u.role) = 'pelanggan' AND pa.id_user IS NULL LIMIT 1",
            [$user_id]
        );
        $eligible_customer = $db->rawQuery(
            'SELECT p.id_pelanggan FROM pelanggan p LEFT JOIN pelanggan_akun pa '
                . 'ON pa.id_pelanggan = p.id_pelanggan WHERE p.id_pelanggan = ? '
                . 'AND pa.id_pelanggan IS NULL LIMIT 1',
            [$customer_id]
        );
        if (empty($eligible_user) || empty($eligible_customer)) {
            $this->set_flash_msg('Akun atau data pelanggan sudah terhubung atau tidak ditemukan.', 'danger');
            return $this->redirect('pelanggan_akun');
        }
        if ($db->insert('pelanggan_akun', ['id_user' => $user_id, 'id_pelanggan' => $customer_id])) {
            $this->set_flash_msg('Akun berhasil dihubungkan. Riwayat transaksi pelanggan kini tersedia.', 'success');
        } else {
            $this->set_flash_msg('Akun gagal dihubungkan.', 'danger');
        }
        return $this->redirect('pelanggan_akun');
    }
}
