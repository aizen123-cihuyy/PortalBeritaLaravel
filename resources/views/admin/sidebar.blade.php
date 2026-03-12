<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-start" href="/penulis/dashboard">
        <div class="sidebar-brand-icon mt-2">
            <img src="{{ asset('Assets/img/DOLLA-removebg-preview.png') }}" style="width: 80px;" height="80px;"
                alt="" class="mt-2 rounded-circle">
        </div>
        <div class="sidebar-brand-text mx-3"></div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->is('admin/dashboard*') ? 'active' : '' }} mt-2">
        <a class="nav-link" href="/admin/dashboard">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Konten
    </div>

    <!-- Nav Item - Artikel -->
    <li class="nav-item {{ request()->is('admin/artikel*') ? 'active' : '' }}">
        <a class="nav-link" href="/admin/artikel">
            <i class="fas fa-fw fa-newspaper"></i>
            <span>Artikel</span>
        </a>
    </li>

    <li class="nav-item {{ request()->is('admin/kategori*') ? 'active' : '' }}">
        <a class="nav-link" href="/admin/kategori">
            <i class="fas fa-fw fa-tags"></i>
            <span>Category</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Pengguna
    </div>

    <!-- Nav Item - Penulis -->
    <li class="nav-item {{ request()->is('admin/authors*') ? 'active' : '' }}">
        <a class="nav-link" href="/admin/authors">
            <i class="fas fa-fw fa-users"></i>
            <span>Penulis</span>
        </a>
    </li>

    <!-- Nav Item - Pengajuan -->
    <li class="nav-item {{ request()->is('admin/pengajuan*') ? 'active' : '' }}">
        <a class="nav-link" href="/admin/pengajuan/">
            <i class="fas fa-fw fa-clipboard-check"></i>
            <span>Pengajuan Artikel</span>
        </a>
    </li>

    <!-- Nav Item - Materi -->
    <li class="nav-item {{ request()->is('admin/materi*') ? 'active' : '' }}">
        <a class="nav-link" href="/admin/materi/">
            <i class="fas fa-fw fa-book"></i>
            <span>Materi</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Pengaturan
    </div>

    <!-- Nav Item - Profil -->
    <li class="nav-item {{ request()->is('admin/editprofile*') ? 'active' : '' }}">
        <a class="nav-link" href="/admin/editprofile">
            <i class="fas fa-fw fa-user-cog"></i>
            <span>Profil</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    {{-- <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div> --}}
</ul>
<style>
    .sidebar-brand:hover {
        text-decoration: none;
        background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
    }

    .sidebar-brand-icon img {
        transition: all 0.3s ease;
        border: 3px solid rgba(255, 255, 255, 0.2);
    }

    .sidebar-brand-icon img:hover {
        transform: scale(1.05);
        border-color: rgba(255, 255, 255, 0.4);
    }

    .sidebar-divider {
        border-top: 1px solid rgba(255, 255, 255, 0.15);
        /* margin: 0.5rem 1rem; */
    }

    .sidebar-heading {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 0.1rem;
        text-transform: uppercase;
        padding: 1rem 1.5rem 0.5rem;
        margin-bottom: 0;
    }

    .nav-item {
        margin: 0.2rem 0;
    }

    .nav-link {
        display: flex;
        align-items: flex-start;
        /* padding: 1rem 1.5rem; */
        color: rgba(255, 255, 255, 0.8) !important;
        text-decoration: none;
        /* font-size: 0.85rem; */
        font-weight: 400;
        border-radius: 0.35rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        transition: left 0.5s;
    }

    .nav-link:hover::before {
        left: 100%;
    }

    .nav-link:hover {
        color: #fff !important;
        background-color: rgba(255, 255, 255, 0.1);
        transform: translateX(5px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .nav-link i {
        font-size: 0.85rem;
        margin-right: 0.85rem;
        width: 20px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .nav-link:hover i {
        transform: scale(1.1);
    }

    /* Active Navigation Item */
    .nav-item.active .nav-link {
        color: #fff !important;
        background: linear-gradient(135deg, #044d96 0%, #eaeaeaea 100%);
        box-shadow: 0 5px 20px rgba(79, 172, 254, 0.3);
        /* transform: translateX(8px); */
        border-left: 4px solid #00f2fe;
    }

    .nav-item.active .nav-link i {
        color: #fff;
        transform: scale(1.6);
    }

    .nav-item.active .nav-link::after {
        content: '';
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        width: 8px;
        height: 8px;
        background: #fff;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            transform: translateY(-50%) scale(1);
            opacity: 1;
        }

        50% {
            transform: translateY(-50%) scale(1.2);
            opacity: 0.7;
        }

        100% {
            transform: translateY(-50%) scale(1);
            opacity: 1;
        }
    }
</style>

<script>
    // Sidebar Toggle Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('accordionSidebar');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('toggled');

                // Save sidebar state to localStorage
                if (sidebar.classList.contains('toggled')) {
                    localStorage.setItem('sidebarToggled', 'true');
                } else {
                    localStorage.setItem('sidebarToggled', 'false');
                }
            });
        }

        // Restore sidebar state from localStorage
        const sidebarState = localStorage.getItem('sidebarToggled');
        if (sidebarState === 'true') {
            sidebar.classList.add('toggled');
        }

        // Mobile sidebar toggle
        const mobileToggle = document.querySelector('[data-toggle="sidebar"]');
        if (mobileToggle) {
            mobileToggle.addEventListener('click', function() {
                sidebar.classList.toggle('show');
            });
        }

        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !e.target.matches('[data-toggle="sidebar"]')) {
                    sidebar.classList.remove('show');
                }
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
            }
        });

        // Add smooth scrolling to sidebar links
        const sidebarLinks = document.querySelectorAll('.sidebar .nav-link');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                // Add loading effect
                const icon = this.querySelector('i');
                if (icon) {
                    icon.style.animation = 'spin 0.5s linear';
                    setTimeout(() => {
                        icon.style.animation = '';
                    }, 500);
                }
            });
        });
    });

    // CSS Animation keyframes for spin effect
    const style = document.createElement('style');
    style.textContent = `
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
`;
    document.head.appendChild(style);
</script>
