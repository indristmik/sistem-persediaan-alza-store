<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Owner</title>
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logos/alzalogo.png'); ?>" />
    <link rel="stylesheet" href="../assets/css/styles.min.css" />
</head>

<body>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <!-- Sidebar Start -->
        <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between">
                    <a href="<?= site_url('Admin/Dashboard'); ?>" class="text-nowrap logo-img">
                        <img src="<?= base_url('assets/images/logos/ALZA.png'); ?>" alt="ALZA.STORE" style="width: 180px; height: auto; margin-top: 15px;" />
                    </a>
                    <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                        <i class="ti ti-x fs-8"></i>
                    </div>
                </div>
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav scroll-sidebar" data-simplebar="">

                    <ul id="sidebarnav">

                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
                            <span class="hide-menu">HALAMAN UTAMA</span>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/Owner/Dashboard" aria-expanded="false">
                                <span>
                                    <iconify-icon
                                        icon="solar:home-smile-bold-duotone"
                                        class="fs-6">
                                    </iconify-icon>
                                </span>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>


                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
                            <span class="hide-menu">DATA PERSEDIAAN</span>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/Owner/StokMenipis" aria-expanded="false">
                                <span>
                                    <iconify-icon
                                        icon="solar:danger-triangle-bold-duotone"
                                        class="fs-6">
                                    </iconify-icon>
                                </span>
                                <span class="hide-menu">Stok Menipis</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/Owner/DataProduk" aria-expanded="false">
                                <span>
                                    <iconify-icon
                                        icon="solar:box-bold-duotone"
                                        class="fs-6">
                                    </iconify-icon>
                                </span>
                                <span class="hide-menu">Data Produk</span>
                            </a>
                        </li>


                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
                            <span class="hide-menu">TRANSAKSI</span>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/Owner/BarangMasuk" aria-expanded="false">
                                <span>
                                    <iconify-icon
                                        icon="solar:inbox-in-bold-duotone"
                                        class="fs-6">
                                    </iconify-icon>
                                </span>
                                <span class="hide-menu">Barang Masuk</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/Owner/BarangKeluar" aria-expanded="false">
                                <span>
                                    <iconify-icon
                                        icon="solar:box-minimalistic-bold-duotone"
                                        class="fs-6">
                                    </iconify-icon>
                                </span>
                                <span class="hide-menu">Barang Keluar</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/Owner/BarangRetur" aria-expanded="false">
                                <span>
                                    <iconify-icon
                                        icon="solar:refresh-square-bold-duotone"
                                        class="fs-6">
                                    </iconify-icon>
                                </span>
                                <span class="hide-menu">Barang Retur</span>
                            </a>
                        </li>


                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
                            <span class="hide-menu">MANAJEMEN</span>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/Owner/ManajemenUser" aria-expanded="false">
                                <span>
                                    <iconify-icon
                                        icon="solar:users-group-rounded-bold-duotone"
                                        class="fs-6">
                                    </iconify-icon>
                                </span>
                                <span class="hide-menu">Manajemen User</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/Owner/LaporanPersediaan" aria-expanded="false">
                                <span>
                                    <iconify-icon
                                        icon="solar:chart-square-bold-duotone"
                                        class="fs-6">
                                    </iconify-icon>
                                </span>
                                <span class="hide-menu">Laporan Persediaan</span>
                            </a>
                        </li>


                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
                            <span class="hide-menu">AUTENTIKASI</span>
                        </li>

                        <li class="sidebar-item">
                            <form action="<?= site_url('Logout') ?>" method="POST">
                                <?= csrf_field() ?>

                                <button type="submit"
                                    class="sidebar-link border-0 bg-transparent w-100 text-start">
                                    <span>
                                        <iconify-icon
                                            icon="solar:logout-3-bold-duotone"
                                            class="fs-6">
                                        </iconify-icon>
                                    </span>

                                    <span class="hide-menu">Keluar</span>
                                </button>
                            </form>
                        </li>

                    </ul>

                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!--  Sidebar End -->
        <!--  Main wrapper -->
        <div class="body-wrapper">
            <!--  Header Start -->
            <header class="app-header">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <ul class="navbar-nav">
                        <li class="nav-item d-block d-xl-none">
                            <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                                <i class="ti ti-menu-2"></i>
                            </a>
                        </li>
                    </ul>
                    <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
                        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                            <a href="#" target="_blank" class="btn btn-shopee d-inline-flex align-items-center gap-md-2 me-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4z" />
                                </svg>
                                <span class="d-none d-md-block">Shoope</span>
                            </a>

                            <a href="#" target="_blank" class="btn btn-lazada d-inline-flex align-items-center gap-md-2 me-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
                                </svg>
                                <span class="d-none d-md-block">Lazada</span>
                            </a>

                            <a href="#" target="_blank" class="btn btn-tiktok d-inline-flex align-items-center gap-md-2 me-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3z" />
                                </svg>
                                <span class="d-none d-md-block">Tik Tok Shop</span>
                            </a>
                            <li class="nav-item dropdown">
                                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <img src="../assets/images/profile/user-1.jpg" alt="" width="35" height="35" class="rounded-circle">
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                                    <div class="message-body">
                                        <a href="<?= site_url('Owner/ProfilSaya') ?>" class="d-flex align-items-center gap-2 dropdown-item">
                                            <i class="ti ti-user fs-6"></i>
                                            <p class="mb-0 fs-3">Profil Saya</p>
                                        </a>
                                        <form action="<?= site_url('Logout') ?>" method="POST" class="mx-3 mt-2">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-primary w-100">
                                                Keluar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>
            <!--  Header End -->
            <div class="starter-template">
                <?= $this->renderSection('content'); ?>
            </div>
        </div>
        <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
        <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
        <script src="../assets/libs/simplebar/dist/simplebar.js"></script>
        <script src="../assets/js/sidebarmenu.js"></script>
        <script src="../assets/js/app.min.js"></script>
        <script src="../assets/js/dashboard.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>
<style>
    .btn-shopee {
        background-color: #EE4D2D;
        border-color: #EE4D2D;
        color: #ffffff;
    }

    .btn-shopee:hover {
        background-color: #d73d1e;
        border-color: #d73d1e;
        color: #ffffff;
    }

    .btn-lazada {
        background-color: #0F146D;
        border-color: #0F146D;
        color: #ffffff;
    }

    .btn-lazada:hover {
        background-color: #0a0e52;
        border-color: #0a0e52;
        color: #ffffff;
    }

    .btn-tiktok {
        background-color: #010101;
        border-color: #010101;
        color: #ffffff;
    }

    .btn-tiktok:hover {
        background-color: #252525;
        border-color: #252525;
        color: #ffffff;
    }
</style>

</html>