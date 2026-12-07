<?php
/**
 * Extends to Application Base Controller.
 * Page Controllers which need page authentication and authorization can extend to this class
 */
class SecureController extends BaseController
{
    function __construct()
    {
        parent::__construct();
        // Page actions which do not require authentication.
        $exclude_pages = [];
        $url = Router::$page_url;
        $url = str_ireplace('/index', '/list', $url);
        $acl = new ACL();
        if (!empty($url)) {
            $url_segment = $url_segment = explode('/', rtrim($url, '/'));
            $controller = strtolower(!empty($url_segment[0]) ? $url_segment[0] : null);
            $action = strtolower(!empty($url_segment[1]) ? $url_segment[1] : 'list');
            $page = "$controller/$action";
            if (!in_array($page, $exclude_pages)) {
                if ($this->authenticate_user()) {
                    $page = Router::$page_url; //current page path
                    $this->status = ACL::GetPageAccess($page);
                } else {
                    $this->status = UNAUTHORIZED;
                }
            }
        }
    }

    /**
     * Authenticate And Check User Page Access Eligibility
     * @return  Redirect to Login Page Or Displays Error Message When user access control authorization Fails
     */
    private function authenticate_user()
    {
        // Re-check account status on each secured request so a disabled staff
        // account cannot keep using an already-open session.
        if (user_login_status()) {
            $session_user = get_session('user_data');
            $user_id = !empty($session_user['id_user']) ? (int) $session_user['id_user'] : 0;
            $db = $this->GetModel();
            $db->where('id_user', $user_id);
            $current_user = $db->getOne('user');
            $role = strtolower(trim((string) ($current_user['role'] ?? '')));
            $staff_role = in_array($role, ['owner', 'admin', 'kasir', 'karyawan', 'operasional'], true);
            $active = !isset($current_user['aktif']) || (int) $current_user['aktif'] === 1;
            if (!$current_user || !$staff_role || !$active) {
                clear_session('user_data');
                clear_cookie('login_session_key');
                return false;
            }
            $current_user['role'] = in_array($role, ['owner', 'admin'], true) ? 'Owner' : 'Kasir';
            set_session('user_data', array_intersect_key($current_user, array_flip(['id_user', 'nama', 'email', 'role'])));
        }
        if (user_login_status() == false) {
            //check if user has a login cookie
            $session_key = get_cookie('login_session_key');
            if (!empty($session_key)) {
                $token_parts = explode('.', $session_key, 2);
                if (
                    count($token_parts) !== 2 ||
                    !ctype_digit($token_parts[0]) ||
                    (int) $token_parts[0] < time() - 30 * 86400
                ) {
                    clear_cookie('login_session_key');
                    return false;
                }
                $db = $this->GetModel();
                $db->where('login_session_key', hash_value($session_key));
                $user = $db->getOne('user');
                $role = strtolower(trim((string) ($user['role'] ?? '')));
                $staff_role = in_array($role, ['owner', 'admin', 'kasir', 'karyawan', 'operasional'], true);
                $active = !isset($user['aktif']) || (int) $user['aktif'] === 1;
                if (!empty($user) && $staff_role && $active) {
                    session_regenerate_id(true);
                    $user['role'] = in_array($role, ['owner', 'admin'], true) ? 'Owner' : 'Kasir';
                    $user = array_intersect_key($user, array_flip(['id_user', 'nama', 'email', 'role']));
                    set_session('user_data', $user);
                    ACL::$user_role = $user['role'];
                } elseif (!empty($user)) {
                    clear_cookie('login_session_key');
                }
            }
        }
        return user_login_status();
    }
}
