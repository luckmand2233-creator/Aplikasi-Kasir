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
            $this->view->page_title = 'Masuk - ' . SITE_NAME;
            $this->render_view('index/login.php');
        }
    }
    private function login_user($username, $password_text, $rememberme = false)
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
                if (isset($user['aktif']) && (int) $user['aktif'] !== 1) {
                    return $this->login_fail('Akun ini sudah dinonaktifkan. Hubungi pemilik toko.');
                }
                // Customer records remain attached to sales, but customer portal
                // accounts are not permitted to sign into the cashier system.
                if ($stored_role === 'pelanggan' || !in_array($stored_role, ['owner', 'admin', 'kasir', 'karyawan', 'operasional'], true)) {
                    return $this->login_fail('Akun ini tidak memiliki akses kasir. Hubungi pemilik toko.');
                }
                $user['role'] = in_array($stored_role, ['owner', 'admin'], true) ? 'Owner' : 'Kasir';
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
        $this->view->page_title = 'Masuk - ' . SITE_NAME;
        if ($formdata) {
            $modeldata = $this->modeldata = $formdata;
            $username = $modeldata['username'] ?? '';
            $password = $modeldata['password'] ?? '';
            if (!is_string($username) || !is_string($password) || trim($username) === '' || $password === '') {
                return $this->login_fail('Username or password not correct');
            }
            $username = trim($username);
            $rememberme = !empty($modeldata['rememberme']) ? $modeldata['rememberme'] : false;
            $this->login_user($username, $password, $rememberme);
        } else {
            $this->view->page_title = 'Masuk - ' . SITE_NAME;
            return $this->render_view('index/login.php');
        }
    }
    /**
     * Insert new record into the user table
     * @param $formdata array from $_POST
     * @return BaseView
     */
    function register($formdata = null)
    {
        // Account creation is an Owner-only task in this cashier application.
        $this->set_flash_msg('Pendaftaran mandiri ditutup. Minta Owner membuatkan akun Kasir.', 'warning');
        return $this->redirect('index');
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
