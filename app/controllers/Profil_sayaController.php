<?php

/** Customer-owned contact profile. The account id always comes from session. */
class Profil_sayaController extends SecureController
{
    private function current_user()
    {
        $db = $this->GetModel();
        $db->where('id_user', (int) get_active_user('id_user'));
        return $db->getOne('user', ['nama', 'email', 'no_telepon', 'alamat']);
    }

    function index()
    {
        $this->view->page_title = 'Profil dan Alamat';
        return $this->render_view('profil_saya/index.php', (object) [
            'profile' => $this->current_user()
        ]);
    }

    function update($formdata = null)
    {
        if (!$formdata || !is_post_request()) {
            return $this->redirect('profil_saya');
        }
        Csrf::cross_check();
        $phone = isset($formdata['no_telepon']) && is_string($formdata['no_telepon'])
            ? trim($formdata['no_telepon'])
            : '';
        $address = isset($formdata['alamat']) && is_string($formdata['alamat'])
            ? trim($formdata['alamat'])
            : '';
        if (strlen($phone) > 30 || ($phone !== '' && !preg_match('/^[0-9+().\s-]{7,30}$/', $phone))) {
            $this->set_page_error('Nomor telepon tidak valid.');
        } elseif (strlen($address) > 1000) {
            $this->set_page_error('Alamat maksimal 1.000 karakter.');
        } else {
            $db = $this->GetModel();
            $db->where('id_user', (int) get_active_user('id_user'));
            if ($db->update('user', [
                'no_telepon' => $phone !== '' ? $phone : null,
                'alamat' => $address !== '' ? $address : null
            ])) {
                $this->set_flash_msg('Profil berhasil diperbarui.', 'success');
                return $this->redirect('profil_saya');
            }
            $this->set_page_error('Profil gagal diperbarui.');
        }
        $this->view->page_title = 'Profil dan Alamat';
        return $this->render_view('profil_saya/index.php', (object) [
            'profile' => (object) [
                'nama' => get_active_user('nama', ''),
                'email' => get_active_user('email', ''),
                'no_telepon' => $phone,
                'alamat' => $address
            ]
        ]);
    }
}
