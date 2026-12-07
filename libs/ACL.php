<?php
/** Role based access for the internal cashier application. */
defined('ROOT') or exit('No direct script access allowed');
class ACL
{
    public static $role_pages = [
        // Owner is responsible for store configuration and user access.
        'owner' => '*',
        // Cashiers can serve customers and record stock movements, but cannot
        // manage users/roles or remove posted sales and master data.
        'kasir' => [
            'kategori' => ['list', 'view'],
            'log_stok' => ['list', 'add'],
            'produk' => ['list', 'view'],
            'barang' => ['list', 'view'],
            'pelanggan' => ['list', 'view', 'add', 'edit'],
            'transaksi' => ['list', 'view', 'add'],
            'transaksi_detail' => ['list', 'view']
        ],
    ];

    public static $user_role = null;
    public static $exclude_page_check = ['', 'index', 'home', 'account', 'info'];

    public function __construct()
    {
        if (!empty(USER_ROLE)) {
            self::$user_role = USER_ROLE;
        }
    }

    public static function GetPageAccess($path)
    {
        $path = strtolower(trim($path, '/'));
        $segments = explode('/', $path);
        $page = strtolower($segments[0]);
        if (in_array($page, self::$exclude_page_check, true)) {
            return AUTHORIZED;
        }

        $user_data = get_session('user_data');
        $role = strtolower(trim((string) (!empty($user_data['role']) ? $user_data['role'] : USER_ROLE)));
        // Gracefully map the legacy administrator role while old rows migrate.
        if ($role === 'admin') {
            $role = 'owner';
        }
        if (in_array($role, ['karyawan', 'operasional'], true)) {
            $role = 'kasir';
        }
        // Customer self-service and complaint pages are retired. Buyer records
        // remain available to staff through the cashier's Pelanggan module.
        if (in_array($page, ['pesanan', 'transaksi_saya', 'profil_saya', 'pelanggan_akun', 'keluhan'], true)) {
            return FORBIDDEN;
        }
        // Master/detail is a generic renderer; keep it Owner-only so a staff
        // member cannot choose another module's view through URL parameters.
        if ($page === 'masterdetail') {
            return $role === 'owner' ? AUTHORIZED : FORBIDDEN;
        }
        // Posted sales and stock movement logs are audit records, not deletable.
        $requested_action = strtolower($segments[1] ?? 'list');
        if (in_array($page . '/' . $requested_action, ['transaksi/delete', 'transaksi_detail/delete', 'log_stok/delete'], true)) {
            return FORBIDDEN;
        }
        if (!array_key_exists($role, self::$role_pages)) {
            return NOROLE;
        }
        if (self::$role_pages[$role] === '*') {
            return AUTHORIZED;
        }
        $action = !empty($segments[1]) ? strtolower($segments[1]) : 'list';
        if ($action === 'index') {
            $action = 'list';
        }
        $permissions = self::$role_pages[$role];
        if (isset($permissions[$page]) && ($permissions[$page] === '*' || in_array($action, $permissions[$page], true))) {
            return AUTHORIZED;
        }
        return FORBIDDEN;
    }

    public static function is_allowed($path)
    {
        return self::GetPageAccess($path) == AUTHORIZED;
    }
}
