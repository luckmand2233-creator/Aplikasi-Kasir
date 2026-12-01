        <?php
        $page_id = null;
        $comp_model = new SharedController();
        ?>
        <div  class=" py-5">
            <div class="container">
                <div class="row ">
                    <div class="col-md-8 comp-grid">
                        <div class="">
                            <div class="fadeIn animated mb-4">
                                <div class="text-capitalize">
                                    <h2 class="text-capitalize">Welcome To <?php echo SITE_NAME; ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 comp-grid">
                        <?php $this::display_page_errors(); ?>
                        <div class="bg-light p-3 animated fadeIn page-content text-center">
                            <h4>Masuk ke akun Toko Gerabah</h4>
                            <p class="text-muted">Login melalui satu halaman agar role akun dapat dipilih dengan benar.</p>
                            <a class="btn btn-primary btn-block" href="<?php print_link('index/login'); ?>">
                                Login <i class="fa fa-key"></i>
                            </a>
                            <hr />
                            <p class="mb-2">Belum punya akun?</p>
                            <a href="<?php print_link('index/register'); ?>" class="btn btn-success">
                                Register <i class="fa fa-user"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
