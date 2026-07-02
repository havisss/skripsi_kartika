<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - CV Budi Luhur Abadi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-primary: #f8fafc;
            --sidebar-bg: #121829;
            --sidebar-active-dot: #5b60e5;
            --card-bg: #ffffff;
            --text-main: #1e2538;
            --text-muted: #8b92a5;
            --primary-blue: #5b60e5;
            --primary-blue-hover: #484cc2;
            --success-green: #2ccb76;
            --danger-red: #ff5252;
            --border-color: #e9ecf4;
            --radius-lg: 24px;
            --radius-md: 16px;
            --radius-sm: 10px;
            --shadow-sm: 0 4px 20px rgba(0, 0, 0, 0.02);
            --shadow-md: 0 10px 30px rgba(91, 96, 229, 0.05);
            --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--bg-primary);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
        }

        /* Layout Grid */
        .admin-container {
            display: grid;
            grid-template-columns: 280px 1fr;
            width: 100%;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar {
            background-color: var(--sidebar-bg);
            color: #ffffff;
            padding: 40px 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100vh;
            position: sticky;
            top: 0;
            box-shadow: 10px 0 30px rgba(0, 0, 0, 0.05);
            z-index: 100;
        }

        .profile-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-bottom: 40px;
        }

        .avatar-wrapper {
            position: relative;
            width: 90px;
            height: 90px;
            margin-bottom: 16px;
            border-radius: 50%;
            padding: 4px;
            background: linear-gradient(135deg, var(--primary-blue), #3b82f6);
        }

        .avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid var(--sidebar-bg);
        }

        .profile-name {
            font-size: 1.15rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }

        .profile-badge {
            background-color: rgba(91, 96, 229, 0.2);
            color: #989cf8;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 14px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid rgba(91, 96, 229, 0.3);
        }

        /* Navigation Menu */
        .menu-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex-grow: 1;
            margin-top: 10px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 16px;
            color: var(--text-muted);
            text-decoration: none;
            padding: 14px 20px;
            border-radius: var(--radius-sm);
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .menu-link i {
            font-size: 1.1rem;
            transition: transform 0.3s ease;
        }

        .menu-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.03);
        }

        .menu-link:hover i {
            transform: translateX(3px);
        }

        .menu-link.active {
            color: #ffffff;
            font-weight: 600;
            background-color: rgba(255, 255, 255, 0.05);
        }

        .menu-link.active::after {
            content: '';
            position: absolute;
            right: 18px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: var(--sidebar-active-dot);
            box-shadow: 0 0 10px var(--sidebar-active-dot);
        }

        /* Help Box at Bottom of Sidebar */
        .sidebar-help {
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: var(--radius-md);
            padding: 20px;
            margin-top: auto;
            margin-bottom: 24px;
            text-align: center;
        }

        .sidebar-help p {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 10px;
        }

        .sidebar-help a {
            color: #ffffff;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: color 0.2s ease;
            display: inline-block;
        }

        .sidebar-help a:hover {
            color: var(--primary-blue);
        }

        .sidebar-logout {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 20px;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 16px;
            color: var(--danger-red);
            background: none;
            border: none;
            cursor: pointer;
            width: 100%;
            padding: 12px 20px;
            border-radius: var(--radius-sm);
            font-size: 0.95rem;
            font-weight: 600;
            text-align: left;
            transition: all 0.2s ease;
        }

        .logout-btn:hover {
            background-color: rgba(255, 82, 82, 0.08);
        }

        /* Main Content Container */
        .main-content {
            padding: 48px 56px;
            display: flex;
            flex-direction: column;
            gap: 36px;
            max-height: 100vh;
            overflow-y: auto;
        }

        /* Header Styling */
        .main-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .greeting-section h2 {
            font-size: 1.85rem;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.5px;
            margin-bottom: 4px;
        }

        .greeting-section p {
            font-size: 0.95rem;
            color: var(--text-muted);
        }

        .search-container {
            position: relative;
            width: 320px;
        }

        .search-input {
            width: 100%;
            padding: 12px 18px 12px 46px;
            border-radius: var(--radius-sm);
            border: 1px solid transparent;
            background-color: #ffffff;
            font-family: var(--font-sans);
            font-size: 0.9rem;
            color: var(--text-main);
            transition: all 0.3s ease;
            box-shadow: var(--shadow-sm);
        }

        .search-input:focus {
            outline: none;
            border-color: rgba(91, 96, 229, 0.2);
            box-shadow: 0 4px 20px rgba(91, 96, 229, 0.08);
        }

        .search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        /* Alerts */
        .alert {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 24px;
            border-radius: var(--radius-md);
            margin-bottom: 24px;
            font-size: 0.95rem;
            animation: fadeIn 0.4s ease;
        }

        .alert-success {
            background-color: rgba(44, 203, 118, 0.1);
            color: #1e7d47;
            border: 1px solid rgba(44, 203, 118, 0.2);
        }

        .alert-danger {
            background-color: rgba(255, 82, 82, 0.1);
            color: #d32f2f;
            border: 1px solid rgba(255, 82, 82, 0.2);
        }

        /* Card System */
        .card {
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            height: 38px;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            font-family: var(--font-sans);
            font-size: 0.88rem;
            color: var(--text-main);
            transition: all 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(91, 96, 229, 0.15);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 38px;
            padding: 0 20px;
            border-radius: 8px;
            font-family: var(--font-sans);
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            border: none;
        }

        .btn-primary {
            background-color: var(--primary-blue);
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: var(--primary-blue-hover);
        }

        .btn-outline {
            background-color: transparent;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        .btn-outline:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
        }

        .btn-danger {
            background-color: var(--danger-red);
            color: #ffffff;
        }

        .btn-danger:hover {
            background-color: #e04545;
        }

        .btn-sm {
            height: 32px;
            padding: 0 12px;
            font-size: 0.78rem;
            border-radius: 6px;
        }

        /* Tables */
        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
        }

        .table th {
            font-size: 0.78rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 16px;
            border-bottom: 2px solid #e2e8f0;
            text-align: left;
        }

        .table td {
            background-color: transparent;
            padding: 14px 16px;
            font-size: 0.88rem;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-main);
        }

        .table tbody tr:nth-child(even) td {
            background-color: #fafbfc;
        }

        .table tr:hover td {
            background-color: #f1f5f9 !important;
        }

        /* Badges */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
            text-align: center;
        }

        .status-paid, .status-completed {
            background-color: rgba(44, 203, 118, 0.1);
            color: #1e7d47;
        }

        .status-pending {
            background-color: rgba(255, 193, 7, 0.1);
            color: #b27b00;
        }

        .status-shipping {
            background-color: rgba(91, 96, 229, 0.1);
            color: var(--primary-blue);
        }

        .status-cancelled {
            background-color: rgba(255, 82, 82, 0.1);
            color: var(--danger-red);
        }

        .badge-barang {
            background-color: rgba(59, 130, 246, 0.1);
            color: #1d4ed8;
        }

        .badge-jasa {
            background-color: rgba(16, 185, 129, 0.1);
            color: #047857;
        }

        .badge-paket {
            background-color: rgba(139, 92, 246, 0.1);
            color: #6d28d9;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Print Mode styles */
        @media print {
            .sidebar, .main-header, .btn, .report-filter-bar {
                display: none !important;
            }
            .admin-container {
                display: block;
            }
            .main-content {
                padding: 0;
            }
            .card {
                box-shadow: none;
                border: none;
                padding: 0;
            }
        }
    </style>
    @yield('extra-styles')
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="profile-section">
                <div class="avatar-wrapper">
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="Admin Profile" class="avatar-img">
                </div>
                <h4 class="profile-name">{{ auth()->user()->name }}</h4>
                <span class="profile-badge">Pro Level</span>
            </div>
            
            <ul class="menu-list">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.products') }}" class="menu-link {{ request()->routeIs('admin.products') || request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-box"></i>
                        <span>Projects</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.orders') }}" class="menu-link {{ request()->routeIs('admin.orders') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        <span>Invoices</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.customers') }}" class="menu-link {{ request()->routeIs('admin.customers') ? 'active' : '' }}">
                        <i class="fa-solid fa-users"></i>
                        <span>Pelanggan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.report') }}" class="menu-link {{ request()->routeIs('admin.report') ? 'active' : '' }}">
                        <i class="fa-solid fa-chart-line"></i>
                        <span>Reports</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.contacts') }}" class="menu-link {{ request()->routeIs('admin.contacts') ? 'active' : '' }}">
                        <i class="fa-solid fa-envelope"></i>
                        <span>Pesan Masuk</span>
                    </a>
                </li>
            </ul>
            
            <div class="sidebar-logout">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>
        
        <!-- Main Content Area -->
        <div class="main-content">
            @if(request()->routeIs('admin.dashboard'))
                <header class="main-header">
                    <div class="greeting-section">
                        @php
                            $hour = date('H');
                            $greeting = 'Good morning';
                            if ($hour >= 11 && $hour < 15) {
                                $greeting = 'Good afternoon';
                            } elseif ($hour >= 15 || $hour < 4) {
                                $greeting = 'Good evening';
                            }
                            $firstName = explode(' ', auth()->user()->name)[0];
                        @endphp
                        <h2>{{ $greeting }}, {{ $firstName }}</h2>
                        <p>Ringkasan operasional toko CV Budi Luhur Abadi</p>
                    </div>
                    
                    <div class="search-container">
                        <i class="fa-solid fa-magnifying-glass search-icon"></i>
                        <input type="text" class="search-input" placeholder="Search for projects...">
                    </div>
                </header>
            @endif
            
            <!-- Main Yield -->
            @yield('content')
        </div>
    </div>
    
    @yield('extra-scripts')
</body>
</html>
