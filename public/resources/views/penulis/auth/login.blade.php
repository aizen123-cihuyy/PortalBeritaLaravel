<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penulis Login</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/login-style.css') }}">
</head>

<body>

    <div>
        {{ \Illuminate\Support\Facades\Hash::make('anggoro') }}
    </div>
    <div class="login-container">
        <div class="row g-0 h-100">
            <!-- Left side - Image -->
            <div class="col-lg-6 d-none d-lg-block">
                <div class="login-image">
                    <div class="overlay"></div>
                    <div class="image-text">
                        <h2>Welcome Back</h2>
                        <p>Your creative journey continues here</p>
                    </div>
                </div>
            </div>

            <!-- Right side - Login Form -->
            <div class="col-lg-6 col-md-12">
                <div class="login-form-container">
                    <div class="login-form-wrapper">
                        <div class="brand-logo mb-4">
                            <i class="fas fa-pen-fancy"></i>
                            <span>Writer's Portal</span>
                        </div>

                        <h1 class="login-title">Login to your account</h1>
                        <p class="login-subtitle mb-4">Please enter your credentials to continue</p>

                        <form method="POST" action="{{ route('penulis.login.submit') }}" class="login-form">
                            @csrf
                            <div class="form-group mb-4">
                                <label for="username" class="form-label">username Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input id="username" type="text"
                                        class="form-control @error('username') is-invalid @enderror" name="username"
                                        value="{{ old('username') }}" required autocomplete="username" autofocus
                                        placeholder="Enter your username">
                                </div>
                                @error('username')
                                    <span class="invalid-feedback d-block mt-1" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group mb-3">                                
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input id="password" type="password"
                                        class="form-control @error('password') is-invalid @enderror" name="password"
                                        required autocomplete="current-password" placeholder="Enter your password">
                                    <span class="input-group-text password-toggle" onclick="togglePassword()">
                                        <i class="fas fa-eye" id="toggleIcon"></i>
                                    </span>
                                </div>
                                @error('password')
                                    <span class="invalid-feedback d-block mt-1" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                           
                            <button type="submit" class="btn btn-primary login-btn w-100">
                                <i class="fas fa-sign-in-alt me-2"></i> Sign In
                            </button>                           
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Add floating label effect
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation to form on load
            const formContainer = document.querySelector('.login-form-wrapper');
            setTimeout(() => {
                formContainer.style.opacity = '1';
                formContainer.style.transform = 'translateY(0)';
            }, 200);

            // Add input focus effects
            const formControls = document.querySelectorAll('.form-control');

            formControls.forEach(input => {
                // Add focus effect
                input.addEventListener('focus', function() {
                    this.parentElement.style.boxShadow = '0 0 0 0.25rem rgba(78, 115, 223, 0.25)';
                    this.parentElement.style.borderColor = '#bac8f3';
                });

                // Remove focus effect
                input.addEventListener('blur', function() {
                    this.parentElement.style.boxShadow = 'none';
                    this.parentElement.style.borderColor = '#d1d3e2';
                });
            });

            // Add button click effect
            const loginBtn = document.querySelector('.login-btn');
            loginBtn.addEventListener('click', function() {
                this.classList.add('clicked');
                setTimeout(() => {
                    this.classList.remove('clicked');
                }, 300);
            });
        });
    </script>
</body>

</html>
