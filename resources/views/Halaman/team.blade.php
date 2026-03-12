@extends('layout.template')
@section('content')
        <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }

        .team-section {
            padding: 60px 0;
        }

        .team-card {
            background: #ffffff;
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 30px;
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .team-img-container {
            position: relative;
            overflow: hidden;
        }

        .team-img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .team-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            opacity: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.3s ease;
        }

        .team-overlay a {
            color: #fff;
            font-size: 1.5rem;
            margin: 0 10px;
            text-decoration: none;
            transition: transform 0.3s ease;
        }

        .team-overlay a:hover {
            transform: scale(1.2);
        }

        .team-card:hover .team-img {
            transform: scale(1.1);
        }

        .team-card:hover .team-overlay {
            opacity: 1;
        }

        .team-info {
            padding: 20px;
            text-align: center;
        }

        .team-info h4 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #333;
        }

        .team-info p {
            font-size: 1rem;
            color: #666;
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .team-img {
                height: 250px;
            }

            .team-info h4 {
                font-size: 1.3rem;
            }

            .team-info p {
                font-size: 0.9rem;
            }
        }
    </style>
    <section class="team-section">
        <div class="container">
            <h2 class="text-center mb-5">Our Team</h2>
            <div class="row">
                <!-- Team Member 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-card">
                        <div class="team-img-container">
                            <img src="https://via.placeholder.com/400x300" alt="Team Member" class="team-img">
                            <div class="team-overlay">
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                        <div class="team-info">
                            <h4>John Doe</h4>
                            <p>Lead Developer</p>
                            <p class="team-bio">Expert in full-stack development with a focus on scalable architecture.</p>
                        </div>
                    </div>
                </div>
                <!-- Team Member 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-card">
                        <div class="team-img-container">
                            <img src="https://via.placeholder.com/400x300" alt="Team Member" class="team-img">
                            <div class="team-overlay">
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                        <div class="team-info">
                            <h4>Jane Smith</h4>
                            <p>UI/UX Designer</p>
                        </div>
                    </div>
                </div>
                <!-- Team Member 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="team-card">
                        <div class="team-img-container">
                            <img src="{{asset('Assets/img/team-01.png')}}" alt="Team Member" class="team-img">
                            <div class="team-overlay">
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                        <div class="team-info">
                            <h4>Mike Johnson</h4>
                            <p>Project Manager</p>
                            <p class="team-bio">Expert in full-stack development with a focus on scalable architecture.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
@endsection
