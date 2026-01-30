<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    {{-- Title --}}
    <title>@yield('title')</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.0.0/css/all.css" />
    <!-- Google Fonts Roboto -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" />
    <!-- MDB -->
    <link rel="stylesheet" href="{{ asset('css/mdb.min.css') }}" />
    <!-- jQuery -->
    <script src="{{ asset('plugins/jquery.min.js') }}"></script>
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon">
    <link rel="canonical" href="https://mdbootstrap.com/docs/standard/navigation/sidenav/" />
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <!-- Buttons CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
    <!-- Responsive -->
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    @stack('styles')

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: all 0.3s;
        }

        #wrapper {
            display: flex;
        }

        .content-area {
            flex-grow: 1;
            padding: 0 1rem;
            margin-left: 260px;
            transition: margin-left 0.3s ease;
        }

        #sidebarMenu {
            min-width: 260px;
            max-width: 260px;
            background: #232f3e;
            transition: all 0.3s ease;
            height: 100vh;
            position: fixed;
        }

        #sidebarMenu .nav-link {
            color: #133573;
            border-radius: 6px;
            margin-bottom: 3px;
            font-size: 1rem;
            font-weight: 500;
            padding: 10px 18px;
            transition: background 0.15s, color 0.15s;
            display: flex;
            align-items: center;
        }

        #sidebarMenu .nav-link .fa-chevron-down {
            font-size: 0.8em;
        }

        #sidebarMenu .nav-link:hover,
        #sidebarMenu .nav-link:focus {
            background: #33415c;
            color: #fff;
        }

        #sidebarMenu .nav-link.active-link,
        #sidebarMenu .nav-link.active {
            background: #37b6ff;
            color: #fff !important;
            font-weight: 600;
        }

        #sidebarMenu ul.collapse .nav-link {
            background: none;
            color: #b6cfff;
            font-size: 0.96rem;
        }

        .sidebar-logo {
            border-bottom: 1px solid #2c3e50;
        }


        #main-navbar {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.05);
            border-bottom: 2px solid #29b6f6;
            z-index: 1050;
        }

        .navbar-brand {
            font-size: 1.5rem;
            color: #1f3b57;
        }

        .navbar h3 {
            font-size: 1.1rem;
            margin-left: 10px;
            color: #777;
        }


        @media (max-width: 992px) {
            #sidebarMenu {
                position: fixed;
                left: -260px;
                top: 0;
                z-index: 1040;
            }

            #sidebarMenu.show {
                left: 0;
            }

            .content-area {
                margin-left: 0;
            }
        }
    </style>
</head>

<body id="wrapper">

    {{-- Navbar and Sidebar --}}
    <header>
        <!-- Sidebar -->
        <nav id="sidebarMenu" class="d-flex flex-column flex-shrink-0 mt-5 fixed-top"
            style="width:260px; height:100vh; background:#4285f4; z-index:1040;">
            <div class="sidebar-logo d-flex align-items-center justify-content-center py-3 px-2"
                style="background:#1a232f;">
                <img src="{{ asset('img/favicon.ico') }}" alt="Logo" style="height:34px; margin-right:10px;">
                <span style="color:#fff; font-weight:700; font-size:1.2rem;">Apex Admin</span>
            </div>
            <hr class="text-light my-1" />
            <ul class="nav nav-pills flex-column mb-auto mt-3 px-2">

                <li class="nav-item">
                    <a href="{{ route('superadmin.dashboard') }}"
                        class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active-link' : '' }}">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                </li>

                <li>
                    <a href="#productsSubmenu" data-bs-toggle="collapse" aria-expanded="false"
                        class="nav-link {{ request()->routeIs('admin.projects.index') ? 'active-link' : '' }}">
                        <i class="fas fa-boxes me-2"></i> Projects
                        <i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <ul class="collapse flex-column nav" id="productsSubmenu">
                        <li><a href="{{ route('admin.projects.index') }}" class="nav-link ms-4"> <i
                                    class="fas fa-list me-1"></i> Project List</a>
                        </li>
                        <li><a href="{{ route('admin.projects.create') }}" class="nav-link ms-4"><i
                                    class="fas fa-plus me-1"></i> Add New Project</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="{{ route('superadmin.discussion.index') }}"
                        class="nav-link {{ request()->routeIs('superadmin.discussion.index') ? 'active-link' : '' }}">
                        <i class="fas fa-tags me-2"></i> Discussion
                    </a>
                </li>

                <li>
                    <a href="#suppliersSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="nav-link">
                        <i class="fas fa-truck me-2"></i> Audit Logs
                        <i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <ul class="collapse flex-column nav" id="suppliersSubmenu">
                        <li><a href="{{ route('superadmin.audit.index') }}" class="nav-link ms-4"><i
                                    class="fas fa-list me-1"></i> Login Audit</a>
                        </li>
                        <li><a href="{{ route('superadmin.database.logs') }}" class="nav-link ms-4"><i
                                    class="fas fa-list me-1"></i> Database Audit</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="{{ route('admin.users.show') }}"
                        class="nav-link {{ request()->routeIs('admin.users.show') ? 'active-link' : '' }}">
                        <i class="fas fa-chart-line me-2"></i> Work Report
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.users.index') }}"
                        class="nav-link {{ request()->routeIs('admin.users.index') ? 'active-link' : '' }}">
                        <i class="fas fa-user-shield me-2"></i> Users & Roles
                    </a>
                </li>

                <li>
                    <a href="{{ route('superadmin.workinghour.index') }}"
                        class="nav-link {{ request()->routeIs('superadmin.workinghour.index') ? 'active-link' : '' }}">
                        <i class="fas fa-user-shield me-2"></i> Working Hours
                    </a>
                </li>

            </ul>
        </nav>
        <!-- Sidebar -->

        <!-- Navbar -->
        <nav id="main-navbar" class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
            <!-- Container wrapper -->
            <div class="container-fluid">
                <!-- Toggle button -->
                <button class="navbar-toggler" type="button" data-mdb-collapse-init data-mdb-target="#sidebarMenu"
                    aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fas fa-bars"></i>
                </button>

                <!-- Brand -->
                <a class="navbar-brand fw-bold" href="#">Inventory Pro</a>

                <!-- Right links -->
                <ul class="navbar-nav ms-auto d-flex flex-row">
                    <!-- Navbar brand -->

                    <li class="nav-item me-3 me-lg-0">
                        <a class="nav-link" id="fullscreen-btn">
                            <i class="fas fa-expand"></i>
                        </a>
                    </li>

                    <!-- Institution Brand  -->
                    <li class="nav-item me-3 me-lg-0">
                        <a class="nav-link" href="#">
                            <img src="{{ asset('img/favicon.ico') }}" height="30" alt="MDB Logo" />
                        </a>
                    </li>

                    <!-- Icon -->
                    <li class="nav-item me-3 me-lg-0">
                        <a class="nav-link text-danger" href="{{ route('logout') }}">
                            Logout
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <!-- Container wrapper -->
        </nav>
        <!-- Navbar -->
    </header>

    {{--  Main Content --}}
    <main class="py-4 content-area" style="margin-top: 58px">
        <div class="content">
            @yield('content')
        </div>
    </main>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <!-- Buttons JS-->
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <!-- Responsive JS -->
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <!-- Moment JS  -->
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
    @stack('scripts')
    <script>
        const fullscreenBtn = document.getElementById('fullscreen-btn');

        // Check localStorage on page load
        window.addEventListener('DOMContentLoaded', () => {
            if (localStorage.getItem('isFullscreen') === 'true') {
                fullscreenBtn.innerHTML = '<i class="fas fa-compress"></i>';
            } else {
                fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i>';
            }
        });

        fullscreenBtn.addEventListener('click', () => {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().then(() => {
                    fullscreenBtn.innerHTML = '<i class="fas fa-compress"></i>';
                    localStorage.setItem('isFullscreen', 'true');
                }).catch(err => {
                    console.error(`Error attempting to enable full-screen mode: ${err.message}`);
                });
            } else {
                document.exitFullscreen().then(() => {
                    fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i>';
                    localStorage.setItem('isFullscreen', 'false');
                }).catch(err => {
                    console.error(`Error attempting to exit full-screen mode: ${err.message}`);
                });
            }
        });

        document.addEventListener('fullscreenchange', () => {
            if (!document.fullscreenElement) {
                fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i>';
                localStorage.setItem('isFullscreen', 'false');
            }
        });
    </script>
    <script type="text/javascript" src="{{ asset('js/mdb.umd.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>



</body>
