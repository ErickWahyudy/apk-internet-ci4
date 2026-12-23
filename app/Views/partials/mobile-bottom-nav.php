<?php
$roles = session()->get('roles') ?? [];
$isMahasiswa = in_array('mahasiswa', $roles);
$profileUrl = $isMahasiswa ? 'profile_mhs' : 'profile';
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
        transition: background-color .2s ease, border-color .2s ease;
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

    html[data-layout-mode="dark"] .mobile-nav-item:hover,
    html[data-bs-theme="dark"] .mobile-nav-item:hover {
        color: var(--vz-primary, #a5b4fc);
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
    <a href="<?= site_url('/') ?>" class="mobile-nav-item">
        <i class="mdi mdi-home-outline"></i>
        <span>Beranda</span>
    </a>

    <a href="<?= site_url('kalender') ?>" class="mobile-nav-item">
        <i class="mdi mdi-calendar-month-outline"></i>
        <span>Kalender</span>
    </a>

    <?php if (!$isMahasiswa): ?>
    <a href="<?= site_url('presensi_harian') ?>" class="mobile-nav-item">
        <div
            style="flex: 1; min-width: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; color: var(--vz-body-color, var(--vz-secondary-color, #64748b)); text-decoration: none; font-size: 10px; font-weight: 600; padding: 3px 0;">
            <img src="/assets/icon/face-id-logo.png" alt="Face ID" style="width: 50%; height: 50%;">
            <span>Presensi</span>
        </div>
    </a>
    <?php endif; ?>

    <a href="<?= site_url('berita_update') ?>" class="mobile-nav-item">
        <i class="mdi mdi-newspaper-variant-outline"></i>
        <span>Apps Info</span>
    </a>

    <a href="<?= site_url($profileUrl) ?>" class="mobile-nav-item">
        <i class="mdi mdi-account-edit-outline"></i>
        <span>Update Akun</span>
    </a>
</nav>