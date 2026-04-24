<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title><?= isset($title) ? $title : 'APLIKASI BARANG PUSKESMAS'; ?></title>

    <!-- PAKSA TAMPILAN DESKTOP DI HP -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="color-scheme" content="light" />
    <meta name="theme-color" content="#ffffff" />

    <link rel="preload" href="<?= base_url('assets/adminlte/dist/css/adminlte.css') ?>" as="style" />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      crossorigin="anonymous"
    />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />

    <link rel="stylesheet" href="<?= base_url('assets/adminlte/dist/css/adminlte.css') ?>">

    <style>
        html, body {
            background: #f4f6f9;
            overflow-x: hidden;
        }

        .app-header {
            border-bottom: 1px solid #dee2e6;
        }

        .app-header .navbar-nav .nav-link {
            display: flex;
            align-items: center;
            height: 56px;
        }

        .app-sidebar .brand-link {
            display: flex;
            align-items: center;
            min-height: 57px;
            padding: .8125rem .75rem;
        }

        .app-sidebar .brand-image {
            max-height: 32px;
        }

        .app-sidebar .nav-link p {
            margin-bottom: 0;
        }

        .navbar-user-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-right: 8px;
        }

        .navbar-user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #0d6efd;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
        }

        .navbar-user-text {
            line-height: 1.1;
            text-align: right;
        }

        .navbar-user-text .name {
            font-size: 13px;
            font-weight: 600;
            color: #212529;
        }

        .navbar-user-text .role {
            font-size: 11px;
            color: #6c757d;
        }

.content-wrapper,
.app-main {
    overflow-x: visible;
}

.table-responsive {
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch;
}

body {
    overflow-x: clip;
}

        .table-responsive {
            overflow-x: auto !important;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    <!-- Header -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" title="Buka / Tutup Menu">
                        <i class="bi bi-list" style="font-size:20px;"></i>
                    </a>
                </li>
                <li class="nav-item d-block">
                    <a href="<?= site_url('crud/index') ?>" class="nav-link">Home</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <!-- Placeholder profil, nanti tinggal sambungkan ke login -->
                <li class="nav-item me-2">
                    <div class="navbar-user-box">
                        <div class="navbar-user-text">
                            <div class="name"><?= $this->session->userdata('nama') ?: 'Guest User' ?></div>
                            <div class="role"><?= $this->session->userdata('role') ?: 'Belum Login' ?></div>
                        </div>
                        <div class="navbar-user-avatar">
                            G
                        </div>
                    </div>
                </li>

                    <!-- ✅ INI TOMBOL LOGOUT -->
                    <li class="nav-item">
                        <a href="<?= site_url('auth/logout') ?>" class="btn btn-danger btn-sm">
                            Logout
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#" data-lte-toggle="fullscreen">
                            <i class="bi bi-arrows-fullscreen"></i>
                        </a>
                    </li>

                </ul>

                <li class="nav-item">
                    <a class="nav-link" href="#" data-lte-toggle="fullscreen" title="Fullscreen">
                        <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                        <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= site_url('crud/index') ?>" class="brand-link">
                <img
                    src="<?= base_url('assets/adminlte/dist/assets/img/AdminLTELogo.png') ?>"
                    alt="Logo"
                    class="brand-image opacity-75 shadow"
                />
                <span class="brand-text fw-light">Barang Puskesmas</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul
                    class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="navigation"
                    data-accordion="false"
                >
                    <li class="nav-item">
                        <a href="<?= site_url('crud/index') ?>" class="nav-link">
                            <i class="nav-icon bi bi-house-door-fill"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-box-seam-fill"></i>
                            <p>
                                Master Barang
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= site_url('crud/index') ?>" class="nav-link">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Data Barang</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= site_url('crud/tambah') ?>" class="nav-link">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Tambah Barang</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= site_url('crud/scan_qr') ?>" class="nav-link">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Scan QR</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-building"></i>
                            <p>
                                Unit Layanan
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= site_url('unit/index') ?>" class="nav-link">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Data Unit</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= site_url('unit/tambah') ?>" class="nav-link">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Tambah Unit</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-geo-alt-fill"></i>
                            <p>
                                Lokasi
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= site_url('lokasi/index') ?>" class="nav-link">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Data Lokasi</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= site_url('lokasi/tambah') ?>" class="nav-link">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Tambah Lokasi</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-header">MENU BERIKUTNYA</li>

                    <li class="nav-item">
                        <a href="<?= site_url('stok/index') ?>" class="nav-link">
                            <i class="nav-icon bi bi-boxes"></i>
                            <p>Stok Lokasi</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= site_url('distribusi/index') ?>" class="nav-link">
                            <i class="nav-icon bi bi-arrow-left-right"></i>
                            <p>Distribusi Barang</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= site_url('kir/index') ?>" class="nav-link">
                            <i class="nav-icon bi bi-card-text"></i>
                            <p>KIR</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link disabled">
                            <i class="nav-icon bi bi-tools"></i>
                            <p>Kerusakan Barang</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <main class="app-main">
        <div class="content-wrapper p-3">