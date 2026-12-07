<?php

/**
 * Info Contoller Class
 * @category  Controller
 */

class ApiController extends BaseController
{
    /**
     * call model action to retrieve data
     * @return json data
     */

    function json($action, $arg1 = null, $arg2 = null)
    {
        $allowed_actions = [
            'pelanggan_nama_pelanggan_option_list',
            'transaksi_id_pelanggan_option_list',
            'transaksi_detail_id_barang_option_list',
            'user_nama_value_exist',
            'user_email_value_exist'
        ];
        if (!in_array($action, $allowed_actions, true)) {
            render_error('API action not found', 404);
            return;
        }
        $required_access = [
            'pelanggan_nama_pelanggan_option_list' => 'pelanggan/list',
            'transaksi_id_pelanggan_option_list' => 'transaksi/add',
            'transaksi_detail_id_barang_option_list' => 'transaksi/add',
            'user_nama_value_exist' => 'user/add',
            'user_email_value_exist' => 'user/add'
        ];
        if (!user_login_status()) {
            render_error('Authentication required', 401);
            return;
        }
        if (!ACL::is_allowed($required_access[$action])) {
            render_error('Akses ditolak untuk role akun ini.', 403);
            return;
        }
        $model = new SharedController();
        $args = [$arg1, $arg2];
        $data = call_user_func_array([$model, $action], $args);
        render_json($data);
    }
}
