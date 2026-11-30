<?php

/**
 * Home Page Controller
 * @category  Controller
 */
class HomeController extends SecureController
{
    /**
     * Index Action
     * @return View
     */
    function index()
    {
        $db = $this->GetModel();
        $data = new stdClass();
        $data->stats = [
            [
                'label' => 'Barang',
                'count' => (int) $db->getValue('barang', 'COUNT(*)'),
                'url' => 'produk',
                'icon' => 'fa-cube'
            ]
        ];

        if (ACL::is_allowed('pelanggan/list')) {
            $data->stats[] = [
                'label' => 'Pelanggan',
                'count' => (int) $db->getValue('pelanggan', 'COUNT(*)'),
                'url' => 'pelanggan',
                'icon' => 'fa-users'
            ];
        }

        if (ACL::is_allowed('transaksi/list')) {
            $data->stats[] = [
                'label' => 'Transaksi',
                'count' => (int) $db->getValue('transaksi', 'COUNT(*)'),
                'url' => 'transaksi',
                'icon' => 'fa-shopping-cart'
            ];
        }

        $this->render_view('home/index.php', $data, 'main_layout.php');
    }
}
