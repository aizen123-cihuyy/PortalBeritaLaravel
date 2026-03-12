<!-- Navbar -->
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top custom-navbar">
    <div class="container">
        <a class="navbar-brand" href="/"><img src="{{ asset('Assets/img/DOLLA-removebg-preview.png') }}"
                style="width: 80px" height="80px;" alt=""></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="/">
                        <i class="fa fa-home" aria-hidden="true"></i> Beranda
                    </a>
                </li>

                <li class="nav-item dropdown hover-dropdown">
                    <a class="nav-link {{ Request::is('/halaman/*') && isset($kategoriList) ? 'active' : '' }}" href="#" role="button" id="beritaDropdown">
                        Berita
                    </a>
                    <ul class="dropdown-menu fade-in" aria-labelledby="beritaDropdown">
                        @foreach ($kategoriList as $kategori)
                            <li class="nav-item">
                                <a class="dropdown-item {{ Request::is('halaman/' . $kategori->slug) ? 'active' : '' }}" 
                                    href="{{ url('/halaman/' . $kategori->slug) }}">
                                    {{ $kategori->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Request::is('halaman/konsultasi') ? 'active' : '' }}" href="/halaman/konsultasi">Konsultasi Hukum</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('halaman/edukasi') ? 'active' : '' }}" href="/halaman/edukasi">Edukasi Hukum</a>
                </li>
               

                <li class="nav-item dropdown hover-dropdown">
                    <a class="nav-link 
                        {{ Request::is('halaman/visimisi') || 
                           Request::is('halaman/team') || 
                           Request::is('halaman/litigasi') || 
                           Request::is('halaman/nonlitigasi') ? 'active' : '' }}" 
                        href="#" role="button" id="profileDropdown">
                        Profile
                    </a>
                    <ul class="dropdown-menu fade-in" aria-labelledby="profileDropdown">
                        <li><a class="dropdown-item" href="#">Tentang LBH</a></li>
                        <li><a class="dropdown-item {{ Request::is('halaman/visimisi') ? 'active' : '' }}" href="/halaman/visimisi">Visi dan Misi</a></li>
                        <li><a class="dropdown-item {{ Request::is('halaman/team') ? 'active' : '' }}" href="/halaman/team">Struktur Organisasi</a></li>
                        <li><a class="dropdown-item {{ Request::is('halaman/litigasi') ? 'active' : '' }}" href="/halaman/litigasi">Litigasi</a></li>
                        <li><a class="dropdown-item {{ Request::is('halaman/nonlitigasi') ? 'active' : '' }}" href="/halaman/nonlitigasi">Non Litigasi</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>


<style>
    /* Styling untuk navbar */
    .custom-navbar {
        background-color: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 15px 0;
        transition: all 0.3s ease;
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        height: 80px;
    }

    .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
        color: #333;
        font-family: 'poppins', sans-serif;
    }

    .brand-highlight {
        color: #0d6efd;
        margin-left: 2px;
    }

    .navbar-nav .nav-link {
        color: #333;
        font-weight: 500;
        padding: 0.5rem 1rem;
        position: relative;
        transition: color 0.3s ease;
    }

    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
        color: #0d6efd;
    }

    .navbar-nav .nav-link::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: 0;
        left: 50%;
        background-color: #0d6efd;
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }

    .navbar-nav .nav-link:hover::after,
    .navbar-nav .nav-link.active::after {
        width: 70%;
    }

    /* Styling untuk dropdown */
    .hover-dropdown {
        position: relative;
    }

    .hover-dropdown .dropdown-menu {
        display: block;
        visibility: hidden;
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.3s ease;
        margin-top: 0;
        border-radius: 8px;
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.4);
        padding: 10px 0;
    }

    .hover-dropdown:hover .dropdown-menu,
    .hover-dropdown.show .dropdown-menu {
        visibility: visible;
        opacity: 1;
        transform: translateY(0);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.4);
    }

    .dropdown-item {
        padding: 8px 20px;
        color: #333;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .dropdown-item:hover {
        background-color: #f8f9fa;
        color: #0d6efd;
        padding-left: 25px;
    }

    /* Styling untuk tombol login */
    .login-btn {
        border-radius: 50px;
        padding: 8px 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid #0d6efd;
    }

    .login-btn:hover {
        background-color: #0d6efd;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(13, 110, 253, 0.25);
    }

    /* Responsive styling untuk mobile */
    @media (max-width: 991.98px) {

        /* Styling untuk navbar */
        .navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            height: 110px;
        }


        .navbar-collapse {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .hover-dropdown .dropdown-menu {
            position: static;
            visibility: hidden;
            opacity: 0;
            max-height: 0;
            overflow: hidden;
            box-shadow: none;
            padding: 0;
            margin: 0;
            transition: all 0.3s ease;
        }

        .hover-dropdown:hover .dropdown-menu,
        .hover-dropdown.show .dropdown-menu {
            visibility: visible;
            opacity: 1;
            max-height: 300px;
            padding: 10px 0;
        }

        .dropdown-item {
            padding-left: 30px;
        }

        .dropdown-item:hover {
            padding-left: 35px;
        }

        .dropdown-item::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background-color: #0d6efd;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .navbar-nav .nav-link::after {
            display: none;
        }
    }

    /* Animasi fade-in untuk dropdown */
    .fade-in {
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
