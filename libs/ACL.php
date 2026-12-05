<?php
/**
 * Page Access Control
 * @category  RBAC Helper
 */
defined('ROOT') or exit('No direct script access allowed');
class ACL
{
    /**
     * Array of user roles and page access
     * Use "*" to grant all access right to particular user role
     * @var array
     */
    public static $role_pages = [
        'karyawan' => [
            'kategori' => ['list', 'add', 'edit', 'delete'],
            'log_stok' => ['list', 'add'],
            'rekap_penjualan' => ['list'],
            'notifikasi' => ['list', 'read', 'promo'],
            'keluhan' => ['list', 'update'],
            'pelanggan_akun' => ['list', 'add'],
            'role_permissions' => ['list'],
            'roles' => ['list', 'view'],
            'produk' => ['list', 'view', 'add', 'edit', 'delete'],
            'barang' => ['list', 'view', 'add', 'edit', 'editfield', 'delete', 'import_data'],
            'pelanggan' => ['list', 'view', 'add', 'edit', 'editfield', 'delete', 'import_data'],
            'transaksi' => ['list', 'view', 'add', 'edit', 'editfield', 'update_status', 'delete', 'import_data'],
            'transaksi_detail' => ['list', 'view', 'edit', 'editfield', 'delete', 'import_data'],
            'user' => [
                'list',
                'view',
                'userregister',
                'accountedit',
                'accountview',
                'add',
                'edit',
                'editfield',
                'delete',
                'import_data'
            ]
        ],

        'operasional' => [
            'kategori' => ['list', 'add', 'edit', 'delete'],
            'log_stok' => ['list', 'add'],
            'rekap_penjualan' => ['list'],
            'notifikasi' => ['list', 'read', 'promo'],
            'keluhan' => ['list', 'update'],
            'pelanggan_akun' => ['list', 'add'],
            'role_permissions' => ['list'],
            'roles' => ['list', 'view'],
            'produk' => ['list', 'view', 'add', 'edit', 'delete'],
            'barang' => ['list', 'view', 'add', 'edit', 'editfield', 'delete', 'import_data'],
            'pelanggan' => ['list', 'view'],
            'transaksi' => ['list', 'view', 'add', 'update_status'],
            'transaksi_detail' => ['list', 'view'],
            'user' => ['list', 'view']
        ],

        // Customers see only their linked orders and may submit their own requests.
        'pelanggan' => [
            'produk' => ['list', 'view'],
            'pesanan' => ['list', 'add', 'update', 'remove', 'checkout'],
            'transaksi_saya' => ['list'],
            'profil_saya' => ['list', 'update'],
            'notifikasi' => ['list', 'read'],
            'keluhan' => ['list', 'add']
        ]
    ];

    /**
     * Current user role name
     * @var string
     */
    public static $user_role = null;

    /**
     * pages to Exclude From Access Validation Check
     * @var array
     */
    public static $exclude_page_check = ['', 'index', 'home', 'account', 'info', 'masterdetail'];

    /**
     * Init page properties
     */
    public function __construct()
    {
        if (!empty(USER_ROLE)) {
            self::$user_role = USER_ROLE;
        }
    }

    /**
     * Check page path against user role permissions
     * if user has access return AUTHORIZED
     * if user has NO access return UNAUTHORIZED
     * if user has NO role return NO_ROLE
     * @return string
     */
    public static function GetPageAccess($path)
    {
        $rp = self::$role_pages;
        if ($rp == '*') {
            return AUTHORIZED; // Grant access to any user
        } else {
            $path = strtolower(trim($path, '/'));

            $arr_path = explode('/', $path);
            $page = strtolower($arr_path[0]);

            //If user is accessing excluded access contrl pages
            if (in_array($page, self::$exclude_page_check)) {
                return AUTHORIZED;
            }

            $user_data = get_session('user_data');
            $user_role = strtolower(!empty($user_data['role']) ? $user_data['role'] : USER_ROLE);
            // Admin adalah nama role yang dipilih di halaman login; haknya
            // mengikuti role staf yang sudah digunakan aplikasi.
            if ($user_role === 'admin') {
                $user_role = 'karyawan';
            }
            if (array_key_exists($user_role, $rp)) {
                $action = !empty($arr_path[1]) ? $arr_path[1] : 'list';
                if ($action == 'index') {
                    $action = 'list';
                }
                //Check if user have access to all pages or user have access to all page actions
                if ($rp[$user_role] == '*' || (!empty($rp[$user_role][$page]) && $rp[$user_role][$page] == '*')) {
                    return AUTHORIZED;
                } else {
                    if (!empty($rp[$user_role][$page]) && in_array($action, $rp[$user_role][$page])) {
                        return AUTHORIZED;
                    }
                }
                return FORBIDDEN;
            } else {
                //User does not have any role.
                return NOROLE;
            }
        }
    }

    /**
     * Check if user role has access to a page
     * @return Bool
     */
    public static function is_allowed($path)
    {
        return self::GetPageAccess($path) == AUTHORIZED;
    }
}
