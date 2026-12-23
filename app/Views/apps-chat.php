<?php
// Atur zona waktu default ke WIB
date_default_timezone_set('Asia/Jakarta');
?>
<?= $this->include('partials/main') ?>

<head>
    <?= view('partials/title-meta', ['title' => 'Chat']) ?>

    <!-- glightbox css -->
    <link rel="stylesheet" href="/assets/libs/glightbox/css/glightbox.min.css">

    <?= $this->include('partials/head-css') ?>

    <!-- Tambahkan meta tag untuk CSRF token -->
    <meta name="csrf-token-name" content="<?= csrf_token() ?>">
    <meta name="csrf-token-hash" content="<?= csrf_hash() ?>">

    <!-- Tambahkan CSS Kustom untuk Styling Pesan dan Formulir -->
    <style>
    /* Kontainer untuk percakapan */
    .chat-conversation-list {
        display: flex;
        flex-direction: column;
    }

    /* Styling untuk pesan yang dikirim oleh pengguna (Anda) */
    .message-sent {
        background-color: #d4edda;
        /* Hijau muda */
        align-self: flex-end;
        border-radius: 15px 15px 0 15px;
        padding: 10px 15px;
        margin-bottom: 10px;
        max-width: 70%;
        position: relative;
        color: #155724;
        display: flex;
        flex-direction: column;
    }

    /* Styling untuk pesan yang diterima dari pengguna lain */
    .message-received {
        background-color: #ffffff;
        /* Putih */
        align-self: flex-start;
        border-radius: 15px 15px 15px 0;
        padding: 10px 15px;
        margin-bottom: 10px;
        max-width: 70%;
        position: relative;
        color: #000000;
        display: flex;
        flex-direction: column;
    }

    /* Avatar gambar */
    .chat-avatar img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
    }

    /* Nama pengguna pada pesan */
    .conversation-name {
        font-weight: bold;
        margin-bottom: 5px;
    }

    /* Waktu pesan */
    .chat-time {
        font-size: 0.8rem;
        color: #6c757d;
        align-self: flex-end;
        margin-top: 5px;
    }

    /* Pesan aktif untuk sent */
    .conversation-list-item.message-sent {
        display: flex;
        justify-content: flex-end;
        align-items: flex-start;
    }

    /* Pesan aktif untuk received */
    .conversation-list-item.message-received {
        display: flex;
        justify-content: flex-start;
        align-items: flex-start;
    }

    /* Avatar pada pesan sent */
    .conversation-list-item.message-sent .chat-avatar {
        margin-left: 10px;
    }

    /* Avatar pada pesan received */
    .conversation-list-item.message-received .chat-avatar {
        margin-right: 10px;
    }

    /* Styling untuk Formulir Pengiriman Pesan */
    .chat-input-section {
        background-color: #f8f9fa;
        border-top: 1px solid #dee2e6;
        padding: 15px 20px;
    }

    .chat-input-feedback {
        color: #dc3545;
        /* Warna merah untuk feedback */
        display: none;
        /* Sembunyikan secara default */
    }

    /* Memperlebar Input dan Membuatnya Lebih Responsif */
    .chat-input {
        border-radius: 25px;
        padding: 12px 20px;
        height: auto;
        min-height: 50px;
        width: 100%;
    }

    /* Tombol Kirim */
    .chat-send {
        border-radius: 50%;
        width: 50px;
        height: 50px;
        padding: 0;
    }

    /* Responsif untuk Formulir */
    @media (max-width: 575.98px) {
        .chat-send {
            width: 40px;
            height: 40px;
        }

        .chat-input {
            padding: 10px 15px;
        }
    }
    </style>
</head>


<body>
    <!-- Begin page -->
    <div id="layout-wrapper">
        <?= $this->include('partials/menu') ?>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <div class="chat-wrapper d-lg-flex gap-1 mx-n4 mt-n4 p-1">
                        <!-- Chat Sidebar -->
                        <div class="chat-leftsidebar">
                            <div class="px-4 pt-4 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="flex-grow-1">
                                        <h5 class="mb-4">Chats</h5>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="bottom"
                                            title="Add Contact">
                                            <!-- Button trigger modal (Implement modal if needed) -->
                                            <button type="button" class="btn btn-soft-info btn-sm">
                                                <i class="ri-add-line align-bottom"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="search-box">
                                    <input type="text" class="form-control bg-light border-light"
                                        placeholder="Search here...">
                                    <i class="ri-search-2-line search-icon"></i>
                                </div>
                            </div> <!-- .p-4 -->

                            <ul class="nav nav-tabs nav-tabs-custom nav-success nav-justified" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#chats" role="tab">
                                        Chats
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#contacts" role="tab">
                                        Contacts
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content text-muted">
                                <!-- Chats Tab -->
                                <div class="tab-pane" id="chats" role="tabpanel">
                                    <div class="chat-room-list pt-3" data-simplebar>
                                        <div class="d-flex align-items-center px-4 mb-2">
                                            <div class="flex-grow-1">
                                                <h4 class="mb-0 fs-11 text-muted text-uppercase">Direct Messages</h4>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <div data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                    data-bs-placement="bottom" title="New Message">
                                                    <!-- Button trigger modal (Implement modal if needed) -->
                                                    <button type="button" class="btn btn-soft-info btn-sm shadow-none">
                                                        <i class="ri-add-line align-bottom"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="chat-message-list">
                                            <ul class="list-unstyled chat-list chat-user-list" id="userList">
                                                <!-- Chat users akan dimuat secara dinamis di sini -->
                                            </ul>
                                        </div>

                                        <div class="d-flex align-items-center px-4 mt-4 pt-2 mb-2">
                                            <div class="flex-grow-1">
                                                <h4 class="mb-0 fs-11 text-muted text-uppercase">Channels</h4>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <div data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                    data-bs-placement="bottom" title="Create group">
                                                    <!-- Button trigger modal (Implement modal if needed) -->
                                                    <button type="button" class="btn btn-soft-success btn-sm">
                                                        <i class="ri-add-line align-bottom"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="chat-message-list">
                                            <ul class="list-unstyled chat-list chat-user-list mb-0" id="channelList">
                                                <!-- Channels akan dimuat secara dinamis di sini -->
                                            </ul>
                                        </div>
                                        <!-- End chat-message-list -->
                                    </div>
                                </div>
                                <!-- End Chats Tab -->

                                <!-- Contacts Tab -->
                                <div class="tab-pane active" id="contacts" role="tabpanel">
                                    <div class="chat-room-list pt-3" data-simplebar>
                                        <ul class="list-unstyled chat-list contact-list" id="contactsList">
                                            <!-- Contacts akan dimuat secara dinamis di sini -->
                                        </ul>
                                    </div>
                                </div>
                                <!-- End Contacts Tab -->
                            </div>
                            <!-- end tab contact -->
                        </div>
                        <!-- end chat leftsidebar -->

                        <!-- Start User chat -->
                        <div class="user-chat w-100 overflow-hidden">
                            <div class="chat-content d-lg-flex">
                                <!-- start chat conversation section -->
                                <div class="w-100 overflow-hidden position-relative">
                                    <!-- conversation user -->
                                    <div class="position-relative">
                                        <div class="position-relative" id="users-chat">
                                            <!-- Chat Topbar -->
                                            <div class="p-3 user-chat-topbar">
                                                <div class="row align-items-center">
                                                    <div class="col-sm-4 col-8">
                                                        <div class="d-flex align-items-center">
                                                            <div class="flex-shrink-0 d-block d-lg-none me-3">
                                                                <a href="javascript: void(0);"
                                                                    class="user-chat-remove fs-18 p-1"><i
                                                                        class="ri-arrow-left-s-line align-bottom"></i></a>
                                                            </div>
                                                            <div class="flex-grow-1 overflow-hidden">
                                                                <div class="d-flex align-items-center">
                                                                    <div
                                                                        class="flex-shrink-0 chat-user-img align-self-center me-3 ms-0">
                                                                        <img src="/assets/images/widget-img.png"
                                                                            class="rounded-circle avatar-xs"
                                                                            alt="Select a Contact">
                                                                        <span class="user-status"></span>
                                                                    </div>
                                                                    <div class="flex-grow-1 overflow-hidden">
                                                                        <h5 class="text-truncate mb-0 fs-16"><a
                                                                                class="text-reset username"
                                                                                data-bs-toggle="offcanvas"
                                                                                href="#userProfileCanvasExample"
                                                                                aria-controls="userProfileCanvasExample">Select
                                                                                a Contact</a></h5>
                                                                        <p
                                                                            class="text-truncate text-muted fs-14 mb-0 userStatus">
                                                                            <small>Select a contact to start
                                                                                chatting</small>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-8 col-4">
                                                        <ul class="list-inline user-chat-nav text-end mb-0">
                                                            <li class="list-inline-item m-0">
                                                                <div class="dropdown">
                                                                    <button class="btn btn-ghost-secondary btn-icon"
                                                                        type="button" data-bs-toggle="dropdown"
                                                                        aria-haspopup="true" aria-expanded="false">
                                                                        <i data-feather="search" class="icon-sm"></i>
                                                                    </button>
                                                                    <div
                                                                        class="dropdown-menu p-0 dropdown-menu-end dropdown-menu-lg">
                                                                        <div class="p-2">
                                                                            <div class="search-box">
                                                                                <input type="text"
                                                                                    class="form-control bg-light border-light"
                                                                                    placeholder="Search here..."
                                                                                    onkeyup="searchMessages()"
                                                                                    id="searchMessage">
                                                                                <i
                                                                                    class="ri-search-2-line search-icon"></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </li>

                                                            <li class="list-inline-item d-none d-lg-inline-block m-0">
                                                                <button type="button"
                                                                    class="btn btn-ghost-secondary btn-icon"
                                                                    data-bs-toggle="offcanvas"
                                                                    data-bs-target="#userProfileCanvasExample"
                                                                    aria-controls="userProfileCanvasExample">
                                                                    <i data-feather="info" class="icon-sm"></i>
                                                                </button>
                                                            </li>

                                                            <li class="list-inline-item m-0">
                                                                <div class="dropdown">
                                                                    <button class="btn btn-ghost-secondary btn-icon"
                                                                        type="button" data-bs-toggle="dropdown"
                                                                        aria-haspopup="true" aria-expanded="false">
                                                                        <i data-feather="more-vertical"
                                                                            class="icon-sm"></i>
                                                                    </button>
                                                                    <div class="dropdown-menu dropdown-menu-end">
                                                                        <a class="dropdown-item d-block d-lg-none user-profile-show"
                                                                            href="#"><i
                                                                                class="ri-user-2-fill align-bottom text-muted me-2"></i>
                                                                            View Profile</a>
                                                                        <a class="dropdown-item" href="#"><i
                                                                                class="ri-inbox-archive-line align-bottom text-muted me-2"></i>
                                                                            Archive</a>
                                                                        <a class="dropdown-item" href="#"><i
                                                                                class="ri-mic-off-line align-bottom text-muted me-2"></i>
                                                                            Muted</a>
                                                                        <a class="dropdown-item" href="#"><i
                                                                                class="ri-delete-bin-5-line align-bottom text-muted me-2"></i>
                                                                            Delete</a>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end chat user head -->

                                            <!-- Chat Conversation -->
                                            <div class="chat-conversation p-3 p-lg-4" id="chat-conversation"
                                                data-simplebar>
                                                <ul class="list-unstyled chat-conversation-list"
                                                    id="users-conversation">
                                                    <!-- Messages akan dimuat secara dinamis di sini -->
                                                </ul>
                                                <!-- end chat-conversation-list -->
                                            </div>
                                            <!-- End Chat Conversation -->

                                            <div class="alert alert-warning alert-dismissible copyclipboard-alert px-4 fade show "
                                                id="copyClipBoard" role="alert">
                                                Message copied
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Chat Input Section -->
                                    <div class="chat-input-section p-3 p-lg-4">
                                        <form id="chatinput-form" enctype="multipart/form-data">
                                            <?= csrf_field() ?>
                                            <div class="row g-0 align-items-center">
                                                <div class="col-auto">
                                                    <div class="chat-input-links me-2">
                                                        <div class="links-list-item">
                                                            <button type="button"
                                                                class="btn btn-link text-decoration-none emoji-btn"
                                                                id="emoji-btn">
                                                                <i class="bx bx-smile align-middle"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col">
                                                    <div class="chat-input-feedback">
                                                        Please Enter a Message
                                                    </div>
                                                    <input type="text"
                                                        class="form-control chat-input bg-light border-light"
                                                        id="chat-input" placeholder="Type your message..."
                                                        autocomplete="off">
                                                </div>
                                                <div class="col-auto">
                                                    <div class="chat-input-links ms-2">
                                                        <div class="links-list-item">
                                                            <button type="submit"
                                                                class="btn btn-info chat-send waves-effect waves-light">
                                                                <i class="ri-send-plane-2-fill align-bottom"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- End Chat Input Section -->

                                    <div class="replyCard">
                                        <div class="card mb-0">
                                            <div class="card-body py-3">
                                                <div class="replymessage-block mb-0 d-flex align-items-start">
                                                    <div class="flex-grow-1">
                                                        <h5 class="conversation-name"></h5>
                                                        <p class="mb-0"></p>
                                                    </div>
                                                    <div class="flex-shrink-0">
                                                        <button type="button" id="close_toggle"
                                                            class="btn btn-sm btn-link mt-n2 me-n3 fs-18">
                                                            <i class="bx bx-x align-middle"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end chat-conversation-section -->
                            </div>
                        </div>
                        <!-- end User chat -->
                    </div>
                    <!-- end chat-wrapper -->
                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <?= $this->include('partials/footer') ?>
        </div>
        <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->

    <!-- User Profile Offcanvas (Implement if needed) -->
    <div class="offcanvas offcanvas-end border-0" tabindex="-1" id="userProfileCanvasExample">
        <!--end offcanvas-header-->
        <div class="offcanvas-body profile-offcanvas p-0">
            <div class="team-cover">
                <img src="/assets/images/small/img-9.jpg" alt="" class="img-fluid" />
            </div>
            <div class="p-1 pb-4 pt-0">
                <div class="team-settings">
                    <div class="row g-0">
                        <div class="col">
                            <div class="btn nav-btn">
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                                    aria-label="Close"></button>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="user-chat-nav d-flex">
                                <button type="button" class="btn nav-btn favourite-btn active">
                                    <i class="ri-star-fill"></i>
                                </button>

                                <div class="dropdown">
                                    <a class="btn nav-btn" href="javascript:void(0);" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="ri-more-2-fill"></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="javascript:void(0);"><i
                                                    class="ri-inbox-archive-line align-bottom text-muted me-2"></i>Archive</a>
                                        </li>
                                        <li><a class="dropdown-item" href="javascript:void(0);"><i
                                                    class="ri-mic-off-line align-bottom text-muted me-2"></i>Muted</a>
                                        </li>
                                        <li><a class="dropdown-item" href="javascript:void(0);"><i
                                                    class="ri-delete-bin-line align-bottom text-muted me-2"></i>Delete</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>
            <div class="p-3 text-center">
                <img src="/assets/images/users/avatar-2.jpg" alt=""
                    class="avatar-lg img-thumbnail rounded-circle mx-auto profile-img">
                <div class="mt-3">
                    <h5 class="fs-16 mb-1"><a href="javascript:void(0);" class="link-primary username">Lisa Parker</a>
                    </h5>
                    <p class="text-muted"><i
                            class="ri-checkbox-blank-circle-fill me-1 align-bottom text-success"></i>Online</p>
                </div>

                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn avatar-xs p-0" data-bs-toggle="tooltip" data-bs-placement="top"
                        title="Message">
                        <span class="avatar-title rounded bg-light text-body">
                            <i class="ri-question-answer-line"></i>
                        </span>
                    </button>

                    <button type="button" class="btn avatar-xs p-0" data-bs-toggle="tooltip" data-bs-placement="top"
                        title="Favourite">
                        <span class="avatar-title rounded bg-light text-body">
                            <i class="ri-star-line"></i>
                        </span>
                    </button>

                    <button type="button" class="btn avatar-xs p-0" data-bs-toggle="tooltip" data-bs-placement="top"
                        title="Phone">
                        <span class="avatar-title rounded bg-light text-body">
                            <i class="ri-phone-line"></i>
                        </span>
                    </button>

                    <div class="dropdown">
                        <button class="btn avatar-xs p-0" type="button" data-bs-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                            <span class="avatar-title bg-light text-body rounded">
                                <i class="ri-more-fill"></i>
                            </span>
                        </button>

                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i
                                        class="ri-inbox-archive-line align-bottom text-muted me-2"></i>Archive</a></li>
                            <li><a class="dropdown-item" href="#"><i
                                        class="ri-mic-off-line align-bottom text-muted me-2"></i>Muted</a></li>
                            <li><a class="dropdown-item" href="#"><i
                                        class="ri-delete-bin-line align-bottom text-muted me-2"></i>Delete</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="border-top border-top-dashed p-3">
                <h5 class="fs-15 mb-3">Personal Details</h5>
                <div class="mb-3">
                    <p class="text-muted text-uppercase fw-medium fs-12 mb-1">Number</p>
                    <h6>+(256) 2451 8974</h6>
                </div>
                <div class="mb-3">
                    <p class="text-muted text-uppercase fw-medium fs-12 mb-1">Email</p>
                    <h6>lisaparker@gmail.com</h6>
                </div>
                <div>
                    <p class="text-muted text-uppercase fw-medium fs-12 mb-1">Location</p>
                    <h6 class="mb-0">California, USA</h6>
                </div>
            </div>

            <div class="border-top border-top-dashed p-3">
                <h5 class="fs-15 mb-3">Attached Files</h5>

                <div class="vstack gap-2">
                    <div class="border rounded border-dashed p-2">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <div class="avatar-xs">
                                    <div class="avatar-title bg-light text-secondary rounded fs-20">
                                        <i class="ri-folder-zip-line"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <h5 class="fs-13 mb-1"><a href="#" class="text-body text-truncate d-block">App
                                        pages.zip</a></h5>
                                <div class="text-muted">2.2MB</div>
                            </div>
                            <div class="flex-shrink-0 ms-2">
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-icon text-muted btn-sm fs-18"><i
                                            class="ri-download-2-line"></i></button>
                                    <div class="dropdown">
                                        <button class="btn btn-icon text-muted btn-sm fs-18 dropdown" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-more-fill"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#"><i
                                                        class="ri-share-line align-bottom me-2 text-muted"></i>
                                                    Share</a></li>
                                            <li><a class="dropdown-item" href="#"><i
                                                        class="ri-bookmark-line align-bottom me-2 text-muted"></i>
                                                    Bookmark</a></li>
                                            <li><a class="dropdown-item" href="#"><i
                                                        class="ri-delete-bin-line align-bottom me-2 text-muted"></i>
                                                    Delete</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tambahkan lebih banyak file sesuai kebutuhan -->

                    <div class="text-center mt-2">
                        <button type="button" class="btn btn-danger">Load more <i
                                class="ri-arrow-right-fill align-bottom ms-1"></i></button>
                    </div>
                </div>
            </div>
        </div>
        <!--end offcanvas-body-->
    </div>
    <!--end offcanvas-->

    <?= $this->include('partials/customizer') ?>

    <?= $this->include('partials/vendor-scripts') ?>

    <!-- glightbox js -->
    <script src="/assets/libs/glightbox/js/glightbox.min.js"></script>

    <!-- fgEmojiPicker js -->
    <script src="/assets/libs/fg-emoji-picker/fgEmojiPicker.js"></script>

    <!-- App js -->
    <script src="/assets/js/app.js"></script>

    <!-- Tambahkan skrip kustom di bawah ini -->
    <script>
    function formatTimestamp(timestamp) {
        const date = new Date(timestamp); // pastikan timestamp UTC
        const options = {
            timeZone: 'Asia/Jakarta',
            day: '2-digit',
            month: '2-digit',
            year: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        };
        // Format ke waktu Jakarta (GMT+7)
        return new Intl.DateTimeFormat('id-ID', options).format(date).replace(',', '');
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadContacts();
        updateUnreadBadge();
        updateUserUnreadBadges();

        document.getElementById('chatinput-form').addEventListener('submit', function(e) {
            e.preventDefault();
            sendMessage();
        });

        const emojiPicker = new FgEmojiPicker({
            trigger: ['#emoji-btn'],
            insertInto: '#chat-input'
        });

        setInterval(() => {
            updateUnreadBadge();
            updateUserUnreadBadges();
        }, 10000);
    });

    let activeUserId = null;
    let pollingInterval = null;

    function loadContacts() {
        fetch('/api/chat/users', {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer <?= session()->get('jwt_token') ?>',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const contactsList = document.getElementById('contactsList');
                    contactsList.innerHTML = '';
                    data.users.forEach(user => {
                        const listItem = document.createElement('li');
                        listItem.classList.add('py-2', 'px-3', 'cursor-pointer', 'contact-item');
                        listItem.setAttribute('data-user-id', user.id_pengguna);
                        listItem.innerHTML = `
                        <div class="d-flex align-items-center position-relative">
                            <div class="flex-shrink-0 me-3">
                                <img src="${user.avatar_url || '/assets/images/widget-img.png'}" class="rounded-circle avatar-xs" alt="${user.nama}">
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <h5 class="text-truncate fs-14 mb-0">${user.nama}</h5>
                            </div>
                            <span class="chat-unread-badge-user position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                style="display:none;z-index:2;font-size:10px;" data-user-id="${user.id_pengguna}">0</span>
                        </div>
                    `;
                        contactsList.appendChild(listItem);
                    });

                    document.querySelectorAll('.contact-item').forEach(item => {
                        item.addEventListener('click', function() {
                            const userId = this.getAttribute('data-user-id');
                            openChatWithUser(userId);
                        });
                    });
                }
            });
    }

    function openChatWithUser(userId) {
        activeUserId = userId;
        const contactItem = document.querySelector(`.contact-item[data-user-id="${userId}"]`);
        const userName = contactItem.querySelector('h5').innerText;
        const userAvatar = contactItem.querySelector('img').src;
        const chatUserName = document.querySelector('.user-chat-topbar .username');
        chatUserName.textContent = userName;
        const chatUserImg = document.querySelector('.chat-user-img img');
        if (chatUserImg) {
            chatUserImg.src = userAvatar;
            chatUserImg.alt = userName;
        }

        fetch(`/api/chat/user/messages?with=${userId}`, {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer <?= session()->get('jwt_token') ?>',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const conversationList = document.getElementById('users-conversation');
                    conversationList.innerHTML = '';
                    data.messages.forEach(message => {
                        const isSentByYou = (message.user === 'You');
                        const messageClass = isSentByYou ? 'message-sent' : 'message-received';
                        const messageItemClass = isSentByYou ? 'message-sent' : 'message-received';
                        const messageItem = document.createElement('li');
                        messageItem.classList.add('conversation-list-item', messageItemClass);
                        messageItem.innerHTML = `
                        <div class="chat-avatar">
                            <img src="${isSentByYou ? '/assets/images/widget-img.png' : userAvatar}" alt="${isSentByYou ? 'You' : message.user}">
                        </div>
                        <div class="${messageClass}">
                            <div class="conversation-name">${isSentByYou ? 'You' : message.user}</div>
                            <p class="mb-0">${escapeHtml(message.message)}</p>
                            <time datetime="${message.timestamp}" class="chat-time">${formatTimestamp(message.timestamp)}</time>
                        </div>
                    `;
                        conversationList.appendChild(messageItem);
                    });
                    conversationList.parentElement.scrollTop = conversationList.parentElement.scrollHeight;
                    updateUnreadBadge();
                    updateUserUnreadBadges();
                }
            });

        if (pollingInterval) clearInterval(pollingInterval);
        pollingInterval = setInterval(fetchNewMessages, 5000);
    }

    function sendMessage() {
        const messageInput = document.getElementById('chat-input');
        const message = messageInput.value.trim();
        if (message === '') {
            alert('Pesan tidak boleh kosong.');
            return;
        }
        if (!activeUserId) {
            alert('Silakan pilih kontak terlebih dahulu.');
            return;
        }
        const csrfName = document.querySelector('meta[name="csrf-token-name"]').getAttribute('content');
        const csrfHash = document.querySelector('meta[name="csrf-token-hash"]').getAttribute('content');

        fetch(`/api/chat/user/send`, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer <?= session()->get('jwt_token') ?>',
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfHash
                },
                body: JSON.stringify({
                    message: message,
                    with: activeUserId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    appendMessage({
                        user: 'You',
                        message: message,
                        timestamp: new Date().toISOString()
                    });
                    messageInput.value = '';
                    if (data.csrfName && data.csrfHash) {
                        document.querySelector('meta[name="csrf-token-name"]').setAttribute('content', data
                            .csrfName);
                        document.querySelector('meta[name="csrf-token-hash"]').setAttribute('content', data
                            .csrfHash);
                    }
                    updateUnreadBadge();
                    updateUserUnreadBadges();
                } else {
                    alert(data.message || 'Gagal mengirim pesan.');
                }
            });
    }

    function appendMessage(message) {
        const conversationList = document.getElementById('users-conversation');
        const isSentByYou = (message.user === 'You');
        const messageClass = isSentByYou ? 'message-sent' : 'message-received';
        const messageItemClass = isSentByYou ? 'message-sent' : 'message-received';
        const messageItem = document.createElement('li');
        messageItem.classList.add('conversation-list-item', messageItemClass);
        messageItem.innerHTML = `
            <div class="chat-avatar">
                <img src="${isSentByYou ? '/assets/images/widget-img.png' : '/assets/images/widget-img.png'}" alt="${isSentByYou ? 'You' : message.user}">
            </div>
            <div class="${messageClass}">
                <div class="conversation-name">${isSentByYou ? 'You' : message.user}</div>
                <p class="mb-0">${escapeHtml(message.message)}</p>
                <time datetime="${message.timestamp}" class="chat-time">${formatTimestamp(message.timestamp)}</time>
            </div>
        `;
        conversationList.appendChild(messageItem);
        conversationList.parentElement.scrollTop = conversationList.parentElement.scrollHeight;
    }

    function formatTimestamp(timestamp) {
        const date = new Date(timestamp);
        const options = {
            timeZone: 'Asia/Jakarta',
            day: '2-digit',
            month: '2-digit',
            year: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        };
        const formatter = new Intl.DateTimeFormat('id-ID', options);
        const parts = formatter.formatToParts(date);
        const day = parts.find(part => part.type === 'day').value;
        const month = parts.find(part => part.type === 'month').value;
        const year = parts.find(part => part.type === 'year').value;
        const hour = parts.find(part => part.type === 'hour').value;
        const minute = parts.find(part => part.type === 'minute').value;
        const second = parts.find(part => part.type === 'second').value;
        return `${day}-${month}-${year} ${hour}:${minute}:${second}`;
    }

    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function(m) {
            return map[m];
        });
    }

    function searchMessages() {
        const query = document.getElementById('searchMessage').value.toLowerCase();
        const messages = document.querySelectorAll('#users-conversation li');
        messages.forEach(message => {
            const text = message.textContent.toLowerCase();
            message.style.display = text.includes(query) ? '' : 'none';
        });
    }

    function fetchNewMessages() {
        if (!activeUserId) return;
        fetch(`/api/chat/user/messages?with=${activeUserId}`, {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer <?= session()->get('jwt_token') ?>',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const conversationList = document.getElementById('users-conversation');
                    conversationList.innerHTML = '';
                    data.messages.forEach(message => {
                        const isSentByYou = (message.user === 'You');
                        const messageClass = isSentByYou ? 'message-sent' : 'message-received';
                        const messageItemClass = isSentByYou ? 'message-sent' : 'message-received';
                        const messageItem = document.createElement('li');
                        messageItem.classList.add('conversation-list-item', messageItemClass);
                        messageItem.innerHTML = `
                        <div class="chat-avatar">
                            <img src="${isSentByYou ? '/assets/images/widget-img.png' : '/assets/images/widget-img.png'}" alt="${isSentByYou ? 'You' : message.user}">
                        </div>
                        <div class="${messageClass}">
                            <div class="conversation-name">${isSentByYou ? 'You' : message.user}</div>
                            <p class="mb-0">${escapeHtml(message.message)}</p>
                            <time datetime="${message.timestamp}" class="chat-time">${formatTimestamp(message.timestamp)}</time>
                        </div>
                    `;
                        conversationList.appendChild(messageItem);
                    });
                    conversationList.parentElement.scrollTop = conversationList.parentElement.scrollHeight;
                    updateUnreadBadge();
                    updateUserUnreadBadges();
                }
            });
    }

    function updateUnreadBadge() {
        fetch('/api/chat/unread_count', {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer <?= session()->get('jwt_token') ?>',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('chat-unread-badge');
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            });
    }

    function updateUserUnreadBadges() {
        fetch('/api/chat/unread_count_per_user', {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer <?= session()->get('jwt_token') ?>',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success") {
                    document.querySelectorAll('.chat-unread-badge-user').forEach(badge => {
                        badge.style.display = 'none';
                        badge.textContent = '0';
                    });
                    for (const [userId, count] of Object.entries(data.unread)) {
                        const badge = document.querySelector('.chat-unread-badge-user[data-user-id="' + userId +
                            '"]');
                        if (badge) {
                            badge.textContent = count;
                            badge.style.display = 'inline-block';
                        }
                    }
                }
            });
    }
    </script>

</body>

</html>