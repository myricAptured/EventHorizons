<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Student Login - Event Horizon</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

        <!-- Styles -->
        <style>
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-8px); }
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
                color: rgba(255, 255, 255, 0.8);
                font-size: 14px;
                font-weight: 600;
                text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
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
                animation: fadeInUp 0.6s ease-out;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }

            .login-card:hover {
                transform: translateY(-2px);
                box-shadow: 
                    0 35px 70px rgba(0, 0, 0, 0.18),
                    0 0 0 1px rgba(255, 255, 255, 0.3);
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
                transform: scale(1.05) translateY(-3px);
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
                animation: slideInFromLeft 0.6s ease-out 0.15s both;
            }

            .login-subtitle {
                color: #6b7280;
                font-size: 0.9rem;
                margin-bottom: 2.5rem;
                font-weight: 500;
                animation: slideInFromLeft 0.6s ease-out 0.23s both;
            }

            .form-group {
                margin-bottom: 1.5rem;
                text-align: left;
                animation: slideInFromLeft 0.45s ease-out calc(0.3s + var(--delay, 0s)) both;
            }

            .required {
                color: #ef4444;
                font-weight: bold;
            }

            .form-group:nth-of-type(1) { --delay: 0s; }
            .form-group:nth-of-type(2) { --delay: 0.075s; }

            .form-input {
                width: 100%;
                padding: 0.875rem;
                border: 1px solid #d1d5db;
                border-radius: 8px;
                font-size: 0.875rem;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                background: white;
            }

            .form-input:focus {
                outline: none;
                border-color: #991b1b;
                box-shadow: 0 0 0 3px rgba(153, 27, 27, 0.1);
                transform: translateY(-2px);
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
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                margin-bottom: 1.5rem;
                animation: fadeInUp 0.45s ease-out 0.45s both;
                position: relative;
                overflow: hidden;
            }

            .login-btn::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
                transition: left 0.5s ease;
            }

            .login-btn:hover::before {
                left: 100%;
            }

            .login-btn:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 25px rgba(153, 27, 27, 0.4);
            }

            .login-btn:active {
                transform: translateY(-1px) scale(0.98);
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
                
                <h1 class="login-title">Student Login</h1>
                <p class="login-subtitle">Access your student portal</p>

                <form action="{{ route('student.login') }}" method="POST">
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
                        <label for="student_id" class="form-label">
                            Student ID <span class="required">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="student_id" 
                            name="student_id" 
                            class="form-input" 
                            placeholder="Enter your student ID"
                            value="{{ old('student_id') }}"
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
                        Don't have an account? <a href="/student-signup">Sign Up</a>
                    </div>

                    <a href="/" class="back-link">
                        ← Back to Selection
                    </a>
                </form>
            </div>
        </div>

        <script>
            // Add form validation and enhanced interactions
            const form = document.querySelector('form');
            const inputs = document.querySelectorAll('.form-input');
            const loginBtn = document.querySelector('.login-btn');
            
            // Add input focus animations
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateX(5px)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateX(0)';
                });
            });
            
            form.addEventListener('submit', function(e) {
                const studentId = document.getElementById('student_id').value;
                const password = document.getElementById('password').value;
                
                if (!studentId || !password) {
                    e.preventDefault();
                    // Shake animation for empty fields
                    form.style.animation = 'shake 0.5s ease-in-out';
                    setTimeout(() => form.style.animation = '', 500);
                    alert('Please fill in all required fields.');
                    return;
                }
                
                // Show loading animation but allow form to submit
                loginBtn.innerHTML = '<div style="display: inline-block; animation: spin 1s linear infinite;">⟳</div> Logging in...';
                loginBtn.style.background = 'linear-gradient(135deg, #059669, #10b981)';
            });
            });
            
            // Add shake and spin animations
            const style = document.createElement('style');
            style.textContent = `
                @keyframes shake {
                    0%, 100% { transform: translateX(0); }
                    25% { transform: translateX(-5px); }
                    75% { transform: translateX(5px); }
                }
                @keyframes spin {
                    to { transform: rotate(360deg); }
                }
            `;
            document.head.appendChild(style);
        </script>
    </body>
</html>