<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>
  <meta charset="utf-8" />
  <title>EKmicrobook</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta content="EKmicrobook" name="description" />
  <meta content="EKmicrobook" name="author" />



  <!-- App favicon -->
  <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.ico') ?>">

  <!-- Bootstrap Select CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-select.min.css') ?>">


  <!-- jsvectormap css -->
  <link href="<?= base_url('assets/libs/jsvectormap/jsvectormap.min.css') ?>" rel="stylesheet" type="text/css" />

  <!--Swiper slider css-->
  <link href="<?= base_url('assets/libs/swiper/swiper-bundle.min.css') ?>" rel="stylesheet" type="text/css" />

  <!-- Layout config Js -->
  <script src="<?= base_url('assets/js/layout.js') ?>"></script>
  <!-- Bootstrap Css -->
  <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet" type="text/css" />
  <!-- Icons Css -->
  <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
  <!-- App Css-->
  <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" />
  <!-- custom Css-->
  <link href="<?= base_url('assets/css/custom.min.css') ?>" rel="stylesheet" type="text/css" />

  <!-- custom Css-->
  <link href="<?= base_url('assets/css/choices.min.css') ?>" rel="stylesheet" type="text/css" />


  <script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>



  <!-- dropzone css -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/libs/dropzone/dropzone.css" type="text/css" />
  <!-- Filepond css -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/libs/filepond/filepond.min.css" type="text/css" />
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css">

  <!-- SweetAlert2 CSS -->
  <link href="<?= base_url('assets/css/sweetalert2.min.css') ?>" rel="stylesheet" type="text/css" />


  <!-- aditional Css-->
  <link href="<?= base_url('assets/css/aditional.css') ?>" rel="stylesheet" type="text/css" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

   <link href="<?= base_url('assets/css/select2.min.css') ?>" rel="stylesheet" type="text/css" />

  <style>
    .hamburger {
      position: fixed;
      top: 20px;
      left: 200px;
      font-size: 24px;
      cursor: pointer;
      z-index: 999;
    }

    .hamburger i {
      color: rgb(19, 19, 19);
    }

    .company_name_display {
      margin-top: 10px;
      margin-left: 75px;
    }
  </style>

</head>

<body>

  <nav class="navbar2">
    <div class="d-flex">
      <img class="logo_class" src="<?= base_url('assets/images/logo-light-3.png') ?>" alt="" height="50">

      <!-- Hamburger Icon -->
      <div class="hamburger" onclick="toggleSidebar()">
        <i class="fa fa-bars"></i>
      </div>

      <div class="app-search d-none d-md-block company_name_display">
        <strong class="ABC_class">
          <?php
          $session = session();
          if ($session->has('logged_in') && $session->get('logged_in')) : ?>
            <?= esc($session->get('usr_company')); ?>
          <?php endif; ?>
        </strong>
      </div>
    </div>
    <div class="d-flex align-items-center">
      <div class="dropdown d-md-none topbar-head-dropdown header-item">
        <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
          id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="bx bx-search fs-22"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
          aria-labelledby="page-header-search-dropdown">
          <form class="p-3">
            <div class="form-group m-0">
              <div class="input-group">
                <input type="text" class="form-control input_color" placeholder="Search ..."
                  aria-label="Recipient's username">
                <button class="btn btn-primary" type="submit"><i class="mdi mdi-magnify"></i></button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="dropdown topbar-head-dropdown ms-1 header-item" id="notificationDropdown">
        <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle"
          id="page-header-notifications-dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="false"><i class='bx bx-bell fs-22'></i>
          <span class="position-absolute topbar-badge fs-10 translate-middle badge rounded-pill bg-danger">3<span class="visually-hidden">unread messages</span></span>
        </button>
      </div>
      <div class="dropdown ms-sm-3 header-item topbar-user">
        <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown"
          aria-haspopup="true" aria-expanded="false">
          <span class="d-flex align-items-center">
            <img class="rounded-circle header-profile-user" src="<?= base_url('assets/images/users/avatar-1.jpg') ?>" alt="Header Avatar">
            <span class="text-start ms-xl-2">
              <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">
                <?php
                $session = session();
                if ($session->has('logged_in') && $session->get('logged_in')) : ?>
                  <?= esc($session->get('usr_name')); ?>
                <?php endif; ?></span>
              <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text"></span>
            </span>
          </span>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
          <!-- item-->
          <h6 class="dropdown-header"></h6>
          <a class="dropdown-item" href="<?= base_url('logout') ?>"><i
              class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span class="align-middle" data-key="t-logout">Logout</span></a>
        </div>
      </div>
    </div>
  </nav>