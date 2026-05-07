<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warehouse Zone - IMS</title>
    <link rel="stylesheet" href="{{ asset('admin.css') }}">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        @include('warehousezone.partials.sidebar')

        <!-- Main Content -->
        <main class="admin-main">
            <!-- Floating Logo Button (visible when sidebar is hidden) -->
            <button class="floating-logo-btn" id="floatingLogoBtn" title="Show Sidebar">
                <img src="{{ asset('img/logo_ims.jfif') }}" alt="IMS Logo">
            </button>

            <!-- Header -->
            <header class="admin-header">
                <h2 class="admin-header-title">@yield('title', 'Overview')</h2>
                
                <div class="admin-header-actions">
                    <div class="notification-wrapper">
                        <button class="icon-btn">
                            <i class="ph ph-bell"></i>
                            <span class="badge" style="background:#f59e0b;">2</span>
                        </button>
                        <div class="notification-dropdown">
                            <div class="notification-header">Notifications</div>
                            <div class="notification-item"><strong>New Task:</strong> Put-away order #RCV-102 assigned.</div>
                            <div class="notification-item"><strong>Alert:</strong> Zone B rack 4 requires counting.</div>
                        </div>
                    </div>
                    
                    <div class="profile-dropdown-wrapper">
                        <div class="user-profile">
                            <div class="user-info" style="text-align: right;">
                                <span class="user-name">John Worker</span>
                                <span class="user-role">Warehouse Staff</span>
                            </div>
                            <div class="user-avatar" style="background:#f59e0b;">
                                J
                            </div>
                        </div>
                        
                        <div class="profile-dropdown-menu">
                            <div class="dropdown-header">
                                <div style="width:40px;height:40px;border-radius:50%;background:#f59e0b;color:white;display:flex;align-items:center;justify-content:center;font-weight:700;margin:0 auto 10px;">J</div>
                                <strong>John Worker</strong>
                                <span>Warehouse Staff</span>
                            </div>
                            <div class="dropdown-item">
                                <i class="ph ph-phone"></i> +1 234 567 8901
                            </div>
                            <div class="dropdown-item">
                                <i class="ph ph-envelope-simple"></i> john.w@inventorypro.com
                            </div>
                            <div class="dropdown-divider"></div>
                            <a href="/" class="dropdown-item text-danger">
                                <i class="ph ph-sign-out"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="admin-content">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Sidebar Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('adminSidebar');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const floatingBtn = document.getElementById('floatingLogoBtn');

            function toggleSidebar() {
                if(sidebar) sidebar.classList.toggle('mini');
            }

            if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
            if (floatingBtn) floatingBtn.addEventListener('click', toggleSidebar);

            // Accordion Submenu Logic
            const menuLinks = document.querySelectorAll('.has-submenu');
            
            menuLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const parentItem = this.parentElement;
                    
                    document.querySelectorAll('.menu-item.open').forEach(item => {
                        if (item !== parentItem) {
                            item.classList.remove('open');
                        }
                    });

                    parentItem.classList.toggle('open');
                });
            });
        });
    </script>
</body>
</html>
