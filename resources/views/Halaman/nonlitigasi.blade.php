@extends('layout.template')
@section('content')
    <style>
        :root {
            --primary-color: #0066cc;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #000;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background-color: white;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color);
        }

        .nav-link {
            font-weight: 500;
            color: var(--dark-color);
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: var(--secondary-color);
        }

        .hero {
            background: linear-gradient(135deg, var(--primary-color), var(--dark-color));
            color: white;
            padding: 100px 0;
            position: relative;
        }

        .hero-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
            opacity: 0.6;
        }

        .service-section {
            padding: 80px 0;
        }

        .section-title {
            position: relative;
            margin-bottom: 40px;
            font-weight: 700;
            color: var(--primary-color);
        }

        .section-title::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            margin: auto;
            bottom: -10px;
            width: 80px;
            height: 3px;
            background-color: #437ef4;
        }

        .service-card {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            height: 100%;
            transition: all 0.3s ease;
            border: none;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .service-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: var(--light-color);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 24px;
            color: var(--secondary-color);
        }

        .litigation {
            background-color: #f8f9fa;
        }

        .non-litigation {
            background-color: white;
        }

        .cta-section {
            background: linear-gradient(135deg, var(--secondary-color), #2980b9);
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .btn-cta {
            background-color: white;
            color: var(--secondary-color);
            border-radius: 30px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            background-color: var(--primary-color);
            color: white;
        }
    </style>
    <section class="service-section non-litigation" id="non-litigasi">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-12 text-center">
                    <h2 class="section-title text-center mx-auto">Layanan Non-Litigasi</h2>
                    <p class="lead text-muted">Penyelesaian sengketa di luar pengadilan untuk solusi yang lebih cepat dan
                        kooperatif.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card service-card">
                        <div class="card-body p-4">
                            <div class="service-icon">
                                <i class="fas fa-comments"></i>
                            </div>
                            <h4 class="card-title">Mediasi</h4>
                            <p class="card-text">Memfasilitasi negosiasi antara pihak-pihak yang bersengketa untuk mencapai
                                kesepakatan bersama.</p>
                            <ul class="mt-3">
                                <li>Mediasi keluarga</li>
                                <li>Mediasi bisnis</li>
                                <li>Mediasi perselisihan aset</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card service-card">
                        <div class="card-body p-4">
                            <div class="service-icon">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <h4 class="card-title">Negosiasi</h4>
                            <p class="card-text">Mewakili kepentingan Anda dalam proses negosiasi untuk mendapatkan hasil
                                terbaik.</p>
                            <ul class="mt-3">
                                <li>Negosiasi kontrak</li>
                                <li>Penyelesaian utang</li>
                                <li>Perselisihan komersial</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card service-card">
                        <div class="card-body p-4">
                            <div class="service-icon">
                                <i class="fas fa-stamp"></i>
                            </div>
                            <h4 class="card-title">Konsultasi Hukum</h4>
                            <p class="card-text">Memberikan pendapat dan nasihat hukum terkait permasalahan yang Anda
                                hadapi.</p>
                            <ul class="mt-3">
                                <li>Tinjauan dokumen hukum</li>
                                <li>Analisis risiko hukum</li>
                                <li>Pendapat hukum tertulis</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-4 mb-4">
                    <div class="card service-card">
                        <div class="card-body p-4">
                            <div class="service-icon">
                                <i class="fas fa-file-contract"></i>
                            </div>
                            <h4 class="card-title">Drafting Dokumen</h4>
                            <p class="card-text">Membantu menyusun berbagai dokumen hukum sesuai kebutuhan Anda.</p>
                            <ul class="mt-3">
                                <li>Perjanjian dan kontrak</li>
                                <li>MoU dan kesepakatan</li>
                                <li>Akta dan surat kuasa</li>
                                <li>Dokumen perusahaan</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card service-card">
                        <div class="card-body p-4">
                            <div class="service-icon">
                                <i class="fas fa-scale-balanced"></i>
                            </div>
                            <h4 class="card-title">Arbitrase</h4>
                            <p class="card-text">Pendampingan dalam penyelesaian sengketa melalui proses arbitrase.</p>
                            <ul class="mt-3">
                                <li>Arbitrase komersial</li>
                                <li>Arbitrase internasional</li>
                                <li>Penyusunan klausul arbitrase</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card service-card">
                        <div class="card-body p-4">
                            <div class="service-icon">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <h4 class="card-title">Edukasi Hukum</h4>
                            <p class="card-text">Memberikan pelatihan dan sosialisasi hukum untuk meningkatkan pemahaman
                                masyarakat.</p>
                            <ul class="mt-3">
                                <li>Seminar hukum</li>
                                <li>Workshop kepatuhan</li>
                                <li>Pelatihan untuk komunitas</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
