<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Event Horizon - Welcome</title>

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
                    transform: translateX(-50px);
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

            .welcome-card {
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

            .welcome-card:hover {
                transform: translateY(-5px);
                box-shadow: 
                    0 35px 70px rgba(0, 0, 0, 0.2),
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
                transform: scale(1.1) translateY(-5px);
            }

            .logo::before {
                display: none;
            }

            .logo::after {
                display: none;
            }

            .welcome-title {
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

            .welcome-subtitle {
                color: #6b7280;
                font-size: 0.9rem;
                margin-bottom: 2.5rem;
                font-weight: 500;
                animation: slideInFromLeft 0.6s ease-out 0.3s both;
            }

            .user-type-btn {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 1.25rem;
                margin-bottom: 1rem;
                border: none;
                border-radius: 12px;
                text-decoration: none;
                color: white;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                background: linear-gradient(135deg, #991b1b 0%, #b91c1c 100%);
                box-shadow: 0 4px 15px rgba(153, 27, 27, 0.3);
                cursor: pointer;
                position: relative;
                overflow: hidden;
                width: 100%;
                animation: slideInFromLeft 0.6s ease-out calc(0.45s + var(--delay, 0s)) both;
                transform: translateZ(0);
            }

            .user-type-btn:first-of-type {
                --delay: 0s;
            }

            .user-type-btn:last-of-type {
                --delay: 0.15s;
            }

            .user-type-btn::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
                transition: left 0.45s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .user-type-btn:hover::before {
                left: 100%;
            }

            .user-type-btn:hover {
                transform: translateY(-3px) scale(1.02);
                box-shadow: 0 12px 30px rgba(153, 27, 27, 0.4);
            }

            .user-type-btn:active {
                transform: translateY(-1px) scale(0.98);
                transition: all 0.1s ease;
            }

            .user-type-btn:last-child {
                margin-bottom: 0;
            }

            .btn-content {
                display: flex;
                align-items: center;
                flex: 1;
                z-index: 1;
                position: relative;
            }

            .btn-details {
                flex: 1;
                text-align: left;
            }

            .btn-title {
                font-size: 1rem;
                font-weight: 600;
                margin: 0 0 0.25rem 0;
                color: white;
            }

            .btn-description {
                font-size: 0.8rem;
                color: rgba(255, 255, 255, 0.8);
                margin: 0;
            }

            .btn-arrow {
                font-size: 1.2rem;
                margin-left: 1rem;
                z-index: 1;
                position: relative;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .user-type-btn:hover .btn-arrow {
                transform: translateX(8px) scale(1.2);
            }

            .btn-title {
                font-size: 1rem;
                font-weight: 600;
                margin: 0 0 0.25rem 0;
                color: white;
                transition: all 0.3s ease;
            }

            .btn-description {
                font-size: 0.8rem;
                color: rgba(255, 255, 255, 0.8);
                margin: 0;
                transition: all 0.3s ease;
            }

            .user-type-btn:hover .btn-title {
                transform: translateX(3px);
            }

            .user-type-btn:hover .btn-description {
                transform: translateX(3px);
                color: rgba(255, 255, 255, 0.9);
            }

            /* ============================================
               MOBILE RESPONSIVENESS
               ============================================ */

            /* Tablet Styles */
            @media (max-width: 1024px) {
                .container {
                    max-width: 480px;
                    padding: 1.5rem;
                }

                .welcome-card {
                    padding: 2.25rem;
                }

                .welcome-title {
                    font-size: 1.65rem;
                }

                .logo {
                    width: 90px;
                    height: 90px;
                }
            }

            /* Mobile Styles */
            @media (max-width: 768px) {
                body {
                    padding: 16px;
                    min-height: 100vh;
                    background-attachment: scroll;
                }

                .container {
                    max-width: 100%;
                    padding: 0;
                    width: 100%;
                }

                .welcome-card {
                    padding: 2rem 1.5rem;
                    margin: 0;
                    border-radius: 20px;
                    box-shadow: 
                        0 20px 40px rgba(0, 0, 0, 0.1),
                        0 0 0 1px rgba(255, 255, 255, 0.15);
                }

                .logo {
                    width: 80px;
                    height: 80px;
                    margin-bottom: 1.25rem;
                }

                .welcome-title {
                    font-size: 1.5rem;
                    line-height: 1.3;
                    margin-bottom: 0.75rem;
                }

                .welcome-subtitle {
                    font-size: 0.85rem;
                    margin-bottom: 2rem;
                }

                .user-type-btn {
                    padding: 1.1rem;
                    margin-bottom: 0.75rem;
                    border-radius: 14px;
                    min-height: 64px;
                    touch-action: manipulation;
                    -webkit-user-select: none;
                    user-select: none;
                }

                .user-type-btn:last-child {
                    margin-bottom: 0;
                }

                .btn-title {
                    font-size: 0.95rem;
                    margin-bottom: 0.2rem;
                }

                .btn-description {
                    font-size: 0.75rem;
                    line-height: 1.3;
                }

                .btn-arrow {
                    font-size: 1.1rem;
                    margin-left: 0.75rem;
                }

                .university-bg {
                    display: none;
                }

                /* Enhanced hover effects for mobile */
                .user-type-btn:active {
                    transform: scale(0.98);
                    transition: transform 0.1s ease;
                }
            }

            /* Small Mobile Styles */
            @media (max-width: 480px) {
                body {
                    padding: 12px;
                }

                .welcome-card {
                    padding: 1.75rem 1.25rem;
                    border-radius: 16px;
                    margin: 0;
                }

                .logo {
                    width: 70px;
                    height: 70px;
                    margin-bottom: 1rem;
                }

                .welcome-title {
                    font-size: 1.35rem;
                    margin-bottom: 0.5rem;
                }

                .welcome-subtitle {
                    font-size: 0.8rem;
                    margin-bottom: 1.75rem;
                }

                .user-type-btn {
                    padding: 1rem 0.875rem;
                    margin-bottom: 0.625rem;
                    min-height: 60px;
                }

                .btn-title {
                    font-size: 0.9rem;
                }

                .btn-description {
                    font-size: 0.7rem;
                }

                .btn-arrow {
                    font-size: 1rem;
                    margin-left: 0.5rem;
                }
            }

            /* Extra Small Mobile */
            @media (max-width: 360px) {
                body {
                    padding: 8px;
                }

                .welcome-card {
                    padding: 1.5rem 1rem;
                }

                .logo {
                    width: 60px;
                    height: 60px;
                }

                .welcome-title {
                    font-size: 1.25rem;
                }

                .user-type-btn {
                    padding: 0.875rem 0.75rem;
                    min-height: 56px;
                }

                .btn-content {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 0.25rem;
                }

                .btn-details {
                    width: 100%;
                }

                .btn-arrow {
                    align-self: flex-end;
                    margin-left: 0;
                    margin-top: 0.25rem;
                }
            }

            /* Landscape Mobile */
            @media (max-width: 768px) and (orientation: landscape) {
                body {
                    padding: 8px 16px;
                }

                .welcome-card {
                    padding: 1.5rem;
                    max-width: 480px;
                    margin: 0 auto;
                }

                .logo {
                    width: 60px;
                    height: 60px;
                    margin-bottom: 1rem;
                }

                .welcome-title {
                    font-size: 1.4rem;
                    margin-bottom: 0.5rem;
                }

                .welcome-subtitle {
                    margin-bottom: 1.5rem;
                }

                .user-type-btn {
                    padding: 0.875rem;
                    margin-bottom: 0.5rem;
                }
            }

            /* High DPI displays */
            @media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
                .logo {
                    image-rendering: -webkit-optimize-contrast;
                }
            }

            /* Accessibility improvements */
            @media (prefers-reduced-motion: reduce) {
                * {
                    animation-duration: 0.01ms !important;
                    animation-iteration-count: 1 !important;
                    transition-duration: 0.01ms !important;
                }

                .logo {
                    animation: none;
                }

                .welcome-card {
                    animation: none;
                    opacity: 1;
                    transform: none;
                }

                .welcome-title,
                .welcome-subtitle,
                .user-type-btn {
                    animation: none;
                    opacity: 1;
                    transform: none;
                }
            }

            /* Focus states for accessibility */
            @media (max-width: 768px) {
                .user-type-btn:focus {
                    outline: 2px solid #991b1b;
                    outline-offset: 2px;
                }

                .user-type-btn:focus:not(:focus-visible) {
                    outline: none;
                }
            }
        </style>
    </head>

    <body>
        <div class="university-bg">
            POLYTECHNIC UNIVERSITY OF THE PHILIPPINES
        </div>
        
        <div class="container">
            <div class="welcome-card">
                <div class="logo"></div>
                
                <h1 class="welcome-title">Welcome to<br>Event Horizon</h1>
                <p class="welcome-subtitle">Choose your login option</p>

                <div class="user-options">
                    <a href="/student-login" class="user-type-btn">
                        <div class="btn-content">
                            <div class="btn-details">
                                <h3 class="btn-title">Student</h3>
                                <p class="btn-description">Students and Course Participants</p>
                            </div>
                        </div>
                        <span class="btn-arrow">›</span>
                    </a>

                    <a href="/organizer-login" class="user-type-btn">
                        <div class="btn-content">
                            <div class="btn-details">
                                <h3 class="btn-title">Organizer</h3>
                                <p class="btn-description">Exclusive to Event Organizers Only</p>
                            </div>
                        </div>
                        <span class="btn-arrow">›</span>
                    </a>
                </div>
            </div>
        </div>

        <script>
            // Add enhanced interactive behavior
            document.querySelectorAll('.user-type-btn').forEach((button, index) => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px) scale(1.02)';
                });
                
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
                
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Add click ripple effect
                    const ripple = document.createElement('div');
                    ripple.style.cssText = `
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.6);
                        transform: scale(0);
                        animation: ripple 0.45s linear;
                        pointer-events: none;
                        left: ${e.offsetX - 10}px;
                        top: ${e.offsetY - 10}px;
                        width: 20px;
                        height: 20px;
                    `;
                    
                    this.appendChild(ripple);
                    
                    // Add loading animation
                    this.style.opacity = '0.9';
                    this.style.transform = 'translateY(-1px) scale(0.98)';
                    
                    // Navigate after animation
                    setTimeout(() => {
                        window.location.href = this.href;
                    }, 300);
                    
                    // Clean up ripple
                    setTimeout(() => {
                        if (ripple.parentNode) {
                            ripple.parentNode.removeChild(ripple);
                        }
                    }, 600);
                });
            });
            
            // Add ripple animation keyframes
            const style = document.createElement('style');
            style.textContent = `
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        </script>
    </body>
</html>
