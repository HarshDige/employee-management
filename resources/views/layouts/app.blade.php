<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Employee Management</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        body { background-color: #f8f9fc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-height: 100vh; background-color: #ffffff; border-right: 1px solid #e3e6f0; }
        .sidebar .nav-link { color: #5a5c69; font-weight: 500; padding: 15px 20px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #7B1FA2; background-color: #f8f9fc; border-right: 3px solid #7B1FA2; }
        .sidebar .nav-link i { width: 25px; }
        .topbar { background-color: #ffffff; height: 70px; border-bottom: 1px solid #e3e6f0; }
        .main-content { padding: 30px; }
        /* DataTables Custom Styling */
        table.dataTable thead th, table.dataTable thead td { border-bottom: 2px solid #e3e6f0; color: #5a5c69; text-transform: uppercase; font-size: 0.85rem; }
        table.dataTable.no-footer { border-bottom: 1px solid #e3e6f0; }
        .page-item.active .page-link { background-color: #7B1FA2; border-color: #7B1FA2; }
    </style>
    @stack('styles')
</head>
<body>
    @guest
        @yield('content')
    @else
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar" style="width: 250px;">
            <div class="d-flex align-items-center justify-content-center" style="height: 70px; border-bottom: 1px solid #e3e6f0;">
                <h5 class="fw-bold text-dark m-0">Emp<span style="color: #7B1FA2;">Manage</span></h5>
            </div>
            <ul class="nav flex-column mt-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}" href="{{ route('employees.index') }}">
                        <i class="fas fa-users"></i> Employees
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Content Wrapper -->
        <div class="flex-grow-1" style="width: calc(100% - 250px);">
            <!-- Topbar -->
            <nav class="topbar d-flex align-items-center justify-content-end px-4 shadow-sm">
                <div class="dropdown">
                    <a class="text-decoration-none text-dark fw-semibold dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=7B1FA2&color=fff" class="rounded-circle me-2" width="35" height="35">
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-2">
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="main-content">
                @yield('content')
            </div>
        </div>
    </div>
    @endguest

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    @stack('scripts')
</body>
</html>
