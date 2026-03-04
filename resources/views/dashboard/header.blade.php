<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan | Dashboard</title>

    <!-- Favicon -->
    <link href="{{ url('img/favicon.png') }}" rel="icon">
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ url('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ url('adminlte/dist/css/adminlte.min.css') }}">
    <!-- Table -->
    <link href="{{ url('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <!-- Site wrapper -->
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-dark navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                            class="fas fa-bars"></i></a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- Navbar Search -->
                <li class="nav-item">
                    <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                        <i class="fas fa-search"></i>
                    </a>
                    <div class="navbar-search-block">
                        <form class="form-inline">
                            <div class="input-group input-group-sm">
                                <input class="form-control form-control-navbar" type="search" placeholder="Search"
                                    aria-label="Search">
                                <div class="input-group-append">
                                    <button class="btn btn-navbar" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
                        <i class="fas fa-th-large"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-light-primary elevation-2">
            <!-- Brand Logo -->
            <a href="/admin" class="brand-link">
                <span class="brand-text font-weight-light">Website Perpustakaan</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user (optional) -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex ml-6">
                    <div class="image">
                        <img src="{{ url('adminlte/dist/img/avatar5.png') }}" class="img-circle elevation-2"
                            alt="User Image">
                    </div>
                    <div class="info">
                        <a href="#" class="d-block">
                            <h6>{{ Session::get('data_username') }}</h6>
                            <h7>[{{ Session::get('data_level') }}]</h7>
                        </a>

                    </div>
                </div>

                <!-- SidebarSearch Form -->
                <div class="form-inline">
                    <div class="input-group" data-widget="sidebar-search">
                        <input class="form-control form-control-sidebar" type="search" placeholder="Search"
                            aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-sidebar">
                                <i class="fas fa-search fa-fw"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                        <li class="nav-item">
                            <a href="/dashboard" class="nav-link">
                                <i class="nav-icon fas fa-home"></i>
                                <p>
                                    Dashboard
                                </p>
                            </a>
                        </li>
                        @if (Session::get('data_level') == 'admin')
                            <li class="nav-header">PAGES</li>
                            <li class="nav-item">
                            <li class="nav-item">
                                <a href="/tampilandata" class="nav-link">
                                    <i class="nav-icon fas fa-users"></i>
                                    <p>
                                        Data User
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="/tampilandata" class="nav-link">
                                            <i class="fas fa-circle nav-icon"></i>
                                            <p>Seluruh Data User</p>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="/tampilandata/create" class="nav-link">
                                            <i class="fas fa-circle nav-icon"></i>
                                            <p>Tambah Data User</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                            <li class="nav-item">
                                <a href="/tampilanbuku" class="nav-link">
                                    <i class="nav-icon fa fa-book"></i>
                                    <p>
                                        Data Buku
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="/tampilanbuku" class="nav-link">
                                            <i class="fas fa-circle nav-icon"></i>
                                            <p>seluruh Data Buku</p>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="/tampilanbuku/create" class="nav-link">
                                            <i class="fas fa-circle nav-icon"></i>
                                            <p>Tambah Data Buku</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a href="/tampilankunjungan" class="nav-link">
                                    <i class="nav-icon fas fa-history"></i>
                                    <p>
                                        Data Kunjungan
                                    </p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/peminjaman/all" class="nav-link">
                                    <i class="nav-icon fas fa-history"></i>
                                    <p>
                                        Riwayat Peminjaman
                                    </p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/logout" class="nav-link">
                                    <i class="nav-icon fas fa-sign-out-alt"></i>
                                    <p>
                                        Log Out
                                    </p>
                                </a>
                            </li>
                        @endif


                        @if (Session::get('data_level') == 'petugas')
                            <li class="nav-header">PAGES</li>
                            <li class="nav-item">
                            <li class="nav-item">
                                <a href="/tampilanbuku" class="nav-link">
                                    <i class="nav-icon fa fa-book"></i>
                                    <p>
                                        Data Buku
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="/tampilanbuku" class="nav-link">
                                            <i class="fas fa-circle nav-icon"></i>
                                            <p>seluruh Data Buku</p>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="/tampilanbuku/create" class="nav-link">
                                            <i class="fas fa-circle nav-icon"></i>
                                            <p>Tambah Data Buku</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a href="/tampilankunjungan" class="nav-link">
                                    <i class="nav-icon fas fa-history"></i>
                                    <p>
                                        Data Kunjungan
                                    </p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/peminjaman/all" class="nav-link">
                                    <i class="nav-icon fas fa-history"></i>
                                    <p>
                                        Riwayat Peminjaman
                                    </p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/logout" class="nav-link">
                                    <i class="nav-icon fas fa-sign-out-alt"></i>
                                    <p>
                                        Log Out
                                    </p>
                                </a>
                            </li>
                    </ul>
                    @endif


                    @if (Session::get('data_level') == 'user')
                        <li class="nav-header">PAGES</li>
                        <li class="nav-item">
                            <a href="/tampilanbuku" class="nav-link">
                                <i class="nav-icon fa fa-book"></i>
                                <p>
                                    Buku
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/peminjaman/create" class="nav-link">
                                <i class="nav-icon fa fa-book"></i>
                                <p>
                                    Peminjaman Buku
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/peminjaman" class="nav-link">
                                <i class="nav-icon fas fa-history"></i>
                                <p>
                                    Riwayat Peminjaman
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/logout" class="nav-link">
                                <i class="nav-icon fas fa-sign-out-alt"></i>
                                <p>
                                    Log Out
                                </p>
                            </a>
                        </li>
                        </ul>
                    @endif
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <script src="{{ url('adminlte/plugins/jquery/jquery.min.js') }}"></script>
