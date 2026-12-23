<?php
$account_type = session()->get('account_type');
$isAdmin = ($account_type === 'admin');
$isTeknisi = ($account_type === 'teknisi');
$isPelanggan = ($account_type === 'pelanggan');
?>
<!--========== App Menu ==========-->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="/admin/home" class="logo logo-dark">
            <span class="logo-sm">
                <img src="/assets/images/sso-logo.png" alt="Logo" height="45">
            </span>
            <span class="logo-lg">
                <img src="/assets/images/sso-logo.png" alt="Logo" height="45">
            </span>
        </a>
        <a href="/admin/home" class="logo logo-light">
            <span class="logo-sm">
                <img src="/assets/images/sso-logo.png" alt="Logo" height="45">
            </span>
            <span class="logo-lg">
                <img src="/assets/images/sso-logo.png" alt="Logo" height="45">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>
            <ul class="navbar-nav" id="navbar-nav">

                <!-- BERANDA -->
                <li class="menu-title">
                    <span>Beranda</span>
                </li>

                <?php if ($isAdmin): ?>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="/admin/home">
                        <i class="mdi mdi-speedometer"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <?php elseif ($isPelanggan): ?>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="/pelanggan/home">
                        <i class="mdi mdi-speedometer"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <?php elseif ($isTeknisi): ?>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="/teknisi/home">
                        <i class="mdi mdi-speedometer"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="/">
                        <i class="mdi mdi-speedometer"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <?php endif; ?>

                <!-- ADMINISTRATOR -->
                <?php if ($isAdmin): ?>
                <li class="menu-title">
                    <i class="ri-more-fill"></i>
                    <span>ADMINISTRATOR</span>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarAdminInternet" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="sidebarAdminInternet">
                        <i class="mdi mdi-shield-account"></i>
                        <span>Manajemen</span>
                    </a>

                    <div class="collapse menu-dropdown" id="sidebarAdminInternet">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="/internet/admin/paket" class="nav-link menu-link">
                                    <i class="mdi mdi-wifi"></i>
                                    <span>Data Paket Internet</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/internet/admin/pelanggan" class="nav-link menu-link">
                                    <i class="mdi mdi-account-group-outline"></i>
                                    <span>Data Pelanggan</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="/internet/admin/tagihan/buat" class="nav-link menu-link">
                                    <i class="mdi mdi-file-document-plus-outline"></i>
                                    <span>Buat Tagihan Baru</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="/internet/admin/tagihan-bulanan" class="nav-link menu-link">
                                    <i class="mdi mdi-file-document-outline"></i>
                                    <span>Manajemen Tagihan</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/internet/admin/tagihan-lunas" class="nav-link menu-link">
                                    <i class="mdi mdi-file-document-check-outline"></i>
                                    <span>Tagihan Lunas</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="/internet/admin/tagihan/konfirmasi" class="nav-link menu-link">
                                    <i class="mdi mdi-check-circle-outline"></i>
                                    <span>Konfirmasi Pembayaran Tagihan</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="/internet/admin/tagihan-lain" class="nav-link menu-link">
                                    <i class="mdi mdi-receipt-text-outline"></i>
                                    <span>Manajemen Tagihan Lain</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="/internet/admin/pengeluaran" class="nav-link menu-link">
                                    <i class="mdi mdi-cash-minus"></i>
                                    <span>Manajemen Pengeluaran</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="/internet/admin/laporan" class="nav-link menu-link">
                                    <i class="mdi mdi-chart-box-outline"></i>
                                    <span>Laporan</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="/internet/admin/informasi" class="nav-link menu-link">
                                    <i class="mdi mdi-information-outline"></i>
                                    <span>Informasi</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarAdminInternet" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="sidebarAdminInternet">
                        <i class="mdi mdi-shield-account"></i>
                        <span>Manajemen</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarAdminInternet">
                        <ul class="nav nav-sm flex-column">

                            <li class="nav-item">
                                <a href="/internet/admin/informasi" class="nav-link menu-link">
                                    <i class="mdi mdi-information-outline"></i>
                                    <span>Informasi</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="/internet/admin/feedback" class="nav-link menu-link">
                                    <i class="mdi mdi-message-text-outline"></i>
                                    <span>Feedback</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="/internet/admin/email" class="nav-link menu-link">
                                    <i class="mdi mdi-email-outline"></i>
                                    <span>Email</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>
                <?php endif; ?>

                <!-- MENU PELANGGAN -->
                <?php if ($isPelanggan): ?>
                <li class=" menu-title">
                    <i class="ri-more-fill"></i>
                    <span>LAYANAN PELANGGAN</span>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="/internet/pelanggan/tagihan">
                        <i class="mdi mdi-file-document-outline"></i>
                        <span>Daftar Tagihan Saya</span>
                    </a>
                </li>
                <?php endif; ?>

                <!-- MENU TEKNISI -->
                <?php if ($isTeknisi): ?>
                <li class="menu-title">
                    <i class="ri-more-fill"></i>
                    <span>TEKNISI</span>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="/teknisi/home">
                        <i class="mdi mdi-tools"></i>
                        <span>Dashboard Teknisi</span>
                    </a>
                </li>
                <?php endif; ?>

                <!-- PENGATURAN -->
                <li class="menu-title">
                    <i class="ri-more-fill"></i>
                    <span>Pengaturan</span>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="/profile">
                        <i class="mdi mdi-account-cog-outline"></i>
                        <span>Profil Pengguna</span>
                    </a>
                </li>

                <!-- FAQ -->
                <li class="nav-item">
                    <a class="nav-link menu-link" href="/pages-faqs">
                        <i class="mdi mdi-help-circle"></i>
                        <span>Pusat Bantuan</span>
                    </a>
                </li>

                <!-- LOGOUT -->
                <li class="nav-item">
                    <a class="nav-link menu-link" href="/logout">
                        <i class="mdi mdi-logout"></i>
                        <span>Keluar dari Aplikasi</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>

    <div class="sidebar-background"></div>
</div>

<!-- Left Sidebar End -->
<!-- Vertical Overlay -->
<div class="vertical-overlay"></div>