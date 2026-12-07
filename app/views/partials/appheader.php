<?php
$nav_groups = [
    [
        'label' => 'Beranda', 'icon' => 'fa-home',
        'items' => [['path' => 'home', 'label' => 'Ringkasan', 'access' => 'home/list']]
    ],
    [
        'label' => 'Transaksi', 'icon' => 'fa-shopping-bag',
        'items' => [
            ['path' => 'produk', 'label' => 'Produk', 'access' => 'produk/list'],
            ['path' => 'transaksi', 'label' => 'Semua transaksi', 'access' => 'transaksi/list'],
            ['path' => 'transaksi_detail', 'label' => 'Rincian transaksi', 'access' => 'transaksi_detail/list'],
            ['path' => 'rekap_penjualan', 'label' => 'Rekap penjualan', 'access' => 'rekap_penjualan/list']
        ]
    ],
    [
        'label' => 'Persediaan', 'icon' => 'fa-cubes',
        'items' => [
            ['path' => 'kategori', 'label' => 'Kategori produk', 'access' => 'kategori/list'],
            ['path' => 'log_stok', 'label' => 'Stok masuk / keluar', 'access' => 'log_stok/list']
        ]
    ],
    [
        'label' => 'Pelanggan', 'icon' => 'fa-users',
        'items' => [
            ['path' => 'pelanggan', 'label' => 'Data pelanggan', 'access' => 'pelanggan/list']
        ]
    ],
    [
        'label' => 'Layanan', 'icon' => 'fa-comments',
        'items' => [
            ['path' => 'notifikasi', 'label' => 'Notifikasi', 'access' => 'notifikasi/list']
        ]
    ],
    [
        'label' => 'Pengaturan', 'icon' => 'fa-cog',
        'items' => [
            ['path' => 'user', 'label' => 'Akun Karyawan', 'access' => 'user/list'],
            ['path' => 'role_permissions', 'label' => 'Hak akses', 'access' => 'role_permissions/list'],
            ['path' => 'roles', 'label' => 'Role', 'access' => 'roles/list']
        ]
    ]
];
?>
<div id="topbar" class="navbar navbar-expand-xl fixed-top navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php print_link(HOME_PAGE); ?>">
            <img class="img-responsive" src="<?php print_link(SITE_LOGO); ?>" /> <?php echo SITE_NAME; ?>
            </a>
            <?php if (user_login_status() == true) { ?>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target=".navbar-responsive-collapse" aria-controls="main-navigation" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div id="main-navigation" class="navbar-collapse collapse navbar-responsive-collapse">
                <ul class="navbar-nav app-main-nav">
                    <?php foreach ($nav_groups as $group) {
                        $visible_items = array_values(array_filter($group['items'], function ($item) {
                            return ACL::is_allowed($item['access']);
                        }));
                        if (!$visible_items) {
                            continue;
                        }
                        $is_active_group = false;
                        foreach ($visible_items as $item) {
                            if (strtolower(Router::$page_name) === strtolower($item['path'])) {
                                $is_active_group = true;
                                break;
                            }
                        }
                    ?>
                        <?php if (count($visible_items) === 1) { $item = $visible_items[0]; ?>
                            <li class="nav-item"><a class="nav-link <?php echo $is_active_group ? 'active' : ''; ?>" href="<?php print_link($item['path']); ?>"><i class="fa <?php echo xssafe($group['icon']); ?> nav-group-icon"></i><?php echo xssafe($item['label']); ?></a></li>
                        <?php } else { ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle <?php echo $is_active_group ? 'active' : ''; ?>" href="#" data-toggle="dropdown"><i class="fa <?php echo xssafe($group['icon']); ?> nav-group-icon"></i><?php echo xssafe($group['label']); ?></a>
                                <div class="dropdown-menu">
                                    <?php foreach ($visible_items as $item) { ?>
                                        <a class="dropdown-item <?php echo strtolower(Router::$page_name) === strtolower($item['path']) ? 'active' : ''; ?>" href="<?php print_link($item['path']); ?>"><?php echo xssafe($item['label']); ?></a>
                                    <?php } ?>
                                </div>
                            </li>
                        <?php } ?>
                    <?php } ?>
                </ul>
                <ul class="navbar-nav ml-auto account-navigation">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                            <span class="avatar-icon"><i class="fa fa-user"></i></span>
                            <span><?php echo xssafe((string) get_active_user('role', 'Staf')); ?> · <?php echo xssafe(ucwords((string) get_active_user('nama', 'Akun'))); ?></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="<?php print_link('account'); ?>"><i class="fa fa-user"></i> Akun saya</a>
                            <a class="dropdown-item" href="<?php print_link('index/logout?csrf_token=' . Csrf::$token); ?>"><i class="fa fa-sign-out"></i> Keluar</a>
                        </div>
                    </li>
                </ul>
            </div>
            <?php } ?>
        </div>
    </div>
