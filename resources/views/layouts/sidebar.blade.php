<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="{{ route('dashboard') }}" class="brand-link">

        <i class="fas fa-boxes text-white ml-3"></i>

        <span class="brand-text font-weight-light ml-2">
            Inventaris Barang
        </span>

    </a>

    <div class="sidebar">

        <div class="user-panel mt-3 pb-3 mb-3 d-flex">

            <div class="info">
                <a href="{{ route('profile.edit') }}" class="d-block">
                    {{ Auth::user()->name }}
                </a>
            </div>

        </div>

        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">

                <li class="nav-header">
                    MASTER DATA
                </li>

                <li class="nav-item">

                    <a href="{{ route('kategori.index') }}"
                        class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tags"></i>

                        <p>Kategori</p>

                    </a>

                </li>

                <li class="nav-item">

                    <a href="{{ route('supplier.index') }}"
                        class="nav-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-truck"></i>

                        <p>Supplier</p>

                    </a>

                </li>

                <li class="nav-item">

                   <a href="{{ route('lokasi.index') }}"
                        class="nav-link {{ request()->routeIs('lokasi.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-map-marker-alt"></i>

                        <p>Lokasi</p>

                    </a>

                </li>

                <li class="nav-item">

                   <a href="{{ route('barang.index') }}"
                        class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-box"></i>

                        <p>Barang</p>

                    </a>

                </li>

                <li class="nav-header">
                    TRANSAKSI
                </li>

                <li class="nav-item">

                   <a href="{{ route('barang_masuk.index') }}"
                        class="nav-link {{ request()->routeIs('barang_masuk.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-arrow-down"></i>

                        <p>Barang Masuk</p>
                        
                    </a>

                </li>

                <li class="nav-item">

                    <a href="{{ route('barang_keluar.index') }}"
                        class="nav-link {{ request()->routeIs('barang_keluar.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-arrow-up"></i>

                        <p>Barang Keluar</p>

                    </a>

                </li>

            </ul>

        </nav>

    </div>

</aside>