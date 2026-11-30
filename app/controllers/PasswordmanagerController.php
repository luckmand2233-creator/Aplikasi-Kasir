<?php
class PasswordmanagerController extends BaseController
{
    function __construct()
    {
        parent::__construct();
        $this->tablename = 'user';
    }
    function index()
    {
        $this->render_view('passwordmanager/index.php', null, 'info_layout.php');
    }
    function postresetlink()
    {
        $email = $this->post->email ?? '';
        if (is_string($email) && $email !== '') {
            $email = trim($email);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->render_view('passwordmanager/password_reset_link_sent.php', null, 'info_layout.php');
            }
            $tablename = $this->tablename;
            $db = $this->GetModel();
            $db->where('email', $email); //get user by email
            $user = $db->getOne($tablename, ['id_user', 'nama']);
            if (!empty($user)) {
                //Generate new password reset
                $password_reset_key = bin2hex(random_bytes(32));
                $date_to_expire = format_date('+1day');
                $modeldata = [
                    'password_reset_key' => hash_value($password_reset_key),
                    'password_expire_date' => $date_to_expire
                ];
                $user_id = $user['id_user'];
                $db->where('id_user', $user_id);
                $db->update($tablename, $modeldata);
                $reset_link = SITE_ADDR . "Passwordmanager/updatepassword?key=$password_reset_key";
                $sitename = SITE_NAME;
                $user_name = $user['nama'];
                $mailtitle = "$sitename password reset";
                //Password reset html template
                $mailbody = file_get_contents(PAGES_DIR . 'passwordmanager/password_reset_email_template.html');
                $mailbody = str_ireplace(
                    '{{username}}',
                    htmlspecialchars($user_name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                    $mailbody
                );
                $mailbody = str_ireplace(
                    '{{link}}',
                    htmlspecialchars($reset_link, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                    $mailbody
                );
                $mailbody = str_ireplace(
                    '{{sitename}}',
                    htmlspecialchars($sitename, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                    $mailbody
                );
                $mailer = new Mailer();
                if ($mailer->send_mail($email, $mailtitle, $mailbody) === true) {
                    $this->render_view('passwordmanager/password_reset_link_sent.php', $mailbody, 'info_layout.php');
                } else {
                    error_log('Password reset email could not be sent for account request');
                    $this->render_view('passwordmanager/password_reset_link_sent.php', null, 'info_layout.php');
                }
            } else {
                $this->render_view('passwordmanager/password_reset_link_sent.php', null, 'info_layout.php');
            }
        } else {
            $this->redirect('passwordmanager');
        }
    }
    function updatepassword()
    {
        $password_key = get_value('key'); //get password resek key from $_GET
        if (!empty($password_key)) {
            $db = $this->GetModel();
            $tablename = $this->tablename;
            $hashed_key = hash_value($password_key);
            $db->where('password_reset_key', $hashed_key);
            $date_to_expire = $db->getValue($tablename, 'password_expire_date');
            if (!empty($date_to_expire)) {
                $password_has_not_expired = new DateTime($date_to_expire) > new DateTime();
                if ($password_has_not_expired) {
                    $password = $_POST['password'] ?? '';
                    $cpassword = $_POST['cpassword'] ?? '';
                    if (is_string($password) && $password !== '') {
                        if (is_string($cpassword) && hash_equals($password, $cpassword) && strlen($password) >= 6) {
                            $new_password_hash = password_hash($password, PASSWORD_DEFAULT);
                            $new_date_to_expire = format_date('3 months');
                            $new_password_data = [
                                'password' => $new_password_hash,
                                'login_session_key' => null,
                                'password_reset_key' => null,
                                'password_expire_date' => $new_date_to_expire
                            ];
                            $db->where('password_reset_key', $hashed_key);
                            $db->update($tablename, $new_password_data);
                            if ($db->getRowCount()) {
                                $this->render_view(
                                    'passwordmanager/password_reset_completed.php',
                                    null,
                                    'info_layout.php'
                                );
                            } else {
                                $this->render_view('passwordmanager/password_reset_error.php', null, 'info_layout.php');
                            }
                        } else {
                            $this->set_page_error(
                                !is_string($cpassword) || !hash_equals($password, $cpassword)
                                    ? 'Your password confirmation is not consistent'
                                    : 'Password must be at least 6 characters'
                            );
                            $this->render_view('passwordmanager/password_reset_form.php', null, 'info_layout.php');
                        }
                    } else {
                        $this->render_view('passwordmanager/password_reset_form.php', null, 'info_layout.php');
                    }
                } else {
                    $this->set_page_error('Password reset key has expired. Please start a new password request');
                    $this->render_view('passwordmanager/index.php', null, 'info_layout.php');
                }
            } else {
                $this->render_view('errors/error_general.php', 'Invalid Password Reset Key', 'info_layout.php');
            }
        } else {
            $this->redirect('passwordmanager');
        }
    }
}
