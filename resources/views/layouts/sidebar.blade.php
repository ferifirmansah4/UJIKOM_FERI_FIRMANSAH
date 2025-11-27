<ul class="nav">
    <!-- Profile -->
    <li class="nav-item nav-profile">
        <a href="#" class="nav-link">
            <div class="nav-profile-image">
                <img src="{{ asset('assets/images/faces/face1.jpg') }}" alt="profile" />
                <span class="login-status online"></span>
            </div>
            <div class="nav-profile-text d-flex flex-column">
                <span class="font-weight-bold mb-2">David Grey. H</span>
                <span class="text-secondary text-small">Project Manager</span>
            </div>
            <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
        </a>
    </li>

    <!-- Dashboard -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <span class="menu-title">Dashboard</span>
            <i class="mdi mdi-home menu-icon"></i>
        </a>
    </li>

    <!-- Pelanggan -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('pelanggan.index') }}">
            <span class="menu-title">Pelanggan</span>
            <i class="mdi mdi-contacts menu-icon"></i>
        </a>
    </li>

    <!-- Penjualan -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('penjualan.index') }}">
            <span class="menu-title">Penjualan</span>
            <i class="mdi mdi-format-list-bulleted menu-icon"></i>
        </a>
    </li>

    <!-- Produk -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('produk.index') }}">
            <span class="menu-title">Produk</span>
            <i class="mdi mdi-table-large menu-icon"></i>
        </a>
    </li>

        <!-- Produk -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('user.index') }}">
            <span class="menu-title">Kasir</span>
            <i class="mdi mdi-table-large menu-icon"></i>
        </a>
    </li>

    <!-- Logout -->
<li class="nav-item">
    <a class="nav-link" href="{{ route('logout') }}"
       onclick="event.preventDefault(); confirmLogout();">
        <span class="menu-title">Logout</span>
        <i class="mdi mdi-logout menu-icon"></i>
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</li>

<script>
    function confirmLogout() {
        if (confirm('Yakin ingin logout?')) {
            document.getElementById('logout-form').submit();
        }
    }
</script>

</ul>
