<?php
/**
 * Index Page Controller
 * @category  Controller
 */
class IndexController extends BaseController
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
        if (user_login_status() == true) {
            $this->redirect(HOME_PAGE);
        } else {
            $this->view->page_title = SITE_NAME;
            $this->render_view('index/index.php');
        }
    }
    private function login_user($username, $password_text, $rememberme = false, $login_as = null)
    {
        $db = $this->GetModel();
        $username = sanitize_request_value($username);
        $db->where('nama', $username)->orWhere('email', $username);
        $tablename = $this->tablename;
        $user = $db->getOne($tablename);
        if (!empty($user)) {
            //Verify User Password Text With DB Password Hash Value.
            //Uses PHP password_verify() function with default options
            $password_hash = $user['password'];
            $this->modeldata['password'] = $password_hash; //update the modeldata with the password hash
            if (password_verify($password_text, $password_hash)) {
                $stored_role = strtolower(trim((string) ($user['role'] ?? '')));
                $role_matches = $login_as === 'pelanggan'
                    ? $stored_role === 'pelanggan'
                    : ($login_as === 'admin' && in_array($stored_role, ['admin', 'karyawan', 'operasional'], true));
                if (!$role_matches) {
                    return $this->login_fail('Pilihan role tidak sesuai dengan akun ini.');
                }
                $user = array_intersect_key($user, array_flip(['id_user', 'nama', 'email', 'role']));
                session_regenerate_id(true);
                set_session('user_data', $user); // Set active user data in a sessions
                //if Remeber Me, Set Cookie
                if ($rememberme == true) {
                    $sessionkey = time() . '.' . bin2hex(random_bytes(32)); // 30-day persistent-login key
                    //Update user session info in database with the session key
                    $db->where('id_user', $user['id_user']);
                    $res = $db->update($tablename, ['login_session_key' => hash_value($sessionkey)]);
                    if (!empty($res)) {
                        set_cookie('login_session_key', $sessionkey); // save user login_session_key in a Cookie
                    }
                } else {
                    $db->where('id_user', $user['id_user']);
                    $db->update($tablename, ['login_session_key' => null]);
                    clear_cookie('login_session_key'); // Clear any previous set cookie
                }
                $redirect_url = get_session('login_redirect_url'); // Redirect to user active page
                if (!empty($redirect_url)) {
                    clear_session('login_redirect_url');
                    return $this->redirect($redirect_url);
                } else {
                    return $this->redirect(HOME_PAGE);
                }
            } else {
                //password is not correct
                return $this->login_fail('Username or password not correct');
            }
        } else {
            //user is not registered
            return $this->login_fail('Username or password not correct');
        }
    }
    /**
     * Display login page with custom message when login fails
     * @return BaseView
     */
    private function login_fail($page_error = null)
    {
        $this->set_page_error($page_error);
        $this->render_view('index/login.php');
    }
    /**
     * Login Action
     * If Not $_POST Request, Display Login Form View
     * @return View
     */
    function login($formdata = null)
    {
        if ($formdata) {
            $modeldata = $this->modeldata = $formdata;
            $username = $modeldata['username'] ?? '';
            $password = $modeldata['password'] ?? '';
            $login_as = $modeldata['login_as'] ?? '';
            if (!is_string($username) || !is_string($password) || trim($username) === '' || $password === '' ||
                !is_string($login_as) || !in_array($login_as, ['admin', 'pelanggan'], true)) {
                return $this->login_fail('Username or password not correct');
            }
            $username = trim($username);
            $rememberme = !empty($modeldata['rememberme']) ? $modeldata['rememberme'] : false;
            $this->login_user($username, $password, $rememberme, $login_as);
        } else {
            $this->set_page_error('Invalid request');
            $this->render_view('index/login.php');
        }
    }
    /**
     * Insert new record into the user table
     * @param $formdata array from $_POST
     * @return BaseView
     */
    function register($formdata = null)
    {
        if ($formdata) {
            $request = $this->request;
            $db = $this->GetModel();
            $tablename = $this->tablename;
            $fields = $this->fields = ['nama', 'email', 'password']; // role is validated separately below
            $postdata = $this->format_request_data($formdata);
            $cpassword = $postdata['confirm_password'] ?? '';
            $password = $postdata['password'] ?? '';
            $requested_role = isset($formdata['role']) && is_string($formdata['role'])
                ? strtolower(trim($formdata['role']))
                : '';
            $invite_code = isset($formdata['kode_karyawan']) && is_string($formdata['kode_karyawan'])
                ? trim($formdata['kode_karyawan'])
                : '';
            if ($cpassword != $password) {
                $this->view->page_error[] = 'Your password confirmation is not consistent';
            }
            if (!in_array($requested_role, ['pelanggan', 'karyawan'], true)) {
                $this->view->page_error[] = 'Silakan pilih role pendaftaran yang valid.';
            } elseif ($requested_role === 'karyawan') {
                $employee_invite_code = getenv('KASIR_KARYAWAN_INVITE_CODE');
                if (!is_string($employee_invite_code) || $employee_invite_code === '' ||
                    $invite_code === '' || !hash_equals($employee_invite_code, $invite_code)) {
                    $this->view->page_error[] = 'Kode undangan Karyawan tidak valid.';
                }
            }
            $this->rules_array = [
                'nama' => 'required',
                'email' => 'required|valid_email',
                'password' => 'required|min_len,6'
            ];
            $this->sanitize_array = [
                'nama' => 'sanitize_string',
                'email' => 'sanitize_string'
            ];
            $this->filter_vals = true; //set whether to remove empty fields
            $modeldata = $this->modeldata = $this->validate_form($postdata);
            $modeldata['role'] = $requested_role === 'karyawan' ? 'Karyawan' : 'Pelanggan';
            $password_text = $modeldata['password'] ?? '';
            //update modeldata with the password hash
            $modeldata['password'] = $this->modeldata['password'] = password_hash($password_text, PASSWORD_DEFAULT);
            if (isset($modeldata['nama'])) {
                $db->where('nama', $modeldata['nama']);
                if ($db->has($tablename)) {
                    $this->view->page_error[] = $modeldata['nama'] . ' Already exist!';
                }
            }
            if (isset($modeldata['email'])) {
                $db->where('email', $modeldata['email']);
                if ($db->has($tablename)) {
                    $this->view->page_error[] = $modeldata['email'] . ' Already exist!';
                }
            }
            if ($this->validated()) {
                $db->startTransaction();
                try {
                    $rec_id = $this->rec_id = $db->insert($tablename, $modeldata);
                    if (!$rec_id) {
                        throw new RuntimeException('Akun gagal dibuat.');
                    }
                    if ($requested_role === 'pelanggan') {
                        $customer_id = $db->insert('pelanggan', ['nama_pelanggan' => $modeldata['nama']]);
                        if (!$customer_id || !$db->insert('pelanggan_akun', [
                            'id_user' => $rec_id,
                            'id_pelanggan' => $customer_id
                        ])) {
                            throw new RuntimeException('Profil pelanggan gagal dibuat.');
                        }
                    }
                    $db->commit();
                    $this->login_user(
                        $modeldata['email'],
                        $password_text,
                        false,
                        $requested_role === 'karyawan' ? 'admin' : 'pelanggan'
                    );
                    return;
                } catch (Throwable $e) {
                    if ($db->transaction) {
                        $db->rollback();
                    }
                    error_log('User registration failed: ' . $e->getMessage());
                    $this->set_page_error('Pendaftaran gagal disimpan. Coba lagi atau hubungi administrator.');
                }
            }
        }
        $page_title = $this->view->page_title = 'Add New User';
        return $this->render_view('index/register.php');
    }
    /**
     * Logout Action
     * Destroy All Sessions And Cookies
     * @return View
     */
    function logout($arg = null)
    {
        Csrf::cross_check();
        $user_data = get_session('user_data');
        if (!empty($user_data['id_user'])) {
            $db = $this->GetModel();
            $db->where('id_user', $user_data['id_user']);
            $db->update($this->tablename, ['login_session_key' => null]);
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        clear_cookie('login_session_key');
        $this->redirect('');
    }
}
