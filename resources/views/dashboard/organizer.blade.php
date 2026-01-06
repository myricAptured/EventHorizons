<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Organizer Dashboard - Event Horizon</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
    <style>
        :root {
            --bg-primary: #f8fafc;
            --bg-secondary: white;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
            --shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            --status-attended-bg: #ecfdf5;
            --status-registered-bg: #eff6ff;
            --status-missed-bg: #fef2f2;
        }

        [data-theme="dark"] {
            --bg-primary: #0f172a;
            --bg-secondary: #1e293b;
            --text-primary: #ffffff;
            --text-secondary: #e2e8f0;
            --border-color: #334155;
            --shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
            --status-attended-bg: rgba(16, 185, 129, 0.1);
            --status-registered-bg: rgba(59, 130, 246, 0.1);
            --status-missed-bg: rgba(239, 68, 68, 0.1);
        }
        
        @keyframes noteGlow {
            0% {
                box-shadow: 0 0 15px rgba(59, 130, 246, 0.4), inset 0 0 10px rgba(59, 130, 246, 0.2);
            }
            100% {
                box-shadow: 0 0 25px rgba(59, 130, 246, 0.8), inset 0 0 15px rgba(59, 130, 246, 0.4);
            }
        }
        
        @keyframes noteGlow {
            0% {
                box-shadow: 0 0 15px rgba(59, 130, 246, 0.4), inset 0 0 10px rgba(59, 130, 246, 0.2);
            }
            100% {
                box-shadow: 0 0 25px rgba(59, 130, 246, 0.8), inset 0 0 15px rgba(59, 130, 246, 0.4);
            }
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .app-container {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        /* Mobile menu overlay */
        .mobile-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .mobile-overlay.active {
            opacity: 1;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: var(--bg-secondary);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: #991b1b;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(153, 27, 27, 0.3);
            transition: all 0.3s ease;
        }

        .mobile-menu-btn:hover {
            background: #7c3aed;
            transform: scale(1.05);
        }

        .sidebar-header {
            padding: 24px;
            border-bottom: 1px solid #e2e8f0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background-image: url('/img/logo1.png');
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            border-radius: 8px;
        }

        .logo-text {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
            transition: color 0.3s ease;
        }

        .nav-section {
            padding: 24px 0 12px 24px;
        }

        .nav-title {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 12px;
        }

        .nav-items {
            list-style: none;
        }

        .nav-item {
            margin-bottom: 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px 12px 0;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 8px 0 0 8px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-right: 16px;
            position: relative;
            transform: translateX(0);
        }

        .nav-link:hover {
            color: #991b1b;
            background: rgba(153, 27, 27, 0.05);
            transform: translateX(8px);
        }

        .nav-link.active {
            color: #991b1b;
            background: rgba(153, 27, 27, 0.1);
            font-weight: 600;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: #991b1b;
            border-radius: 2px 0 0 2px;
        }

        .nav-icon {
            width: 20px;
            height: 20px;
            opacity: 0.6;
        }

        .nav-link:hover .nav-icon,
        .nav-link.active .nav-icon {
            opacity: 1;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .header {
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border-color);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        .header-left h1 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-primary);
            transition: color 0.3s ease;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Dark Mode Toggle */
        .dark-mode-toggle {
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 50%;
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .dark-mode-toggle:hover {
            background: rgba(153, 27, 27, 0.1);
            border-color: #991b1b;
            transform: scale(1.05);
        }

        .dark-mode-toggle svg {
            width: 20px;
            height: 20px;
            color: var(--text-primary);
            transition: all 0.3s ease;
        }

        .theme-icon {
            position: absolute;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .sun-icon {
            transform: rotate(0deg) scale(1);
            opacity: 1;
        }

        .moon-icon {
            transform: rotate(180deg) scale(0);
            opacity: 0;
        }

        [data-theme="dark"] .sun-icon {
            transform: rotate(-180deg) scale(0);
            opacity: 0;
        }

        [data-theme="dark"] .moon-icon {
            transform: rotate(0deg) scale(1);
            opacity: 1;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #991b1b, #b91c1c);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }

        .user-info h3 {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
            transition: color 0.3s ease;
        }

        .user-info p {
            font-size: 12px;
            color: var(--text-secondary);
            transition: color 0.3s ease;
        }

        /* Dashboard Content */
        .dashboard-content {
            flex: 1;
            padding: 32px;
            background: var(--bg-primary);
            transition: background-color 0.3s ease;
        }

        .page-header {
            margin-bottom: 32px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: white;
            background: linear-gradient(135deg, #991b1b, #b91c1c);
            padding: 24px;
            border-radius: 16px;
            margin-bottom: 32px;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--bg-secondary);
            padding: 24px;
            border-radius: 16px;
            border: 1px solid var(--border-color);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, rgba(153, 27, 27, 0.5), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px rgba(153, 27, 27, 0.2), 0 10px 20px rgba(0, 0, 0, 0.1);
            border-color: #991b1b;
        }

        .stat-header {
            color: var(--text-secondary);
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
            transition: color 0.3s ease;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .stat-card:nth-child(1) .stat-value { color: #991b1b; }
        .stat-card:nth-child(2) .stat-value { color: #10b981; }
        .stat-card:nth-child(3) .stat-value { color: #f59e0b; }

        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 32px;
        }

        .card {
            background: var(--bg-secondary);
            border-radius: 16px;
            padding: 24px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            transform: translateY(-2px);
        }
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .card-header {
            padding: 24px 24px 0 24px;
            border-bottom: none;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 16px;
            transition: color 0.3s ease;
        }

        .card-content {
            padding: 0 24px 24px 24px;
        }

        /* Events List */
        .event-item {
            display: flex;
            gap: 16px;
            padding: 20px;
            margin: 8px 0;
            border-radius: 12px;
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .event-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(180deg, #991b1b, #dc2626);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }
        
        .event-item:hover::before {
            transform: scaleY(1);
        }
        
        .event-item:hover {
            background: rgba(153, 27, 27, 0.03);
            border-color: rgba(153, 27, 27, 0.2);
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .event-item:last-child {
            border-bottom: 1px solid var(--border-color);
        }

        .event-time {
            font-weight: 600;
            color: var(--text-primary);
            min-width: 80px;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .event-details {
            flex: 1;
        }

        .event-title {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 4px;
            transition: color 0.3s ease;
        }

        .event-location {
            font-size: 14px;
            color: var(--text-secondary);
            transition: color 0.3s ease;
        }

        .event-status {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .event-status:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .status-absent {
            background: linear-gradient(135deg, #fef2f2, #fecaca);
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .status-attended {
            background: linear-gradient(135deg, #f0fdf4, #bbf7d0);
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .status-today {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #b45309;
            border: 1px solid #fde68a;
        }
        
        .status-registered {
            background: linear-gradient(135deg, #ede9fe, #ddd6fe);
            color: #6b21a8;
            border: 1px solid #ddd6fe;
        }

        /* Tasks Section */
        .task-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            margin: 8px 0;
            border-radius: 10px;
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }
        
        .task-item:hover {
            background: rgba(153, 27, 27, 0.04);
            border-color: rgba(153, 27, 27, 0.2);
            transform: translateX(2px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .task-item:last-child {
            border-bottom: 1px solid var(--border-color);
        }

        .task-checkbox {
            width: 20px;
            height: 20px;
            border: 2px solid #d1d5db;
            border-radius: 6px;
            position: relative;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .task-content {
            flex: 1;
            min-width: 0;
        }

        .task-title {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 4px;
            transition: color 0.3s ease;
        }

        .task-date {
            font-size: 12px;
            color: var(--text-secondary);
            transition: color 0.3s ease;
        }

        .priority-high {
            background: #fef2f2;
            color: #dc2626;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        .priority-normal {
            background: #f0f9ff;
            color: #0284c7;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-content {
                padding: 16px;
            }
        }

        /* Calendar Styles */
        .calendar-container {
            background: var(--bg-secondary);
            border-radius: 12px;
            border: 1px solid var(--border-color);
            overflow: hidden;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        .calendar-header {
            display: flex;
            align-items: center;
            justify-content: between;
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            transition: border-color 0.3s ease;
        }

        .calendar-title {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            border: 1px solid var(--border-color);
            border-radius: 0 0 12px 12px;
            overflow: hidden;
            transition: border-color 0.3s ease;
        }

        .calendar-day-header {
            padding: 12px;
            background: #f8fafc;
            text-align: center;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
        }

        .calendar-day {
            background: var(--bg-secondary);
            padding: 12px 8px;
            min-height: 60px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            position: relative;
            transition: background-color 0.3s ease;
        }

        .calendar-day-number {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-primary);
            transition: color 0.3s ease;
        }

        .calendar-event {
            width: 100%;
            height: 4px;
            border-radius: 2px;
            background: #991b1b;
        }

        .hidden {
            display: none;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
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

        @keyframes slideInFromRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0.3);
                opacity: 0;
            }
            50% {
                transform: scale(1.1);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.6s ease-out;
        }

        .animate-slideInLeft {
            animation: slideInFromLeft 0.5s ease-out;
        }

        .animate-slideInRight {
            animation: slideInFromRight 0.5s ease-out;
        }

        .animate-bounceIn {
            animation: bounceIn 0.7s ease-out;
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        .hover-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .fade-in-stagger {
            opacity: 0;
            animation: fadeIn 0.6s ease-out forwards;
        }

        .fade-in-stagger:nth-child(1) { animation-delay: 0.1s; }
        .fade-in-stagger:nth-child(2) { animation-delay: 0.2s; }
        .fade-in-stagger:nth-child(3) { animation-delay: 0.3s; }
        .fade-in-stagger:nth-child(4) { animation-delay: 0.4s; }
        .fade-in-stagger:nth-child(5) { animation-delay: 0.5s; }
        .fade-in-stagger:nth-child(6) { animation-delay: 0.6s; }
        .fade-in-stagger:nth-child(7) { animation-delay: 0.7s; }
        .fade-in-stagger:nth-child(8) { animation-delay: 0.8s; }

        /* Current page indicator */
        .nav-link.active {
            color: #991b1b;
            background: rgba(153, 27, 27, 0.1);
            font-weight: 600;
        }

        /* Profile Dropdown */
        .profile-dropdown {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .profile-dropdown:hover {
            background: rgba(153, 27, 27, 0.1);
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: var(--shadow);
            padding: 8px 0;
            min-width: 200px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            text-decoration: none;
            color: var(--text-secondary);
            transition: all 0.2s ease;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background: #f8fafc;
            color: #1e293b;
        }

        .dropdown-icon {
            width: 16px;
            height: 16px;
            opacity: 0.6;
        }

        .dropdown-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 8px 0;
        }
    </style>
    <!-- Mobile Responsiveness -->
    <style>
        .mobile-overlay.active {
            opacity: 1 !important;
            pointer-events: auto !important;
        }
        @media (max-width: 768px) {
            .mobile-menu-btn { display: flex !important; }
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            .sidebar.mobile-open { transform: translateX(0); }
            .main-content { margin-left: 0; padding-top: 70px; }
            .header { padding: 12px 16px; padding-left: 70px; }
            .content { padding: 16px; }
            .stats-grid { grid-template-columns: 1fr; gap: 12px; }
            .welcome-banner { text-align: center; padding: 20px 16px; }
            .calendar-container, .card { margin: 0 -16px 16px -16px; border-radius: 0; border-left: none; border-right: none; }
            .btn { width: 100%; min-height: 48px; font-size: 16px; margin-bottom: 8px; }
            .nav-link { min-height: 48px; padding: 16px 20px; }
            .input, .textarea { font-size: 16px; }
            .form-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 480px) {
            .mobile-menu-btn { width: 44px !important; height: 44px !important; top: 16px !important; left: 16px !important; }
            .header { padding: 10px 12px; padding-left: 65px; }
            .content { padding: 12px; }
            .calendar-day { min-height: 40px; }
            .welcome-title { font-size: 18px; }
            .stat-value { font-size: 20px; }
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Mobile Menu Button -->
        <button class="mobile-menu-btn" onclick="toggleMobileMenu()" style="display: none; position: fixed; top: 20px; left: 20px; z-index: 1001; background: #991b1b; color: white; border: none; border-radius: 8px; padding: 12px; cursor: pointer; box-shadow: 0 4px 12px rgba(153, 27, 27, 0.3); width: 48px; height: 48px; align-items: center; justify-content: center;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>
        
        <!-- Mobile Overlay -->
        <div class="mobile-overlay" onclick="toggleMobileMenu()" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 999; opacity: 0; transition: opacity 0.3s ease; pointer-events: none;"></div>
        
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-icon"></div>
                    <div class="logo-text">Event Horizon</div>
                </div>
            </div>

            <nav>
                <div class="nav-section">
                    <div class="nav-title">Main</div>
                    <ul class="nav-items">
                        <li class="nav-item">
                            <a href="#" class="nav-link active" onclick="showPage('dashboard')">
                                <svg class="nav-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z" />
                                </svg>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link" onclick="showPage('profile')">
                                <svg class="nav-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                                Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link" onclick="showPage('participants')">
                                <svg class="nav-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Participants
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link" onclick="showPage('timetable')">
                                <svg class="nav-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                </svg>
                                Timetable
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="nav-section">
                    <div class="nav-title">Activity</div>
                    <ul class="nav-items">
                        <li class="nav-item">
                            <a href="#" class="nav-link" onclick="showPage('events')">
                                <svg class="nav-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M8 7V3a1 1 0 012 0v4h4a1 1 0 010 2h-4v4a1 1 0 01-2 0v-4H4a1 1 0 010-2h4z" />
                                </svg>
                                Manage Events
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link" onclick="showPage('forums')">
                                <svg class="nav-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd" />
                                </svg>
                                Forums
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="header">
                <div class="header-left">
                    <h1 id="page-title">Event Horizon</h1>
                </div>
                <div class="user-menu">
                    <button class="dark-mode-toggle" onclick="toggleDarkMode()" title="Toggle Dark Mode">
                        <svg class="theme-icon sun-icon" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
                        </svg>
                        <svg class="theme-icon moon-icon" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                        </svg>
                    </button>
                    <div class="profile-dropdown" onclick="toggleDropdown()">
                        <div class="user-info">
                            <h3>{{ Auth::guard('organizer')->user()->name }}</h3>
                            <p>Organizer</p>
                        </div>
                        <div class="user-avatar" id="headerAvatar" style="{{ Auth::guard('organizer')->user()->profile_image ? 'background-image: url(/storage/' . Auth::guard('organizer')->user()->profile_image . '); background-size: cover; background-position: center;' : '' }}">
                            <span id="headerInitials" style="{{ Auth::guard('organizer')->user()->profile_image ? 'display: none;' : '' }}">{{ strtoupper(substr(Auth::guard('organizer')->user()->name, 0, 2)) }}</span>
                        </div>
                        
                        <div class="dropdown-menu" id="profileDropdown">
                            <a href="#" class="dropdown-item" onclick="showPage('profile')">
                                <svg class="dropdown-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                                View Profile
                            </a>
                            <a href="#" class="dropdown-item" onclick="showPage('about')">
                                <svg class="dropdown-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                </svg>
                                About Us
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <svg class="dropdown-icon" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd" />
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

                <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Dashboard Page -->
                <div id="dashboard-page" class="page">
                    <div class="page-title animate-slideInLeft">
                        Welcome, {{ Auth::guard('organizer')->user()->name }}!
                    </div>

                    <!-- Stats Cards -->
                    <div class="stats-grid">
                        <div class="stat-card fade-in-stagger hover-lift" style="background: linear-gradient(135deg, rgba(153, 27, 27, 0.1), rgba(185, 28, 28, 0.05)); border-left: 4px solid #991b1b;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <div>
                                    <div class="stat-header">EVENTS CREATED</div>
                                    <div class="stat-value" id="eventsCreatedCount">-</div>
                                </div>
                                <div style="width: 48px; height: 48px; background: rgba(153, 27, 27, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">🎉</div>
                            </div>
                        </div>
                        <div class="stat-card fade-in-stagger hover-lift" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.05)); border-left: 4px solid #10b981;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <div>
                                    <div class="stat-header">TOTAL REGISTRATIONS</div>
                                    <div class="stat-value" id="totalRegistrationsCount">-</div>
                                </div>
                                <div style="width: 48px; height: 48px; background: rgba(16, 185, 129, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">👥</div>
                            </div>
                        </div>
                    </div>                    <!-- Content Grid -->
                    <div class="content-grid">
                        <!-- My Events -->
                        <div class="card animate-slideInLeft hover-lift">
                            <div class="card-header">
                                <h2 class="card-title">My Events</h2>
                            </div>
                            <div class="card-content" id="myEventsContainer">
                                <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
                                    <p>Loading events...</p>
                                </div>
                            </div>
                        </div>

                        <!-- Tasks -->
                        <div style="display: flex; flex-direction: column; gap: 24px;">
                            <!-- Pending Absence Requests -->
                            <div class="card animate-slideInRight hover-lift">
                                <div class="card-header">
                                    <h2 class="card-title">Pending Absences</h2>
                                    <div style="color: var(--text-secondary); font-size: 12px; text-transform: uppercase; font-weight: 600; transition: color 0.3s ease;">ACTION REQUIRED</div>
                                </div>
                                <div class="card-content" id="pendingAbsencesContainer">
                                    <div style="text-align: center; padding: 20px; color: var(--text-secondary);">
                                        <p>Loading absence requests...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Page -->
                <div id="profile-page" class="page hidden">
                    <div class="page-title animate-slideInLeft">
                        Your Profile
                        <div style="font-size: 16px; font-weight: 500; opacity: 0.8; margin-top: 8px;">
                            View and manage your personal information and account details.
                        </div>
                    </div>

                    <div class="card animate-bounceIn hover-lift">
                        <div id="bannerImage" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 200px; position: relative; background-size: cover; background-position: center;">
                            <div style="position: absolute; bottom: -50px; left: 50%; transform: translateX(-50%);">
                                <div id="profilePicture" style="width: 120px; height: 120px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 36px; font-weight: 700; color: #991b1b; box-shadow: 0 8px 25px rgba(0,0,0,0.15);">
                                    <span id="profileInitials">{{ strtoupper(substr(Auth::guard('organizer')->user()->name, 0, 2)) }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div style="padding: 80px 40px 40px; text-align: center;">
                        <h2 style="font-size: 28px; font-weight: 700; color: var(--text-primary); margin-bottom: 8px; transition: color 0.3s ease;">
                            {{ Auth::guard('organizer')->user()->name }}
                        </h2>
                        <p style="color: var(--text-secondary); margin-bottom: 8px; transition: color 0.3s ease;">{{ Auth::guard('organizer')->user()->email }}</p>
                        <p style="color: var(--text-secondary); margin-bottom: 32px; transition: color 0.3s ease;">Event Organizer</p>
                        <button id="editBtn" onclick="toggleEditMode()" style="background: #991b1b; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s ease;">
                                Edit Profile
                            </button>
                            <button id="saveBtn" onclick="saveProfile()" style="background: #10b981; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; margin-right: 8px; display: none;">
                                Save Changes
                            </button>
                            <button id="cancelBtn" onclick="cancelProfileEdit()" style="background: #6b7280; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; display: none;">
                                Cancel
                            </button>
                        </div>

                        <div style="padding: 0 40px 40px;">
                            <h3 style="font-size: 18px; font-weight: 700; color: var(--text-primary); margin-bottom: 24px; transition: color 0.3s ease;">Personal</h3>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px; margin-bottom: 32px;">
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">NAME</label>
                                    <div style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">{{ Auth::guard('organizer')->user()->name }}</div>
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">POSITION</label>
                                    <div style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">{{ Auth::guard('organizer')->user()->position ?? 'Event Coordinator' }}</div>
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">ORGANIZATION</label>
                                    <div class="field-display" style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">{{ Auth::guard('organizer')->user()->organization ?? 'PUP Student Affairs' }}</div>
                                    <input type="text" class="field-edit" value="{{ Auth::guard('organizer')->user()->organization ?? 'PUP Student Affairs' }}" style="display: none; width: 100%; padding: 8px; border: 2px solid #e2e8f0; border-radius: 6px; font-weight: 500;" />
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">NICKNAME</label>
                                    <div class="field-display" style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">{{ Auth::guard('organizer')->user()->nickname ?? 'Organizer' }}</div>
                                    <input type="text" class="field-edit" value="{{ Auth::guard('organizer')->user()->nickname ?? 'Organizer' }}" style="display: none; width: 100%; padding: 8px; border: 2px solid #e2e8f0; border-radius: 6px; font-weight: 500;" />
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">DATE OF BIRTH</label>
                                    <div class="field-display" style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">{{ Auth::guard('organizer')->user()->date_of_birth ? Auth::guard('organizer')->user()->date_of_birth->format('m/d/Y') : '01/01/1990' }}</div>
                                    <input type="date" class="field-edit" value="{{ Auth::guard('organizer')->user()->date_of_birth ?? '1990-01-01' }}" max="{{ date('Y-m-d') }}" min="1950-01-01" style="display: none; width: 100%; padding: 8px; border: 2px solid #e2e8f0; border-radius: 6px; font-weight: 500;" />
                                </div>
                            </div>

                            <h3 style="font-size: 18px; font-weight: 700; color: var(--text-primary); margin-bottom: 24px; transition: color 0.3s ease;">Contact</h3>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px;">
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">EMAIL</label>
                                    <div class="field-display" style="color: var(--text-primary); font-weight: 500; word-wrap: break-word; overflow-wrap: break-word; transition: color 0.3s ease;">{{ Auth::guard('organizer')->user()->email }}</div>
                                    <input type="email" class="field-edit" value="{{ Auth::guard('organizer')->user()->email }}" style="display: none; width: 100%; padding: 8px; border: 2px solid #e2e8f0; border-radius: 6px; font-weight: 500;" />
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">OFFICE ADDRESS</label>
                                    <div class="field-display" style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">{!! Auth::guard('organizer')->user()->office_address ? nl2br(e(Auth::guard('organizer')->user()->office_address)) : 'Student Affairs Office<br>Main Building, 2nd Floor<br>PUP Manila' !!}</div>
                                    <textarea class="field-edit" minlength="10" maxlength="200" style="display: none; width: 100%; padding: 8px; border: 2px solid #e2e8f0; border-radius: 6px; font-weight: 500; min-height: 80px; resize: vertical;">{{ Auth::guard('organizer')->user()->office_address ?? "Student Affairs Office\nMain Building, 2nd Floor\nPUP Manila" }}</textarea>
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">MOBILE NUMBER</label>
                                    <div class="field-display" style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">{{ Auth::guard('organizer')->user()->phone ?? '+63 912 345 6789' }}</div>
                                    <input type="tel" class="field-edit" value="{{ Auth::guard('organizer')->user()->phone ?? '+63 912 345 6789' }}" pattern="09[0-9]{9}" placeholder="09XXXXXXXXX" style="display: none; width: 100%; padding: 8px; border: 2px solid #e2e8f0; border-radius: 6px; font-weight: 500;" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Participants Page -->
                <div id="participants-page" class="page hidden">
                    <div class="page-title">
                        Participants
                        <div style="font-size: 16px; font-weight: 500; margin-top: 8px; color: rgba(255, 255, 255, 0.9); transition: color 0.3s ease;">
                            Register for upcoming events and activities below.
                        </div>
                    </div>

                    <!-- Attendance Tracker Section -->
                    <div class="card" style="margin-bottom: 24px;">
                        <div style="padding: 24px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between;">
                            <div style="display: flex; align-items: center; gap: 16px;">
                                <div style="width: 48px; height: 48px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    ✅
                                </div>
                                <div>
                                    <h3 style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px; transition: color 0.3s ease;">Attendance Tracker</h3>
                                    <p style="color: var(--text-secondary); font-size: 14px; transition: color 0.3s ease;">View scanned participants for the current session</p>
                                </div>
                            </div>
                            <div style="display: flex; gap: 8px;">
                                <button onclick="refreshAttendanceList()" style="padding: 8px 16px; background: #10b981; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;">Refresh</button>
                                <button onclick="clearAttendanceList()" style="padding: 8px 16px; background: #ef4444; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;">Clear</button>
                            </div>
                        </div>
                        <div style="padding: 24px;">
                            <div id="attendanceList" style="min-height: 60px;">
                                <div style="text-align: center; color: var(--text-secondary); font-style: italic;">
                                    No participants scanned yet. Use "Scan QR" to track attendance.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Scan QR Section -->
                    <div class="card" style="margin-bottom: 24px; padding: 24px; display: flex; align-items: center; gap: 16px;">
                        <div style="width: 48px; height: 48px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                            📱
                        </div>
                        <div style="flex: 1;">
                            <h3 style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px; transition: color 0.3s ease;">Scan QR</h3>
                            <p style="color: var(--text-secondary); font-size: 14px; transition: color 0.3s ease;">Scan participant QR codes for attendance.</p>
                        </div>
                        <button style="padding: 12px 24px; background: #991b1b; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s ease;" onclick="scanQR()">
                            Scan QR
                        </button>
                    </div>

                    <div class="card" style="margin-top: 24px; padding: 24px; display: flex; align-items: center; gap: 16px;">
                        <div style="width: 48px; height: 48px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            📄
                        </div>
                        <div style="flex: 1;">
                            <h3 style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px; transition: color 0.3s ease;">Get Participant List</h3>
                            <p style="color: var(--text-secondary); font-size: 14px; transition: color 0.3s ease;">Download event participant list</p>
                        </div>
                        <button onclick="showDownloadParticipantList()" style="padding: 8px 16px; background: #991b1b; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">→</button>
                    </div>
                </div>

                <!-- Timetable Page -->
                <div id="timetable-page" class="page hidden">
                    <div class="page-title">
                        Timetable
                        <div style="font-size: 16px; font-weight: 500; color: rgba(255, 255, 255, 0.9); margin-top: 8px; transition: color 0.3s ease;">
                            Stay on top of your schedule and upcoming events.
                        </div>
                    </div>

                    <!-- Dynamic Calendar Container -->
                    <div class="calendar-container" style="margin-bottom: 32px;">
                        <div class="calendar-header" style="display: flex; align-items: center; justify-content: space-between; padding: 20px; border-bottom: 1px solid var(--border-color); transition: border-color 0.3s ease;">
                            <button id="prevMonth" style="background: none; border: none; font-size: 24px; color: #991b1b; cursor: pointer; padding: 8px; border-radius: 4px; transition: background 0.2s ease;" onclick="changeMonth(-1)">‹</button>
                            <h3 id="currentMonth" style="font-size: 18px; font-weight: 600; color: var(--text-primary); margin: 0; transition: color 0.3s ease;">December 2025</h3>
                            <button id="nextMonth" style="background: none; border: none; font-size: 24px; color: #991b1b; cursor: pointer; padding: 8px; border-radius: 4px; transition: background 0.2s ease;" onclick="changeMonth(1)">›</button>
                        </div>
                        
                        <!-- Calendar Grid -->
                        <div class="calendar-grid" style="display: grid; grid-template-columns: repeat(7, 1fr);">
                            <!-- Day Headers -->
                            <div class="calendar-weekday" style="padding: 12px 8px; font-size: 12px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; text-align: center; transition: color 0.3s ease;">Sun</div>
                            <div class="calendar-weekday" style="padding: 12px 8px; font-size: 12px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; text-align: center; transition: color 0.3s ease;">Mon</div>
                            <div class="calendar-weekday" style="padding: 12px 8px; font-size: 12px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; text-align: center; transition: color 0.3s ease;">Tue</div>
                            <div class="calendar-weekday" style="padding: 12px 8px; font-size: 12px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; text-align: center; transition: color 0.3s ease;">Wed</div>
                            <div class="calendar-weekday" style="padding: 12px 8px; font-size: 12px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; text-align: center; transition: color 0.3s ease;">Thu</div>
                            <div class="calendar-weekday" style="padding: 12px 8px; font-size: 12px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; text-align: center; transition: color 0.3s ease;">Fri</div>
                            <div class="calendar-weekday" style="padding: 12px 8px; font-size: 12px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; text-align: center; transition: color 0.3s ease;">Sat</div>
                            
                            <!-- Dynamic Calendar Days Container -->
                            <div id="calendar-days-container" style="display: contents;"></div>
                        </div>
                    </div>

                    <!-- Classes Schedule -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Events</h2>
                        </div>
                        <div class="card-content" id="timetableEventsContainer">
                            <!-- All events will be loaded here -->
                        </div>
                    </div>
                </div>

                <!-- Manage Events Page -->
                <div id="events-page" class="page hidden">
                    <div class="page-title">
                        Manage Events
                        <div style="font-size: 16px; font-weight: 500; color: rgba(255, 255, 255, 0.9); margin-top: 8px; transition: color 0.3s ease;">
                            Create, edit, and manage your events and monitor attendee participation.
                        </div>
                    </div>

                    <!-- Event Management Cards -->
                    <div class="content-grid">
                        <!-- Create New Event -->
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">Create New Event</h2>
                            </div>
                            <div class="card-content">
                                <div style="display: grid; gap: 16px;">
                                    <input type="text" id="newEventTitle" placeholder="Event Name" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; background: var(--bg-primary); color: var(--text-primary);" />
                                    <textarea id="newEventDescription" placeholder="Event Description" style="width: 100%; height: 80px; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; background: var(--bg-primary); color: var(--text-primary); resize: vertical;" ></textarea>
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                        <input type="date" id="newEventDate" style="padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; background: var(--bg-primary); color: var(--text-primary);" />
                                        <input type="time" id="newEventTime" style="padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; background: var(--bg-primary); color: var(--text-primary);" />
                                    </div>
                                    <input type="text" id="newEventVenue" placeholder="Venue" style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; background: var(--bg-primary); color: var(--text-primary);" />
                                    <button onclick="createNewEvent()" style="background: #991b1b; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: background 0.2s ease;" onmouseover="this.style.background='#7c3aed'" onmouseout="this.style.background='#991b1b'">Create Event</button>
                                </div>
                            </div>
                        </div>

                        <!-- Event Statistics -->
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">Event Analytics</h2>
                            </div>
                            <div class="card-content">
                                <div style="display: grid; gap: 16px;">
                                    <div style="padding: 16px; background: var(--bg-primary); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                                        <span style="font-weight: 600; color: var(--text-primary);">Total Events Created</span>
                                        <span style="font-size: 24px; font-weight: 700; color: #991b1b;" id="analyticsEventsCount">-</span>
                                    </div>
                                    <div style="padding: 16px; background: var(--bg-primary); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                                        <span style="font-weight: 600; color: var(--text-primary);">Total Registrations</span>
                                        <span style="font-size: 24px; font-weight: 700; color: #10b981;" id="analyticsRegistrationsCount">-</span>
                                    </div>
                                    <div style="padding: 16px; background: var(--bg-primary); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                                        <span style="font-weight: 600; color: var(--text-primary);">Total Attendance</span>
                                        <span style="font-size: 24px; font-weight: 700; color: #f59e0b;" id="analyticsAttendanceCount">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Existing Events Management -->
                    <div class="card" style="margin-top: 24px;">
                        <div class="card-header">
                            <h2 class="card-title">All Events</h2>
                        </div>
                        <div class="card-content" id="allEventsContainer">
                            <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
                                <p>Loading events...</p>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- About Us Page -->
                <div id="about-page" class="page hidden">
                    <div style="background: linear-gradient(135deg, #991b1b, #b91c1c); padding: 40px; border-radius: 16px; margin-bottom: 32px; color: white;">
                        <h1 style="margin: 0; font-size: 32px; font-weight: 700;">About Us</h1>
                        <p style="margin: 8px 0 0 0; opacity: 0.9;">Meet the team behind Event Horizon</p>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; margin-bottom: 40px;">
                        <!-- Team Member 1 -->
                        <div style="background: var(--bg-secondary); border-radius: 16px; padding: 24px; text-align: center; border: 1px solid var(--border-color); transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 16px; border: 3px solid #991b1b;">
                                <img src="{{ asset('img/Winn.png') }}" alt="Winn" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <h3 style="margin: 0 0 8px 0; color: var(--text-primary); font-size: 20px;">Winn Jashmir Sandiko</h3>
                            <p style="color: #991b1b; font-weight: 600; margin: 0 0 12px 0;">Project Manager</p>
                            <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Leading the development and vision of Event Horizon platform.</p>
                        </div>

                        <!-- Team Member 2 -->
                        <div style="background: var(--bg-secondary); border-radius: 16px; padding: 24px; text-align: center; border: 1px solid var(--border-color); transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 16px; border: 3px solid #3b82f6;">
                                <img src="{{ asset('img/Yve (1).png') }}" alt="Yve" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <h3 style="margin: 0 0 8px 0; color: var(--text-primary); font-size: 20px;">Yvonne Denise Penamante</h3>
                            <p style="color: #3b82f6; font-weight: 600; margin: 0 0 12px 0;">Backend Developer</p>
                            <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Building robust and scalable features for seamless event management.</p>
                        </div>

                        <!-- Team Member 3 -->
                        <div style="background: var(--bg-secondary); border-radius: 16px; padding: 24px; text-align: center; border: 1px solid var(--border-color); transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 16px; border: 3px solid #10b981;">
                                <img src="{{ asset('img/Kal.jpg') }}" alt="Kal" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <h3 style="margin: 0 0 8px 0; color: var(--text-primary); font-size: 20px;">Alexa Khalie Ganit</h3>
                            <p style="color: #10b981; font-weight: 600; margin: 0 0 12px 0;">Frontend Developer</p>
                            <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Crafting intuitive and beautiful user experiences.</p>
                        </div>

                        <!-- Team Member 4 -->
                        <div style="background: var(--bg-secondary); border-radius: 16px; padding: 24px; text-align: center; border: 1px solid var(--border-color); transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 16px; border: 3px solid #f59e0b;">
                                <img src="{{ asset('img/Tina.jpg') }}" alt="Tina" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <h3 style="margin: 0 0 8px 0; color: var(--text-primary); font-size: 20px;">Christina Malihan</h3>
                            <p style="color: #f59e0b; font-weight: 600; margin: 0 0 12px 0;">QA Engineer</p>
                            <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Maintaining quality standards and testing workflows.</p>
                        </div>

                        <!-- Team Member 5 -->
                        <div style="background: var(--bg-secondary); border-radius: 16px; padding: 24px; text-align: center; border: 1px solid var(--border-color); transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 16px; border: 3px solid #8b5cf6;">
                                <img src="{{ asset('img/Dan.jpg') }}" alt="Dan" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <h3 style="margin: 0 0 8px 0; color: var(--text-primary); font-size: 20px;">Danna Abegail Salvador</h3>
                            <p style="color: #8b5cf6; font-weight: 600; margin: 0 0 12px 0;">Frontend Developer</p>
                            <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Crafting intuitive and beautiful user experiences.</p>
                        </div>

                        <!-- Team Member 6 -->
                        <div style="background: var(--bg-secondary); border-radius: 16px; padding: 24px; text-align: center; border: 1px solid var(--border-color); transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 16px; border: 3px solid #ec4899;">
                                <img src="{{ asset('img/Abi.jpg') }}" alt="Abi" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <h3 style="margin: 0 0 8px 0; color: var(--text-primary); font-size: 20px;">Abigael Mendoza</h3>
                            <p style="color: #ec4899; font-weight: 600; margin: 0 0 12px 0;">Backend Developer</p>
                            <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Ensuring system reliability and database optimization.</p>
                        </div>
                    </div>
                </div>

                <!-- Forums Page -->
                <div id="forums-page" class="page hidden">
                    <div class="forum-header" style="
                        background: linear-gradient(135deg, #991b1b, #b91c1c);
                        padding: 40px;
                        border-radius: 16px;
                        margin-bottom: 32px;
                        color: white;
                    ">
                        <h1 style="margin: 0; font-size: 32px; font-weight: 700;">Community Forum</h1>
                        <p style="margin: 8px 0 0 0; opacity: 0.9;">View all community discussions and engage with attendees and other organizers</p>
                    </div>

                    <div class="forum-content" style="display: grid; grid-template-columns: 1fr 300px; gap: 32px;">
                        <!-- Main Forum Content -->
                        <div class="forum-main">
                            <!-- Filter Section -->
                            <div class="forum-filters" style="
                                display: flex;
                                justify-content: space-between;
                                align-items: center;
                                margin-bottom: 24px;
                                padding: 16px;
                                background: var(--bg-secondary);
                                border-radius: 8px;
                                border: 1px solid var(--border-color);
                            ">
                                <div>
                                    <h3 style="margin: 0; color: var(--text-primary); font-size: 20px;">Discussions</h3>
                                </div>
                                <div style="display: flex; gap: 16px; align-items: center;">
                                    <div>
                                        <label style="font-size: 14px; color: var(--text-secondary); margin-right: 8px;">FILTER BY COURSE</label>
                                        <select id="courseFilter" onchange="filterPostsByCourse()" style="
                                            padding: 8px 12px;
                                            border: 1px solid var(--border-color);
                                            border-radius: 6px;
                                            background: var(--bg-primary);
                                            color: var(--text-primary);
                                        ">
                                            <option>All Courses</option>
                                            <option>BSIT</option>
                                            <option>BSHM</option>
                                            <option>BSA</option>
                                            <option>BSCPE</option>
                                            <option>BSEE</option>
                                            <option>BSME</option>
                                            <option>BSCE</option>
                                            <option>Faculty</option>
                                            <option>Organizer</option>
                                            <option>General</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label style="font-size: 14px; color: var(--text-secondary); margin-right: 8px;">Sort by</label>
                                        <select style="
                                            padding: 8px 12px;
                                            border: 1px solid var(--border-color);
                                            border-radius: 6px;
                                            background: var(--bg-primary);
                                            color: var(--text-primary);
                                        ">
                                            <option>Latest</option>
                                            <option>Most Popular</option>
                                            <option>Oldest</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- New Post Form -->
                            <div class="new-post-form" style="
                                background: var(--bg-secondary);
                                border-radius: 12px;
                                padding: 20px;
                                margin-bottom: 24px;
                                border: 1px solid var(--border-color);
                            ">
                                <input type="text" id="newPostTitle" placeholder="Post title..." style="
                                    width: 100%;
                                    padding: 12px;
                                    border: 1px solid var(--border-color);
                                    border-radius: 8px;
                                    background: var(--bg-primary);
                                    color: var(--text-primary);
                                    font-size: 14px;
                                    margin-bottom: 12px;
                                ">
                                <textarea id="newPostContent" placeholder="Share your thoughts, feedback, or suggestions..." style="
                                    width: 100%;
                                    min-height: 80px;
                                    padding: 12px;
                                    border: 1px solid var(--border-color);
                                    border-radius: 8px;
                                    background: var(--bg-primary);
                                    color: var(--text-primary);
                                    font-size: 14px;
                                    resize: vertical;
                                    margin-bottom: 12px;
                                "></textarea>
                                <button onclick="createNewPost()" style="
                                    background: linear-gradient(135deg, #991b1b, #b91c1c);
                                    color: white;
                                    padding: 10px 24px;
                                    border: none;
                                    border-radius: 6px;
                                    font-weight: 600;
                                    cursor: pointer;
                                    font-size: 14px;
                                    transition: transform 0.2s ease;
                                " onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">Post</button>
                            </div>

                            <!-- Discussion Posts -->
                            <div id="discussions-list" class="discussions-list">
                                <!-- Posts will be loaded dynamically -->
                            </div>
                        </div>

                    </div>
                </div>
                </div>
            </div>


        </main>
    </div>

    <script>
        // Global navigation function
        window.showPage = function(pageId) {
            // Hide all pages with fade out
            const pages = document.querySelectorAll('.page');
            pages.forEach(page => {
                page.style.display = 'none';
            });

            // Show selected page with fade in
            const targetPage = document.getElementById(pageId + '-page');
            if (targetPage) {
                targetPage.style.display = 'block';
                targetPage.style.opacity = '0';
                targetPage.style.transform = 'translateY(20px)';
                
                // Force reflow
                targetPage.offsetHeight;
                
                // Animate in
                targetPage.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
                targetPage.style.opacity = '1';
                targetPage.style.transform = 'translateY(0)';
            }

            // Update nav active state with animation
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.classList.remove('active');
                link.style.transform = 'translateX(0)';
            });
            
            // Find and activate the clicked nav item
            const activeLink = Array.from(navLinks).find(link => 
                link.getAttribute('onclick')?.includes(pageId)
            );
            if (activeLink) {
                setTimeout(() => {
                    activeLink.classList.add('active');
                    activeLink.style.transform = 'translateX(8px)';
                }, 400);
            }

            // Update page title
            const titles = {
                'dashboard': 'Event Horizon',
                'profile': 'Your Profile',
                'participants': 'Participants',
                'timetable': 'Timetable',
                'attendance': 'Attendance',
                'forums': 'Community Forum'
            };
            document.getElementById('page-title').textContent = titles[pageId] || 'Event Horizon';
        }

        // Image upload functionality
        function updateProfilePicture(event) {
            const file = event.target.files[0];
            if (file) {
                // Show preview immediately
                const reader = new FileReader();
                reader.onload = function(e) {
                    const profilePicture = document.getElementById('profilePicture');
                    const profileInitials = document.getElementById('profileInitials');
                    const headerAvatar = document.getElementById('headerAvatar');
                    const headerInitials = document.getElementById('headerInitials');
                    
                    // Update profile picture
                    profilePicture.style.backgroundImage = `url(${e.target.result})`;
                    profileInitials.style.display = 'none';
                    
                    // Update header avatar
                    headerAvatar.style.backgroundImage = `url(${e.target.result})`;
                    headerAvatar.style.backgroundSize = 'cover';
                    headerAvatar.style.backgroundPosition = 'center';
                    headerInitials.style.display = 'none';
                };
                reader.readAsDataURL(file);
                
                // Upload to server
                uploadImage('profile', file);
            }
        }
        
        function updateBanner(event) {
            const file = event.target.files[0];
            if (file) {
                // Show preview immediately
                const reader = new FileReader();
                reader.onload = function(e) {
                    const bannerImage = document.getElementById('bannerImage');
                    bannerImage.style.backgroundImage = `url(${e.target.result})`;
                };
                reader.readAsDataURL(file);
                
                // Upload to server
                uploadImage('banner', file);
            }
        }
        
        // Function to upload image to server
        function uploadImage(type, file) {
            const formData = new FormData();
            formData.append('image', file);
            formData.append('type', type);
            formData.append('_token', '{{ csrf_token() }}');
            
            // Show loading indicator
            const loadingText = type === 'profile' ? 'Uploading profile picture...' : 'Uploading banner...';
            
            fetch('/upload-profile-image', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Image uploaded successfully');
                    // Optionally show success message
                    // alert(type + ' image updated successfully!');
                } else {
                    showToast('Failed to upload image: ' + data.message, 'error');
                    // Revert the preview on error
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Network error while uploading image', 'error');
                // Revert the preview on error
                location.reload();
            });
        }

        let currentEventId = null; // Global variable to store selected event ID
        let currentEventName = null;

        async function scanQR() {
            try {
                // Fetch organizer's events
                const response = await fetch('/organizer/api/events/my-events');
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: Failed to load events`);
                }
                
                const data = await response.json();
                
                if (!data.success || !data.events || data.events.length === 0) {
                    showErrorModal('No Events', 'You have no events. Please create an event first.');
                    return;
                }
                
                // Show event selection modal
                const selectionModal = document.createElement('div');
                selectionModal.style.cssText = `
                    position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                    background: rgba(0,0,0,0.7); display: flex; align-items: center; 
                    justify-content: center; z-index: 10000;
                `;
                
                const selectionContent = document.createElement('div');
                selectionContent.style.cssText = `
                    background: var(--bg-secondary); padding: 24px; border-radius: 15px; 
                    max-width: 500px; width: 90%; max-height: 80vh; overflow-y: auto;
                    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
                    border: 1px solid var(--border-color);
                `;
                
                const eventButtons = data.events.map(event => `
                    <button onclick="selectEventForScanning(${event.id}, '${event.title.replace(/'/g, "\\'")}')" style="
                        width: 100%; padding: 16px; margin-bottom: 12px; background: var(--bg-primary); 
                        border: 1px solid var(--border-color); border-radius: 8px; cursor: pointer;
                        transition: all 0.2s ease; text-align: left;
                    " onmouseover="this.style.borderColor='#991b1b'; this.style.background='var(--bg-secondary)'" 
                       onmouseout="this.style.borderColor='var(--border-color)'; this.style.background='var(--bg-primary)'">
                        <div style="font-weight: 600; color: var(--text-primary); font-size: 16px; margin-bottom: 4px;">${event.title}</div>
                        <div style="color: var(--text-secondary); font-size: 13px;">📅 ${new Date(event.event_date).toLocaleDateString()} • 📍 ${event.location}</div>
                    </button>
                `).join('');
                
                selectionContent.innerHTML = `
                    <h3 style="margin-bottom: 20px; color: var(--text-primary); font-size: 20px; font-weight: 700;">
                        📱 Select Event to Scan Attendance
                    </h3>
                    <div style="margin-bottom: 20px;">
                        ${eventButtons}
                    </div>
                    <button id="cancelEventSelection" style="
                        width: 100%; padding: 12px; background: #6b7280; color: white; 
                        border: none; border-radius: 8px; font-weight: 600; cursor: pointer;
                    ">Cancel</button>
                `;
                
                selectionModal.appendChild(selectionContent);
                document.body.appendChild(selectionModal);
                
                // Add cancel button event listener
                document.getElementById('cancelEventSelection').addEventListener('click', function() {
                    selectionModal.remove();
                });
                
            } catch (error) {
                console.error('Error loading events:', error);
                showErrorModal('Error', 'Failed to load events. Please try again.');
            }
        }
        
        function selectEventForScanning(eventId, eventName) {
            // Store event info globally
            window.currentEventId = eventId;
            window.currentEventName = eventName;
            
            // Close selection modal
            const selectionModal = document.querySelector('div[style*="position: fixed"]');
            if (selectionModal) selectionModal.remove();
            
            // Refresh attendance list for the selected event
            refreshAttendanceList();
            
            // Open scanner modal
            openScannerModal(eventName);
        }
        
        function openScannerModal(eventName) {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                alert('Camera access is not supported by this browser.');
                return;
            }

            // Create camera scanner modal
            const modal = document.createElement('div');
            modal.style.cssText = `
                position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                background: rgba(0,0,0,0.9); display: flex; align-items: center; 
                justify-content: center; z-index: 10000; flex-direction: column;
            `;

            const modalContent = document.createElement('div');
            modalContent.style.cssText = `
                background: var(--bg-secondary); padding: 20px; border-radius: 15px; 
                text-align: center; max-width: 500px; width: 90%;
                box-shadow: 0 10px 30px rgba(0,0,0,0.5);
                border: 1px solid var(--border-color);
            `;

            modalContent.innerHTML = `
                <h3 style="margin-bottom: 20px; color: var(--text-primary);">📱 Scan QR Code - ${eventName}</h3>
                <div style="position: relative; margin: 20px 0;">
                    <video id="qr-video" style="width: 100%; max-width: 400px; height: 300px; border: 2px solid #991b1b; border-radius: 12px; background: #000;"></video>
                    <div id="scan-region" style="position: absolute; top: 50%; left: 50%; width: 200px; height: 200px; border: 3px solid #991b1b; border-radius: 12px; transform: translate(-50%, -50%); pointer-events: none; box-shadow: 0 0 0 2000px rgba(0,0,0,0.3);"></div>
                </div>
                <div id="scan-result" style="margin: 15px 0; padding: 10px; background: var(--bg-primary); border-radius: 8px; min-height: 40px; display: none;">
                    <span style="color: var(--text-primary); font-weight: 600;">Scanning...</span>
                </div>
                <div style="display: flex; gap: 12px; justify-content: center; margin-top: 15px;">
                    <button onclick="stopQRScanner()" style="padding: 10px 20px; background: #ef4444; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">Stop Scanning</button>
                </div>
            `;

            modal.className = 'qr-scanner-modal';
            modal.appendChild(modalContent);
            document.body.appendChild(modal);

            // Start camera
            startQRScanner(eventName);
        }

        let currentStream = null;
        let scanInterval = null;

        function startQRScanner(eventName) {
            const video = document.getElementById('qr-video');
            const resultDiv = document.getElementById('scan-result');
            
            if (!resultDiv) {
                console.error('Scan result div not found');
                return;
            }
            
            resultDiv.style.display = 'block';
            
            navigator.mediaDevices.getUserMedia({ 
                video: { 
                    facingMode: 'environment', // Use back camera if available
                    width: { ideal: 640 },
                    height: { ideal: 480 }
                } 
            })
            .then(stream => {
                currentStream = stream;
                video.srcObject = stream;
                video.play();
                
                resultDiv.style.display = 'block';
                resultDiv.innerHTML = '<span style="color: var(--text-primary);">📷 Camera ready - Point at QR code to scan</span>';
                
                // Start scanning for QR codes
                scanInterval = setInterval(() => {
                    captureAndScanFrame(video, eventName, window.currentEventId);
                }, 500); // Scan every 500ms
            })
            .catch(error => {
                console.error('Camera access error:', error);
                document.getElementById('scan-result').innerHTML = '<span style="color: #ef4444;">❌ Camera access denied or unavailable</span>';
                document.getElementById('scan-result').style.display = 'block';
            });
        }

        function captureAndScanFrame(video, eventName, eventId) {
            if (video.readyState !== video.HAVE_ENOUGH_DATA) return;

            // Create canvas to capture frame
            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            
            // Draw current video frame
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            // Get image data for QR scanning
            const imageData = context.getImageData(0, 0, canvas.width, canvas.height);
            
            // Real QR code detection using jsQR
            if (typeof jsQR !== 'undefined') {
                const code = jsQR(imageData.data, imageData.width, imageData.height, {
                    inversionAttempts: "attemptBoth",
                });
                
                if (code && code.data) {
                    console.log('QR Code detected:', code.data);
                    clearInterval(scanInterval); // Stop scanning once detected
                    processScannedQR(code.data, eventName, window.currentEventId);
                }
            } else {
                console.error('jsQR library not loaded - check if script tag is present');
            }
        }

        function simulateQRDetection(eventName) {
            // This function name is kept for compatibility but now does real QR detection
            // The actual detection happens in captureAndScanFrame
        }

        async function processScannedQR(qrData, eventName, eventId) {
            clearInterval(scanInterval);
            
            const resultDiv = document.getElementById('scan-result');
            
            if (!resultDiv) {
                console.error('Scan result div not found');
                return;
            }
            
            resultDiv.style.display = 'block';
            
            console.log('Processing QR with eventId:', eventId);
            
            // Check if it's the new token-based format (ATT|token)
            if (qrData.startsWith('ATT|')) {
                const token = qrData.substring(4); // Remove 'ATT|' prefix
                
                // Show loading state
                resultDiv.innerHTML = `
                    <div style="color: #3b82f6; font-weight: 600; margin-bottom: 10px;">🔄 Validating QR Code...</div>
                `;
                
                try {
                    // Validate token with backend
                    const response = await fetch('/organizer/api/qr/validate', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ token: token })
                    });
                    
                    const data = await response.json();
                    
                    if (!response.ok || !data.success) {
                        throw new Error(data.error || 'Invalid QR code');
                    }
                    
                    const student = data.student;
                    
                    resultDiv.innerHTML = `
                        <div style="color: #10b981; font-weight: 600; margin-bottom: 10px;">✅ QR Code Detected!</div>
                        <div style="text-align: left; font-size: 12px; background: var(--bg-secondary); padding: 10px; border-radius: 6px; border-left: 4px solid #10b981;">
                            ${qrData}
                        </div>
                        <div style="margin-top: 10px; padding: 10px; background: var(--bg-primary); border-radius: 6px; border-left: 4px solid #991b1b;">
                            <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 5px;">Student Details:</div>
                            <div style="font-size: 13px; color: var(--text-secondary);">
                                <strong>Name:</strong> ${student.name}<br>
                                <strong>ID:</strong> ${student.student_id}<br>
                                <strong>Course:</strong> ${student.course}<br>
                                <strong>Section:</strong> Year ${student.year_level}
                            </div>
                        </div>
                        <button onclick="markAttendance('${eventName}', '${student.name}', ${student.id}, ${eventId})" style="margin-top: 10px; padding: 8px 16px; background: #10b981; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">Mark as Present</button>
                        <button onclick="stopQRScanner()" style="margin-top: 10px; margin-left: 8px; padding: 8px 16px; background: #991b1b; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">Stop Scanning</button>
                    `;
                    
                } catch (error) {
                    console.error('QR validation error:', error);
                    resultDiv.innerHTML = `
                        <div style="color: #ef4444; font-weight: 600; margin-bottom: 10px;">❌ Error</div>
                        <div style="text-align: left; font-size: 12px; background: var(--bg-secondary); padding: 10px; border-radius: 6px; border-left: 4px solid #ef4444;">
                            ${error.message || 'Failed to validate QR code'}
                        </div>
                        <button onclick="location.reload()" style="margin-top: 10px; padding: 8px 16px; background: #991b1b; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">Try Again</button>
                    `;
                }
                
            } else {
                // Old text-based format (fallback)
                const studentNameMatch = qrData.match(/👤 Student: (.+)/);
                const studentIdMatch = qrData.match(/🆔 Student ID: (.+)/);
                const courseMatch = qrData.match(/🎓 Course: (.+)/);
                const sectionMatch = qrData.match(/📚 Section: (.+)/);
                
                const studentName = studentNameMatch ? studentNameMatch[1] : 'Unknown Student';
                const studentId = studentIdMatch ? studentIdMatch[1] : 'Unknown ID';
                const course = courseMatch ? courseMatch[1] : 'Unknown Course';
                const section = sectionMatch ? sectionMatch[1] : 'Unknown Section';
                
                resultDiv.innerHTML = `
                    <div style="color: #10b981; font-weight: 600; margin-bottom: 10px;">✅ QR Code Detected!</div>
                    <div style="text-align: left; font-size: 12px; background: var(--bg-secondary); padding: 10px; border-radius: 6px; border-left: 4px solid #10b981;">
                        ${qrData.replace(/\n/g, '<br>')}
                    </div>
                    <div style="margin-top: 10px; padding: 10px; background: var(--bg-primary); border-radius: 6px; border-left: 4px solid #991b1b;">
                        <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 5px;">Student Details:</div>
                        <div style="font-size: 13px; color: var(--text-secondary);">
                            <strong>Name:</strong> ${studentName}<br>
                            <strong>ID:</strong> ${studentId}<br>
                            <strong>Course:</strong> ${course}<br>
                            <strong>Section:</strong> ${section}
                        </div>
                    </div>
                    <button onclick="markAttendance('${eventName}', '${studentName}', ${studentDatabaseId}, ${eventId})" style="margin-top: 10px; padding: 8px 16px; background: #10b981; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">Mark as Present</button>
                `;
            }
        }

        async function markAttendance(eventName, studentName, studentDatabaseId, eventId) {
            try {
                console.log('Marking attendance:', { eventId, studentDatabaseId, eventName, studentName });
                
                const response = await fetch('/organizer/api/attendance/manual-check-in', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        event_id: eventId,
                        student_id: studentDatabaseId
                    })
                });
                
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                const responseText = await response.text();
                console.log('Response text:', responseText.substring(0, 500));
                
                if (!response.ok) {
                    console.error('Response not OK:', response.status, responseText);
                    throw new Error(`HTTP ${response.status}: ${responseText.substring(0, 200)}`);
                }
                
                const data = JSON.parse(responseText);
                
                if (!data.success) {
                    throw new Error(data.message || 'Failed to mark attendance');
                }
                
                // Add to attendance tracker display
                const studentIdForDisplay = data.attendance?.student?.student_id || 'N/A';
                addToAttendanceList(eventName, studentName, studentIdForDisplay);
                
                alert(`✅ Attendance Successfully Marked!\n\nEvent: ${eventName}\nStudent: ${studentName}\nTime: ${new Date().toLocaleString()}`);
                stopQRScanner();
                
                // Refresh the page to update attendance counts
                loadOrganizerStats();
                loadPendingAbsences();
                loadAllEvents();
                
            } catch (error) {
                console.error('Error marking attendance:', error);
                alert(`❌ Error marking attendance: ${error.message}`);
            }
        }

        function stopQRScanner() {
            // Stop camera stream
            if (currentStream) {
                currentStream.getTracks().forEach(track => track.stop());
                currentStream = null;
            }
            
            // Clear scanning interval
            if (scanInterval) {
                clearInterval(scanInterval);
                scanInterval = null;
            }
            
            // Remove modal
            const modal = document.querySelector('.qr-scanner-modal');
            if (modal) {
                modal.remove();
            }
        }
        
        // Function to add attendance to local tracking
        function addToAttendanceList(eventName, studentName, studentId) {
            const attendanceKey = 'organizer_attendance_' + eventName.replace(/\s+/g, '_');
            let attendanceList = JSON.parse(localStorage.getItem(attendanceKey) || '[]');
            
            const attendanceRecord = {
                studentName,
                studentId,
                timestamp: new Date().toISOString(),
                eventName,
                sessionId: Date.now() + '_' + Math.random().toString(36).substr(2, 9)
            };
            
            // Check if student already marked present
            const existingIndex = attendanceList.findIndex(record => record.studentId === studentId);
            if (existingIndex >= 0) {
                attendanceList[existingIndex] = attendanceRecord; // Update existing record
            } else {
                attendanceList.push(attendanceRecord); // Add new record
            }
            
            // Store in both localStorage and sessionStorage for redundancy
            localStorage.setItem(attendanceKey, JSON.stringify(attendanceList));
            sessionStorage.setItem(attendanceKey, JSON.stringify(attendanceList));
            
            // Also store a master attendance list across all events
            const masterKey = 'organizer_master_attendance';
            let masterList = JSON.parse(localStorage.getItem(masterKey) || '[]');
            const masterIndex = masterList.findIndex(record => record.studentId === studentId && record.eventName === eventName);
            if (masterIndex >= 0) {
                masterList[masterIndex] = attendanceRecord;
            } else {
                masterList.push(attendanceRecord);
            }
            localStorage.setItem(masterKey, JSON.stringify(masterList));
            
            // Update the display
            refreshAttendanceList();
        }
        
        // Function to refresh attendance list display
        async function refreshAttendanceList() {
            const attendanceListDiv = document.getElementById('attendanceList');
            if (!attendanceListDiv) return; // Exit if element doesn't exist yet
            
            // Show loading state
            attendanceListDiv.innerHTML = `
                <div style="text-align: center; color: var(--text-secondary); font-style: italic;">
                    <div style="margin: 20px 0;">⏳ Loading attendance data...</div>
                </div>
            `;
            
            try {
                // If we have a currentEventId, fetch from database
                if (window.currentEventId) {
                    const response = await fetch(`/organizer/api/attendance/event/${window.currentEventId}`);
                    const data = await response.json();
                    
                    if (data.success && data.attendances && data.attendances.length > 0) {
                        const attendanceHtml = data.attendances.map((record) => {
                            const student = record.student;
                            const checkedInAt = new Date(record.checked_in_at || record.created_at);
                            return `
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 8px; background: var(--bg-secondary);">
                                    <div style="flex: 1;">
                                        <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 2px;">${student.name}</div>
                                        <div style="font-size: 12px; color: var(--text-secondary);">
                                            ID: ${student.student_id} • ${student.course} • ${checkedInAt.toLocaleString()}
                                        </div>
                                    </div>
                                    <div style="color: #10b981; font-weight: 600; font-size: 14px;">✓ Present</div>
                                </div>
                            `;
                        }).join('');
                        
                        attendanceListDiv.innerHTML = `
                            <div style="margin-bottom: 12px; padding: 12px; background: var(--bg-primary); border-radius: 8px; border-left: 4px solid #10b981;">
                                <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px;">
                                    📊 Event: ${data.event.title}
                                </div>
                                <div style="font-size: 14px; color: var(--text-secondary);">
                                    Total Registered: ${data.total_registered} | Attended: ${data.total_attended} | Rate: ${data.attendance_rate}%
                                </div>
                            </div>
                            <div style="margin-bottom: 12px; font-weight: 600; color: var(--text-primary);">
                                Scanned Participants: ${data.attendances.length}
                            </div>
                            ${attendanceHtml}
                        `;
                        return;
                    }
                }
                
                // Fallback to localStorage if no event selected or no data from API
                const eventName = window.currentEventName || 'Current Event';
                const attendanceKey = 'organizer_attendance_' + eventName.replace(/\s+/g, '_');
                
                let attendanceList = JSON.parse(localStorage.getItem(attendanceKey) || sessionStorage.getItem(attendanceKey) || '[]');
                
                if (attendanceList.length === 0) {
                    const masterList = JSON.parse(localStorage.getItem('organizer_master_attendance') || '[]');
                    attendanceList = masterList.filter(record => record.eventName === eventName);
                }
                
                if (attendanceList.length === 0) {
                    attendanceListDiv.innerHTML = `
                        <div style="text-align: center; color: var(--text-secondary); font-style: italic;">
                            No participants scanned yet. Use "Scan QR" to track attendance.
                        </div>
                    `;
                    return;
                }
                
                const attendanceHtml = attendanceList.map((record, index) => `
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 8px; background: var(--bg-secondary);">
                        <div style="flex: 1;">
                            <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 2px;">${record.studentName}</div>
                            <div style="font-size: 12px; color: var(--text-secondary);">
                                ID: ${record.studentId} • ${new Date(record.timestamp).toLocaleString()}
                            </div>
                        </div>
                        <div style="color: #10b981; font-weight: 600; font-size: 14px;">✓ Present</div>
                    </div>
                `).join('');
                
                attendanceListDiv.innerHTML = `
                    <div style="margin-bottom: 12px; font-weight: 600; color: var(--text-primary);">
                        Total Present: ${attendanceList.length} participant${attendanceList.length !== 1 ? 's' : ''}
                    </div>
                    ${attendanceHtml}
                `;
                
            } catch (error) {
                console.error('Error loading attendance:', error);
                attendanceListDiv.innerHTML = `
                    <div style="text-align: center; color: #ef4444; font-style: italic;">
                        ❌ Error loading attendance data. Please try again.
                    </div>
                `;
            }
        }
        
        // Function to clear attendance list
        async function clearAttendanceList() {
            if (await confirmAction('Clear Attendance', 'Are you sure you want to clear all attendance records? This action cannot be undone.', 'Clear', 'Cancel')) {
                try {
                    // If we have an event selected, clear from database
                    if (window.currentEventId) {
                        const response = await fetch(`/organizer/api/attendance/event/${window.currentEventId}`, {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        });
                        
                        const data = await response.json();
                        
                        if (!response.ok || !data.success) {
                            throw new Error(data.message || 'Failed to clear attendance');
                        }
                        
                        showToast(`Attendance records cleared successfully. (${data.deleted_count} records deleted)`, 'success');
                    } else {
                        // Fallback: clear from localStorage if no event selected
                        const eventName = window.currentEventName || 'Current Event';
                        const attendanceKey = 'organizer_attendance_' + eventName.replace(/\s+/g, '_');
                        
                        localStorage.removeItem(attendanceKey);
                        sessionStorage.removeItem(attendanceKey);
                        
                        const masterKey = 'organizer_master_attendance';
                        let masterList = JSON.parse(localStorage.getItem(masterKey) || '[]');
                        masterList = masterList.filter(record => record.eventName !== eventName);
                        localStorage.setItem(masterKey, JSON.stringify(masterList));
                        
                        showToast('Attendance records cleared successfully.', 'success');
                    }
                    
                    // Refresh the attendance display
                    refreshAttendanceList();
                    
                } catch (error) {
                    console.error('Error clearing attendance:', error);
                    showToast('Error clearing attendance: ' + error.message, 'error');
                }
            }
        }
        
        // Function to store registration data
        function storeRegistration(eventName, organizerName, organizerDept, organizerPos, organizerId) {
            const registrationData = {
                id: Date.now(),
                event: eventName,
                date: new Date().toISOString().split('T')[0],
                time: 'TBD', // To be determined by event organizer
                venue: 'TBD', // To be determined by event organizer
                status: 'Registered',
                qrGenerated: new Date().toLocaleString(),
                category: 'Event',
                organizerName: organizerName,
                organizerDept: organizerDept,
                organizerPos: organizerPos,
                organizerId: organizerId
            };
            
            // Get existing registrations or initialize empty array
            let registrations = JSON.parse(localStorage.getItem('userRegistrations') || '[]');
            
            // Check if this event is already registered
            const existingIndex = registrations.findIndex(reg => reg.event === eventName);
            
            if (existingIndex !== -1) {
                // Update existing registration
                registrations[existingIndex] = registrationData;
            } else {
                // Add new registration
                registrations.unshift(registrationData); // Add to beginning
            }
            
            // Keep only last 20 registrations
            if (registrations.length > 20) {
                registrations = registrations.slice(0, 20);
            }
            
            // Store back to localStorage
            localStorage.setItem('userRegistrations', JSON.stringify(registrations));
        }

        // Initialize attendance tracker on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Load attendance data when page loads
            refreshAttendanceList();
            
            // Also refresh when switching to participants page
            const originalShowPage = window.showPage;
            window.showPage = function(pageId) {
                if (originalShowPage) originalShowPage(pageId);
                if (pageId === 'participants') {
                    setTimeout(refreshAttendanceList, 100); // Small delay to ensure DOM is ready
                }
            };
        });

        // Function to show Participant Guidelines popup
        function showParticipantGuidelines() {
            const modal = document.createElement('div');
            modal.style.cssText = `
                position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                background: rgba(0,0,0,0.8); display: flex; align-items: center; 
                justify-content: center; z-index: 10000; overflow-y: auto;
            `;
            
            const modalContent = document.createElement('div');
            modalContent.style.cssText = `
                background: var(--bg-secondary); padding: 40px; border-radius: 15px; 
                max-width: 800px; width: 90%; max-height: 90vh; overflow-y: auto;
                box-shadow: 0 10px 30px rgba(0,0,0,0.3); margin: 20px;
                border: 1px solid var(--border-color);
            `;
            
            modalContent.innerHTML = `
                <div style="text-align: center; margin-bottom: 30px;">
                    <h2 style="color: #991b1b; font-size: 24px; margin-bottom: 10px;">📋 How to Register for Events</h2>
                    <div style="width: 60px; height: 3px; background: linear-gradient(135deg, #991b1b, #b91c1c); margin: 0 auto;"></div>
                </div>
                
                <div style="line-height: 1.6; color: var(--text-primary);">
                    <div style="background: var(--bg-primary); padding: 20px; border-radius: 12px; margin-bottom: 25px; border-left: 4px solid #991b1b; border: 1px solid var(--border-color);">
                        <h3 style="color: #991b1b; margin-bottom: 15px; font-size: 18px;">📝 Registration Process</h3>
                        <ol style="margin-left: 20px; margin-bottom: 0;">
                            <li style="margin-bottom: 8px;"><strong>Browse Events:</strong> Review available events through the participant management system.</li>
                            <li style="margin-bottom: 8px;"><strong>Select Events:</strong> Click on events you're interested in to view details and select one event at a time.</li>
                            <li style="margin-bottom: 8px;"><strong>Generate QR Code:</strong> Click "Generate QR" to get your unique registration QR code for the selected event.</li>
                            <li style="margin-bottom: 8px;"><strong>Complete Registration:</strong> Present your QR code at event check-in or scan it at the kiosk.</li>
                            <li style="margin-bottom: 0;"><strong>Confirmation:</strong> You will receive confirmation once registration is processed.</li>
                        </ol>
                    </div>
                    
                    <div style="background: var(--bg-primary); padding: 20px; border-radius: 12px; margin-bottom: 25px; border-left: 4px solid #f59e0b; border: 1px solid var(--border-color);">
                        <h3 style="color: #d97706; margin-bottom: 15px; font-size: 18px;">🎯 Event Categories</h3>
                        <ul style="margin-left: 20px; margin-bottom: 0;">
                            <li style="margin-bottom: 8px;"><strong>Seminars & Workshops:</strong> Professional development sessions focused on skill building and career advancement.</li>
                            <li style="margin-bottom: 8px;"><strong>Competitions:</strong> Academic and sports tournaments where students can showcase their talents.</li>
                            <li style="margin-bottom: 8px;"><strong>Community Events:</strong> Volunteer and outreach programs that give back to the local community.</li>
                            <li style="margin-bottom: 0;"><strong>Cultural Activities:</strong> Performances, exhibitions, and celebrations of diversity and heritage.</li>
                        </ul>
                    </div>
                    
                    <div style="background: var(--bg-primary); padding: 20px; border-radius: 12px; margin-bottom: 25px; border-left: 4px solid #ef4444; border: 1px solid var(--border-color);">
                        <h3 style="color: #dc2626; margin-bottom: 15px; font-size: 18px;">⚠️ Important Notes</h3>
                        <ul style="margin-left: 20px; margin-bottom: 0;">
                            <li style="margin-bottom: 8px;">Registration closes <strong>24 hours before</strong> each event starts.</li>
                            <li style="margin-bottom: 8px;">Some events may have limited capacity - <strong>register early</strong> to secure your spot!</li>
                            <li style="margin-bottom: 8px;">Check your email regularly for event updates, changes, and reminders.</li>
                            <li style="margin-bottom: 8px;">Contact the event organizer directly for special accommodations or questions.</li>
                            <li style="margin-bottom: 8px;">You can only register for <strong>one event at a time</strong> using the QR code system.</li>
                            <li style="margin-bottom: 0;">Keep your QR code accessible on your phone for quick check-in at events.</li>
                        </ul>
                    </div>
                    
                    <div style="background: var(--bg-primary); padding: 20px; border-radius: 12px; margin-bottom: 25px; border-left: 4px solid #3b82f6; border: 1px solid var(--border-color);">
                        <h3 style="color: #1d4ed8; margin-bottom: 15px; font-size: 18px;">📱 QR Code Guidelines</h3>
                        <ul style="margin-left: 20px; margin-bottom: 0;">
                            <li style="margin-bottom: 8px;">Each QR code is unique to you and the selected event.</li>
                            <li style="margin-bottom: 8px;">Do not share your QR code with others - it contains your personal information.</li>
                            <li style="margin-bottom: 8px;">Save the QR code image to your device for offline access.</li>
                            <li style="margin-bottom: 8px;">If you lose your QR code, simply generate a new one from the registration page.</li>
                            <li style="margin-bottom: 0;">Present your QR code clearly for quick scanning at check-in stations.</li>
                        </ul>
                    </div>
                    
                    <div style="background: var(--bg-primary); padding: 20px; border-radius: 12px; margin-bottom: 25px; border-left: 4px solid #10b981; border: 1px solid var(--border-color);">
                        <h3 style="color: #047857; margin-bottom: 15px; font-size: 18px;">❓ Need Help?</h3>
                        <p style="margin-bottom: 12px;">If you have questions about registration or encounter any issues:</p>
                        <ul style="margin-left: 20px; margin-bottom: 0;">
                            <li style="margin-bottom: 8px;">Visit the <strong>Forums</strong> section to ask questions and help from the community.</li>
                            <li style="margin-bottom: 8px;">Contact Event Horizon support at <strong>support@eventhorizon.edu</strong></li>
                            <li style="margin-bottom: 0;">Visit the Student Affairs Office during office hours for in-person assistance.</li>
                        </ul>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 30px;">
                    <button onclick="this.closest('.guidelines-modal').remove()" style="
                        background: linear-gradient(135deg, #991b1b, #b91c1c); color: white; border: none; padding: 12px 32px; 
                        border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s ease;
                    " onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">Got it! 👍</button>
                </div>
            `;
            
            modal.className = 'guidelines-modal';
            modal.appendChild(modalContent);
            document.body.appendChild(modal);
            
            // Close modal when clicking outside
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.remove();
                }
            });
            
            // Prevent body scroll when modal is open
            document.body.style.overflow = 'hidden';
            
            // Restore body scroll when modal is closed
            const originalRemove = modal.remove.bind(modal);
            modal.remove = function() {
                document.body.style.overflow = '';
                originalRemove();
            };
        }
        
        // Function to save QR code as image
        function saveQRCode(eventName, organizerName) {
            const svg = document.querySelector('.qr-modal svg');
            if (!svg) {
                alert('QR code not found!');
                return;
            }

            try {
                // Create a canvas to convert SVG to image
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                const svgData = new XMLSerializer().serializeToString(svg);
                
                // Set canvas size
                canvas.width = 300;
                canvas.height = 300;
                
                // Create image from SVG
                const img = new Image();
                const svgBlob = new Blob([svgData], {type: 'image/svg+xml;charset=utf-8'});
                const url = URL.createObjectURL(svgBlob);
                
                img.onload = function() {
                    // Fill background with white
                    ctx.fillStyle = 'white';
                    ctx.fillRect(0, 0, 300, 300);
                    
                    // Draw the SVG
                    ctx.drawImage(img, 0, 0, 300, 300);
                    
                    // Create download link
                    const link = document.createElement('a');
                    link.download = `QR_${eventName.replace(/[^a-zA-Z0-9]/g, '_')}_${organizerName.replace(/[^a-zA-Z0-9]/g, '_')}.png`;
                    link.href = canvas.toDataURL('image/png');
                    
                    // Trigger download
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    // Clean up
                    URL.revokeObjectURL(url);
                    
                    // Show success message
                    alert('QR code saved successfully!');
                };
                
                img.onerror = function() {
                    alert('Error saving QR code. Please try again.');
                    URL.revokeObjectURL(url);
                };
                
                img.src = url;
                
            } catch (error) {
                alert('Error saving QR code: ' + error.message);
            }
        }

        // Profile edit functionality
        let originalValues = {};
        
        function toggleEditMode() {
            try {
                console.log('toggleEditMode called');
                
                // Clear previous original values
                originalValues = {};
                
                // Get all field-display elements and store their values
                const displayFields = document.querySelectorAll('.field-display');
                console.log('Found display fields:', displayFields.length);
                
                if (displayFields.length >= 6) {
                    originalValues.org = displayFields[0].textContent.trim();
                    originalValues.nickname = displayFields[1].textContent.trim();
                    originalValues.dob = displayFields[2].textContent.trim();
                    originalValues.email = displayFields[3].textContent.trim();
                    originalValues.address = displayFields[4].innerHTML.trim();
                    originalValues.phone = displayFields[5].textContent.trim();
                    
                    console.log('Stored original values:', originalValues);
                }
                
                // Show edit fields, hide display fields
                displayFields.forEach(el => el.style.display = 'none');
                document.querySelectorAll('.field-edit').forEach(el => el.style.display = 'block');
                
                // Toggle buttons
                document.getElementById('editBtn').style.display = 'none';
                document.getElementById('saveBtn').style.display = 'inline-block';
                document.getElementById('cancelBtn').style.display = 'inline-block';
                
                console.log('Edit mode activated');
            } catch (error) {
                console.error('Error in toggleEditMode:', error);
            }
        }
        
        function cancelProfileEdit() {
            try {
                console.log('cancelEdit called');
                console.log('Original values to restore:', originalValues);
                
                // Get all edit fields
                const editFields = document.querySelectorAll('.field-edit');
                console.log('Found edit fields:', editFields.length);
                
                if (editFields.length >= 6 && originalValues) {
                    // Restore ORG
                    if (editFields[0] && originalValues.org) {
                        editFields[0].value = originalValues.org;
                        console.log('Restored ORG:', originalValues.org);
                    }
                    
                    // Restore Nickname
                    if (editFields[1] && originalValues.nickname) {
                        editFields[1].value = originalValues.nickname;
                        console.log('Restored Nickname:', originalValues.nickname);
                    }
                    
                    // Restore Date of Birth
                    if (editFields[2] && originalValues.dob) {
                        const dateParts = originalValues.dob.split('/');
                        if (dateParts.length === 3) {
                            const year = dateParts[2];
                            const month = dateParts[0].padStart(2, '0');
                            const day = dateParts[1].padStart(2, '0');
                            editFields[2].value = `${year}-${month}-${day}`;
                            console.log('Restored DOB:', `${year}-${month}-${day}`);
                        }
                    }
                    
                    // Restore Email
                    if (editFields[3] && originalValues.email) {
                        editFields[3].value = originalValues.email;
                        console.log('Restored Email:', originalValues.email);
                    }
                    
                    // Restore Office Address
                    if (editFields[4] && originalValues.address) {
                        const addressText = originalValues.address.replace(/<br>/g, '\n');
                        editFields[4].value = addressText;
                        console.log('Restored Address:', addressText);
                    }
                    
                    // Restore Phone
                    if (editFields[5] && originalValues.phone) {
                        editFields[5].value = originalValues.phone;
                        console.log('Restored Phone:', originalValues.phone);
                    }
                }
                
                // Hide edit fields, show display fields
                document.querySelectorAll('.field-edit').forEach(el => el.style.display = 'none');
                document.querySelectorAll('.field-display').forEach(el => el.style.display = 'block');
                
                // Toggle buttons back
                document.getElementById('editBtn').style.display = 'inline-block';
                document.getElementById('saveBtn').style.display = 'none';
                document.getElementById('cancelBtn').style.display = 'none';
                
                console.log('Cancel completed successfully');
            } catch (error) {
                console.error('Error in cancelEdit:', error);
                alert('Error canceling edit: ' + error.message);
            }
        }
        
        function saveProfile() {
            try {
                console.log('saveProfile called');
                
                // Get updated values from edit fields
                const editFields = document.querySelectorAll('.field-edit');
                
                if (editFields.length < 6) {
                    alert('Error: Could not find all edit fields');
                    return;
                }
                
                const organization = editFields[0].value; // ORG
                const nickname = editFields[1].value; // Nickname
                const dateOfBirth = editFields[2].value; // Date
                const email = editFields[3].value; // Email
                const postalAddress = editFields[4].value; // Address
                const phone = editFields[5].value; // Mobile
                
                // Validate address length
                if (postalAddress.length < 10) {
                    alert('Office address must be at least 10 characters long');
                    document.getElementById('saveBtn').textContent = 'Save Changes';
                    document.getElementById('saveBtn').disabled = false;
                    return;
                }
                
                if (postalAddress.length > 200) {
                    alert('Office address must not exceed 200 characters');
                    document.getElementById('saveBtn').textContent = 'Save Changes';
                    document.getElementById('saveBtn').disabled = false;
                    return;
                }
                
                // Validate phone format (09XXXXXXXXX)
                const phoneRegex = /^09[0-9]{9}$/;
                if (!phoneRegex.test(phone)) {
                    alert('Mobile number must be in format: 09XXXXXXXXX (11 digits starting with 09)');
                    document.getElementById('saveBtn').textContent = 'Save Changes';
                    document.getElementById('saveBtn').disabled = false;
                    return;
                }
                
                // Validate date is not in the future
                const selectedDate = new Date(dateOfBirth);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                if (selectedDate > today) {
                    alert('Date of birth cannot be in the future');
                    document.getElementById('saveBtn').textContent = 'Save Changes';
                    document.getElementById('saveBtn').disabled = false;
                    return;
                }
                
                console.log('Values to save:', { organization, nickname, dateOfBirth, email, postalAddress, phone });
                
                // Show loading state
                const saveBtn = document.getElementById('saveBtn');
                const originalText = saveBtn.textContent;
                saveBtn.textContent = 'Saving...';
                saveBtn.disabled = true;
                
                // Send data to backend
                fetch('/organizer/update-profile', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        organization: organization,
                        nickname: nickname,
                        date_of_birth: dateOfBirth,
                        email: email,
                        office_address: postalAddress,
                        phone: phone
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update display fields with saved data
                        const displayFields = document.querySelectorAll('.field-display');
                        
                        if (displayFields.length >= 6) {
                            displayFields[0].textContent = organization; // ORG
                            displayFields[1].textContent = nickname; // Nickname
                            
                            // Format date from YYYY-MM-DD to MM/DD/YYYY
                            if (dateOfBirth) {
                                const date = new Date(dateOfBirth);
                                const formattedDate = String(date.getMonth() + 1).padStart(2, '0') + '/' + 
                                                    String(date.getDate()).padStart(2, '0') + '/' + 
                                                    date.getFullYear();
                                displayFields[2].textContent = formattedDate; // Date of Birth
                            }
                            
                            displayFields[3].textContent = email; // Email
                            
                            // Convert newlines to HTML breaks for display
                            displayFields[4].innerHTML = postalAddress.replace(/\n/g, '<br>'); // Office Address
                            
                            displayFields[5].textContent = phone; // Mobile
                        }
                        
                        // Update original values to the new saved values
                        originalValues = {
                            org: organization,
                            nickname: nickname,
                            dob: displayFields[2].textContent,
                            email: email,
                            address: displayFields[4].innerHTML,
                            phone: phone
                        };
                        
                        // Exit edit mode
                        document.querySelectorAll('.field-edit').forEach(el => el.style.display = 'none');
                        document.querySelectorAll('.field-display').forEach(el => el.style.display = 'block');
                        
                        // Toggle buttons back
                        document.getElementById('editBtn').style.display = 'inline-block';
                        document.getElementById('saveBtn').style.display = 'none';
                        document.getElementById('cancelBtn').style.display = 'none';
                        
                        console.log('Profile saved successfully to database');
                        alert(data.message);
                        
                    } else {
                        console.error('Save failed:', data);
                        alert('Error: ' + (data.message || 'Failed to save profile'));
                    }
                })
                .catch(error => {
                    console.error('Network error:', error);
                    alert('Error: Could not connect to server. Please try again.');
                })
                .finally(() => {
                    // Reset button state
                    saveBtn.textContent = originalText;
                    saveBtn.disabled = false;
                });
                
            } catch (error) {
                console.error('Error in saveProfile:', error);
                alert('Error saving profile: ' + error.message);
            }
        }

        // Profile dropdown functionality
        function toggleDropdown() {
            const dropdown = document.getElementById('profileDropdown');
            if (dropdown) {
                dropdown.classList.toggle('show');
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('profileDropdown');
            if (!dropdown) return;
            
            const profileDropdown = event.target.closest('.profile-dropdown');
            
            if (!profileDropdown && dropdown.classList.contains('show')) {
                dropdown.classList.remove('show');
            }
        });

        // Mobile menu functionality
        window.toggleMobileMenu = function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.mobile-overlay');
            
            sidebar.classList.toggle('mobile-open');
            overlay.classList.toggle('active');
            
            // Prevent body scroll when menu is open
            if (sidebar.classList.contains('mobile-open')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        }

        // Close mobile menu when clicking on nav items
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        toggleMobileMenu();
                    }
                });
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    const sidebar = document.getElementById('sidebar');
                    const overlay = document.querySelector('.mobile-overlay');
                    sidebar.classList.remove('mobile-open');
                    overlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        });

        // Close mobile menu when clicking on nav items
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        setTimeout(() => toggleMobileMenu(), 300);
                    }
                });
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    const sidebar = document.getElementById('sidebar');
                    const overlay = document.querySelector('.mobile-overlay');
                    if (sidebar.classList.contains('mobile-open')) {
                        sidebar.classList.remove('mobile-open');
                        overlay.classList.remove('active');
                        document.body.style.overflow = '';
                    }
                }
            });
        });

        // Dark mode functionality
        function toggleDarkMode() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            html.setAttribute('data-theme', newTheme);
            
            // Store preference in localStorage
            localStorage.setItem('theme', newTheme);
            
            // Add smooth transition effect
            document.body.style.transition = 'all 0.3s ease';
            setTimeout(() => {
                document.body.style.transition = '';
            }, 300);
        }

        // Initialize dark mode on page load
        function initializeDarkMode() {
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = savedTheme || (prefersDark ? 'dark' : 'light');
            
            document.documentElement.setAttribute('data-theme', theme);
        }

        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('theme')) {
                document.documentElement.setAttribute('data-theme', e.matches ? 'dark' : 'light');
            }
        });

        // Dynamic Calendar System
        let currentCalendarDate = new Date();
        const monthNames = ["January", "February", "March", "April", "May", "June",
            "July", "August", "September", "October", "November", "December"];
        
        // Sample events data - can be connected to backend API
        const calendarEvents = {
            '2025-12-02': [{ title: 'Advanced Web Dev', type: 'class' }],
            '2025-12-03': [{ title: 'Mobile App Dev', type: 'class' }],
            '2025-12-04': [{ title: 'Database Management', type: 'class' }],
            '2025-12-10': [{ title: 'Software Engineering', type: 'class' }],
            '2025-12-15': [{ title: 'Innovation Fair', type: 'event' }],
            '2025-12-24': [{ title: 'Christmas Break', type: 'holiday' }],
            '2025-01-05': [{ title: 'Spring Semester', type: 'event' }],
            '2025-01-15': [{ title: 'Career Development', type: 'workshop' }]
        };

        // Personal notes storage - persisted in localStorage
        let personalNotes = JSON.parse(localStorage.getItem('personalNotes')) || {
            '2025-12-03': 'Remember to submit assignment for Mobile App Dev class',
            '2025-12-15': 'Prepare presentation for Innovation Fair - deadline approaching!',
            '2025-12-24': 'Pack gifts for family trip'
        };
        
        // Save notes to localStorage
        function savePersonalNotesToStorage() {
            localStorage.setItem('personalNotes', JSON.stringify(personalNotes));
        }
        
        // Save initial notes if first time
        if (!localStorage.getItem('personalNotes')) {
            savePersonalNotesToStorage();
        }
        
        // Auto-save wrapper for personalNotes
        const originalPersonalNotes = personalNotes;
        personalNotes = new Proxy(originalPersonalNotes, {
            set(target, key, value) {
                target[key] = value;
                savePersonalNotesToStorage();
                return true;
            },
            deleteProperty(target, key) {
                delete target[key];
                savePersonalNotesToStorage();
                return true;
            }
        });

        function generateCalendar(date) {
            const year = date.getFullYear();
            const month = date.getMonth();
            
            // Update month header
            document.getElementById('currentMonth').textContent = `${monthNames[month]} ${year}`;
            
            // Get first day of month and number of days
            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);
            const startDate = new Date(firstDay);
            startDate.setDate(startDate.getDate() - firstDay.getDay());
            
            const container = document.getElementById('calendar-days-container');
            container.innerHTML = '';
            
            // Generate 42 days (6 weeks)
            for (let i = 0; i < 42; i++) {
                const currentDate = new Date(startDate);
                currentDate.setDate(startDate.getDate() + i);
                
                const dayElement = createCalendarDay(currentDate, month);
                container.appendChild(dayElement);
            }
        }

        function createCalendarDay(date, currentMonth) {
            const day = document.createElement('div');
            const dateStr = date.toISOString().split('T')[0];
            const isCurrentMonth = date.getMonth() === currentMonth;
            const isToday = date.toDateString() === new Date().toDateString();
            const hasEvents = calendarEvents[dateStr];
            const hasNote = personalNotes[dateStr];
            
            day.className = 'calendar-day';
            day.style.cssText = `
                background: var(--bg-secondary);
                padding: 12px 8px;
                min-height: 80px;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 4px;
                position: relative;
                cursor: pointer;
                transition: all 0.2s ease;
                opacity: ${isCurrentMonth ? '1' : '0.4'};
                border: 1px solid transparent;
            `;
            
            // Day number
            const dayNumber = document.createElement('div');
            dayNumber.className = 'calendar-day-number';
            dayNumber.textContent = date.getDate();
            dayNumber.style.cssText = `
                font-size: 14px;
                font-weight: ${isToday ? '700' : '500'};
                color: ${isToday ? '#991b1b' : 'var(--text-primary)'};
                transition: color 0.3s ease;
            `;
            
            day.appendChild(dayNumber);
            
            // Add note indicator with glow effect
            if (hasNote && isCurrentMonth) {
                // Add glowing effect to the day itself
                day.style.border = '2px solid rgba(59, 130, 246, 0.8)';
                day.style.background = 'linear-gradient(135deg, var(--bg-secondary) 0%, rgba(59, 130, 246, 0.1) 100%)';
                day.style.animation = 'noteGlow 2s ease-in-out infinite alternate';
            }
            
            // Add events
            if (hasEvents && isCurrentMonth) {
                hasEvents.forEach((event, index) => {
                    if (index < 2) { // Show max 2 events
                        const eventDot = document.createElement('div');
                        eventDot.style.cssText = `
                            width: 6px;
                            height: 6px;
                            border-radius: 50%;
                            background: ${getEventColor(event.type)};
                            margin: 1px;
                        `;
                        eventDot.title = event.title;
                        day.appendChild(eventDot);
                    }
                });
                
                if (hasEvents.length > 2) {
                    const moreIndicator = document.createElement('div');
                    moreIndicator.textContent = `+${hasEvents.length - 2}`;
                    moreIndicator.style.cssText = `
                        font-size: 10px;
                        color: var(--text-secondary);
                        font-weight: 600;
                    `;
                    day.appendChild(moreIndicator);
                }
            }
            
            // Today indicator
            if (isToday) {
                day.style.border = '2px solid #991b1b';
                day.style.borderRadius = '8px';
            }
            
            // Hover effect
            day.addEventListener('mouseenter', () => {
                if (isCurrentMonth) {
                    day.style.background = 'rgba(153, 27, 27, 0.1)';
                    day.style.transform = 'scale(1.05)';
                }
            });
            
            day.addEventListener('mouseleave', () => {
                day.style.background = 'var(--bg-secondary)';
                day.style.transform = 'scale(1)';
            });
            
            // Click event for day selection
            day.addEventListener('click', () => {
                if (isCurrentMonth) {
                    showDayDetails(dateStr, hasEvents || [], hasNote);
                }
            });
            
            return day;
        }

        function getEventColor(type) {
            const colors = {
                'class': '#991b1b',
                'event': '#10b981',
                'workshop': '#f59e0b',
                'holiday': '#ef4444',
                'deadline': '#ec4899'
            };
            return colors[type] || '#6b7280';
        }

        function changeMonth(direction) {
            currentCalendarDate.setMonth(currentCalendarDate.getMonth() + direction);
            generateCalendar(currentCalendarDate);
        }

        function showDayEvents(date, events) {
            if (events.length === 0) {
                alert(`No events scheduled for ${date.toLocaleDateString()}`);
                return;
            }
            
            const eventList = events.map(event => `• ${event.title} (${event.type})`).join('\\n');
            alert(`Events for ${date.toLocaleDateString()}:\\n\\n${eventList}`);
        }

        // Show day details modal
        function showDayDetails(dateStr, events, note) {
            const dayEvents = calendarEvents[dateStr] || [];
            const dayNote = personalNotes[dateStr] || '';
            
            // Create modal
            const modal = document.createElement('div');
            modal.id = 'dayModal';
            modal.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 10000;
            `;
            
            const modalContent = document.createElement('div');
            modalContent.style.cssText = `
                background: var(--bg-primary);
                border-radius: 12px;
                padding: 24px;
                max-width: 500px;
                width: 90%;
                max-height: 80vh;
                overflow-y: auto;
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
                position: relative;
            `;
            
            let eventsHtml = '';
            if (dayEvents.length > 0) {
                eventsHtml = `
                    <div style="margin-bottom: 20px;">
                        <h4 style="margin: 0 0 12px 0; color: var(--text-primary); font-size: 16px;">Events</h4>
                        ${dayEvents.map(event => `
                            <div style="
                                padding: 8px 12px;
                                background: ${event.color || '#3b82f6'};
                                color: white;
                                border-radius: 6px;
                                margin-bottom: 8px;
                                font-size: 14px;
                            ">${event.title}</div>
                        `).join('')}
                    </div>
                `;
            }
            
            modalContent.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="margin: 0; color: var(--text-primary);">${dateStr}</h3>
                    <button onclick="closeDayModal()" style="
                        background: none;
                        border: none;
                        font-size: 24px;
                        color: var(--text-secondary);
                        cursor: pointer;
                        padding: 0;
                        width: 32px;
                        height: 32px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    ">&times;</button>
                </div>
                
                ${eventsHtml}
                
                <div id="noteSection">
                    <h4 style="margin: 0 0 12px 0; color: var(--text-primary); font-size: 16px;">Personal Note</h4>
                    ${dayNote ? `
                        <div style="
                            padding: 12px;
                            background: var(--bg-secondary);
                            border-radius: 8px;
                            margin-bottom: 12px;
                            color: var(--text-primary);
                            line-height: 1.5;
                        ">${dayNote}</div>
                        <div style="display: flex; gap: 8px;">
                            <button onclick="editNote('${dateStr}')" style="
                                padding: 8px 16px;
                                background: #3b82f6;
                                color: white;
                                border: none;
                                border-radius: 6px;
                                cursor: pointer;
                                font-weight: 600;
                                transition: background 0.2s ease;
                            ">Edit</button>
                            <button onclick="deleteNote('${dateStr}')" style="
                                padding: 8px 16px;
                                background: #ef4444;
                                color: white;
                                border: none;
                                border-radius: 6px;
                                cursor: pointer;
                                font-weight: 600;
                                transition: background 0.2s ease;
                            ">Delete</button>
                        </div>
                    ` : `
                        <div id="noteForm">
                            <textarea id="noteInput" placeholder="Add a personal note for this day..." style="
                                width: 100%;
                                height: 100px;
                                padding: 12px;
                                border: 1px solid var(--border-color);
                                border-radius: 8px;
                                background: var(--bg-primary);
                                color: var(--text-primary);
                                font-family: inherit;
                                font-size: 14px;
                                resize: vertical;
                                margin-bottom: 12px;
                            "></textarea>
                            <button onclick="saveNote('${dateStr}')" style="
                                padding: 8px 16px;
                                background: #10b981;
                                color: white;
                                border: none;
                                border-radius: 6px;
                                cursor: pointer;
                                font-weight: 600;
                                transition: background 0.2s ease;
                            ">Add Note</button>
                        </div>
                    `}
                </div>
            `;
            
            modal.appendChild(modalContent);
            document.body.appendChild(modal);
            
            // Close modal when clicking outside
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeDayModal();
                }
            });
        }

        // Note management functions
        function closeDayModal() {
            const modal = document.getElementById('dayModal');
            if (modal) {
                modal.remove();
            }
        }

        function saveNote(dateStr) {
            const noteInput = document.getElementById('noteInput');
            const noteText = noteInput.value.trim();
            
            if (noteText) {
                personalNotes[dateStr] = noteText;
                generateCalendar(currentCalendarDate); // Refresh calendar
                closeDayModal();
                
                // Show success message
                showNotification('Note saved successfully!', 'success');
            } else {
                showNotification('Please enter a note before saving.', 'warning');
            }
        }

        function editNote(dateStr) {
            const currentNote = personalNotes[dateStr];
            const noteSection = document.getElementById('noteSection');
            
            noteSection.innerHTML = `
                <div id="noteForm">
                    <textarea id="noteEditInput" style="
                        width: 100%;
                        height: 100px;
                        padding: 12px;
                        border: 1px solid var(--border-color);
                        border-radius: 8px;
                        background: var(--bg-primary);
                        color: var(--text-primary);
                        font-family: inherit;
                        font-size: 14px;
                        resize: vertical;
                        margin-bottom: 12px;
                    ">${currentNote}</textarea>
                    <div style="display: flex; gap: 8px;">
                        <button onclick="updateNote('${dateStr}')" style="
                            padding: 8px 16px;
                            background: #10b981;
                            color: white;
                            border: none;
                            border-radius: 6px;
                            cursor: pointer;
                            font-weight: 600;
                            transition: background 0.2s ease;
                        ">Update</button>
                        <button onclick="cancelEdit('${dateStr}')" style="
                            padding: 8px 16px;
                            background: #6b7280;
                            color: white;
                            border: none;
                            border-radius: 6px;
                            cursor: pointer;
                            font-weight: 600;
                            transition: background 0.2s ease;
                        ">Cancel</button>
                    </div>
                </div>
            `;
            
            // Focus on textarea
            document.getElementById('noteEditInput').focus();
        }

        function updateNote(dateStr) {
            const noteInput = document.getElementById('noteEditInput');
            const noteText = noteInput.value.trim();
            
            if (noteText) {
                personalNotes[dateStr] = noteText;
                generateCalendar(currentCalendarDate); // Refresh calendar
                closeDayModal();
                showNotification('Note updated successfully!', 'success');
            } else {
                showNotification('Please enter a note before updating.', 'warning');
            }
        }

        function cancelEdit(dateStr) {
            closeDayModal();
        }

        function deleteNote(dateStr) {
            if (confirm('Are you sure you want to delete this note?')) {
                delete personalNotes[dateStr];
                generateCalendar(currentCalendarDate); // Refresh calendar
                closeDayModal();
                showNotification('Note deleted successfully!', 'success');
            }
        }

        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 16px 24px;
                background: ${type === 'success' ? '#10b981' : type === 'warning' ? '#f59e0b' : '#ef4444'};
                color: white;
                border-radius: 8px;
                font-weight: 600;
                z-index: 10001;
                transform: translateX(100%);
                transition: transform 0.3s ease;
            `;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            // Animate in
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 100);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Note management functions
        function closeDayModal() {
            const modal = document.getElementById('dayModal');
            if (modal) {
                modal.remove();
            }
        }

        function saveNote(dateStr) {
            const noteInput = document.getElementById('noteInput');
            const noteText = noteInput.value.trim();
            
            if (noteText) {
                personalNotes[dateStr] = noteText;
                generateCalendar(currentCalendarDate); // Refresh calendar
                closeDayModal();
                
                // Show success message
                showNotification('Note saved successfully!', 'success');
            } else {
                showNotification('Please enter a note before saving.', 'warning');
            }
        }

        function editNote(dateStr) {
            const currentNote = personalNotes[dateStr];
            const noteSection = document.getElementById('noteSection');
            
            noteSection.innerHTML = `
                <div id="noteForm">
                    <textarea id="noteEditInput" style="
                        width: 100%;
                        height: 100px;
                        padding: 12px;
                        border: 1px solid var(--border-color);
                        border-radius: 8px;
                        background: var(--bg-primary);
                        color: var(--text-primary);
                        font-family: inherit;
                        font-size: 14px;
                        resize: vertical;
                        margin-bottom: 12px;
                    ">${currentNote}</textarea>
                    <div style="display: flex; gap: 8px;">
                        <button onclick="updateNote('${dateStr}')" style="
                            padding: 8px 16px;
                            background: #10b981;
                            color: white;
                            border: none;
                            border-radius: 6px;
                            cursor: pointer;
                            font-weight: 600;
                            transition: background 0.2s ease;
                        ">Update</button>
                        <button onclick="cancelEdit('${dateStr}')" style="
                            padding: 8px 16px;
                            background: #6b7280;
                            color: white;
                            border: none;
                            border-radius: 6px;
                            cursor: pointer;
                            font-weight: 600;
                            transition: background 0.2s ease;
                        ">Cancel</button>
                    </div>
                </div>
            `;
            
            // Focus on textarea
            document.getElementById('noteEditInput').focus();
        }

        function updateNote(dateStr) {
            const noteInput = document.getElementById('noteEditInput');
            const noteText = noteInput.value.trim();
            
            if (noteText) {
                personalNotes[dateStr] = noteText;
                generateCalendar(currentCalendarDate); // Refresh calendar
                closeDayModal();
                showNotification('Note updated successfully!', 'success');
            } else {
                showNotification('Please enter a note before updating.', 'warning');
            }
        }

        function cancelEdit(dateStr) {
            closeDayModal();
        }

        function deleteNote(dateStr) {
            if (confirm('Are you sure you want to delete this note?')) {
                delete personalNotes[dateStr];
                generateCalendar(currentCalendarDate); // Refresh calendar
                closeDayModal();
                showNotification('Note deleted successfully!', 'success');
            }
        }

        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 16px 24px;
                background: ${type === 'success' ? '#10b981' : type === 'warning' ? '#f59e0b' : '#ef4444'};
                color: white;
                border-radius: 8px;
                font-weight: 600;
                z-index: 10001;
                transform: translateX(100%);
                transition: transform 0.3s ease;
            `;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            // Animate in
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 100);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Load forum posts from database
        function loadForumPosts(courseFilter = null) {
            let url = '/organizer/api/forum/posts';
            if (courseFilter && courseFilter !== 'All Courses') {
                url += '?course=' + encodeURIComponent(courseFilter);
            }
            
            console.log('Loading forum posts from:', url);
            
            fetch(url)
                .then(response => {
                    console.log('Forum posts response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(posts => {
                    console.log('Loaded posts:', posts);
                    const discussionsList = document.getElementById('discussions-list');
                    discussionsList.innerHTML = '';
                    
                    posts.forEach(post => {
                        const postElement = createPostElement(post);
                        discussionsList.appendChild(postElement);
                    });
                })
                .catch(error => {
                    console.error('Error loading posts:', error);
                    const discussionsList = document.getElementById('discussions-list');
                    discussionsList.innerHTML = '<div style="text-align: center; color: var(--text-secondary); padding: 40px;">Error loading posts. Please refresh the page.</div>';
                });
        }

        // Filter posts by course
        function filterPostsByCourse() {
            const courseFilter = document.getElementById('courseFilter').value;
            loadForumPosts(courseFilter);
        }

        // Toggle reply form visibility
        function toggleReplyForm(postId) {
            const replyForm = document.getElementById(`reply-form-${postId}`);
            if (replyForm.style.display === 'none') {
                replyForm.style.display = 'block';
            } else {
                replyForm.style.display = 'none';
            }
        }

        // Cancel reply
        function cancelReply(postId) {
            document.getElementById(`reply-content-${postId}`).value = '';
            document.getElementById(`reply-form-${postId}`).style.display = 'none';
        }

        // Submit reply
        function submitReply(postId) {
            const content = document.getElementById(`reply-content-${postId}`).value.trim();
            
            if (!content) {
                alert('Please enter a reply.');
                return;
            }
            
            fetch(`/organizer/api/forum/posts/${postId}/reply`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ content: content })
            })
            .then(response => response.json())
            .then(reply => {
                // Clear form and hide it
                document.getElementById(`reply-content-${postId}`).value = '';
                document.getElementById(`reply-form-${postId}`).style.display = 'none';
                
                // Show success message
                showNotification('Reply posted successfully!', 'success');
                
                // Reload posts to show the new reply
                loadForumPosts();
            })
            .catch(error => {
                console.error('Error posting reply:', error);
                showNotification('Error posting reply. Please try again.', 'error');
            });
        }

        // Toggle replies dropdown
        function toggleReplies(postId) {
            const repliesDiv = document.getElementById(`replies-${postId}`);
            const dropdownArrow = document.getElementById(`dropdown-arrow-${postId}`);
            const dropdownButton = dropdownArrow.parentElement;
            
            if (repliesDiv.style.display === 'none' || repliesDiv.style.display === '') {
                repliesDiv.style.display = 'block';
                dropdownArrow.textContent = '▲';
                dropdownButton.lastElementChild.textContent = 'Hide';
                dropdownButton.style.background = 'var(--bg-primary)';
                dropdownButton.style.borderColor = '#991b1b';
                loadReplies(postId);
            } else {
                repliesDiv.style.display = 'none';
                dropdownArrow.textContent = '▼';
                dropdownButton.lastElementChild.textContent = 'Show';
                dropdownButton.style.background = 'none';
                dropdownButton.style.borderColor = 'var(--border-color)';
            }
        }

        // Load and display replies for a post
        function loadReplies(postId) {
            // Find the post data to get its replies
            fetch('/organizer/api/forum/posts')
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(posts => {
                    const post = posts.find(p => p.id === postId);
                    const repliesList = document.getElementById(`replies-list-${postId}`);
                    const noRepliesDiv = document.getElementById(`no-replies-${postId}`);
                    
                    repliesList.innerHTML = '';
                    
                    if (post && post.replies && post.replies.length > 0) {
                        noRepliesDiv.style.display = 'none';
                        post.replies.forEach(reply => {
                            const replyElement = createReplyElement(reply);
                            repliesList.appendChild(replyElement);
                        });
                    } else {
                        noRepliesDiv.style.display = 'block';
                    }
                })
                .catch(error => {
                    console.error('Error loading replies:', error);
                });
        }

        // Create reply element
        function createReplyElement(reply) {
            const replyDiv = document.createElement('div');
            replyDiv.style.cssText = `
                background: var(--bg-primary);
                border-radius: 8px;
                padding: 12px;
                margin-bottom: 8px;
                border-left: 3px solid #991b1b;
            `;
            
            const userInitials = reply.user.name.split(' ').map(n => n[0]).join('').toUpperCase();
            const timeAgo = formatTimeAgo(new Date(reply.created_at));
            
            let avatarContent = '';
            if (reply.user.profile_image) {
                const imgSrc = `/storage/${reply.user.profile_image}`;
                avatarContent = `<img src="${imgSrc}" alt="${reply.user.name}" style="
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    border-radius: 50%;
                ">`;
            } else {
                avatarContent = userInitials;
            }
            
            replyDiv.innerHTML = `
                <div style="display: flex; align-items: flex-start; gap: 12px;">
                    <div style="
                        width: 32px;
                        height: 32px;
                        background: ${reply.user.profile_image ? 'transparent' : '#991b1b'};
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: white;
                        font-weight: 600;
                        font-size: 12px;
                        overflow: hidden;
                        flex-shrink: 0;
                    ">${avatarContent}</div>
                    <div style="flex: 1;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                            <span style="font-weight: 600; color: var(--text-primary); font-size: 13px;">${reply.user.name}</span>
                            <span style="font-size: 11px; color: var(--text-secondary);">${timeAgo}</span>
                        </div>
                        <p style="margin: 0; color: var(--text-secondary); font-size: 13px; line-height: 1.4;">${reply.content}</p>
                    </div>
                </div>
            `;
            
            return replyDiv;
        }

        // Create post element
        function createPostElement(post) {
            const postDiv = document.createElement('div');
            postDiv.className = 'discussion-post';
            postDiv.style.cssText = `
                background: var(--bg-secondary);
                border-radius: 12px;
                padding: 20px;
                margin-bottom: 16px;
                border: 1px solid var(--border-color);
            `;
            
            // Format name from "Last Name, First Name Middle" to "First Name Last Name"
            let displayName = post.user.name;
            if (displayName.includes(',')) {
                const parts = displayName.split(',');
                const lastName = parts[0].trim();
                const firstMiddle = parts[1] ? parts[1].trim().split(' ') : [];
                const firstName = firstMiddle[0] || '';
                displayName = firstName + ' ' + lastName;
            }
            
            const userInitials = displayName.split(' ').filter(n => n).map(n => n[0]).join('').toUpperCase();
            const timeAgo = formatTimeAgo(new Date(post.created_at));
            
            // Create avatar with profile image if available, otherwise use initials
            let avatarContent = '';
            if (post.user.profile_image) {
                console.log('Profile image path:', post.user.profile_image);
                const imgSrc = `/storage/${post.user.profile_image}`;
                console.log('Full image URL:', imgSrc);
                avatarContent = `<img src="${imgSrc}" alt="${post.user.name}" style="
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    border-radius: 50%;
                " onerror="console.error('Failed to load image:', this.src); if(this.parentNode){this.style.display='none'; this.parentNode.textContent='` + userInitials + `'; this.parentNode.style.background='#991b1b';}">`;
            } else {
                console.log('No profile image for user:', post.user.name);
                avatarContent = userInitials;
            }
            
            postDiv.innerHTML = `
                <div class="post-header" style="display: flex; align-items: center; margin-bottom: 12px;">
                    <div class="user-avatar" style="
                        width: 40px;
                        height: 40px;
                        background: ${post.user.profile_image ? 'transparent' : '#991b1b'};
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: white;
                        font-weight: 700;
                        margin-right: 12px;
                        overflow: hidden;
                    ">${avatarContent}</div>
                    <div>
                        <div style="font-weight: 600; color: var(--text-primary);">${displayName}</div>
                        <div style="font-size: 12px; color: var(--text-secondary);">${post.poster_course || 'Student'} • ${timeAgo}</div>
                    </div>
                </div>
                <h4 style="color: var(--text-primary); margin-bottom: 8px; font-size: 16px;">${post.title}</h4>
                <p style="color: var(--text-secondary); margin-bottom: 16px; line-height: 1.5;">${post.content}</p>
                
                <div class="post-actions" style="display: flex; gap: 16px; align-items: center;">
                    <button onclick="toggleReplyForm(${post.id})" style="
                        background: #991b1b;
                        color: white;
                        border: none;
                        padding: 6px 12px;
                        border-radius: 4px;
                        font-size: 12px;
                        cursor: pointer;
                    ">💬 Reply</button>
                    <button style="
                        background: none;
                        border: none;
                        color: var(--text-secondary);
                        cursor: pointer;
                        font-size: 12px;
                        display: flex;
                        align-items: center;
                        gap: 4px;
                    ">❤️ 0</button>
                    <span style="margin-left: auto; font-size: 12px; color: var(--text-secondary); display: flex; align-items: center; gap: 8px;">
                        ${post.replies ? post.replies.length : 0} replies
                        <button onclick="toggleReplies(${post.id})" style="
                            background: none;
                            border: 1px solid var(--border-color);
                            color: var(--text-secondary);
                            padding: 4px 8px;
                            border-radius: 4px;
                            font-size: 11px;
                            cursor: pointer;
                            display: flex;
                            align-items: center;
                            gap: 4px;
                            transition: all 0.2s ease;
                        " onmouseover="this.style.background='var(--bg-primary)'" onmouseout="this.style.background='none'">
                            <span id="dropdown-arrow-${post.id}">▼</span>
                            Show
                        </button>
                    </span>
                </div>
                
                <!-- Reply Form (Initially Hidden) -->
                <div id="reply-form-${post.id}" style="display: none; margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--border-color);">
                    <textarea id="reply-content-${post.id}" placeholder="Write a reply..." style="
                        width: 100%;
                        min-height: 60px;
                        padding: 12px;
                        border: 1px solid var(--border-color);
                        border-radius: 8px;
                        background: var(--bg-primary);
                        color: var(--text-primary);
                        font-size: 14px;
                        resize: vertical;
                        margin-bottom: 8px;
                    "></textarea>
                    <div style="display: flex; gap: 8px;">
                        <button onclick="submitReply(${post.id})" style="
                            background: #991b1b;
                            color: white;
                            padding: 8px 16px;
                            border: none;
                            border-radius: 6px;
                            font-size: 12px;
                            cursor: pointer;
                        ">Post Reply</button>
                        <button onclick="cancelReply(${post.id})" style="
                            background: none;
                            color: var(--text-secondary);
                            padding: 8px 16px;
                            border: 1px solid var(--border-color);
                            border-radius: 6px;
                            font-size: 12px;
                            cursor: pointer;
                        ">Cancel</button>
                    </div>
                </div>
                
                <!-- Replies Dropdown (Initially Hidden) -->
                <div id="replies-${post.id}" style="
                    display: none; 
                    margin-top: 16px; 
                    padding-top: 16px; 
                    border-top: 1px solid var(--border-color);
                    background: var(--bg-primary);
                    border-radius: 8px;
                    padding: 12px;
                    transition: all 0.3s ease;
                ">
                    <div style="
                        display: flex;
                        align-items: center;
                        gap: 8px;
                        margin-bottom: 12px;
                        color: var(--text-secondary);
                        font-size: 13px;
                        font-weight: 600;
                    ">
                        💬 Replies
                    </div>
                    <div id="replies-list-${post.id}"></div>
                    <div id="no-replies-${post.id}" style="
                        display: none;
                        text-align: center;
                        color: var(--text-secondary);
                        font-size: 13px;
                        padding: 20px;
                        font-style: italic;
                    ">No replies yet. Be the first to reply!</div>
                </div>
            `;
            
            // Add replies to the replies list if they exist
            if (post.replies && post.replies.length > 0) {
                const repliesList = postDiv.querySelector(`#replies-list-${post.id}`);
                post.replies.forEach(reply => {
                    const replyElement = createReplyElement(reply);
                    repliesList.appendChild(replyElement);
                });
            }
            
            return postDiv;
        }

        // Format time ago
        function formatTimeAgo(date) {
            const now = new Date();
            const diffInMinutes = Math.floor((now - date) / (1000 * 60));
            
            if (diffInMinutes < 1) return 'just now';
            if (diffInMinutes < 60) return `${diffInMinutes} minutes ago`;
            
            const diffInHours = Math.floor(diffInMinutes / 60);
            if (diffInHours < 24) return `${diffInHours} hours ago`;
            
            const diffInDays = Math.floor(diffInHours / 24);
            return `${diffInDays} days ago`;
        }

        // Create new post function
        function createNewPost() {
            const title = document.getElementById('newPostTitle').value.trim();
            const content = document.getElementById('newPostContent').value.trim();
            
            if (!title || !content) {
                alert('Please enter both a title and content for your post.');
                return;
            }
            
            const postData = {
                title: title,
                content: content,
                course: 'General'
            };
            
            console.log('Posting to organizer forum API...', postData);
            
            fetch('/organizer/api/forum/posts', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(postData)
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(post => {
                console.log('Post created successfully:', post);
                // Clear the form
                document.getElementById('newPostTitle').value = '';
                document.getElementById('newPostContent').value = '';
                
                // Show success message
                showToast('Post created successfully!', 'success');
                
                // Reload posts to show the new post
                loadForumPosts();
            })
            .catch(error => {
                console.error('Error creating post:', error);
                alert('Error creating post: ' + error.message + '. Please check the console for details.');
            });
        }

        // Set current date function (only if element exists)
        function setCurrentDate() {
            const startDateElement = document.getElementById('startDate');
            if (startDateElement) {
                const today = new Date();
                const formattedDate = today.toISOString().split('T')[0];
                startDateElement.value = formattedDate;
            }
            
            // Update the current date display
            const displayElement = document.getElementById('currentDateDisplay');
            if (displayElement) {
                const today = new Date();
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                const dateDisplay = today.toLocaleDateString('en-US', options);
                displayElement.textContent = dateDisplay;
            }
        }

        // Submit absent request function
        function submitAbsentRequest(event) {
            event.preventDefault();
            
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            const reason = document.getElementById('reason').value;
            
            if (!startDate || !endDate || !reason.trim()) {
                alert('Please fill in all fields');
                return;
            }
            
            // Here you would normally send the data to your backend
            alert('Leave request submitted successfully! You will be notified of the decision.');
            
            // Clear the form
            document.getElementById('absentForm').reset();
        }

        // Initialize calendar when page loads
        function initializeCalendar() {
            generateCalendar(currentCalendarDate);
        }

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            initializeDarkMode();
            initializeCalendar();
            setCurrentDate();
            loadForumPosts();
            showPage('dashboard');
            
            // Load organizer dashboard data
            loadOrganizerStats();
            loadMyEvents();
            loadPendingAbsences();
            loadAllEvents();
            loadTimetableEvents();
        });

        // Load organizer statistics
        async function loadOrganizerStats() {
            try {
                const response = await fetch('/organizer/api/stats');
                const data = await response.json();
                const stats = data.stats || data || {};
                
                document.getElementById('eventsCreatedCount').textContent = stats.total_events || '0';
                document.getElementById('totalRegistrationsCount').textContent = stats.total_registrations || '0';
                
                // Update analytics section if it exists
                const analyticsEvents = document.getElementById('analyticsEventsCount');
                const analyticsRegs = document.getElementById('analyticsRegistrationsCount');
                const analyticsAtt = document.getElementById('analyticsAttendanceCount');
                
                if (analyticsEvents) analyticsEvents.textContent = stats.total_events || '0';
                if (analyticsRegs) analyticsRegs.textContent = stats.total_registrations || '0';
                if (analyticsAtt) analyticsAtt.textContent = stats.total_attendance || '0';
            } catch (error) {
                console.error('Error loading stats:', error);
                document.getElementById('eventsCreatedCount').textContent = '0';
                document.getElementById('totalRegistrationsCount').textContent = '0';
            }
        }

        // Load my events (recent events)
        async function loadMyEvents() {
            try {
                const response = await fetch('/organizer/api/events/my-events');
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: Failed to load events`);
                }
                
                const data = await response.json();
                const events = data.events || data || [];
                
                const container = document.getElementById('myEventsContainer');
                
                if (!events || events.length === 0) {
                    container.innerHTML = `
                        <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
                            <div style="font-size: 48px; margin-bottom: 16px;">📅</div>
                            <h3 style="color: var(--text-primary); margin-bottom: 8px;">No Events Yet</h3>
                            <p>Create your first event to get started!</p>
                        </div>
                    `;
                    return;
                }
                
                // Show only the 4 most recent events
                const recentEvents = events.slice(0, 4);
                
                container.innerHTML = recentEvents.map(event => {
                    const eventDate = new Date(event.event_date);
                    const dateStr = eventDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                    
                    let statusClass = 'status-today';
                    let statusText = event.status ? event.status.toUpperCase() : 'UPCOMING';
                    let statusColor = '#f59e0b';
                    
                    if (event.status === 'active' || event.status === 'published') {
                        statusClass = 'status-attended';
                        statusText = 'ACTIVE';
                        statusColor = '#10b981';
                    } else if (event.status === 'completed') {
                        statusClass = 'status-absent';
                        statusText = 'COMPLETED';
                        statusColor = '#6b7280';
                    }
                    
                    return `
                        <div class="event-item">
                            <div class="event-time">${dateStr}</div>
                            <div class="event-details">
                                <div class="event-title">${event.title}</div>
                                <div class="event-location">${event.location || 'TBA'}</div>
                            </div>
                            <div class="event-status ${statusClass}">${statusText}</div>
                        </div>
                    `;
                }).join('');
                
            } catch (error) {
                console.error('Error loading events:', error);
                document.getElementById('myEventsContainer').innerHTML = `
                    <div style="text-align: center; padding: 20px; color: #ef4444;">
                        <p>Error loading events. Please refresh the page.</p>
                    </div>
                `;
            }
        }

        // Load pending absence requests
        async function loadPendingAbsences() {
            try {
                // Add timestamp to prevent caching
                const response = await fetch('/organizer/api/absences/pending?t=' + Date.now());
                const data = await response.json();
                const absences = data.absences || data || [];
                
                const container = document.getElementById('pendingAbsencesContainer');
                
                if (!absences || absences.length === 0) {
                    container.innerHTML = `
                        <div style="text-align: center; padding: 20px; color: var(--text-secondary);">
                            <p>No pending absence requests</p>
                        </div>
                    `;
                    return;
                }
                
                container.innerHTML = absences.slice(0, 3).map(absence => {
                    const absenceDate = new Date(absence.absence_date);
                    const dateStr = absenceDate.toLocaleDateString();
                    
                    return `
                        <div class="task-item">
                            <div class="task-checkbox" style="background: #f59e0b; border-color: #f59e0b;">
                                <svg width="14" height="14" fill="white" viewBox="0 0 20 20">
                                    <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z"/>
                                </svg>
                            </div>
                            <div class="task-content">
                                <div class="task-title">${absence.student ? absence.student.name : 'Student'} - ${absence.reason}</div>
                                <div class="task-date">${dateStr}</div>
                            </div>
                            <div class="priority-high" style="cursor: pointer;" onclick='viewAbsenceDetails(${JSON.stringify(absence)})'>REVIEW</div>
                        </div>
                    `;
                }).join('');
                
            } catch (error) {
                console.error('Error loading absences:', error);
                document.getElementById('pendingAbsencesContainer').innerHTML = `
                    <div style="text-align: center; padding: 20px; color: var(--text-secondary);">
                        <p>Error loading absence requests</p>
                    </div>
                `;
            }
        }

        // Load all events for events page
        async function loadAllEvents() {
            try {
                const response = await fetch('/organizer/api/events/my-events');
                const data = await response.json();
                const events = data.events || data || [];
                
                const container = document.getElementById('allEventsContainer');
                
                if (!events || events.length === 0) {
                    container.innerHTML = `
                        <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
                            <div style="font-size: 48px; margin-bottom: 16px;">📅</div>
                            <h3 style="color: var(--text-primary); margin-bottom: 8px;">No Events Created</h3>
                            <p>Create your first event using the form above!</p>
                        </div>
                    `;
                    return;
                }
                
                container.innerHTML = '<div style="display: grid; gap: 12px;">' + events.map(event => {
                    const eventDate = new Date(event.event_date);
                    const dateStr = eventDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                    const regCount = event.registrations_count || 0;
                    
                    let borderColor = '#6b7280';
                    if (event.status === 'active' || event.status === 'published') {
                        borderColor = '#10b981';
                    } else if (event.status === 'upcoming') {
                        borderColor = '#f59e0b';
                    }
                    
                    return `
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: var(--bg-primary); border-radius: 8px; border-left: 4px solid ${borderColor};">
                            <div>
                                <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px;">${event.title}</div>
                                <div style="font-size: 14px; color: var(--text-secondary);">${dateStr} • ${event.location || 'TBA'} • ${regCount} Registered</div>
                            </div>
                            <div style="display: flex; gap: 8px;">
                                <button onclick="viewEventDetails('${event.id}')" style="padding: 6px 12px; background: #10b981; color: white; border: none; border-radius: 4px; font-size: 12px; cursor: pointer;">View</button>
                                <button onclick="viewEventRegistrations('${event.id}')" style="padding: 6px 12px; background: #3b82f6; color: white; border: none; border-radius: 4px; font-size: 12px; cursor: pointer;">Registrations</button>
                                <button onclick="closeEvent('${event.id}')" style="padding: 6px 12px; background: #ef4444; color: white; border: none; border-radius: 4px; font-size: 12px; cursor: pointer;">Close</button>
                            </div>
                        </div>
                    `;
                }).join('') + '</div>';
                
            } catch (error) {
                console.error('Error loading all events:', error);
                document.getElementById('allEventsContainer').innerHTML = `
                    <div style="text-align: center; padding: 20px; color: #ef4444;">
                        <p>Error loading events. Please refresh the page.</p>
                    </div>
                `;
            }
        }

        // Load timetable events
        async function loadTimetableEvents() {
            try {
                const response = await fetch('/organizer/api/events');
                const eventsData = await response.json();
                const events = eventsData.events || eventsData || [];
                
                const container = document.getElementById('timetableEventsContainer');
                
                if (events.length === 0) {
                    container.innerHTML = `
                        <div style="text-align: center; padding: 40px 20px; color: var(--text-secondary);">
                            <p>No events available</p>
                        </div>
                    `;
                    return;
                }
                
                // Sort events by date
                const sortedEvents = events.sort((a, b) => new Date(a.event_date) - new Date(b.event_date));
                
                container.innerHTML = sortedEvents.map(event => {
                    const timeStr = event.start_time ? event.start_time.substring(0, 5) : event.event_time || 'TBA';
                    const eventDate = new Date(event.event_date);
                    const dateStr = eventDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                    
                    return `
                        <div class="event-item">
                            <div class="event-time">${timeStr}</div>
                            <div class="event-details">
                                <div class="event-title">${event.title}</div>
                                <div class="event-location">${event.location || 'Location TBA'} • ${dateStr}</div>
                            </div>
                            <div class="event-status" style="background: #f0f9ff; color: #0284c7;">${event.course || 'Event'}</div>
                        </div>
                    `;
                }).join('');
                
            } catch (error) {
                console.error('Error loading timetable events:', error);
                const container = document.getElementById('timetableEventsContainer');
                if (container) {
                    container.innerHTML = `
                        <div style="text-align: center; padding: 20px; color: var(--text-secondary);">
                            <p>Error loading events</p>
                        </div>
                    `;
                }
            }
        }

        // Toast notification function
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            const bgColor = type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#f59e0b';
            const icon = type === 'success' ? '✓' : type === 'error' ? '✕' : 'ℹ';
            
            toast.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${bgColor};
                color: white;
                padding: 16px 24px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                font-weight: 600;
                font-size: 14px;
                z-index: 10001;
                display: flex;
                align-items: center;
                gap: 12px;
                animation: slideInRight 0.3s ease, fadeOut 0.3s ease 2.7s;
                min-width: 250px;
            `;
            
            toast.innerHTML = `
                <style>
                    @keyframes slideInRight {
                        from { transform: translateX(400px); opacity: 0; }
                        to { transform: translateX(0); opacity: 1; }
                    }
                    @keyframes fadeOut {
                        from { opacity: 1; }
                        to { opacity: 0; }
                    }
                </style>
                <span style="font-size: 20px;">${icon}</span>
                <span>${message}</span>
            `;
            
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }

        // Generic confirmation modal
        function confirmAction(title, message, confirmText = 'Confirm', cancelText = 'Cancel') {
            return new Promise((resolve) => {
                const modal = document.createElement('div');
                modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; z-index: 10000; animation: fadeIn 0.2s ease;';
                
                const modalContent = document.createElement('div');
                modalContent.style.cssText = 'background: var(--bg-secondary); padding: 0; border-radius: 16px; max-width: 450px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3); border: 1px solid var(--border-color); animation: slideUp 0.3s ease;';
                
                modalContent.innerHTML = `
                    <style>
                        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
                        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
                    </style>
                    <div style="background: linear-gradient(135deg, #991b1b, #b91c1c); padding: 24px; border-radius: 16px 16px 0 0;">
                        <h3 style="margin: 0; color: white; font-size: 20px; font-weight: 700;">${title}</h3>
                    </div>
                    <div style="padding: 24px;">
                        <p style="color: var(--text-primary); margin: 0 0 24px 0; line-height: 1.6; font-size: 15px;">${message}</p>
                        <div style="display: flex; gap: 12px; justify-content: flex-end;">
                            <button id="cancelModalBtn" style="padding: 12px 24px; background: #6b7280; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s ease;">${cancelText}</button>
                            <button id="confirmModalBtn" style="padding: 12px 24px; background: linear-gradient(135deg, #991b1b, #b91c1c); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s ease;">${confirmText}</button>
                        </div>
                    </div>
                `;
                
                modal.appendChild(modalContent);
                document.body.appendChild(modal);
                
                const closeModal = (result) => {
                    modal.remove();
                    resolve(result);
                };
                
                modalContent.querySelector('#confirmModalBtn').onclick = () => closeModal(true);
                modalContent.querySelector('#cancelModalBtn').onclick = () => closeModal(false);
                modal.onclick = (e) => { if (e.target === modal) closeModal(false); };
            });
        }

        // Error modal (single OK button)
        function showErrorModal(title, message) {
            const modal = document.createElement('div');
            modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; z-index: 10000; animation: fadeIn 0.2s ease;';
            
            const modalContent = document.createElement('div');
            modalContent.style.cssText = 'background: var(--bg-secondary); padding: 0; border-radius: 16px; max-width: 450px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3); border: 1px solid var(--border-color); animation: slideUp 0.3s ease;';
            
            modalContent.innerHTML = `
                <style>
                    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
                    @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
                </style>
                <div style="background: linear-gradient(135deg, #991b1b, #b91c1c); padding: 24px; border-radius: 16px 16px 0 0;">
                    <h3 style="margin: 0; color: white; font-size: 20px; font-weight: 700;">${title}</h3>
                </div>
                <div style="padding: 24px;">
                    <p style="color: var(--text-primary); margin: 0 0 24px 0; line-height: 1.6; font-size: 15px;">${message}</p>
                    <div style="display: flex; gap: 12px; justify-content: flex-end;">
                        <button id="okModalBtn" style="padding: 12px 24px; background: linear-gradient(135deg, #991b1b, #b91c1c); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s ease;">OK</button>
                    </div>
                </div>
            `;
            
            modal.appendChild(modalContent);
            document.body.appendChild(modal);
            
            const closeModal = () => modal.remove();
            
            modalContent.querySelector('#okModalBtn').onclick = closeModal;
            modal.onclick = (e) => { if (e.target === modal) closeModal(); };
        }

        // Alert/Notification modal (single OK button)
        function showAlert(title, message, buttonText = 'OK') {
            return new Promise((resolve) => {
                const modal = document.createElement('div');
                modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; z-index: 10000; animation: fadeIn 0.2s ease;';
                
                const modalContent = document.createElement('div');
                modalContent.style.cssText = 'background: var(--bg-secondary); padding: 0; border-radius: 16px; max-width: 450px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3); border: 1px solid var(--border-color); animation: slideUp 0.3s ease;';
                
                modalContent.innerHTML = `
                    <style>
                        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
                        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
                    </style>
                    <div style="background: linear-gradient(135deg, #991b1b, #b91c1c); padding: 24px; border-radius: 16px 16px 0 0;">
                        <h3 style="margin: 0; color: white; font-size: 20px; font-weight: 700;">${title}</h3>
                    </div>
                    <div style="padding: 24px;">
                        <p style="color: var(--text-primary); margin: 0 0 24px 0; line-height: 1.6; font-size: 15px;">${message}</p>
                        <div style="display: flex; justify-content: flex-end;">
                            <button id="okModalBtn" style="padding: 12px 32px; background: linear-gradient(135deg, #991b1b, #b91c1c); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s ease;">${buttonText}</button>
                        </div>
                    </div>
                `;
                
                modal.appendChild(modalContent);
                document.body.appendChild(modal);
                
                const closeModal = () => {
                    modal.remove();
                    resolve(true);
                };
                
                modalContent.querySelector('#okModalBtn').onclick = closeModal;
                modal.onclick = (e) => { if (e.target === modal) closeModal(); };
            });
        }

        // Close event function
        async function closeEvent(eventId) {
            if (!await confirmAction('Close Event', 'Are you sure you want to close this event? This action cannot be undone.', 'OK', 'Cancel')) {
                return;
            }

            try {
                const response = await fetch(`/organizer/api/events/${eventId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                if (response.ok) {
                    alert('Event closed successfully!');
                    loadAllEvents(); // Reload the events list
                    loadOrganizerStats(); // Update statistics
                } else {
                    const errorData = await response.json();
                    alert('Error closing event: ' + (errorData.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error closing event:', error);
                alert('Error closing event. Please try again.');
            }
        }

        // View absence details
        function viewAbsenceDetails(absence) {
            const absenceDate = new Date(absence.absence_date);
            const dateStr = absenceDate.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            
            // Create modal
            const modal = document.createElement('div');
            modal.style.cssText = `
                position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                background: rgba(0,0,0,0.7); display: flex; align-items: center; 
                justify-content: center; z-index: 10000; animation: fadeIn 0.2s ease;
            `;
            
            const modalContent = document.createElement('div');
            modalContent.style.cssText = `
                background: var(--bg-secondary); padding: 0; border-radius: 16px; 
                max-width: 600px; width: 90%; max-height: 80vh; overflow: auto;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                border: 1px solid var(--border-color);
                animation: slideUp 0.3s ease;
            `;
            
            modalContent.innerHTML = `
                <style>
                    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
                    @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
                </style>
                <div style="background: linear-gradient(135deg, #991b1b, #b91c1c); padding: 24px; border-radius: 16px 16px 0 0;">
                    <h3 style="margin: 0; color: white; font-size: 22px; font-weight: 700;">📋 Absence Request Review</h3>
                    <p style="margin: 8px 0 0 0; color: rgba(255,255,255,0.9); font-size: 14px;">Review and take action on this absence request</p>
                </div>
                
                <div style="padding: 28px;">
                    <!-- Student Info -->
                    <div style="background: var(--bg-primary); padding: 20px; border-radius: 12px; margin-bottom: 20px; border-left: 4px solid #991b1b;">
                        <div style="font-weight: 700; color: var(--text-primary); font-size: 16px; margin-bottom: 12px;">👤 Student Information</div>
                        <div style="display: grid; gap: 10px; font-size: 14px;">
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: var(--text-secondary); font-weight: 600;">Name:</span>
                                <span style="color: var(--text-primary); font-weight: 600;">${absence.student ? absence.student.name : 'N/A'}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: var(--text-secondary); font-weight: 600;">Student ID:</span>
                                <span style="color: var(--text-primary); font-weight: 600;">${absence.student ? absence.student.student_id : 'N/A'}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: var(--text-secondary); font-weight: 600;">Course:</span>
                                <span style="color: var(--text-primary); font-weight: 600;">${absence.student ? absence.student.course : 'N/A'}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Absence Details -->
                    <div style="background: var(--bg-primary); padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                        <div style="font-weight: 700; color: var(--text-primary); font-size: 16px; margin-bottom: 12px;">📅 Absence Details</div>
                        <div style="display: grid; gap: 10px; font-size: 14px;">
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: var(--text-secondary); font-weight: 600;">Date:</span>
                                <span style="color: var(--text-primary); font-weight: 600;">${dateStr}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: var(--text-secondary); font-weight: 600;">Status:</span>
                                <span style="background: #fef3c7; color: #d97706; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 700;">PENDING</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Reason -->
                    <div style="background: var(--bg-primary); padding: 20px; border-radius: 12px; margin-bottom: 24px;">
                        <div style="font-weight: 700; color: var(--text-primary); font-size: 16px; margin-bottom: 12px;">📝 Reason</div>
                        <p style="color: var(--text-secondary); line-height: 1.6; margin: 0; font-size: 14px;">${absence.reason || 'No reason provided'}</p>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div style="display: flex; gap: 12px; justify-content: flex-end;">
                        <button onclick="closeAbsenceModal()" style="
                            background: var(--bg-primary); color: var(--text-primary); border: 1px solid var(--border-color); 
                            padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; 
                            transition: all 0.2s ease; font-size: 14px;
                        " onmouseover="this.style.background='var(--bg-secondary)'" onmouseout="this.style.background='var(--bg-primary)'">
                            Cancel
                        </button>
                        <button onclick="rejectAbsence(${absence.id})" style="
                            background: linear-gradient(135deg, #dc2626, #991b1b); color: white; border: none; 
                            padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; 
                            transition: all 0.2s ease; font-size: 14px;
                        " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(220,38,38,0.3)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            ❌ Reject
                        </button>
                        <button onclick="approveAbsence(${absence.id})" style="
                            background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; 
                            padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; 
                            transition: all 0.2s ease; font-size: 14px;
                        " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(16,185,129,0.3)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            ✅ Approve
                        </button>
                    </div>
                </div>
            `;
            
            modal.appendChild(modalContent);
            document.body.appendChild(modal);
            
            // Close modal when clicking outside
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.remove();
                }
            });
        }
        
        // Close absence modal
        function closeAbsenceModal() {
            const modal = document.querySelector('div[style*="position: fixed"]');
            if (modal) {
                modal.remove();
            }
        }

        // Approve absence
        async function approveAbsence(absenceId) {
            try {
                const response = await fetch(`/organizer/api/absences/${absenceId}/approve`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                const data = await response.json();
                
                if (response.ok && data.success) {
                    // Close modal
                    const modal = document.querySelector('div[style*="position: fixed"]');
                    if (modal) modal.remove();
                    
                    // Show success message
                    showNotification('✅ Absence request approved successfully!', 'success');
                    
                    // Reload pending absences with delay to ensure database update completes
                    setTimeout(() => {
                        loadPendingAbsences();
                    }, 1000);
                } else {
                    alert('❌ Error: ' + (data.message || 'Failed to approve absence'));
                }
            } catch (error) {
                console.error('Error approving absence:', error);
                alert('❌ Error approving absence request. Please try again.');
            }
        }
        
        // Reject absence
        function rejectAbsence(absenceId) {
            // Close the absence details modal first
            const existingModal = document.querySelector('div[style*="position: fixed"]');
            if (existingModal) {
                existingModal.remove();
            }
            
            // Create rejection reason modal
            const modal = document.createElement('div');
            modal.style.cssText = `
                position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                background: rgba(0,0,0,0.7); display: flex; align-items: center; 
                justify-content: center; z-index: 10001; animation: fadeIn 0.2s ease;
            `;
            
            const modalContent = document.createElement('div');
            modalContent.style.cssText = `
                background: var(--bg-secondary); padding: 0; border-radius: 16px; 
                max-width: 500px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                border: 1px solid var(--border-color);
                animation: slideUp 0.3s ease;
            `;
            
            modalContent.innerHTML = `
                <div style="background: linear-gradient(135deg, #dc2626, #991b1b); padding: 24px; border-radius: 16px 16px 0 0;">
                    <h3 style="margin: 0; color: white; font-size: 20px; font-weight: 700;">❌ Reject Absence Request</h3>
                    <p style="margin: 8px 0 0 0; color: rgba(255,255,255,0.9); font-size: 14px;">Provide a reason for rejecting this request (optional)</p>
                </div>
                
                <div style="padding: 24px;">
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: var(--text-primary); font-weight: 600; margin-bottom: 8px; font-size: 14px;">
                            Rejection Reason
                        </label>
                        <textarea id="rejectionReason" 
                            placeholder="Enter the reason for rejection (optional)..."
                            style="
                                width: 100%; padding: 12px; border-radius: 8px; 
                                border: 2px solid var(--border-color); 
                                background: var(--bg-primary); 
                                color: var(--text-primary);
                                font-family: inherit;
                                font-size: 14px;
                                min-height: 120px;
                                resize: vertical;
                                transition: border-color 0.2s ease;
                            "
                            onfocus="this.style.borderColor='#dc2626'"
                            onblur="this.style.borderColor='var(--border-color)'"
                        ></textarea>
                        <p style="color: var(--text-secondary); font-size: 12px; margin: 8px 0 0 0;">
                            This reason will be visible to the student
                        </p>
                    </div>
                    
                    <div style="display: flex; gap: 12px; justify-content: flex-end;">
                        <button onclick="closeRejectionModal()" 
                            style="
                                background: var(--bg-primary); 
                                color: var(--text-primary); 
                                border: 2px solid var(--border-color); 
                                padding: 12px 24px; 
                                border-radius: 8px; 
                                font-weight: 600; 
                                cursor: pointer; 
                                transition: all 0.2s ease; 
                                font-size: 14px;
                            " 
                            onmouseover="this.style.background='var(--bg-secondary)'; this.style.borderColor='#64748b'" 
                            onmouseout="this.style.background='var(--bg-primary)'; this.style.borderColor='var(--border-color)'">
                            Cancel
                        </button>
                        <button onclick="submitRejection(${absenceId})" 
                            style="
                                background: linear-gradient(135deg, #dc2626, #991b1b); 
                                color: white; 
                                border: none; 
                                padding: 12px 32px; 
                                border-radius: 8px; 
                                font-weight: 600; 
                                cursor: pointer; 
                                transition: all 0.2s ease; 
                                font-size: 14px;
                            " 
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(220,38,38,0.4)'" 
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            ❌ Reject Request
                        </button>
                    </div>
                </div>
            `;
            
            modal.appendChild(modalContent);
            document.body.appendChild(modal);
            
            // Focus on textarea
            setTimeout(() => {
                document.getElementById('rejectionReason').focus();
            }, 100);
            
            // Close modal when clicking outside
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.remove();
                }
            });
        }
        
        // Close rejection modal
        function closeRejectionModal() {
            const modal = document.querySelector('div[style*="position: fixed"][style*="z-index: 10001"]');
            if (modal) {
                modal.remove();
            }
        }
        
        // Submit rejection
        async function submitRejection(absenceId) {
            const reason = document.getElementById('rejectionReason').value.trim();
            const modal = document.querySelector('div[style*="position: fixed"]');
            
            try {
                const response = await fetch(`/organizer/api/absences/${absenceId}/reject`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ notes: reason || null })
                });
                
                const data = await response.json();
                
                if (response.ok && data.success) {
                    // Close modal
                    if (modal) modal.remove();
                    
                    // Show success message
                    showNotification('❌ Absence request rejected successfully', 'success');
                    
                    // Reload pending absences with delay to ensure database update completes
                    setTimeout(() => {
                        loadPendingAbsences();
                    }, 1000);
                } else {
                    alert('❌ Error: ' + (data.message || 'Failed to reject absence'));
                }
            } catch (error) {
                console.error('Error rejecting absence:', error);
                alert('❌ Error rejecting absence request. Please try again.');
            }
        }
        
        // Show notification helper
        function showNotification(message, type = 'success') {
            const bgColor = type === 'success' ? '#10b981' : '#ef4444';
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed; top: 20px; right: 20px; 
                background: ${bgColor}; color: white; 
                padding: 16px 24px; border-radius: 8px; 
                box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                z-index: 10002; animation: slideInRight 0.3s ease;
                font-weight: 600;
            `;
            notification.textContent = message;
            
            const style = document.createElement('style');
            style.textContent = '@keyframes slideInRight { from { transform: translateX(400px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }';
            document.head.appendChild(style);
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideInRight 0.3s ease reverse';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // View event details
        async function viewEventDetails(eventId) {
            try {
                const response = await fetch(`/organizer/api/events/${eventId}`);
                
                if (!response.ok) {
                    const errorText = await response.text();
                    console.error('Response not OK:', response.status, errorText);
                    throw new Error(`HTTP ${response.status}: ${errorText.substring(0, 100)}`);
                }
                
                const data = await response.json();
                const event = data.event || data;
                
                const eventDate = new Date(event.event_date);
                const dateStr = eventDate.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
                
                // Extract time in 24-hour format
                let timeStr = 'TBA';
                if (event.start_time) {
                    const timeValue = event.start_time.toString();
                    
                    // Handle ISO datetime format (2026-01-06T17:00) or time with date (2026-01-06 17:00)
                    if (timeValue.includes('T')) {
                        timeStr = timeValue.split('T')[1].substring(0, 5);
                    } else if (timeValue.includes(' ')) {
                        timeStr = timeValue.split(' ')[1].substring(0, 5);
                    } else if (timeValue.includes(':')) {
                        const timeParts = timeValue.split(':');
                        timeStr = `${timeParts[0]}:${timeParts[1]}`;
                    }
                }
                
                // Create modal
                const modal = document.createElement('div');
                modal.style.cssText = `
                    position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                    background: rgba(0,0,0,0.7); display: flex; align-items: center; 
                    justify-content: center; z-index: 10000; animation: fadeIn 0.2s ease;
                `;
                
                const modalContent = document.createElement('div');
                modalContent.style.cssText = `
                    background: var(--bg-secondary); padding: 0; border-radius: 16px; 
                    max-width: 700px; width: 90%; max-height: 85vh; overflow: auto;
                    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                    border: 1px solid var(--border-color);
                    animation: slideUp 0.3s ease;
                `;
                
                modalContent.innerHTML = `
                    <style>
                        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
                        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
                    </style>
                    <div style="background: linear-gradient(135deg, #991b1b, #b91c1c); padding: 24px; border-radius: 16px 16px 0 0;">
                        <h3 style="margin: 0; color: white; font-size: 24px; font-weight: 700;">📅 ${event.title}</h3>
                        <p style="margin: 8px 0 0 0; color: rgba(255,255,255,0.9); font-size: 14px;">Complete event information and details</p>
                    </div>
                    
                    <div style="padding: 28px;">
                        <!-- Event Info -->
                        <div style="background: var(--bg-primary); padding: 20px; border-radius: 12px; margin-bottom: 20px; border-left: 4px solid #991b1b;">
                            <div style="font-weight: 700; color: var(--text-primary); font-size: 16px; margin-bottom: 12px;">📋 Event Information</div>
                            <div style="display: grid; gap: 12px; font-size: 14px;">
                                <div style="display: flex; justify-content: space-between;">
                                    <span style="color: var(--text-secondary); font-weight: 600;">📅 Date:</span>
                                    <span style="color: var(--text-primary); font-weight: 600;">${dateStr}</span>
                                </div>
                                <div style="display: flex; justify-content: space-between;">
                                    <span style="color: var(--text-secondary); font-weight: 600;">🕐 Time:</span>
                                    <span style="color: var(--text-primary); font-weight: 600;">${timeStr}</span>
                                </div>
                                <div style="display: flex; justify-content: space-between;">
                                    <span style="color: var(--text-secondary); font-weight: 600;">📍 Location:</span>
                                    <span style="color: var(--text-primary); font-weight: 600;">${event.location || 'TBA'}</span>
                                </div>
                                <div style="display: flex; justify-content: space-between;">
                                    <span style="color: var(--text-secondary); font-weight: 600;">🎓 Course:</span>
                                    <span style="color: var(--text-primary); font-weight: 600;">${event.course || 'All Courses'}</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Description -->
                        <div style="background: var(--bg-primary); padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                            <div style="font-weight: 700; color: var(--text-primary); font-size: 16px; margin-bottom: 12px;">📝 Description</div>
                            <p style="color: var(--text-secondary); line-height: 1.6; margin: 0; font-size: 14px;">${event.description || 'No description provided'}</p>
                        </div>
                        
                        <!-- Stats -->
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 20px;">
                            <div style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(37, 99, 235, 0.05)); padding: 16px; border-radius: 12px; border-left: 4px solid #3b82f6;">
                                <div style="font-size: 12px; color: var(--text-secondary); font-weight: 600; margin-bottom: 4px;">REGISTRATIONS</div>
                                <div style="font-size: 24px; font-weight: 700; color: #3b82f6;">${event.registrations_count || 0}</div>
                            </div>
                            <div style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.05)); padding: 16px; border-radius: 12px; border-left: 4px solid #10b981;">
                                <div style="font-size: 12px; color: var(--text-secondary); font-weight: 600; margin-bottom: 4px;">ATTENDANCE</div>
                                <div style="font-size: 24px; font-weight: 700; color: #10b981;">${event.attendance_count || 0}</div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div style="display: flex; gap: 12px; justify-content: flex-end;">
                            <button id="closeEventModal" style="
                                background: var(--bg-primary); color: var(--text-primary); border: 1px solid var(--border-color); 
                                padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; 
                                transition: all 0.2s ease; font-size: 14px;
                            " onmouseover="this.style.background='var(--bg-secondary)'" onmouseout="this.style.background='var(--bg-primary)'">
                                Close
                            </button>
                            <button id="viewRegistrationsBtn" style="
                                background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border: none; 
                                padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; 
                                transition: all 0.2s ease; font-size: 14px;
                            " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(59,130,246,0.3)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                                👥 View Registrations
                            </button>
                        </div>
                    </div>
                `;
                
                modal.appendChild(modalContent);
                document.body.appendChild(modal);
                
                // Add button event listeners
                document.getElementById('closeEventModal').addEventListener('click', function() {
                    modal.remove();
                });
                
                document.getElementById('viewRegistrationsBtn').addEventListener('click', function() {
                    modal.remove();
                    viewEventRegistrations(eventId);
                });
                
                // Close modal when clicking outside
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        modal.remove();
                    }
                });
                
            } catch (error) {
                console.error('Error loading event details:', error);
                showErrorModal('Error', 'Failed to load event details. Please try again.');
            }
        }

        // View event registrations
        async function viewEventRegistrations(eventId) {
            try {
                const response = await fetch(`/organizer/api/events/${eventId}/registrations`);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                console.log('Registration data:', data); // Debug log
                
                const registrations = data.registrations || [];
                const event = data.event || {};
                
                // Create modal
                const modal = document.createElement('div');
                modal.style.cssText = `
                    position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                    background: rgba(0,0,0,0.7); display: flex; align-items: center; 
                    justify-content: center; z-index: 10000; animation: fadeIn 0.2s ease;
                `;
                
                const modalContent = document.createElement('div');
                modalContent.style.cssText = `
                    background: var(--bg-secondary); padding: 0; border-radius: 16px; 
                    max-width: 900px; width: 90%; max-height: 85vh; overflow: auto;
                    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                    border: 1px solid var(--border-color);
                    animation: slideUp 0.3s ease;
                `;
                
                const registrationRows = registrations.length > 0 ? registrations.map((reg, index) => {
                    // Check multiple possible attendance indicators
                    const hasAttended = reg.status === 'attended' || reg.checked_in_at || reg.attendance_id;
                    const statusBadge = hasAttended 
                        ? '<span style="background: linear-gradient(135deg, #f0fdf4, #bbf7d0); color: #15803d; padding: 6px 12px; border-radius: 12px; font-size: 11px; font-weight: 700; border: 1px solid #bbf7d0;">✅ ATTENDED</span>'
                        : '<span style="background: linear-gradient(135deg, #fef3c7, #fde68a); color: #b45309; padding: 6px 12px; border-radius: 12px; font-size: 11px; font-weight: 700; border: 1px solid #fde68a;">⏳ REGISTERED</span>';
                    
                    return `
                        <tr style="border-bottom: 1px solid var(--border-color); transition: background 0.2s ease;" onmouseover="this.style.background='var(--bg-primary)'" onmouseout="this.style.background='transparent'">
                            <td style="padding: 14px; font-size: 13px; color: var(--text-secondary); font-weight: 600;">${index + 1}</td>
                            <td style="padding: 14px; font-size: 13px; color: var(--text-primary); font-weight: 600;">${reg.student ? reg.student.name : 'N/A'}</td>
                            <td style="padding: 14px; font-size: 13px; color: var(--text-secondary);">${reg.student ? reg.student.student_id : 'N/A'}</td>
                            <td style="padding: 14px; font-size: 13px; color: var(--text-secondary);">${reg.student ? reg.student.course : 'N/A'}</td>
                            <td style="padding: 14px; text-align: center;">${statusBadge}</td>
                        </tr>
                    `;
                }).join('') : `
                    <tr>
                        <td colspan="5" style="padding: 40px; text-align: center; color: var(--text-secondary); font-size: 14px;">
                            <div style="font-size: 48px; margin-bottom: 16px;">👥</div>
                            <div>No registrations yet</div>
                        </td>
                    </tr>
                `;
                
                const attendanceCount = registrations.filter(r => r.status === 'attended' || r.checked_in_at || r.attendance_id).length;
                const attendanceRate = registrations.length > 0 ? Math.round((attendanceCount / registrations.length) * 100) : 0;
                
                modalContent.innerHTML = `
                    <style>
                        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
                        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
                    </style>
                    <div style="background: linear-gradient(135deg, #991b1b, #b91c1c); padding: 24px; border-radius: 16px 16px 0 0;">
                        <h3 style="margin: 0; color: white; font-size: 24px; font-weight: 700;">👥 Event Registrations</h3>
                        <p style="margin: 8px 0 0 0; color: rgba(255,255,255,0.9); font-size: 14px;">${event.title || 'Event'}</p>
                    </div>
                    
                    <div style="padding: 28px;">
                        <!-- Stats Summary -->
                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 24px;">
                            <div style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(37, 99, 235, 0.05)); padding: 16px; border-radius: 12px; border-left: 4px solid #3b82f6;">
                                <div style="font-size: 11px; color: var(--text-secondary); font-weight: 700; margin-bottom: 4px; letter-spacing: 0.5px;">TOTAL REGISTERED</div>
                                <div style="font-size: 28px; font-weight: 700; color: #3b82f6;">${registrations.length}</div>
                            </div>
                            <div style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.05)); padding: 16px; border-radius: 12px; border-left: 4px solid #10b981;">
                                <div style="font-size: 11px; color: var(--text-secondary); font-weight: 700; margin-bottom: 4px; letter-spacing: 0.5px;">ATTENDED</div>
                                <div style="font-size: 28px; font-weight: 700; color: #10b981;">${attendanceCount}</div>
                            </div>
                            <div style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(217, 119, 6, 0.05)); padding: 16px; border-radius: 12px; border-left: 4px solid #f59e0b;">
                                <div style="font-size: 11px; color: var(--text-secondary); font-weight: 700; margin-bottom: 4px; letter-spacing: 0.5px;">ATTENDANCE RATE</div>
                                <div style="font-size: 28px; font-weight: 700; color: #f59e0b;">${attendanceRate}%</div>
                            </div>
                        </div>
                        
                        <!-- Registrations Table -->
                        <div style="background: var(--bg-primary); border-radius: 12px; overflow: hidden; border: 1px solid var(--border-color);">
                            <table style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr style="background: var(--bg-secondary); border-bottom: 2px solid var(--border-color);">
                                        <th style="padding: 14px; text-align: left; font-size: 12px; color: var(--text-secondary); font-weight: 700; letter-spacing: 0.5px;">#</th>
                                        <th style="padding: 14px; text-align: left; font-size: 12px; color: var(--text-secondary); font-weight: 700; letter-spacing: 0.5px;">NAME</th>
                                        <th style="padding: 14px; text-align: left; font-size: 12px; color: var(--text-secondary); font-weight: 700; letter-spacing: 0.5px;">STUDENT ID</th>
                                        <th style="padding: 14px; text-align: left; font-size: 12px; color: var(--text-secondary); font-weight: 700; letter-spacing: 0.5px;">COURSE</th>
                                        <th style="padding: 14px; text-align: center; font-size: 12px; color: var(--text-secondary); font-weight: 700; letter-spacing: 0.5px;">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${registrationRows}
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px;">
                            <button id="closeRegistrationsModal" style="
                                background: linear-gradient(135deg, #991b1b, #b91c1c); color: white; border: none; 
                                padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; 
                                transition: all 0.2s ease; font-size: 14px;
                            " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(153,27,27,0.3)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                                Close
                            </button>
                        </div>
                    </div>
                `;
                
                modal.appendChild(modalContent);
                document.body.appendChild(modal);
                
                // Add close button event listener
                document.getElementById('closeRegistrationsModal').addEventListener('click', function() {
                    modal.remove();
                });
                
                // Close modal when clicking outside
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        modal.remove();
                    }
                });
                
            } catch (error) {
                console.error('Error loading registrations:', error);
                showErrorModal('Error', 'Failed to load registrations. Please try again.');
            }
        }

        // Show download participant list modal
        async function showDownloadParticipantList() {
            try {
                // Fetch all events
                const response = await fetch('/organizer/api/events/my-events');
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: Failed to load events`);
                }
                
                const data = await response.json();
                const events = data.events || [];
                
                // Create modal
                const modal = document.createElement('div');
                modal.style.cssText = `
                    position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                    background: rgba(0,0,0,0.7); display: flex; align-items: center; 
                    justify-content: center; z-index: 10000; animation: fadeIn 0.2s ease;
                `;
                
                const modalContent = document.createElement('div');
                modalContent.style.cssText = `
                    background: var(--bg-secondary); padding: 0; border-radius: 16px; 
                    max-width: 700px; width: 90%; max-height: 80vh; overflow: auto;
                    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                    border: 1px solid var(--border-color);
                    animation: slideUp 0.3s ease;
                `;
                
                const eventOptions = events.length > 0 ? events.map(event => {
                    const eventDate = new Date(event.event_date);
                    const dateStr = eventDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                    
                    return `
                        <div onclick="downloadParticipantList(${event.id}, '${event.title.replace(/'/g, "\\'")}', this)" 
                             style="padding: 16px; background: var(--bg-primary); border-radius: 8px; margin-bottom: 12px; cursor: pointer; border: 2px solid transparent; transition: all 0.2s ease;"
                             onmouseover="this.style.borderColor='#991b1b'; this.style.background='var(--bg-secondary)'"
                             onmouseout="this.style.borderColor='transparent'; this.style.background='var(--bg-primary)'">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px;">${event.title}</div>
                                    <div style="font-size: 13px; color: var(--text-secondary);">
                                        📅 ${dateStr} • 📍 ${event.location || 'TBA'} • 👥 ${event.registrations_count || 0} registered
                                    </div>
                                </div>
                                <div style="color: #991b1b; font-weight: 700; font-size: 18px;">→</div>
                            </div>
                        </div>
                    `;
                }).join('') : `
                    <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
                        <div style="font-size: 48px; margin-bottom: 16px;">📅</div>
                        <div>No events found</div>
                    </div>
                `;
                
                modalContent.innerHTML = `
                    <div style="background: linear-gradient(135deg, #991b1b, #b91c1c); padding: 24px; border-radius: 16px 16px 0 0;">
                        <h3 style="margin: 0; color: white; font-size: 22px; font-weight: 700;">📄 Download Participant List</h3>
                        <p style="margin: 8px 0 0 0; color: rgba(255,255,255,0.9); font-size: 14px;">Select an event to download the attendance list</p>
                    </div>
                    
                    <div style="padding: 24px;">
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; color: var(--text-primary); font-weight: 600; margin-bottom: 12px; font-size: 14px;">
                                Select Event
                            </label>
                            <div style="max-height: 400px; overflow-y: auto;">
                                ${eventOptions}
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 12px; justify-content: flex-end;">
                            <button onclick="closeDownloadModal()" 
                                style="
                                    background: var(--bg-primary); 
                                    color: var(--text-primary); 
                                    border: 2px solid var(--border-color); 
                                    padding: 12px 24px; 
                                    border-radius: 8px; 
                                    font-weight: 600; 
                                    cursor: pointer; 
                                    transition: all 0.2s ease; 
                                    font-size: 14px;
                                " 
                                onmouseover="this.style.background='var(--bg-secondary)'" 
                                onmouseout="this.style.background='var(--bg-primary)'">
                                Cancel
                            </button>
                        </div>
                    </div>
                `;
                
                modal.appendChild(modalContent);
                document.body.appendChild(modal);
                
                // Close modal when clicking outside
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        modal.remove();
                    }
                });
                
            } catch (error) {
                console.error('Error loading events:', error);
                showErrorModal('Error', 'Failed to load events. Please try again.');
            }
        }
        
        // Close download modal
        function closeDownloadModal() {
            const modal = document.querySelector('div[style*="position: fixed"]');
            if (modal) modal.remove();
        }
        
        // Download participant list for specific event
        async function downloadParticipantList(eventId, eventTitle, element) {
            // Visual feedback
            element.style.opacity = '0.6';
            element.style.pointerEvents = 'none';
            
            try {
                const response = await fetch(`/organizer/api/events/${eventId}/registrations`);
                const data = await response.json();
                const registrations = data.registrations || [];
                
                // Filter only attended participants
                const attendedParticipants = registrations.filter(r => 
                    r.status === 'attended' || r.checked_in_at || r.attendance_id
                );
                
                if (attendedParticipants.length === 0) {
                    alert('ℹ️ No participants have attended this event yet.');
                    element.style.opacity = '1';
                    element.style.pointerEvents = 'auto';
                    return;
                }
                
                // Get event details
                const event = data.event || {};
                const eventDate = event.event_date ? new Date(event.event_date).toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                }) : 'N/A';
                
                // Create PDF using jsPDF
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF();
                
                // Add header
                doc.setFillColor(153, 27, 27); // #991b1b
                doc.rect(0, 0, 210, 35, 'F');
                
                doc.setTextColor(255, 255, 255);
                doc.setFontSize(20);
                doc.setFont(undefined, 'bold');
                doc.text('Event Horizon', 105, 15, { align: 'center' });
                
                doc.setFontSize(12);
                doc.setFont(undefined, 'normal');
                doc.text('Attendance Report', 105, 25, { align: 'center' });
                
                // Event details
                doc.setTextColor(0, 0, 0);
                doc.setFontSize(14);
                doc.setFont(undefined, 'bold');
                doc.text('Event: ' + eventTitle, 14, 45);
                
                doc.setFontSize(10);
                doc.setFont(undefined, 'normal');
                doc.text('Date: ' + eventDate, 14, 52);
                doc.text('Location: ' + (event.location || 'N/A'), 14, 57);
                doc.text('Total Attendance: ' + attendedParticipants.length + ' participants', 14, 62);
                doc.text('Generated: ' + new Date().toLocaleString(), 14, 67);
                
                // Prepare table data
                const tableData = attendedParticipants.map((reg, index) => {
                    const name = reg.student ? reg.student.name : 'N/A';
                    const studentId = reg.student ? reg.student.student_id : 'N/A';
                    const course = reg.student ? reg.student.course : 'N/A';
                    
                    // Get check-in time from attendance relationship
                    let checkInTime = 'N/A';
                    if (reg.attendance && reg.attendance.checked_in_at) {
                        checkInTime = new Date(reg.attendance.checked_in_at).toLocaleTimeString('en-US', {
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                    }
                    
                    return [index + 1, name, studentId, course, checkInTime];
                });
                
                // Add table
                doc.autoTable({
                    startY: 75,
                    head: [['#', 'Name', 'Student ID', 'Course', 'Check-in Time']],
                    body: tableData,
                    theme: 'striped',
                    headStyles: {
                        fillColor: [153, 27, 27],
                        textColor: 255,
                        fontStyle: 'bold',
                        fontSize: 10
                    },
                    styles: {
                        fontSize: 9,
                        cellPadding: 5,
                    },
                    columnStyles: {
                        0: { cellWidth: 15, halign: 'center' },
                        1: { cellWidth: 50 },
                        2: { cellWidth: 40 },
                        3: { cellWidth: 35, halign: 'center' },
                        4: { cellWidth: 35, halign: 'center' }
                    },
                    alternateRowStyles: {
                        fillColor: [245, 245, 245]
                    },
                    margin: { top: 75, left: 14, right: 14 }
                });
                
                // Add footer
                const pageCount = doc.internal.getNumberOfPages();
                for (let i = 1; i <= pageCount; i++) {
                    doc.setPage(i);
                    doc.setFontSize(8);
                    doc.setTextColor(100);
                    doc.text(
                        'Page ' + i + ' of ' + pageCount,
                        doc.internal.pageSize.getWidth() / 2,
                        doc.internal.pageSize.getHeight() - 10,
                        { align: 'center' }
                    );
                }
                
                // Save PDF
                const sanitizedTitle = eventTitle.replace(/[^a-z0-9]/gi, '_').toLowerCase();
                const date = new Date().toISOString().split('T')[0];
                doc.save(`${sanitizedTitle}_attendance_${date}.pdf`);
                
                // Show success notification
                showNotification(`✅ Downloaded ${attendedParticipants.length} participants for "${eventTitle}"`, 'success');
                
                // Close modal after short delay
                setTimeout(() => {
                    closeDownloadModal();
                }, 1000);
                
            } catch (error) {
                console.error('Error downloading participant list:', error);
                alert('❌ Error downloading participant list. Please try again.');
                element.style.opacity = '1';
                element.style.pointerEvents = 'auto';
            }
        }

        // Create new event
        async function createNewEvent() {
            const title = document.getElementById('newEventTitle').value;
            const description = document.getElementById('newEventDescription').value;
            const date = document.getElementById('newEventDate').value;
            const time = document.getElementById('newEventTime').value;
            const venue = document.getElementById('newEventVenue').value;

            if (!title || !date || !time || !venue) {
                await showAlert('Validation Error', 'Please fill in all required fields');
                return;
            }

            try {
                const response = await fetch('/organizer/api/events', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        title: title,
                        description: description,
                        event_date: date,
                        start_time: time,
                        location: venue
                    })
                });

                const data = await response.json();

                if (data.success) {
                    alert('Event created successfully!');
                    // Clear form
                    document.getElementById('newEventTitle').value = '';
                    document.getElementById('newEventDescription').value = '';
                    document.getElementById('newEventDate').value = '';
                    document.getElementById('newEventTime').value = '';
                    document.getElementById('newEventVenue').value = '';
                    
                    // Reload events
                    loadOrganizerStats();
                    loadMyEvents();
                    loadAllEvents();
                } else {
                    alert('Error creating event: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error creating event:', error);
                alert('Failed to create event. Please try again.');
            }
        }
    </script>
</body>
</html>