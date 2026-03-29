<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-book"></i>
        </div>
        <div class="sidebar-brand-text mx-3">MyPerpus</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ Request::is('/') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>
    

    @auth
        @if(Auth::user()->name === 'Admin Pusat')
            <li class="nav-item {{ Request::is('users*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ url('/users') }}">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Pustakawan</span>
                </a>
            </li>
        @endif
    @endauth


    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Data Perpustakaan
    </div>
    <li class="nav-item {{ Request::is('anggota*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/anggota') }}">
            <i class="fas fa-fw fa-id-card"></i>
            <span>Data Anggota</span>
        </a>
    </li>
    <li class="nav-item {{ Request::is('buku*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/buku') }}">
            <i class="fas fa-fw fa-book"></i>
            <span>Data Buku</span>
        </a>
    </li>

    <li class="nav-item {{ Request::is('penerbit*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/penerbit') }}">
            <i class="fas fa-fw fa-user-circle"></i>
            <span>Data Penerbit</span>
        </a>
    </li>

    <li class="nav-item {{ Request::is('kategori*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/kategori') }}">
            <i class="fas fa-fw fa-tags"></i>
            <span>Data Kategori Buku</span>
        </a>
    </li>

    <li class="nav-item {{ Request::is('jenis*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/jenis') }}">
            <i class="fas fa-fw fa-layer-group"></i>
            <span>Data Jenis Buku</span>
        </a>
    </li>
     <!-- Divider -->
    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Data Peminjaman Buku
    </div>

    <li class="nav-item {{ Request::is('peminjaman*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/peminjaman') }}">
            <i class="fas fa-fw fa-book-reader"></i>
            <span>Log Peminjaman</span>
        </a>
    </li>

    <!-- <li class="nav-item {{ Request::is('buku*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/buku') }}">
            <i class="fas fa-fw fa-folder-open"></i>
            <span>Pengembalian Buku</span>
        </a>
    </li>

    <li class="nav-item {{ Request::is('penerbit*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/penerbit') }}">
            <i class="fas fa-fw fa-file-text"></i>
            <span>Perpanjangan Peminjaman</span>
        </a>
    </li> -->


    <!-- Nav Item - Pages Collapse Menu -->
    <!-- <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-cog"></i>
            <span>Components</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Custom Components:</h6>
                <a class="collapse-item" href="buttons.html">Buttons</a>
                <a class="collapse-item" href="cards.html">Cards</a>
            </div>
        </div>
    </li> -->

    <!-- Nav Item - Utilities Collapse Menu -->
    <!-- <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
            aria-expanded="true" aria-controls="collapseUtilities">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Utilities</span>
        </a>
        <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Custom Utilities:</h6>
                <a class="collapse-item" href="utilities-color.html">Colors</a>
                <a class="collapse-item" href="utilities-border.html">Borders</a>
                <a class="collapse-item" href="utilities-animation.html">Animations</a>
                <a class="collapse-item" href="utilities-other.html">Other</a>
            </div>
        </div>
    </li> -->


    

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

    <!-- Sidebar Message -->
    <div class="sidebar-card d-none d-lg-flex">
        <img class="sidebar-card-illustration mb-2" src="{{asset('assets')}}/img/undraw_rocket.svg" alt="...">
        <p class="text-center mb-2">
            <strong>Sistem Perpustakaan</strong> memudahkan pengelolaan data buku dan anggota secara cepat dan terstruktur.
        </p>
    </div>


</ul>