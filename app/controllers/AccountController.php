<?php
/**
 * Account Page Controller
 * @category  Controller
 */
class AccountController extends SecureController
{
    function __construct()
    {
        parent::__construct();
        $this->tablename = 'user';
    }
    /**
     * Index Action
     * @return null
     */
    function index()
    {
        $db = $this->GetModel();
        $user_data = get_session('user_data');
        $rec_id = $this->rec_id = !empty($user_data['id_user']) ? $user_data['id_user'] : null;
        $db->where('id_user', $rec_id);
        $tablename = $this->tablename;
        $fields = ['id_user', 'nama', 'email', 'role'];
        $user = $db->getOne($tablename, $fields);
        if (!empty($user)) {
            $page_title = $this->view->page_title = 'My Account';
            $this->render_view('account/view.php', $user);
        } else {
            $this->set_page_error();
            $this->render_view('account/view.php');
        }
    }
    /**
     * Update user account record with formdata
     * @param $formdata array() from $_POST
     * @return array
     */
    function edit($formdata = null)
    {
        $request = $this->request;
        $db = $this->GetModel();
        $user_data = get_session('user_data');
        $rec_id = $this->rec_id = !empty($user_data['id_user']) ? $user_data['id_user'] : null;
        $tablename = $this->tablename;
        //editable fields
        $fields = ['id_user', 'nama', 'role'];
        $this->fields = ['nama'];
        if ($formdata) {
            $postdata = $this->format_request_data($formdata);
            $this->rules_array = [
                'nama' => 'required'
            ];
            $this->sanitize_array = [
                'nama' => 'sanitize_string'
            ];
            $modeldata = $this->modeldata = $this->validate_form($postdata);
            //Check if Duplicate Record Already Exit In The Database
            if (isset($modeldata['nama'])) {
                $db->where('nama', $modeldata['nama'])->where('id_user', $rec_id, '!=');
                if ($db->has($tablename)) {
                    $this->view->page_error[] = $modeldata['nama'] . ' Already exist!';
                }
            }
            if ($this->validated()) {
                $db->where('user.id_user', $rec_id);
                $bool = $db->update($tablename, $modeldata);
                $numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
                if ($bool && $numRows) {
                    $this->set_flash_msg('Record updated successfully', 'success');
                    $db->where('id_user', $rec_id);
                    $user = $db->getOne($tablename, ['id_user', 'nama', 'email', 'role']);
                    set_session('user_data', $user); // update session with new user data
                    return $this->redirect('account');
                } else {
                    if ($db->getLastError()) {
                        $this->set_page_error();
                    } elseif (!$numRows) {
                        //not an error, but no record was updated
                        $this->set_flash_msg('No record updated', 'warning');
                        return $this->redirect('account');
                    }
                }
            }
        }
        $db->where('user.id_user', $rec_id);
        $data = $db->getOne($tablename, $fields);
        $page_title = $this->view->page_title = 'My Account';
        if (!$data) {
            $this->set_page_error();
        }
        return $this->render_view('account/edit.php', $data);
    }
    /**
     * Change account email
     * @return BaseView
     */
    function change_email($formdata = null)
    {
        if ($formdata) {
            $email = $formdata['email'] ?? '';
            if (!is_string($email) || !filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
                $this->set_page_error('Alamat email tidak valid');
                return $this->render_view('account/change_email.php');
            }
            $email = trim($email);
            $db = $this->GetModel();
            $user_data = get_session('user_data');
            $rec_id = $this->rec_id = !empty($user_data['id_user']) ? $user_data['id_user'] : null;
            $tablename = $this->tablename;
            $db->where('email', $email)->where('id_user', $rec_id, '!=');
            if ($db->has($tablename)) {
                $this->set_page_error('Alamat email sudah digunakan');
                return $this->render_view('account/change_email.php');
            }
            $db->where('id_user', $rec_id);
            $result = $db->update($tablename, ['email' => $email]);
            if ($result) {
                $user_data['email'] = $email;
                set_session('user_data', $user_data);
                $this->set_flash_msg('Email address changed successfully', 'success');
                return $this->redirect('account');
            } else {
                $this->set_page_error('Email not changed');
            }
        }
        return $this->render_view('account/change_email.php');
    }

    function change_password($formdata = null)
    {
        if ($formdata) {
            $user_data = get_session('user_data');
            $user_id = !empty($user_data['id_user']) ? $user_data['id_user'] : null;
            $db = $this->GetModel();
            $db->where('id_user', $user_id);
            $user = $db->getOne($this->tablename, ['id_user', 'password']);
            $current_password = $formdata['current_password'] ?? '';
            $new_password = $formdata['password'] ?? '';
            $confirm_password = $formdata['confirm_password'] ?? '';
            if (!is_string($current_password) || empty($user) || !password_verify($current_password, $user['password'])) {
                $this->set_page_error('Kata sandi saat ini salah');
            } elseif (!is_string($new_password) || strlen($new_password) < 6) {
                $this->set_page_error('Kata sandi baru minimal 6 karakter');
            } elseif (!is_string($confirm_password) || !hash_equals($new_password, $confirm_password)) {
                $this->set_page_error('Konfirmasi kata sandi tidak sama');
            } else {
                $db->where('id_user', $user_id);
                $updated = $db->update($this->tablename, [
                    'password' => password_hash($new_password, PASSWORD_DEFAULT),
                    'login_session_key' => null,
                    'password_reset_key' => null,
                    'password_expire_date' => null
                ]);
                if ($updated) {
                    session_regenerate_id(true);
                    clear_cookie('login_session_key');
                    $this->set_flash_msg('Kata sandi berhasil diubah', 'success');
                    return $this->redirect('account');
                }
                $this->set_page_error('Kata sandi gagal diubah');
            }
        }
        return $this->render_view('account/change_password.php');
    }
}
