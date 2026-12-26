<header id="page-topbar">
    <div class="layout-width">
        <div class="navbar-header">
            <div class="d-flex">
                <!-- LOGO -->
                <div class="navbar-brand-box horizontal-logo">
                    <a href="" class="logo logo-dark">
                        <span class="logo-sm">
                            <img src="/assets/images/logo-sm.png" alt="" height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="/assets/images/kassandra-logo-wifi.png" alt="" height="65">
                        </span>
                    </a>

                    <a href="" class="logo logo-light">
                        <span class="logo-sm">
                            <img src="/assets/images/logo-sm.png" alt="" height="22">
                        </span>
                        <span class="logo-lg">
                            <img src="/assets/images/kassandra-logo-wifi.png" alt="" height="65">
                        </span>
                    </a>
                </div>

                <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger"
                    id="topnav-hamburger-icon">
                    <span class="hamburger-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>

                <!-- App Search-->
                <form class="app-search d-none d-md-block">
                    <div class="position-relative">
                        <!-- <input type="text" class="form-control" placeholder="Search..." autocomplete="off"
                            id="search-options" value=""> -->
                        <!-- <span class="mdi mdi-magnify search-widget-icon"></span>
                        <span class="mdi mdi-close-circle search-widget-icon search-widget-icon-close d-none"
                            id="search-close-options"></span> -->
                    </div>
                </form>
            </div>

            <div class="d-flex align-items-center">
                <!-- Google Translate -->
                <?= $this->include('partials/translate') ?>
                <div class="dropdown d-md-none topbar-head-dropdown header-item">
                    <!-- <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
                        id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false">
                        <i class="bx bx-search fs-22"></i>
                    </button> -->

                </div>

                <div class="dropdown ms-1 topbar-head-dropdown header-item">
                    <!-- <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img id="header-lang-img" src="/assets/images/flags/id.svg" alt="Header Language" height="20"
                            class="rounded">
                    </button> -->
                    <div class="dropdown-menu dropdown-menu-end">

                        <!-- item -->
                        <!-- <a href="javascript:void(0);" class="dropdown-item notify-item language py-2" data-lang="id"
                            title="Indonesia">
                            <img src="/assets/images/flags/id.svg" alt="user-image" class="me-2 rounded" height="18">
                            <span class="align-middle">Indonesia</span>
                        </a> -->

                        <!-- item-->
                        <!-- <a href="javascript:void(0);" class="dropdown-item notify-item language" data-lang="en"
                            title="English">
                            <img src="/assets/images/flags/us.svg" alt="user-image" class="me-2 rounded" height="18">
                            <span class="align-middle">English</span>
                        </a> -->

                        <!-- item-->
                        <!-- <a href="javascript:void(0);" class="dropdown-item notify-item language" data-lang="ar"
                            title="Arabic">
                            <img src="/assets/images/flags/ae.svg" alt="user-image" class="me-2 rounded" height="18">
                            <span class="align-middle">Arabic</span>
                        </a> -->

                        <!-- item -->
                        <!-- <a href="javascript:void(0);" class="dropdown-item notify-item language" data-lang="jawa"
                            title="Javanese">
                            <img src="/assets/images/flags/jawa.ico" alt="user-image" class="me-2 rounded" height="18">
                            <span class="align-middle">Javanese</span>
                        </a> -->

                    </div>
                </div>

                <div class="dropdown topbar-head-dropdown ms-1 header-item" id="notificationDropdown">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
                        id="page-header-notifications-dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                        aria-haspopup="true" aria-expanded="false">
                        <i class='bx bx-bell fs-22'></i>

                        <span id="notifBadge"
                            class="position-absolute topbar-badge fs-10 translate-middle badge rounded-pill bg-danger d-none">
                            <span id="notifBadgeCount">0</span>
                            <span class="visually-hidden">unread messages</span>
                        </span>
                    </button>

                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                        aria-labelledby="page-header-notifications-dropdown">

                        <div class="dropdown-head bg-primary bg-pattern rounded-top">
                            <div class="p-3">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h6 class="m-0 fs-16 fw-semibold text-white">Notifikasi</h6>
                                    </div>
                                    <div class="col-auto dropdown-tabs">
                                        <span id="notifNewText" class="badge bg-light-subtle text-body fs-13">0
                                            baru</span>
                                    </div>
                                </div>
                            </div>

                            <div class="px-2 pt-2">
                                <ul class="nav nav-tabs dropdown-tabs nav-tabs-custom" data-dropdown-tabs="true"
                                    id="notificationItemsTab" role="tablist">
                                    <li class="nav-item waves-effect waves-light">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#all-noti-tab" role="tab"
                                            aria-selected="true">
                                            Semua (<span id="notifAllCount">0</span>)
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="tab-content position-relative" id="">
                            <div class="tab-pane fade show active py-2 ps-2" id="all-noti-tab" role="tabpanel">
                                <div data-simplebar style="max-height: 300px;" class="pe-2">
                                    <div id="notificationList"></div>
                                    <div id="notificationLoading" class="px-2 py-2 text-muted small d-none">Memuat
                                        notifikasi...</div>
                                    <div id="notificationEmpty" class="d-none">
                                        <div class="text-center">
                                            <img src="/assets/images/svg/bell.svg" trigger="loop"
                                                colors="primary:#adb5bd,secondary:#dee2e6"
                                                style="width:120px;height:120px">
                                            </img>
                                            <p class="mb-0">Tidak ada notifikasi</p>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dropdown ms-1 header-item topbar-search-dropdown">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
                        id="page-header-search-dropdown" data-bs-toggle="dropdown"
                        onclick="window.location.href='kalender'" aria-haspopup="true" aria-expanded="false"
                        title="Kalender">
                        <i class='bx bx-calendar fs-22'></i>
                    </button>
                </div>

                <div class="ms-1 header-item d-none d-sm-flex">
                    <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
                        data-toggle="fullscreen" title="Fullscreen">
                        <i class='bx bx-fullscreen fs-22'></i>
                    </button>
                </div>

                <div class="ms-1 header-item d-none d-sm-flex">
                    <button type="button"
                        class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle light-dark-mode"
                        title="Dark Mode">
                        <i class='bx bx-moon fs-22'></i>
                    </button>
                </div>

                <div class="dropdown ms-sm-3 header-item topbar-user">
                    <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <span class="d-flex align-items-center">
                            <?php if ($pic = session()->get('pic')): ?>
                            <img class="rounded-circle header-profile-user"
                                src="<?= site_url('profile/foto') ?>?t=<?= time() ?>" alt="Header Avatar"
                                onerror="this.onerror=null;this.src='<?= base_url('assets/images/no_images.png') ?>';">
                            <?php elseif ($googlePic = session()->get('google_picture')): ?>
                            <img class="rounded-circle header-profile-user" src="<?= esc($googlePic) ?>"
                                alt="Header Avatar">
                            <?php elseif ($nim = session()->get('nim')): ?>
                            <img class="rounded-circle header-profile-user"
                                src="https://simtik.umpo.ac.id/apps/poto/<?= esc($nim) ?>.jpg" alt="Header Avatar"
                                onerror="this.style.display='none'; document.getElementById('avatar-initial1').style.display='flex';">
                            <div id="avatar-initial1"
                                class="avatar-title bg-primary-subtle text-primary rounded-circle fs-2 overflow-hidden"
                                style="width:40px;height:40px;display:none;align-items:center;justify-content:center;">
                                <?= esc(substr((string) session()->get('first_name'), 0, 1) . substr((string) session()->get('last_name'), 0, 1)) ?>
                            </div>

                            <?php else: ?>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-primary-subtle text-primary rounded-circle fs-2">
                                    <?= esc(substr(session()->get('first_name'), 0, 1) . substr(session()->get('last_name'), 0, 1)) ?>
                                </span>
                            </div>
                            <?php endif; ?>

                            <span class="text-start ms-xl-2" data-key="t-hola-user">
                                <span class="d-none d-xl-inline-block ms-1 fw-semibold user-name-text">
                                    <?= session('gelar_depan') ?> <?= session('first_name') ?>
                                    <?= session('last_name') ?> <?= session('gelar_belakang') ?>
                                </span>
                                <span class="d-none d-xl-block ms-1 fs-13 user-name-sub-text"
                                    data-key="t-status-pegawai"><?= session('nama_status2') ?></span>
                            </span>
                        </span>

                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->
                        <h6 class="dropdown-header">Halo <?= session('first_name') ?> !</h6>
                        <a class="dropdown-item" href="/"><i
                                class="mdi mdi-view-dashboard text-muted fs-16 align-middle me-1"></i> <span
                                class="align-middle" data-key="t-dashboards">Dashboard</span></a>
                        <a class="dropdown-item" href="kalender"><i
                                class="mdi mdi-calendar-check-outline text-muted fs-16 align-middle me-1"></i>
                            <span class="align-middle" data-key="t-kalender">Kalender</span></a>
                        <a class="dropdown-item" href="pages-faqs"><i
                                class="mdi mdi-lifebuoy text-muted fs-16 align-middle me-1"></i> <span
                                class="align-middle" data-key="t-faq">Faq</span></a>

                        <?php if (in_array('/administrator', session()->get('roles')) || in_array('dosen', session()->get('roles')) || in_array('karyawan', session()->get('roles'))): ?>
                        <a class="dropdown-item" href="profile"><i
                                class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span
                                class="align-middle" data-key="t-akun-profil">Profil</span></a>
                        <?php endif; ?>

                        <?php if (in_array('/administrator', session()->get('roles')) || in_array('/admin_sso', session()->get('roles'))): ?>
                        <a class="dropdown-item" href="log_login"><i
                                class="mdi mdi-history text-muted fs-16 align-middle me-1"></i> <span
                                class="align-middle" data-key="t-log-login">Log Login All user</span></a>
                        <?php endif; ?>

                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="<?= base_url('logout') ?>"><i
                                class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span
                                class="align-middle" data-key="t-keluar">Keluar</span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    id="NotificationModalbtn-close"></button>
            </div>
            <div class="modal-body">
                <div class="mt-2 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                    <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                        <h4>Are you sure ?</h4>
                        <p class="text-muted mx-4 mb-0">Are you sure you want to remove this Notification ?</p>
                    </div>
                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn w-sm btn-danger" id="delete-notification">Yes, Delete It!</button>
                </div>
            </div>

        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->