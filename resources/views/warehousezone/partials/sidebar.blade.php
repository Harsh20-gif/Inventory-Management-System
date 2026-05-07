<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header" id="sidebarToggleBtn" title="Toggle Sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('img/logo_ims.jfif') }}" alt="IMS Logo">
            <span>Inventory Pro</span>
        </div>
    </div>
    
    <nav class="sidebar-menu">
        <ul class="menu-list">
            <li class="menu-item">
                <a href="/warehouse/dashboard" class="menu-link {{ Request::is('warehouse/dashboard') ? 'active' : '' }}" data-label="Dashboard">
                    <div class="menu-title-wrap">
                        <i class="ph ph-squares-four menu-icon"></i>
                        <span>Dashboard</span>
                    </div>
                </a>
            </li>
            
            <li class="menu-item">
                <a href="/warehouse/operations/receive" class="menu-link {{ Request::is('warehouse/operations/receive') ? 'active' : '' }}" data-label="Receive Goods">
                    <div class="menu-title-wrap">
                        <i class="ph ph-truck menu-icon"></i>
                        <span>Receive Goods</span>
                    </div>
                </a>
            </li>

            <li class="menu-item">
                <a href="/warehouse/operations/put-away" class="menu-link {{ Request::is('warehouse/operations/put-away') ? 'active' : '' }}" data-label="Put Away">
                    <div class="menu-title-wrap">
                        <i class="ph ph-box-arrow-down menu-icon"></i>
                        <span>Put Away (Stock In)</span>
                    </div>
                </a>
            </li>

            <li class="menu-item">
                <a href="/warehouse/operations/pick-pack" class="menu-link {{ Request::is('warehouse/operations/pick-pack') ? 'active' : '' }}" data-label="Pick / Pack / Ship">
                    <div class="menu-title-wrap">
                        <i class="ph ph-package menu-icon"></i>
                        <span>Pick/Pack/Ship (Out)</span>
                    </div>
                </a>
            </li>

            <li class="menu-item">
                <a href="/warehouse/operations/transfer" class="menu-link {{ Request::is('warehouse/operations/transfer') ? 'active' : '' }}" data-label="Stock Transfer">
                    <div class="menu-title-wrap">
                        <i class="ph ph-arrows-left-right menu-icon"></i>
                        <span>Stock Transfer</span>
                    </div>
                </a>
            </li>

            <li class="menu-item">
                <a href="/warehouse/operations/count" class="menu-link {{ Request::is('warehouse/operations/count') ? 'active' : '' }}" data-label="Stock Count">
                    <div class="menu-title-wrap">
                        <i class="ph ph-list-numbers menu-icon"></i>
                        <span>Stock Count</span>
                    </div>
                </a>
            </li>

            <li class="menu-item">
                <a href="/warehouse/operations/view-stock" class="menu-link {{ Request::is('warehouse/operations/view-stock') ? 'active' : '' }}" data-label="View Stock">
                    <div class="menu-title-wrap">
                        <i class="ph ph-magnifying-glass menu-icon"></i>
                        <span>View Stock</span>
                    </div>
                </a>
            </li>

            <li class="menu-item">
                <a href="/warehouse/tasks" class="menu-link {{ Request::is('warehouse/tasks') ? 'active' : '' }}" data-label="My Tasks">
                    <div class="menu-title-wrap">
                        <i class="ph ph-clipboard-text menu-icon"></i>
                        <span>My Tasks</span>
                    </div>
                </a>
            </li>

            <li class="menu-item">
                <a href="/warehouse/profile" class="menu-link {{ Request::is('warehouse/profile') ? 'active' : '' }}" data-label="My Profile">
                    <div class="menu-title-wrap">
                        <i class="ph ph-user menu-icon"></i>
                        <span>My Profile</span>
                    </div>
                </a>
            </li>

            <li class="menu-item" style="margin-top: 20px;">
                <a href="/" class="menu-link" data-label="Logout">
                    <div class="menu-title-wrap">
                        <i class="ph ph-sign-out menu-icon" style="color: #ef4444;"></i>
                        <span style="color: #ef4444;">Logout</span>
                    </div>
                </a>
            </li>
        </ul>
    </nav>
</aside>
