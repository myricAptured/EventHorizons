<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Organizer Login - Event Horizon</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

        <!-- Styles -->
        <style>
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
            }
            
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            @keyframes slideInFromLeft {
                from {
                    opacity: 0;
                    transform: translateX(-30px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }
            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            body {
                font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
                margin: 0;
                padding: 0;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                background: url('/img/pupfronr.jpg') center/cover no-repeat;
                position: relative;
                overflow: hidden;
            }

            body::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(135deg, rgba(29, 78, 216, 0.8) 0%, rgba(37, 99, 235, 0.7) 25%, rgba(59, 130, 246, 0.6) 50%, rgba(96, 165, 250, 0.5) 75%, rgba(147, 197, 253, 0.4) 100%);
                pointer-events: none;
                z-index: 0;
            }

            .university-bg {
                position: absolute;
                bottom: 20px;
                right: 20px;
                color: rgba(255, 255, 255, 0.3);
                font-size: 14px;
                font-weight: 600;
                text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
                z-index: 0;
            }

            .container {
                position: relative;
                z-index: 1;
                width: 100%;
                max-width: 520px;
                padding: 1rem;
            }

            .login-card {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                border-radius: 16px;
                padding: 2.5rem;
                box-shadow: 
                    0 25px 50px rgba(0, 0, 0, 0.15),
                    0 0 0 1px rgba(255, 255, 255, 0.2);
                width: 100%;
                text-align: center;
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .logo {
                width: 100px;
                height: 100px;
                background: url('/img/logo1.png') center/contain no-repeat;
                margin: 0 auto 1.5rem;
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
                animation: float 2s ease-in-out infinite;
                transition: transform 0.3s ease;
            }

            .logo:hover {
                transform: scale(1.1) translateY(-5px);
            }

            .logo::before {
                display: none;
            }

            .logo::after {
                display: none;
            }

            .login-title {
                font-size: 1.75rem;
                font-weight: 700;
                color: #1f2937;
                margin: 0 0 0.5rem 0;
                line-height: 1.2;
                background: linear-gradient(135deg, #7f1d1d 0%, #991b1b 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                animation: slideInFromLeft 0.6s ease-out 0.75s both;;
            }

            .login-subtitle {
                color: #6b7280;
                font-size: 0.9rem;
                margin-bottom: 2.5rem;
                font-weight: 500;
                animation: slideInFromLeft 0.6s ease-out 0.3s both;
            }

            .required {
                color: #ef4444;
                font-weight: bold;
            }

            .form-group {
                margin-bottom: 1.5rem;
                text-align: left;
                animation: slideInFromLeft 0.6s ease-out 0.45s both;
            }

            .form-group:nth-child(2) {
                animation-delay: 0.6s;
            }

            .form-label {
                display: block;
                margin-bottom: 0.5rem;
                font-weight: 600;
                color: #374151;
                font-size: 0.875rem;
            }

            .form-label .required {
                color: #ef4444;
                margin-left: 2px;
            }

            .form-input {
                width: 100%;
                padding: 0.875rem;
                border: 1px solid #d1d5db;
                border-radius: 8px;
                font-size: 0.875rem;
                transition: all 0.2s ease;
                background: white;
            }

            .form-input:focus {
                outline: none;
                border-color: #991b1b;
                box-shadow: 0 0 0 3px rgba(153, 27, 27, 0.1);
            }

            .form-input::placeholder {
                color: #9ca3af;
            }

            .login-btn {
                width: 100%;
                padding: 0.875rem;
                background: linear-gradient(135deg, #991b1b 0%, #b91c1c 100%);
                color: white;
                border: none;
                border-radius: 8px;
                font-size: 0.875rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                margin-bottom: 1.5rem;
            }

            .login-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(153, 27, 27, 0.4);
            }

            .login-links {
                font-size: 0.875rem;
                margin-bottom: 1.5rem;
            }

            .login-links a {
                color: #991b1b;
                text-decoration: none;
                font-weight: 500;
            }

            .login-links a:hover {
                text-decoration: underline;
            }

            .back-link {
                color: #6b7280;
                text-decoration: none;
                font-size: 0.875rem;
                font-weight: 500;
                display: inline-flex;
                align-items: center;
                gap: 0.25rem;
            }

            .back-link:hover {
                color: #991b1b;
            }

            @media (max-width: 480px) {
                .login-card {
                    padding: 2rem;
                    margin: 1rem;
                }
                
                .login-title {
                    font-size: 1.5rem;
                }
            }
        </style>
    </head>

    <body>
        <div class="university-bg">
            POLYTECHNIC UNIVERSITY OF THE PHILIPPINES
        </div>
        
        <div class="container">
            <div class="login-card">
                <div class="logo"></div>
                
                <h1 class="login-title">Organizer Login</h1>
                <p class="login-subtitle">Access your organizer dashboard</p>

                <form action="{{ route('organizer.login') }}" method="POST">
                    @csrf
                    @if (session('success'))
                        <div class="success-message" style="background: #f0f9ff; border: 1px solid #0ea5e9; color: #0c4a6e; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="error-messages" style="background: #fee; border: 1px solid #fcc; color: #c66; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                            <ul style="margin: 0; padding-left: 20px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <div class="form-group">
                        <label for="email" class="form-label">
                            Email Address <span class="required">*</span>
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-input" 
                            placeholder="Enter your email"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">
                            Password <span class="required">*</span>
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-input" 
                            placeholder="Enter your password"
                            required
                        >
                    </div>

                    <button type="submit" class="login-btn">Log In</button>

                    <div class="login-links">
                        Don't have an account? <a href="/organizer-signup">Sign Up</a>
                    </div>

                    <a href="/" class="back-link">
                        ← Back to Selection
                    </a>
                </form>
            </div>
        </div>

        <script>
            // Add form validation and submission handling
            document.querySelector('form').addEventListener('submit', function(e) {
                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;
                
                if (!email || !password) {
                    e.preventDefault();
                    alert('Please fill in all required fields.');
                    return;
                }
                
                // Allow form to submit to backend
                console.log('Organizer login attempt:', { email, password });
            });

            // Add floating animation to the logo
            const logo = document.querySelector('.logo');
            if (logo) {
                let startTime = Date.now();
                function animate() {
                    const elapsed = Date.now() - startTime;
                    const y = Math.sin(elapsed * 0.001) * 3;
                    logo.style.transform = `translateY(${y}px)`;
                    requestAnimationFrame(animate);
                }
                animate();
            }
        </script>
    </body>
</html>