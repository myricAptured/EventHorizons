<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Student Sign Up - Event Horizon</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

        <!-- Styles -->
        <style>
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
                overflow-x: hidden;
                overflow-y: auto;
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
                max-width: 550px;
                padding: 1rem;
                margin: 2rem auto;
                box-sizing: border-box;
            }

            .signup-card {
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
            }

            .logo::before {
                display: none;
            }

            .logo::after {
                display: none;
            }

            .signup-title {
                font-size: 1.75rem;
                font-weight: 700;
                color: #1f2937;
                margin: 0 0 0.5rem 0;
                line-height: 1.2;
                background: linear-gradient(135deg, #7f1d1d 0%, #991b1b 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .signup-subtitle {
                color: #6b7280;
                font-size: 0.9rem;
                margin-bottom: 2.5rem;
                font-weight: 500;
            }

            .form-row {
                display: flex;
                gap: 1rem;
                margin-bottom: 1.5rem;
            }

            .form-row.names {
                display: grid;
                grid-template-columns: 1fr 1fr 1fr;
                gap: 1rem;
                margin-bottom: 1.5rem;
            }

            .form-row .form-group {
                margin-bottom: 0;
            }

            .form-group {
                margin-bottom: 1.5rem;
                text-align: left;
                flex: 1;
            }

            .form-group.full-width {
                flex: none;
                width: 100%;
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

            .form-input.error {
                border-color: #ef4444;
                box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
            }

            .error-message {
                display: block;
                margin-top: 0.5rem;
                font-size: 0.75rem;
                color: #ef4444;
                font-weight: 500;
            }

            .contact-input {
                display: flex;
                gap: 0;
            }

            .country-code {
                background: #f9fafb;
                border: 1px solid #d1d5db;
                border-right: none;
                border-radius: 8px 0 0 8px;
                padding: 0.875rem 0.75rem;
                font-size: 0.875rem;
                color: #6b7280;
                min-width: 60px;
                text-align: center;
            }

            .phone-input {
                border-radius: 0 8px 8px 0;
                flex: 1;
            }

            .signup-btn {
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

            .signup-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(153, 27, 27, 0.4);
            }

            .signup-links {
                font-size: 0.875rem;
                margin-bottom: 1.5rem;
            }

            .signup-links a {
                color: #991b1b;
                text-decoration: none;
                font-weight: 500;
            }

            .signup-links a:hover {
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

            @media (max-width: 768px) {
                body {
                    align-items: flex-start;
                    padding: 1rem 0;
                }

                .container {
                    margin: 1rem auto;
                }

                .signup-card {
                    padding: 1.5rem;
                    margin: 0;
                }
                
                .signup-title {
                    font-size: 1.5rem;
                }

                .form-row {
                    flex-direction: column;
                    gap: 0;
                }

                .form-row.names {
                    grid-template-columns: 1fr;
                }
            }

            @media (max-width: 480px) {
                .signup-card {
                    padding: 1.25rem;
                }
                
                .signup-title {
                    font-size: 1.25rem;
                }
            }
        </style>
    </head>

    <body>
        <div class="university-bg">
            POLYTECHNIC UNIVERSITY OF THE PHILIPPINES
        </div>
        
        <div class="container">
            <div class="signup-card">
                <div class="logo"></div>
                
                <h1 class="signup-title">Student Sign Up</h1>
                <p class="signup-subtitle">Create your student account</p>

                <form action="{{ route('student.signup') }}" method="POST">
                    @csrf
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
                            class="form-input {{ $errors->has('student_id') ? 'error' : '' }}" 
                            placeholder="e.g., 2025-12345-SM-0"
                            value="{{ old('student_id') }}"
                            required
                        >
                        @if ($errors->has('student_id'))
                            <div class="error-message">{{ $errors->first('student_id') }}</div>
                        @endif
                    </div>

                    <div class="form-row names">
                        <div class="form-group">
                            <label for="last_name" class="form-label">
                                Last Name <span class="required">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="last_name" 
                                name="last_name" 
                                class="form-input" 
                                placeholder="Enter your last name"
                                value="{{ old('last_name') }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="first_name" class="form-label">
                                First Name <span class="required">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="first_name" 
                                name="first_name" 
                                class="form-input" 
                                placeholder="Enter your first name"
                                value="{{ old('first_name') }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="middle_name" class="form-label">
                                Middle Name
                            </label>
                            <input 
                                type="text" 
                                id="middle_name" 
                                name="middle_name" 
                                class="form-input" 
                                placeholder="Enter your middle name (optional)"
                                value="{{ old('middle_name') }}"
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">
                            Email Address <span class="required">*</span>
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-input {{ $errors->has('email') ? 'error' : '' }}" 
                            placeholder="Enter your email address"
                            value="{{ old('email') }}"
                            required
                        >
                        @if ($errors->has('email'))
                            <div class="error-message">{{ $errors->first('email') }}</div>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label">
                            Contact Number <span class="required">*</span>
                        </label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            class="form-input {{ $errors->has('phone') ? 'error' : '' }}" 
                            placeholder="e.g., 09123456789"
                            value="{{ old('phone') }}"
                            required
                        >
                        @if ($errors->has('phone'))
                            <div class="error-message">{{ $errors->first('phone') }}</div>
                        @endif
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="course" class="form-label">
                                Course <span class="required">*</span>
                            </label>
                            <select 
                                id="course" 
                                name="course" 
                                class="form-input {{ $errors->has('course') ? 'error' : '' }}"
                                required
                            >
                                <option value="">Select your course</option>
                                <option value="BSA" {{ old('course') == 'BSA' ? 'selected' : '' }}>BSA - Bachelor of Science in Accountancy</option>
                                <option value="BSCpE" {{ old('course') == 'BSCpE' ? 'selected' : '' }}>BSCpE - Bachelor of Science in Computer Engineering</option>
                                <option value="BSENTREP" {{ old('course') == 'BSENTREP' ? 'selected' : '' }}>BSENTREP - Bachelor of Science in Entrepreneurship</option>
                                <option value="BSHM" {{ old('course') == 'BSHM' ? 'selected' : '' }}>BSHM - Bachelor of Science in Hospitality Management</option>
                                <option value="BSIT" {{ old('course') == 'BSIT' ? 'selected' : '' }}>BSIT - Bachelor of Science in Information Technology</option>
                                <option value="BSEDEN" {{ old('course') == 'BSEDEN' ? 'selected' : '' }}>BSEDEN - Bachelor of Secondary Education major in English</option>
                                <option value="BSEDMT" {{ old('course') == 'BSEDMT' ? 'selected' : '' }}>BSEDMT - Bachelor of Secondary Education major in Mathematics</option>
                            </select>
                            @if ($errors->has('course'))
                                <div class="error-message">{{ $errors->first('course') }}</div>
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="year_level" class="form-label">
                                Year Level <span class="required">*</span>
                            </label>
                            <select 
                                id="year_level" 
                                name="year_level" 
                                class="form-input {{ $errors->has('year_level') ? 'error' : '' }}"
                                required
                            >
                                <option value="">Select year level</option>
                                <option value="1" {{ old('year_level') == '1' ? 'selected' : '' }}>1st Year</option>
                                <option value="2" {{ old('year_level') == '2' ? 'selected' : '' }}>2nd Year</option>
                                <option value="3" {{ old('year_level') == '3' ? 'selected' : '' }}>3rd Year</option>
                                <option value="4" {{ old('year_level') == '4' ? 'selected' : '' }}>4th Year</option>
                            </select>
                            @if ($errors->has('year_level'))
                                <div class="error-message">{{ $errors->first('year_level') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">
                            Password <span class="required">*</span>
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-input {{ $errors->has('password') ? 'error' : '' }}" 
                            placeholder="Min 8 chars, 1 uppercase, 1 special (!@#$%^&*)"
                            required
                        >
                        @if ($errors->has('password'))
                            <div class="error-message">{{ $errors->first('password') }}</div>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">
                            Confirm Password <span class="required">*</span>
                        </label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            class="form-input" 
                            placeholder="Confirm your password"
                            required
                        >
                    </div>

                    <button type="submit" class="signup-btn">Create Account</button>

                    <div class="signup-links">
                        Already have an account? <a href="/student-login">Log In</a>
                    </div>

                    <a href="/" class="back-link">
                        ← Back to Selection
                    </a>
                </form>
            </div>
        </div>

        <script>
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