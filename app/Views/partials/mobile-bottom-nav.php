<?php
$account_type = session()->get('account_type');
$isAdmin = ($account_type === 'admin');
$isTeknisi = ($account_type === 'teknisi');
$isPelanggan = ($account_type === 'pelanggan');
$dashboardUrl = $isAdmin ? 'admin-home' : ($isPelanggan ? 'pelanggan-home' : ($isTeknisi ? 'teknisi-home' : '/'));
?>
<style>
.mobile-bottom-nav {
    display: none;
}

@media (max-width: 767.98px) {
    body {
        padding-bottom: calc(78px + env(safe-area-inset-bottom));
    }

    .mobile-bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 1050;
        display: flex;
        align-items: center;
        justify-content: space-around;
        padding: 9px 4px calc(9px + env(safe-area-inset-bottom));
        background: var(--vz-card-bg, var(--vz-body-bg, #fff));
        border-top: 1px solid var(--vz-border-color, #e9edf3);
        box-shadow: 0 -4px 18px rgba(15, 23, 42, .08);
    }

    .mobile-nav-item {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        color: var(--vz-body-color, var(--vz-secondary-color, #64748b));
        text-decoration: none;
        font-size: 10px;
        font-weight: 600;
        padding: 3px 0;
        transition: color .2s ease;
        -webkit-tap-highlight-color: transparent;
    }

    .mobile-nav-item i {
        font-size: 23px;
        line-height: 1.2;
    }

    .mobile-nav-item:hover,
    .mobile-nav-item:focus {
        color: var(--vz-primary, #4f46e5);
    }

    .mobile-nav-item:active {
        transform: scale(.96);
    }

    .mobile-nav-logout,
    .mobile-nav-logout:hover,
    .mobile-nav-logout:focus {
        color: #dc3545;
    }

    html[data-layout-mode="dark"] .mobile-bottom-nav,
    body[data-layout-mode="dark"] .mobile-bottom-nav,
    html[data-bs-theme="dark"] .mobile-bottom-nav,
    body[data-bs-theme="dark"] .mobile-bottom-nav {
        background: var(--vz-card-bg, #212529);
        border-top-color: var(--vz-border-color, #343a40);
        box-shadow: 0 -4px 18px rgba(0, 0, 0, .25);
    }

    html[data-layout-mode="dark"] .mobile-nav-item,
    body[data-layout-mode="dark"] .mobile-nav-item,
    html[data-bs-theme="dark"] .mobile-nav-item,
    body[data-bs-theme="dark"] .mobile-nav-item {
        color: var(--vz-body-color, #ced4da);
    }

    html[data-layout-mode="dark"] .mobile-nav-logout,
    html[data-bs-theme="dark"] .mobile-nav-logout {
        color: #ff6b78;
    }
}

@media (min-width: 768px) {
    body {
        padding-bottom: 0;
    }
}
</style>
<nav class="mobile-bottom-nav">
    <a href="<?= site_url($dashboardUrl) ?>" class="mobile-nav-item">
        <i class="mdi mdi-home-outline"></i>
        <span>Dashboard</span>
    </a>
    <?php if ($isAdmin): ?>
    <a href="<?= site_url('admin-pelanggan') ?>" class="mobile-nav-item">
        <i class="mdi mdi-account-group-outline"></i>
        <span>Pelanggan</span>
    </a>
    <a href="<?= site_url('admin-tagihan-bulanan') ?>" class="mobile-nav-item">
        <i class="mdi mdi-file-document-outline"></i>
        <span>Tagihan</span>
    </a>
    <a href="<?= site_url('admin-maps') ?>" class="mobile-nav-item">
        <i class="mdi mdi-map-marker-radius"></i>
        <span>Peta</span>
    </a>
    <?php elseif ($isPelanggan): ?>
    <a href="<?= site_url('internet/pelanggan/tagihan') ?>" class="mobile-nav-item">
        <i class="mdi mdi-file-document-outline"></i>
        <span>Tagihan Saya</span>
    </a>
    <?php elseif ($isTeknisi): ?>
    <a href="<?= site_url('teknisi/home') ?>" class="mobile-nav-item">
        <i class="mdi mdi-tools"></i>
        <span>Panel Teknisi</span>
    </a>
    <?php endif; ?>
    <a href="<?= site_url($isPelanggan ? 'profile' : 'profile') ?>" class="mobile-nav-item">
        <i class="mdi mdi-account-outline"></i>
        <span>Profil</span>
    </a>
    <a href="<?= site_url('logout') ?>" class="mobile-nav-item mobile-nav-logout">
        <i class="mdi mdi-logout"></i>
        <span>Keluar</span>
    </a>
</nav>