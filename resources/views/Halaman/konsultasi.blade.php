@extends('layout.template')
@section('content')
    <style>
        .consultation-section {
            background-color: #f8f9fa;
            padding: 30px 0;
        }

        .consultation-card {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .consultation-card:hover {
            transform: translateY(-10px);
        }

        .card-img-container {
            height: 300px;
            overflow: hidden;
        }

        .card-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .consultation-card:hover .card-img-container img {
            transform: scale(1.05);
        }

        .consultation-info {
            padding: 25px;
        }

        .whatsapp-btn {
            background-color: #25D366;
            color: white;
            border-radius: 50px;
            padding: 12px 24px;
            transition: all 0.3s ease;
            font-weight: 600;
            border: none;
        }

        .whatsapp-btn:hover {
            background-color: #128C7E;
            box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
            transform: translateY(-2px);
        }

        .section-title {
            margin-bottom: 50px;
            position: relative;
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
            background-color: #4525d3;
        }

        .credential-badge {
            display: inline-block;
            font-size: 1rem;
            font-weight: 500;
            color: #6c757d;
            background-color: #f8f9fa;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            margin-left: 0.5rem;
            border: 1px solid #dee2e6;
        }
    </style>
    </head>

    <body>

        <section class="consultation-section">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-md-8">
                        <h2 class="section-title mb-4">Konsultasi Dengan Kami</h2>
                        <p class="text-muted mb-4">Butuh bantuan? Tim kami siap membantu Anda dengan solusi terbaik. Konsultasikan
                            kebutuhan Anda sekarang!</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="consultation-card">
                            <div class="card-img-container">
                                <img src="{{ asset('Assets/img/team-01.png') }}" alt="Konsultan" class="img-fluid">
                            </div>
                            <div class="consultation-info">
                                <h4>EKO NURHIDAYAT <span class="credential-badge">S.H</span></h4>
                                <p class="text-muted">Dengan pengalaman lebih dari 5 tahun, tim kami siap membantu
                                    menyelesaikan masalah Anda dengan solusi yang tepat dan efisien.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="consultation-card h-100">
                            <div class="consultation-info d-flex flex-column justify-content-center h-100">
                                <h3 class="mb-4">Hubungi Kami Sekarang</h3>
                                <p class="mb-4">Konsultasi langsung dengan tim ahli kami melalui WhatsApp untuk
                                    mendapatkan solusi terbaik sesuai kebutuhan Anda.</p>

                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-light p-3 rounded-circle me-3">
                                        <i class="bi bi-telephone-fill text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Telepon</h5>
                                        <p class="mb-0">+6287 7378 66280</p>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-light p-3 rounded-circle me-3">
                                        <i class="bi bi-envelope-fill text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Email</h5>
                                        <p class="mb-0">konsultasi@example.com</p>
                                    </div>
                                </div>

                                <a href="https://wa.me/6287737866280" target="_blank"
                                    class="whatsapp-btn d-flex align-items-center justify-content-center">
                                    <i class="bi bi-whatsapp me-2 fs-5"></i> Chat via WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="consultation-card">
                            <div class="card-img-container">
                                <img src="{{asset('Assets/img/1admin.jpg')}}" alt="Konsultan" class="img-fluid">
                            </div>
                            <div class="consultation-info">
                                <h4>UMI MUJIARTI <span class="credential-badge">S.H, M.H</span></h4>
                                <p class="text-muted">Dengan pengalaman lebih dari 5 tahun, tim kami siap membantu
                                    menyelesaikan masalah Anda dengan solusi yang tepat dan efisien.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="consultation-card h-100">
                            <div class="consultation-info d-flex flex-column justify-content-center h-100">
                                <h3 class="mb-4">Hubungi Kami Sekarang</h3>
                                <p class="mb-4">Konsultasi langsung dengan tim ahli kami melalui WhatsApp untuk
                                    mendapatkan solusi terbaik sesuai kebutuhan Anda.</p>

                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-light p-3 rounded-circle me-3">
                                        <i class="bi bi-telephone-fill text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Telepon</h5>
                                        <p class="mb-0">+6281 3287 82417</p>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-light p-3 rounded-circle me-3">
                                        <i class="bi bi-envelope-fill text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Email</h5>
                                        <p class="mb-0">konsultasi@example.com</p>
                                    </div>
                                </div>

                                <a href="https://wa.me/6281328782417" target="_blank"
                                    class="whatsapp-btn d-flex align-items-center justify-content-center">
                                    <i class="bi bi-whatsapp me-2 fs-5"></i> Chat via WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="consultation-card">
                            <div class="card-img-container">
                                <img src="{{asset('Assets/img/team-01.png')}}" alt="Konsultan" class="img-fluid">
                            </div>
                            <div class="consultation-info">
                                <h4>GUGAT BUDI PRASONGKO <span class="credential-badge">S.H.I</span></h4>
                                <p class="text-muted">Dengan pengalaman lebih dari 5 tahun, tim kami siap membantu
                                    menyelesaikan masalah Anda dengan solusi yang tepat dan efisien.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="consultation-card h-100">
                            <div class="consultation-info d-flex flex-column justify-content-center h-100">
                                <h3 class="mb-4">Hubungi Kami Sekarang</h3>
                                <p class="mb-4">Konsultasi langsung dengan tim ahli kami melalui WhatsApp untuk
                                    mendapatkan solusi terbaik sesuai kebutuhan Anda.</p>

                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-light p-3 rounded-circle me-3">
                                        <i class="bi bi-telephone-fill text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Telepon</h5>
                                        <p class="mb-0">+6285737866280</p>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-light p-3 rounded-circle me-3">
                                        <i class="bi bi-envelope-fill text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Email</h5>
                                        <p class="mb-0">konsultasi@example.com</p>
                                    </div>
                                </div>

                                <a href="https://wa.me/6281234567890"
                                    class="whatsapp-btn d-flex align-items-center justify-content-center">
                                    <i class="bi bi-whatsapp me-2 fs-5"></i> Chat via WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endsection
