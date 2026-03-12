@extends('layout.template')
@section('content')
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f8f9fa;
        }

        .vision-mission {
            padding: 60px 0;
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
            background-color: #437ef4;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-10px);
        }

        .card-img {
            max-height: 200px;
            object-fit: cover;
            border-radius: 15px 15px 0 0;
        }

        @media (max-width: 768px) {
            .header-section {
                padding: 60px 0;
            }

            .vision-mission {
                padding: 30px 0;
            }
        }
    </style>


    <!-- Vision and Mission Section -->
    <section class="vision-mission ">
        <div class="container">
            <h2 class="text-center section-title">Visi & Misi Lembaga Bantuan Hukum</h2>
            <div class="row g-4">
                <!-- Visi -->
                <div class="col-md-6">
                    <div class="card">
                        <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40" class="card-img"
                            alt="Visi">
                        <div class="card-body">
                            <h3 class="card-title text-center">Visi</h3>
                            <p class="card-text text-center">
                                Menjadi lembaga bantuan hukum yang profesional, mandiri, dan terpercaya dalam mewujudkan
                                keadilan dan perlindungan hukum bagi seluruh lapisan masyarakat, khususnya kelompok rentan
                                dan termarjinalkan.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Misi -->
                <div class="col-md-6">
                    <div class="card">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c" class="card-img"
                            alt="Misi">
                        <div class="card-body">
                            <h3 class="card-title text-center">Misi</h3>
                            <ul class="card-text">
                                <li>Menyediakan layanan bantuan hukum secara gratis bagi masyarakat kurang mampu.</li>
                                <li>Mengedukasi masyarakat tentang hak dan kewajiban hukum mereka.</li>
                                <li>Melakukan advokasi terhadap kebijakan yang tidak adil dan melanggar hak asasi manusia.
                                </li>
                                <li>Membangun jaringan kerja sama dengan institusi hukum, pemerintah, dan masyarakat sipil.
                                </li>
                                <li>Meningkatkan kapasitas dan profesionalitas advokat serta paralegal dalam memberikan
                                    bantuan hukum.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
