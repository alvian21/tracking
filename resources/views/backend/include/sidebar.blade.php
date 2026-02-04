<aside id="sidebar-wrapper">
    <div class="sidebar-brand">
        <a href="#">Tiberman</a>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
        <a href="#">Ts</a>
    </div>
    <ul class="sidebar-menu">
        <li class="menu-header"></li>
        <li @yield('dashboard')>
            <a class="nav-link" href="{{ route('dashboard.index') }}">
                <i class="fas fa-columns"></i> <span>Dashboard</span>
            </a>
        </li>
        @can('surat-jalan.read')
            <li class="@yield('surat_jalan')">
                <a class="nav-link" href="{{ route('surat_jalan.index') }}">
                    <i class="fas fa-file-invoice"></i> <span>Surat Jalan</span>
                </a>
            </li>
        @endcan
        @can('scan-tracking.scan')
            <li class="@yield('scan')">
                <a class="nav-link" href="{{ route('surat_jalan.scan') }}">
                    <i class="fas fa-qrcode"></i> <span>Scan QR Tracking</span>
                </a>
            </li>
        @endcan

        @role('Super User')
        <li class="menu-header">Management</li>
        <li class="@yield('groups')">
            <a class="nav-link" href="{{ route('groups.index') }}">
                <i class="fas fa-users-cog"></i> <span>Manage Groups</span>
            </a>
        </li>
        <li class="@yield('users')">
            <a class="nav-link" href="{{ route('users.index') }}">
                <i class="fas fa-users"></i> <span>Manage Users</span>
            </a>
        </li>
        @endrole

    </ul>
</aside>