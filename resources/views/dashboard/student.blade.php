<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Dashboard - Event Horizon</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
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
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .task-content {
            flex: 1;
        }

        .task-title {
            font-weight: 500;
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
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            color: #991b1b;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            border: 1px solid #fecaca;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        
        .priority-high:hover {
            transform: scale(1.05);
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.2);
        }

        .priority-normal {
            background: linear-gradient(135deg, #991b1b, #b91c1c);
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 6px rgba(153, 27, 27, 0.3);
            transition: all 0.3s ease;
        }
        
        .priority-normal:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(153, 27, 27, 0.4);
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
                            <a href="#" class="nav-link" onclick="showPage('registration')">
                                <svg class="nav-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Registration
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
                            <a href="#" class="nav-link" onclick="showPage('attendance')">
                                <svg class="nav-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Attendance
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
                            <h3>{{ Auth::guard('student')->user()->name }}</h3>
                            <p>Student</p>
                        </div>
                        <div class="user-avatar" id="headerAvatar" style="{{ Auth::guard('student')->user()->profile_image ? 'background-image: url(/storage/' . Auth::guard('student')->user()->profile_image . '); background-size: cover; background-position: center;' : '' }}">
                            <span id="headerInitials" style="{{ Auth::guard('student')->user()->profile_image ? 'display: none;' : '' }}">{{ strtoupper(substr(Auth::guard('student')->user()->name, 0, 2)) }}</span>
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
                        Welcome, {{ Auth::guard('student')->user()->name }}!
                    </div>

                    <!-- Stats Cards -->
                    <div class="stats-grid">
                        <div class="stat-card fade-in-stagger hover-lift" style="background: linear-gradient(135deg, rgba(153, 27, 27, 0.1), rgba(185, 28, 28, 0.05)); border-left: 4px solid #991b1b;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <div>
                                    <div class="stat-header">TOTAL EVENTS</div>
                                    <div class="stat-value" id="totalEventsCount">-</div>
                                </div>
                                <div style="width: 48px; height: 48px; background: rgba(153, 27, 27, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">📅</div>
                            </div>
                        </div>
                        <div class="stat-card fade-in-stagger hover-lift" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.05)); border-left: 4px solid #10b981;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <div>
                                    <div class="stat-header">REGISTERED</div>
                                    <div class="stat-value" id="registeredCount">-</div>
                                </div>
                                <div style="width: 48px; height: 48px; background: rgba(16, 185, 129, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">✅</div>
                            </div>
                        </div>
                    </div>                    <!-- Content Grid -->
                    <div class="content-grid">
                        <!-- Today's Events -->
                        <div class="card animate-slideInLeft hover-lift">
                            <div class="card-header">
                                <h2 class="card-title">My Registered Events</h2>
                            </div>
                            <div class="card-content" id="todayEventsContainer">
                                <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
                                    <p>Loading events...</p>
                                </div>
                            </div>
                        </div>

                        <!-- Tasks -->
                        <div style="display: flex; flex-direction: column; gap: 24px;">
                            <!-- Upcoming Events -->
                            <div class="card animate-slideInRight hover-lift">
                                <div class="card-header">
                                    <h2 class="card-title">Upcoming Events</h2>
                                    <div style="color: var(--text-secondary); font-size: 12px; text-transform: uppercase; font-weight: 600; transition: color 0.3s ease;">AVAILABLE</div>
                                </div>
                                <div class="card-content" id="upcomingEventsContainer">
                                    <div style="text-align: center; padding: 20px; color: var(--text-secondary);">
                                        <p>Loading upcoming events...</p>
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
                                    <span id="profileInitials">{{ strtoupper(substr(Auth::guard('student')->user()->name, 0, 2)) }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div style="padding: 80px 40px 40px; text-align: center;">
                            <h2 style="font-size: 28px; font-weight: 700; color: var(--text-primary); margin-bottom: 8px; transition: color 0.3s ease; word-wrap: break-word;">
                                {{ Auth::guard('student')->user()->name }}
                            </h2>
                            <p style="color: var(--text-secondary); margin-bottom: 8px; transition: color 0.3s ease; word-wrap: break-word; overflow-wrap: break-word;">{{ Auth::guard('student')->user()->email }}</p>
                            <p style="color: var(--text-secondary); margin-bottom: 8px; transition: color 0.3s ease; word-wrap: break-word;">{{ Auth::guard('student')->user()->course }}</p>
                            <p style="color: var(--text-secondary); margin-bottom: 32px; transition: color 0.3s ease;">Year {{ Auth::guard('student')->user()->year_level }} • {{ Auth::guard('student')->user()->student_id }}</p>
                            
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
                                    <div style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">{{ Auth::guard('student')->user()->name }}</div>
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">COURSE</label>
                                    <div style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">{{ Auth::guard('student')->user()->course }}</div>
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">YEAR LEVEL</label>
                                    <div style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">{{ Auth::guard('student')->user()->year_level }}</div>
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">ORG</label>
                                    <div class="field-display" style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">{{ Auth::guard('student')->user()->organization ?? 'ISITE' }}</div>
                                    <input type="text" class="field-edit" value="{{ Auth::guard('student')->user()->organization ?? 'ISITE' }}" style="display: none; width: 100%; padding: 8px; border: 2px solid #e2e8f0; border-radius: 6px; font-weight: 500;" />
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">NICKNAME</label>
                                    <div class="field-display" style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">{{ Auth::guard('student')->user()->nickname ?? 'Huan' }}</div>
                                    <input type="text" class="field-edit" value="{{ Auth::guard('student')->user()->nickname ?? 'Huan' }}" style="display: none; width: 100%; padding: 8px; border: 2px solid #e2e8f0; border-radius: 6px; font-weight: 500;" />
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">DATE OF BIRTH</label>
                                    <div class="field-display" style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">
                                        @if(Auth::guard('student')->user()->date_of_birth)
                                            {{ Auth::guard('student')->user()->date_of_birth instanceof \Carbon\Carbon ? Auth::guard('student')->user()->date_of_birth->format('m/d/Y') : \Carbon\Carbon::parse(Auth::guard('student')->user()->date_of_birth)->format('m/d/Y') }}
                                        @else
                                            01/01/2001
                                        @endif
                                    </div>
                                    <input type="date" class="field-edit" value="{{ Auth::guard('student')->user()->date_of_birth ?? '2001-01-01' }}" min="1950-01-01" max="{{ date('Y-m-d') }}" style="display: none; width: 100%; padding: 8px; border: 2px solid #e2e8f0; border-radius: 6px; font-weight: 500;" required />
                                </div>
                            </div>

                            <h3 style="font-size: 18px; font-weight: 700; color: var(--text-primary); margin-bottom: 24px; transition: color 0.3s ease;">Contact</h3>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px;">
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">EMAIL</label>
                                    <div class="field-display" style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">{{ Auth::guard('student')->user()->email }}</div>
                                    <input type="email" class="field-edit" value="{{ Auth::guard('student')->user()->email }}" style="display: none; width: 100%; padding: 8px; border: 2px solid #e2e8f0; border-radius: 6px; font-weight: 500;" required />
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">POSTAL ADDRESS</label>
                                    <div class="field-display" style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">{!! Auth::guard('student')->user()->postal_address ? nl2br(e(Auth::guard('student')->user()->postal_address)) : '3022 Santa Maria<br>Cayombo<br>Bulacan' !!}</div>
                                    <textarea class="field-edit" style="display: none; width: 100%; padding: 8px; border: 2px solid #e2e8f0; border-radius: 6px; font-weight: 500; min-height: 80px; resize: vertical;" maxlength="200" required>{{ Auth::guard('student')->user()->postal_address ?? "3022 Santa Maria\nCayombo\nBulacan" }}</textarea>
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: var(--text-secondary); font-weight: 600; transition: color 0.3s ease;">MOBILE NUMBER</label>
                                    <div class="field-display" style="color: var(--text-primary); font-weight: 500; transition: color 0.3s ease;">{{ Auth::guard('student')->user()->phone }}</div>
                                    <input type="tel" class="field-edit" value="{{ Auth::guard('student')->user()->phone }}" pattern="[0-9]{10,11}" style="display: none; width: 100%; padding: 8px; border: 2px solid #e2e8f0; border-radius: 6px; font-weight: 500;" maxlength="11" required />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Registration Page -->
                <div id="registration-page" class="page hidden">
                    <div class="page-title">
                        Registration
                        <div style="font-size: 16px; font-weight: 500; margin-top: 8px; color: rgba(255, 255, 255, 0.9); transition: color 0.3s ease;">
                            Register for upcoming events and activities below.
                        </div>
                    </div>

                    <!-- Generate QR Section -->
                    <div class="card" style="margin-bottom: 24px; padding: 24px; display: flex; align-items: center; gap: 16px;">
                        <div style="width: 48px; height: 48px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                            📱
                        </div>
                        <div style="flex: 1;">
                            <h3 style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px; transition: color 0.3s ease;">Generate QR</h3>
                            <p style="color: var(--text-secondary); font-size: 14px; transition: color 0.3s ease;">Create a QR code with your selected event.</p>
                        </div>
                        <button style="padding: 12px 24px; background: #991b1b; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s ease;" onclick="generateQR()">
                            Generate
                        </button>
                    </div>

                    <!-- Event Hub -->
                    <div class="card">
                        <div style="padding: 24px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: border-color 0.3s ease;" onclick="toggleEventHub()">
                            <div>
                                <h3 style="font-size: 20px; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 12px; transition: color 0.3s ease;">
                                    Event Hub
                                    <span id="eventHubArrow" style="color: #991b1b; font-size: 24px; transition: transform 0.3s ease;">▼</span>
                                </h3>
                                <p style="color: var(--text-secondary); font-size: 14px; margin-top: 4px; transition: color 0.3s ease;">Browse upcoming events</p>
                            </div>
                        </div>
                        
                        <div id="eventHubContent" style="display: none;">
                            <div style="padding: 24px;" id="eventHubEventsContainer">
                                <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
                                    <p>Loading events...</p>
                                </div>
                            </div>
                            
                            <div style="padding: 0 24px 24px; display: flex; gap: 12px;">
                                <button onclick="registerForSelectedEvent()" id="registerBtn" style="
                                    flex: 1;
                                    padding: 12px 24px;
                                    background: linear-gradient(135deg, #991b1b, #b91c1c);
                                    color: white;
                                    border: none;
                                    border-radius: 8px;
                                    font-weight: 600;
                                    cursor: pointer;
                                    transition: all 0.2s ease;
                                ">Register for Event</button>
                            </div>
                        </div>
                    </div>

                    <!-- Guidelines Section -->
                    <div class="card" style="margin-top: 24px; padding: 24px; display: flex; align-items: center; gap: 16px;">
                        <div style="width: 48px; height: 48px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            📋
                        </div>
                        <div style="flex: 1;">
                            <h3 style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px; transition: color 0.3s ease;">Registration Guidelines</h3>
                            <p style="color: var(--text-secondary); font-size: 14px; transition: color 0.3s ease;">Read instruction on how to register your courses</p>
                        </div>
                        <button onclick="showRegistrationGuidelines()" style="padding: 8px 16px; background: #991b1b; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">→</button>
                    </div>

                    <div class="card" style="margin-top: 24px; padding: 24px; display: flex; align-items: center; gap: 16px;">
                        <div style="width: 48px; height: 48px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            📄
                        </div>
                        <div style="flex: 1;">
                            <h3 style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px; transition: color 0.3s ease;">Get Registration Slip</h3>
                            <p style="color: var(--text-secondary); font-size: 14px; transition: color 0.3s ease;">Download course registration slip</p>
                        </div>
                        <button onclick="showRegistrationSlipModal()" style="padding: 8px 16px; background: #991b1b; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">→</button>
                    </div>

                    <div class="card" style="margin-top: 24px; padding: 24px; display: flex; align-items: center; gap: 16px;">
                        <div style="width: 48px; height: 48px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            📚
                        </div>
                        <div style="flex: 1;">
                            <h3 style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px; transition: color 0.3s ease;">Previous Registrations</h3>
                            <p style="color: var(--text-secondary); font-size: 14px; transition: color 0.3s ease;">View past course registrations</p>
                        </div>
                        <button onclick="showPreviousRegistrations()" style="padding: 8px 16px; background: #991b1b; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">→</button>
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

                <!-- Attendance Page -->
                <div id="attendance-page" class="page hidden">
                    <div class="attendance-header" style="
                        background: linear-gradient(135deg, #991b1b, #b91c1c);
                        padding: 40px;
                        border-radius: 16px;
                        margin-bottom: 32px;
                        color: white;
                    ">
                        <h1 style="margin: 0; font-size: 32px; font-weight: 700;">Attendance</h1>
                        <p style="margin: 8px 0 0 0; opacity: 0.9;">Review your check-ins and leave requests.</p>
                    </div>

                    <div class="attendance-content">
                        <div class="attendance-section" style="margin-bottom: 32px;">
                            <h2 style="color: var(--text-primary); margin-bottom: 20px; font-size: 20px;">Attendance</h2>
                            
                            <!-- Event Attendance List -->
                            <div class="attendance-events" id="attendanceList">
                                <h3 style="color: var(--text-primary); margin-bottom: 16px; font-size: 18px;" id="currentDateDisplay"></h3>
                                <!-- Attendance items will be loaded here dynamically -->
                            </div>
                        </div>
                        
                        <!-- Requested Leave Section -->
                        <div class="leave-requests-section" style="margin-bottom: 32px;">
                            <h2 style="color: #991b1b; margin-bottom: 20px; font-size: 20px; font-weight: 700;">Requested Leave</h2>
                            <div id="absencesList">
                                <!-- Absence requests will be loaded here dynamically -->
                            </div>
                        </div>
                        
                        <!-- Apply Absent Form -->
                        <div class="apply-absent-section">
                            <h2 style="color: #991b1b; margin-bottom: 20px; font-size: 20px; font-weight: 700;">Apply Absent</h2>
                            
                            <div style="
                                background: var(--bg-secondary);
                                border-radius: 12px;
                                padding: 24px;
                                border: 1px solid var(--border-color);
                            ">
                                <form id="absentForm" onsubmit="submitAbsentRequest(event)">
                                    <div class="form-group" style="margin-bottom: 20px;">
                                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-primary);">Start Date</label>
                                        <input type="date" id="startDate" style="
                                            width: 100%;
                                            padding: 12px;
                                            border: 1px solid var(--border-color);
                                            border-radius: 8px;
                                            background: var(--bg-primary);
                                            color: var(--text-primary);
                                            font-size: 14px;
                                        " />
                                    </div>
                                    
                                    <div class="form-group" style="margin-bottom: 20px;">
                                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-primary);">End Date</label>
                                        <input type="date" id="endDate" style="
                                            width: 100%;
                                            padding: 12px;
                                            border: 1px solid var(--border-color);
                                            border-radius: 8px;
                                            background: var(--bg-primary);
                                            color: var(--text-primary);
                                            font-size: 14px;
                                        " />
                                    </div>
                                    
                                    <div class="form-group" style="margin-bottom: 24px;">
                                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-primary);">Reason for Absent</label>
                                        <textarea id="reason" placeholder="Enter reason for leave..." style="
                                            width: 100%;
                                            padding: 12px;
                                            border: 1px solid var(--border-color);
                                            border-radius: 8px;
                                            background: var(--bg-primary);
                                            color: var(--text-primary);
                                            font-size: 14px;
                                            min-height: 100px;
                                            resize: vertical;
                                        "></textarea>
                                    </div>
                                    
                                    <button type="submit" style="
                                        background: linear-gradient(135deg, #991b1b, #b91c1c);
                                        color: white;
                                        padding: 12px 32px;
                                        border: none;
                                        border-radius: 8px;
                                        font-weight: 600;
                                        cursor: pointer;
                                        width: 100%;
                                        font-size: 16px;
                                        transition: transform 0.2s ease;
                                    " onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">Submit Request</button>
                                </form>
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
                                <img src="{{ asset('img/Winn.png') }}" alt="Winn Jashmir Sandiko" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <h3 style="margin: 0 0 8px 0; color: var(--text-primary); font-size: 20px;">Winn Jashmir Sandiko</h3>
                            <p style="color: #991b1b; font-weight: 600; margin: 0 0 12px 0;">Project Manager</p>
                            <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Leading the development and vision of Event Horizon platform.</p>
                        </div>

                        <!-- Team Member 2 -->
                        <div style="background: var(--bg-secondary); border-radius: 16px; padding: 24px; text-align: center; border: 1px solid var(--border-color); transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 16px; border: 3px solid #3b82f6;">
                                <img src="{{ asset('img/Yve (1).png') }}" alt="Yvonne Denise Penamante" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <h3 style="margin: 0 0 8px 0; color: var(--text-primary); font-size: 20px;">Yvonne Denise Penamante</h3>
                            <p style="color: #3b82f6; font-weight: 600; margin: 0 0 12px 0;">Backend Developer</p>
                            <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Building robust and scalable features for seamless event management.</p>
                        </div>

                        <!-- Team Member 3 -->
                        <div style="background: var(--bg-secondary); border-radius: 16px; padding: 24px; text-align: center; border: 1px solid var(--border-color); transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 16px; border: 3px solid #10b981;">
                                <img src="{{ asset('img/Kal.jpg') }}" alt="Alexa Khalie Ganit" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <h3 style="margin: 0 0 8px 0; color: var(--text-primary); font-size: 20px;">Alexa Khalie Ganit</h3>
                            <p style="color: #10b981; font-weight: 600; margin: 0 0 12px 0;">Frontend Developer</p>
                            <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Crafting intuitive and beautiful user experiences.</p>
                        </div>

                        <!-- Team Member 4 -->
                        <div style="background: var(--bg-secondary); border-radius: 16px; padding: 24px; text-align: center; border: 1px solid var(--border-color); transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 16px; border: 3px solid #f59e0b;">
                                <img src="{{ asset('img/Tina.jpg') }}" alt="Christina Malihan" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <h3 style="margin: 0 0 8px 0; color: var(--text-primary); font-size: 20px;">Christina Malihan</h3>
                            <p style="color: #f59e0b; font-weight: 600; margin: 0 0 12px 0;">QA Engineer</p>
                            <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Maintaining quality standards and testing workflows.</p>
                        </div>

                        <!-- Team Member 5 -->
                        <div style="background: var(--bg-secondary); border-radius: 16px; padding: 24px; text-align: center; border: 1px solid var(--border-color); transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 16px; border: 3px solid #8b5cf6;">
                                <img src="{{ asset('img/Dan.jpg') }}" alt="Danna Abegail Salvador" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <h3 style="margin: 0 0 8px 0; color: var(--text-primary); font-size: 20px;">Danna Abegail Salvador</h3>
                            <p style="color: #8b5cf6; font-weight: 600; margin: 0 0 12px 0;">Frontend Developer</p>
                            <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">Crafting intuitive and beautiful user experiences.</p>
                        </div>

                        <!-- Team Member 6 -->
                        <div style="background: var(--bg-secondary); border-radius: 16px; padding: 24px; text-align: center; border: 1px solid var(--border-color); transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto 16px; border: 3px solid #ec4899;">
                                <img src="{{ asset('img/Abi.jpg') }}" alt="Abigael Mendoza" style="width: 100%; height: 100%; object-fit: cover;">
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
                        <p style="margin: 8px 0 0 0; opacity: 0.9;">Share feedback, suggestions, and connect with fellow attendees</p>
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
                'registration': 'Registration',
                'timetable': 'Timetable',
                'attendance': 'Attendance',
                'forums': 'Community Forum'
            };
            document.getElementById('page-title').textContent = titles[pageId] || 'Event Horizon';

            // Load page-specific data
            if (pageId === 'timetable') {
                loadTimetableEvents();
            }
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

        // Event registration functionality
        function toggleEventHub() {
            const content = document.getElementById('eventHubContent');
            const arrow = document.getElementById('eventHubArrow');
            
            if (content.style.display === 'none' || content.style.display === '') {
                content.style.display = 'block';
                arrow.textContent = '▲';
                arrow.style.transform = 'rotate(180deg)';
                
                // Load events when opening
                loadAvailableEvents();
            } else {
                content.style.display = 'none';
                arrow.textContent = '▼';
                arrow.style.transform = 'rotate(0deg)';
            }
        }

        // Load available events for registration
        async function loadAvailableEvents() {
            try {
                const response = await fetch('/student/api/events');
                const data = await response.json();
                const events = data.events || data || [];
                
                const container = document.getElementById('eventHubEventsContainer');
                
                if (!events || events.length === 0) {
                    container.innerHTML = `
                        <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
                            <div style="font-size: 48px; margin-bottom: 16px;">📅</div>
                            <h3 style="color: var(--text-primary); margin-bottom: 8px;">No Events Available</h3>
                            <p>Check back later for new events!</p>
                        </div>
                    `;
                    return;
                }
                
                container.innerHTML = events.map((event, index) => {
                    const eventDate = new Date(event.event_date);
                    const timeStr = event.start_time ? event.start_time.substring(0, 5) : 'TBA';
                    const endTimeStr = event.end_time ? ' - ' + event.end_time.substring(0, 5) : '';
                    
                    return `
                        <div class="event-registration-item" data-event-id="${event.id}" style="display: flex; align-items: center; padding: 20px; border: 2px solid var(--border-color); border-radius: 12px; margin-bottom: 16px; cursor: pointer; transition: all 0.2s ease; background: var(--bg-secondary);" onclick="toggleEventSelection(this)">
                            <div style="margin-right: 20px;">
                                <input type="radio" name="selected_event" value="${event.id}" style="width: 18px; height: 18px; accent-color: #991b1b;">
                            </div>
                            <div style="flex: 1;">
                                <h4 style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px; transition: color 0.3s ease;">${event.title}</h4>
                                <p style="color: var(--text-secondary); font-size: 14px; margin-bottom: 4px; transition: color 0.3s ease;">${event.description || 'No description available'}</p>
                                <p style="color: #991b1b; font-size: 14px; font-weight: 500;">📅 ${eventDate.toLocaleDateString()} @ ${timeStr}${endTimeStr}</p>
                                <p style="color: var(--text-secondary); font-size: 13px; margin-top: 4px;">📍 ${event.location || 'TBA'}</p>
                            </div>
                        </div>
                    `;
                }).join('');
                
            } catch (error) {
                console.error('Error loading events:', error);
                document.getElementById('eventHubEventsContainer').innerHTML = `
                    <div style="text-align: center; padding: 20px; color: #ef4444;">
                        <p>Error loading events. Please try again.</p>
                    </div>
                `;
            }
        }

        // Register for selected event
        async function registerForSelectedEvent() {
            const selectedEvent = document.querySelector('input[name="selected_event"]:checked');
            
            if (!selectedEvent) {
                alert('Please select an event to register for.');
                return;
            }

            const eventId = selectedEvent.value;
            const eventTitle = selectedEvent.closest('.event-registration-item').querySelector('h4').textContent;
            
            const registerBtn = document.getElementById('registerBtn');
            const originalText = registerBtn.textContent;
            registerBtn.textContent = 'Registering...';
            registerBtn.disabled = true;
            
            try {
                const response = await fetch(`/student/api/events/${eventId}/register`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({})
                });
                
                const data = await response.json();
                
                if (response.ok && data.success) {
                    registerBtn.textContent = 'Registered ✓';
                    registerBtn.style.background = '#10b981';
                    showToast(`Successfully registered for: ${eventTitle}`, 'success');
                    
                    // Reload dashboard data
                    loadDashboardStats();
                    loadMyRegistrations();
                    loadUpcomingEvents();
                    
                    setTimeout(() => {
                        registerBtn.textContent = originalText;
                        registerBtn.style.background = 'linear-gradient(135deg, #991b1b, #b91c1c)';
                        registerBtn.disabled = false;
                    }, 2000);
                } else {
                    throw new Error(data.message || 'Registration failed');
                }
                
            } catch (error) {
                console.error('Error registering:', error);
                showErrorModal('Registration Failed', error.message);
                registerBtn.textContent = originalText;
                registerBtn.disabled = false;
            }
        }

        function toggleEventSelection(element) {
            // Remove selection from all items
            const allItems = document.querySelectorAll('.event-registration-item');
            allItems.forEach(item => {
                item.classList.remove('selected');
                // Use CSS variables for proper dark mode support
                item.style.borderColor = 'var(--border-color)';
                item.style.background = 'var(--bg-secondary)';
                const radio = item.querySelector('input[type="radio"]');
                radio.checked = false;
            });

            // Select clicked item
            element.classList.add('selected');
            element.style.borderColor = '#991b1b';
            element.style.background = 'rgba(153, 27, 27, 0.05)';
            const radio = element.querySelector('input[type="radio"]');
            radio.checked = true;
        }

        function registerForEvent() {
            const selectedEvent = document.querySelector('input[name="selected_event"]:checked');
            
            if (!selectedEvent) {
                alert('Please select an event to register for.');
                return;
            }

            const eventName = selectedEvent.closest('.event-registration-item').querySelector('h4').textContent;
            
            // Here you would typically send the registration to your Laravel backend
            // For now, we'll show a success message
            alert(`Successfully registered for: ${eventName}`);
            
            // Optional: Add visual feedback
            const registerBtn = document.getElementById('registerBtn');
            const originalText = registerBtn.textContent;
            registerBtn.textContent = 'Registering...';
            registerBtn.style.background = '#10b981';
            
            setTimeout(() => {
                registerBtn.textContent = 'Registered ✓';
                setTimeout(() => {
                    registerBtn.textContent = originalText;
                    registerBtn.style.background = '#991b1b';
                }, 2000);
            }, 1000);
        }

        async function generateQR() {
            const studentName = "{{ Auth::guard('student')->user()->name }}";
            const studentCourse = "{{ Auth::guard('student')->user()->course }}";
            const studentId = "{{ Auth::guard('student')->user()->student_id }}";
            const yearLevel = "{{ Auth::guard('student')->user()->year_level }}";
            
            try {
                // Fetch student info to get QR token
                const infoResponse = await fetch('/student/api/qr/info');
                const studentInfo = await infoResponse.json();
                
                // Fetch QR code image as blob
                const qrResponse = await fetch('/student/api/qr/generate');
                const qrBlob = await qrResponse.blob();
                const qrDataUrl = URL.createObjectURL(qrBlob);
                
                // Create modal
                const modal = document.createElement('div');
                modal.style.cssText = `
                    position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                    background: rgba(0,0,0,0.8); display: flex; align-items: center; 
                    justify-content: center; z-index: 10000;
                `;
                
                const modalContent = document.createElement('div');
                modalContent.style.cssText = `
                    background: var(--bg-secondary); padding: 30px; border-radius: 15px; 
                    text-align: center; max-width: 500px; width: 90%;
                    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
                    border: 1px solid var(--border-color);
                `;
                
                const expiryDate = new Date(studentInfo.qr_expires_at).toLocaleDateString();
                
                modalContent.innerHTML = `
                    <h3 style="margin-bottom: 20px; color: var(--text-primary); font-size: 20px;">🎫 Attendance QR Code</h3>
                    <div style="background: var(--bg-primary); padding: 20px; border-radius: 12px; margin: 20px 0; text-align: left; font-size: 14px; border-left: 4px solid #991b1b; border: 1px solid var(--border-color);">
                        <div style="margin-bottom: 15px; font-weight: 600; color: #991b1b; font-size: 16px;">📋 Student Details:</div>
                        <div style="line-height: 1.6; color: var(--text-primary);">
                            <div style="margin: 8px 0;"><span style="font-weight: 600;">👤 Name:</span> ${studentName}</div>
                            <div style="margin: 8px 0;"><span style="font-weight: 600;">🆔 Student ID:</span> ${studentId}</div>
                            <div style="margin: 8px 0;"><span style="font-weight: 600;">🎓 Course:</span> ${studentCourse}</div>
                            <div style="margin: 8px 0;"><span style="font-weight: 600;">📚 Year:</span> ${yearLevel}</div>
                            <div style="margin: 8px 0;"><span style="font-weight: 600;">⏰ Valid Until:</span> ${expiryDate}</div>
                        </div>
                    </div>
                    <div id="qr-container" style="margin: 20px 0; display: flex; justify-content: center; background: white; padding: 20px; border-radius: 12px; border: 3px solid #991b1b;">
                        <img src="${qrDataUrl}" alt="QR Code" style="max-width: 300px; width: 100%; height: auto;">
                    </div>
                    <div style="background: var(--bg-primary); padding: 12px; border-radius: 8px; margin: 15px 0; font-size: 13px; border: 1px solid var(--border-color); color: var(--text-primary);">
                        <strong>📱 Scan Information:</strong><br>
                        This QR code contains your unique attendance token. Scan it at event check-ins for instant verification.
                    </div>
                    <div style="display: flex; gap: 12px; justify-content: center; margin-top: 15px;">
                        <button onclick="downloadQRFromModal()" style="
                            background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; padding: 12px 24px; 
                            border-radius: 8px; cursor: pointer; font-weight: 600; transition: transform 0.2s ease;
                        " onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">💾 Download</button>
                        <button onclick="this.closest('.qr-modal').remove()" style="
                            background: linear-gradient(135deg, #991b1b, #b91c1c); color: white; border: none; padding: 12px 24px; 
                            border-radius: 8px; cursor: pointer; font-weight: 600; transition: transform 0.2s ease;
                        " onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">❌ Close</button>
                    </div>
                `;
                
                modal.className = 'qr-modal';
                modal.appendChild(modalContent);
                document.body.appendChild(modal);
                
                // Close modal when clicking outside
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        modal.remove();
                    }
                });
                
            } catch (error) {
                console.error('Error generating QR code:', error);
                alert('Error generating QR code. Please try again.');
            }
        }
        
        // Function to download QR code from modal
        async function downloadQRFromModal() {
            try {
                const response = await fetch('/student/api/qr/generate');
                const blob = await response.blob();
                const url = URL.createObjectURL(blob);
                
                const link = document.createElement('a');
                link.href = url;
                link.download = 'attendance-qr-{{ Auth::guard('student')->user()->student_id }}.svg';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                URL.revokeObjectURL(url);
            } catch (error) {
                console.error('Error downloading QR:', error);
                alert('Error downloading QR code. Please try again.');
            }
        }

        // Show registration slip selection modal
        async function showRegistrationSlipModal() {
            try {
                const response = await fetch('/student/api/events/my-registrations');
                const data = await response.json();
                const registrations = data.registrations || [];
                
                if (registrations.length === 0) {
                    showErrorModal('No Registrations', 'You have not registered for any events yet.');
                    return;
                }
                
                const modal = document.createElement('div');
                modal.className = 'slip-modal';
                modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; z-index: 10000;';
                
                const modalContent = document.createElement('div');
                modalContent.style.cssText = 'background: var(--bg-secondary); padding: 0; border-radius: 16px; max-width: 700px; width: 90%; max-height: 80vh; overflow: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.3); border: 1px solid var(--border-color);';
                
                const eventOptions = registrations.map(reg => {
                    const event = reg.event;
                    const eventDate = new Date(event.event_date);
                    const dateStr = eventDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                    const regData = JSON.stringify(reg).replace(/"/g, '&quot;');
                    
                    return `
                        <div class="event-option" onclick='downloadRegistrationSlipForEvent(${regData})' 
                             style="padding: 16px; background: var(--bg-primary); border-radius: 8px; margin-bottom: 12px; cursor: pointer; border: 2px solid transparent; transition: all 0.2s ease;"
                             onmouseover="this.style.borderColor='#991b1b'; this.style.background='var(--bg-secondary)'"
                             onmouseout="this.style.borderColor='transparent'; this.style.background='var(--bg-primary)'">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px;">${event.title}</div>
                                    <div style="font-size: 13px; color: var(--text-secondary);">
                                        📅 ${dateStr} • 📍 ${event.location || 'TBA'}
                                    </div>
                                </div>
                                <div style="color: #991b1b; font-weight: 700; font-size: 18px;">📄</div>
                            </div>
                        </div>
                    `;
                }).join('');
                
                modalContent.innerHTML = `
                    <div style="background: linear-gradient(135deg, #991b1b, #b91c1c); padding: 24px; border-radius: 16px 16px 0 0;">
                        <h3 style="margin: 0; color: white; font-size: 22px; font-weight: 700;">📄 Download Registration Slip</h3>
                        <p style="margin: 8px 0 0 0; color: rgba(255,255,255,0.9); font-size: 14px;">Select an event to download your registration slip</p>
                    </div>
                    
                    <div style="padding: 24px;">
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; color: var(--text-primary); font-weight: 600; margin-bottom: 12px; font-size: 14px;">
                                Your Registered Events
                            </label>
                            <div style="max-height: 400px; overflow-y: auto;">
                                ${eventOptions}
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 12px; justify-content: flex-end;">
                            <button onclick="document.querySelector('.slip-modal').remove()" 
                                style="background: var(--bg-primary); color: var(--text-primary); border: 2px solid var(--border-color); padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s ease; font-size: 14px;"
                                onmouseover="this.style.background='var(--bg-secondary)'" 
                                onmouseout="this.style.background='var(--bg-primary)'">
                                Cancel
                            </button>
                        </div>
                    </div>
                `;
                
                modal.appendChild(modalContent);
                document.body.appendChild(modal);
                
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        modal.remove();
                    }
                });
                
            } catch (error) {
                console.error('Error loading registrations:', error);
                showErrorModal('Error', 'Failed to load your registrations. Please try again.');
            }
        }

        // Download registration slip for selected event
        function downloadRegistrationSlipForEvent(registration) {
            const slipModal = document.querySelector('.slip-modal');
            if (slipModal) slipModal.remove();
            
            try {
                const jsPDFLib = window.jspdf;
                if (!jsPDFLib) {
                    showErrorModal('Error', 'PDF library not loaded. Please refresh the page.');
                    return;
                }
                
                const doc = new jsPDFLib.jsPDF();
                const event = registration.event;
                const student = @json(Auth::guard('student')->user());
                
                const eventDate = new Date(event.event_date).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
                const startTime = event.start_time ? event.start_time.substring(0, 5) : 'TBA';
                const registrationDate = new Date(registration.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
                
                doc.setFont('helvetica');
                doc.setFillColor(153, 27, 27);
                doc.rect(0, 0, 210, 40, 'F');
                doc.setTextColor(255, 255, 255);
                doc.setFontSize(24);
                doc.setFont('helvetica', 'bold');
                doc.text('EVENT REGISTRATION SLIP', 105, 20, { align: 'center' });
                doc.setFontSize(12);
                doc.setFont('helvetica', 'normal');
                doc.text('Event Horizon Platform', 105, 30, { align: 'center' });
                doc.setTextColor(0, 0, 0);
                doc.setFontSize(10);
                doc.setFont('helvetica', 'bold');
                doc.text('Registration ID: REG-' + registration.id.toString().padStart(6, '0'), 20, 55);
                doc.setFont('helvetica', 'normal');
                doc.text('Date of Registration: ' + registrationDate, 20, 62);
                
                doc.setFontSize(14);
                doc.setFont('helvetica', 'bold');
                doc.setFillColor(153, 27, 27);
                doc.setTextColor(255, 255, 255);
                doc.rect(20, 75, 170, 8, 'F');
                doc.text('STUDENT INFORMATION', 25, 80);
                doc.setTextColor(0, 0, 0);
                doc.setFontSize(11);
                doc.setFont('helvetica', 'normal');
                
                let yPos = 92;
                doc.setFont('helvetica', 'bold');
                doc.text('Name:', 25, yPos);
                doc.setFont('helvetica', 'normal');
                doc.text(student.name, 70, yPos);
                yPos += 8;
                doc.setFont('helvetica', 'bold');
                doc.text('Student ID:', 25, yPos);
                doc.setFont('helvetica', 'normal');
                doc.text(student.student_id, 70, yPos);
                yPos += 8;
                doc.setFont('helvetica', 'bold');
                doc.text('Email:', 25, yPos);
                doc.setFont('helvetica', 'normal');
                doc.text(student.email, 70, yPos);
                yPos += 8;
                doc.setFont('helvetica', 'bold');
                doc.text('Course:', 25, yPos);
                doc.setFont('helvetica', 'normal');
                doc.text(student.course || 'N/A', 70, yPos);
                
                yPos += 20;
                doc.setFontSize(14);
                doc.setFont('helvetica', 'bold');
                doc.setFillColor(153, 27, 27);
                doc.setTextColor(255, 255, 255);
                doc.rect(20, yPos - 5, 170, 8, 'F');
                doc.text('EVENT INFORMATION', 25, yPos);
                doc.setTextColor(0, 0, 0);
                doc.setFontSize(11);
                yPos += 12;
                
                doc.setFont('helvetica', 'bold');
                doc.text('Event Title:', 25, yPos);
                doc.setFont('helvetica', 'normal');
                doc.text(event.title, 70, yPos);
                yPos += 8;
                doc.setFont('helvetica', 'bold');
                doc.text('Date:', 25, yPos);
                doc.setFont('helvetica', 'normal');
                doc.text(eventDate, 70, yPos);
                yPos += 8;
                doc.setFont('helvetica', 'bold');
                doc.text('Time:', 25, yPos);
                doc.setFont('helvetica', 'normal');
                doc.text(startTime, 70, yPos);
                yPos += 8;
                doc.setFont('helvetica', 'bold');
                doc.text('Location:', 25, yPos);
                doc.setFont('helvetica', 'normal');
                doc.text(event.location || 'TBA', 70, yPos);
                
                if (event.description) {
                    yPos += 8;
                    doc.setFont('helvetica', 'bold');
                    doc.text('Description:', 25, yPos);
                    doc.setFont('helvetica', 'normal');
                    const descLines = doc.splitTextToSize(event.description, 115);
                    doc.text(descLines, 70, yPos);
                }
                
                yPos += 20;
                doc.setFontSize(14);
                doc.setFont('helvetica', 'bold');
                let statusColor = [59, 130, 246];
                if (registration.status === 'attended') statusColor = [16, 185, 129];
                if (registration.status === 'missed') statusColor = [239, 68, 68];
                doc.setFillColor(...statusColor);
                doc.setTextColor(255, 255, 255);
                doc.rect(20, yPos - 5, 170, 8, 'F');
                doc.text('REGISTRATION STATUS', 25, yPos);
                doc.setTextColor(0, 0, 0);
                doc.setFontSize(12);
                yPos += 12;
                doc.text('Status: ' + registration.status.toUpperCase(), 25, yPos);
                
                doc.setFontSize(9);
                doc.setTextColor(100, 100, 100);
                doc.setFont('helvetica', 'italic');
                doc.text('This is an official registration slip from Event Horizon platform.', 105, 270, { align: 'center' });
                doc.text('Please present this slip at the event venue if required.', 105, 277, { align: 'center' });
                
                doc.save('Registration_Slip_' + event.title.replace(/[^a-z0-9]/gi, '_') + '.pdf');
                showToast('Registration slip downloaded successfully!', 'success');
            } catch (error) {
                console.error('Error generating PDF:', error);
                showErrorModal('Error', 'Failed to generate PDF. Please try again.');
            }
        }
        
        // Function to show Previous Registrations popup
        async function showPreviousRegistrations() {
            const modal = document.createElement('div');
            modal.style.cssText = `
                position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                background: rgba(0,0,0,0.8); display: flex; align-items: center; 
                justify-content: center; z-index: 10000; overflow-y: auto;
            `;
            
            const modalContent = document.createElement('div');
            modalContent.style.cssText = `
                background: var(--bg-secondary); padding: 40px; border-radius: 15px; 
                max-width: 900px; width: 90%; max-height: 90vh; overflow-y: auto;
                box-shadow: 0 10px 30px rgba(0,0,0,0.3); margin: 20px;
                border: 1px solid var(--border-color);
            `;
            
            // Fetch real registrations from database
            let pastRegistrations = [];
            try {
                const response = await fetch('/student/api/events/my-registrations');
                const data = await response.json();
                
                if (data.success && data.registrations) {
                    pastRegistrations = data.registrations.map(reg => {
                        const eventDate = new Date(reg.event.event_date);
                        const now = new Date();
                        let status = 'Registered';
                        if (reg.attended_at) {
                            status = 'Attended';
                        } else if (eventDate < now) {
                            status = 'Missed';
                        }
                        
                        return {
                            id: reg.id,
                            event: reg.event.title,
                            date: reg.event.event_date,
                            time: reg.event.start_time ? 
                                  (reg.event.start_time.substring(0, 5) + 
                                   (reg.event.end_time ? ' - ' + reg.event.end_time.substring(0, 5) : '')) : 
                                  'TBD',
                            venue: reg.event.location || 'TBD',
                            status: status,
                            qrGenerated: new Date(reg.created_at).toLocaleString('en-US', { 
                                year: 'numeric', month: '2-digit', day: '2-digit', 
                                hour: '2-digit', minute: '2-digit' 
                            }),
                            category: reg.event.course || 'General'
                        };
                    });
                }
            } catch (error) {
                console.error('Error fetching registrations:', error);
            }
            
            let registrationsHTML = '';
            
            pastRegistrations.forEach(reg => {
                const statusColor = reg.status === 'Attended' ? '#10b981' : 
                                   reg.status === 'Registered' ? '#3b82f6' : '#ef4444';
                const statusBg = reg.status === 'Attended' ? 'var(--status-attended-bg)' : 
                                reg.status === 'Registered' ? 'var(--status-registered-bg)' : 'var(--status-missed-bg)';
                
                registrationsHTML += `
                    <div style="
                        background: var(--bg-secondary); border: 1px solid var(--border-color);
                        border-radius: 12px; padding: 20px; margin-bottom: 16px;
                        transition: transform 0.2s ease, box-shadow 0.2s ease;
                    " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.1)'" 
                       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                        <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 15px;">
                            <div style="flex: 1;">
                                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                                    <h4 style="color: var(--text-primary); font-size: 18px; margin: 0;">${reg.event}</h4>
                                    <span style="
                                        background: ${statusBg}; color: ${statusColor};
                                        padding: 4px 12px; border-radius: 20px;
                                        font-size: 12px; font-weight: 600;
                                    ">${reg.status}</span>
                                </div>
                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-bottom: 15px;">
                                    <div>
                                        <span style="font-weight: 600; color: var(--text-secondary); font-size: 13px;">📅 Date:</span>
                                        <div style="color: var(--text-primary); font-size: 14px;">${new Date(reg.date).toLocaleDateString('en-US', {weekday: 'short', year: 'numeric', month: 'short', day: 'numeric'})}</div>
                                    </div>
                                    <div>
                                        <span style="font-weight: 600; color: var(--text-secondary); font-size: 13px;">🕐 Time:</span>
                                        <div style="color: var(--text-primary); font-size: 14px;">${reg.time}</div>
                                    </div>
                                    <div>
                                        <span style="font-weight: 600; color: var(--text-secondary); font-size: 13px;">📍 Venue:</span>
                                        <div style="color: var(--text-primary); font-size: 14px;">${reg.venue}</div>
                                    </div>
                                    <div>
                                        <span style="font-weight: 600; color: var(--text-secondary); font-size: 13px;">🏷️ Category:</span>
                                        <div style="color: var(--text-primary); font-size: 14px;">${reg.category}</div>
                                    </div>
                                </div>
                                <div style="
                                    background: var(--bg-secondary); padding: 12px; border-radius: 8px;
                                    border-left: 3px solid #991b1b; margin-bottom: 15px; border: 1px solid var(--border-color);
                                ">
                                    <span style="font-weight: 600; color: #991b1b; font-size: 13px;">📱 QR Code Generated:</span>
                                    <div style="color: var(--text-primary); font-size: 14px;">${reg.qrGenerated}</div>
                                </div>
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 10px; justify-content: flex-end;">
                            <button onclick="viewEventDetails('${reg.event}', '${reg.date}', '${reg.time}', '${reg.venue}')" style="
                                background: linear-gradient(135deg, #3b82f6, #2563eb);
                                color: white; border: none; padding: 8px 16px;
                                border-radius: 6px; cursor: pointer; font-weight: 600;
                                font-size: 13px; transition: transform 0.2s ease;
                            " onmouseover="this.style.transform='translateY(-1px)'"
                               onmouseout="this.style.transform='translateY(0)'">
                                👁️ View Details
                            </button>
                        </div>
                    </div>
                `;
            });
            
            modalContent.innerHTML = `
                <div style="text-align: center; margin-bottom: 30px;">
                    <h2 style="color: #991b1b; font-size: 24px; margin-bottom: 10px;">📚 Previous Registrations</h2>
                    <div style="width: 60px; height: 3px; background: linear-gradient(135deg, #991b1b, #b91c1c); margin: 0 auto;"></div>
                    <p style="color: var(--text-secondary); margin-top: 15px; font-size: 14px;">View your past event registrations and QR codes generated</p>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                        <span style="background: var(--status-attended-bg); color: #10b981; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">✅ Attended</span>
                        <span style="background: var(--status-registered-bg); color: #3b82f6; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">📝 Registered</span>
                        <span style="background: var(--status-missed-bg); color: #ef4444; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">❌ Missed</span>
                    </div>
                </div>
                
                <div style="max-height: 60vh; overflow-y: auto; margin-bottom: 30px;">
                    ${registrationsHTML || `
                        <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
                            <div style="font-size: 48px; margin-bottom: 16px;">📋</div>
                            <h3 style="color: var(--text-primary); margin-bottom: 8px;">No Registrations Yet</h3>
                            <p>Generate a QR code for an event to see it appear here!</p>
                        </div>
                    `}
                </div>
                
                <div style="text-align: center;">
                    <button onclick="this.closest('.registrations-modal').remove()" style="
                        background: linear-gradient(135deg, #6b7280, #4b5563); color: white; border: none; padding: 12px 32px; 
                        border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 16px; transition: transform 0.2s ease;
                    " onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">Close</button>
                </div>
            `;
            
            modal.className = 'registrations-modal';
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
        
        // Function to view event details
        function viewEventDetails(eventName, date, time, venue) {
            const modal = document.createElement('div');
            modal.style.cssText = `
                position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                background: rgba(0,0,0,0.85); display: flex; align-items: center; 
                justify-content: center; z-index: 10000; animation: fadeIn 0.3s ease;
            `;
            
            const modalContent = document.createElement('div');
            modalContent.style.cssText = `
                background: var(--bg-secondary); border-radius: 20px; 
                max-width: 600px; width: 90%; overflow: hidden;
                box-shadow: 0 20px 60px rgba(0,0,0,0.5);
                border: 1px solid var(--border-color);
                animation: slideUp 0.3s ease;
            `;
            
            const formattedDate = new Date(date).toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            modalContent.innerHTML = `
                <div style="
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    padding: 30px; text-align: center; position: relative;
                ">
                    <div style="font-size: 48px; margin-bottom: 10px;">📅</div>
                    <h2 style="color: white; margin: 0; font-size: 24px; font-weight: 600;">Event Details</h2>
                </div>
                
                <div style="padding: 30px;">
                    <div style="margin-bottom: 25px;">
                        <div style="display: flex; align-items: start; gap: 15px; padding: 20px; background: var(--bg-primary); border-radius: 12px; border-left: 4px solid #667eea;">
                            <div style="font-size: 24px;">🎯</div>
                            <div style="flex: 1;">
                                <div style="font-size: 12px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px;">Event Name</div>
                                <div style="font-size: 18px; font-weight: 600; color: var(--text-primary);">${eventName}</div>
                            </div>
                        </div>
                    </div>
                    
                    <div style="display: grid; gap: 15px; margin-bottom: 25px;">
                        <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: var(--bg-primary); border-radius: 10px;">
                            <div style="font-size: 24px;">📍</div>
                            <div style="flex: 1;">
                                <div style="font-size: 11px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 3px;">Venue</div>
                                <div style="font-size: 16px; color: var(--text-primary); font-weight: 500;">${venue}</div>
                            </div>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: var(--bg-primary); border-radius: 10px;">
                            <div style="font-size: 24px;">📆</div>
                            <div style="flex: 1;">
                                <div style="font-size: 11px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 3px;">Date</div>
                                <div style="font-size: 16px; color: var(--text-primary); font-weight: 500;">${formattedDate}</div>
                            </div>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: 15px; padding: 15px; background: var(--bg-primary); border-radius: 10px;">
                            <div style="font-size: 24px;">🕐</div>
                            <div style="flex: 1;">
                                <div style="font-size: 11px; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 3px;">Time</div>
                                <div style="font-size: 16px; color: var(--text-primary); font-weight: 500;">${time}</div>
                            </div>
                        </div>
                    </div>
                    
                    <button onclick="this.closest('[style*=\\'position: fixed\\']').remove()" style="
                        width: 100%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                        color: white; border: none; padding: 14px; border-radius: 10px;
                        cursor: pointer; font-weight: 600; font-size: 16px;
                        transition: transform 0.2s ease, box-shadow 0.2s ease;
                    " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(102, 126, 234, 0.4)'"
                       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                        Close
                    </button>
                </div>
            `;
            
            modal.appendChild(modalContent);
            document.body.appendChild(modal);
            
            // Close on backdrop click
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.remove();
                }
            });
        }

        // Function to show Registration Guidelines popup
        function showRegistrationGuidelines() {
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
                            <li style="margin-bottom: 8px;"><strong>Browse Events:</strong> Review available events in the Event Hub section on the registration page.</li>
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
                    
                    // Restore Address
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
                const phone = editFields[5].value; // Phone
                
                // Validation
                if (!email || !email.includes('@')) {
                    alert('Please enter a valid email address');
                    return;
                }
                
                if (!phone || phone.length < 10) {
                    alert('Please enter a valid mobile number (10-11 digits)');
                    return;
                }
                
                if (!postalAddress || postalAddress.trim().length < 10) {
                    alert('Please enter a valid address (at least 10 characters)');
                    return;
                }
                
                // Validate date is not in the future
                const selectedDate = new Date(dateOfBirth);
                const today = new Date();
                if (selectedDate > today) {
                    alert('Date of birth cannot be in the future');
                    return;
                }
                
                console.log('Values to save:', { organization, nickname, dateOfBirth, email, postalAddress, phone });
                
                // Show loading state
                const saveBtn = document.getElementById('saveBtn');
                const originalText = saveBtn.textContent;
                saveBtn.textContent = 'Saving...';
                saveBtn.disabled = true;
                
                // Send data to backend
                fetch('/update-profile', {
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
                        postal_address: postalAddress,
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
                            displayFields[4].innerHTML = postalAddress.replace(/\n/g, '<br>'); // Postal Address
                            
                            displayFields[5].textContent = phone; // Phone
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
            dropdown.classList.toggle('show');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('profileDropdown');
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
            let url = '/student/api/forum/posts';
            if (courseFilter && courseFilter !== 'All Courses') {
                url += '?course=' + encodeURIComponent(courseFilter);
            }
            
            fetch(url)
                .then(response => response.json())
                .then(posts => {
                    const discussionsList = document.getElementById('discussions-list');
                    discussionsList.innerHTML = '';
                    
                    posts.forEach(post => {
                        const postElement = createPostElement(post);
                        discussionsList.appendChild(postElement);
                    });
                })
                .catch(error => {
                    console.error('Error loading posts:', error);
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
            
            fetch(`/student/api/forum/posts/${postId}/reply`, {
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
            fetch('/student/api/forum/posts')
                .then(response => response.json())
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
                " onerror="console.error('Failed to load image:', this.src); this.style.display='none'; this.parentNode.textContent='` + userInitials + `'; this.parentNode.style.background='#991b1b';">`;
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
                course: 'General' // You can add course selection later
            };
            
            fetch('/student/api/forum/posts', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(postData)
            })
            .then(response => response.json())
            .then(post => {
                // Clear the form
                document.getElementById('newPostTitle').value = '';
                document.getElementById('newPostContent').value = '';
                
                // Show success message
                showNotification('Post created successfully!', 'success');
                
                // Reload posts to show the new post
                loadForumPosts();
            })
            .catch(error => {
                console.error('Error creating post:', error);
                showNotification('Error creating post. Please try again.', 'error');
            });
        }

        // Set current date function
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

        function setCurrentDate() {
            const today = new Date();
            const formattedDate = today.toISOString().split('T')[0];
            document.getElementById('startDate').value = formattedDate;
            
            // Update the current date display
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateDisplay = today.toLocaleDateString('en-US', options);
            const displayElement = document.getElementById('currentDateDisplay');
            if (displayElement) {
                displayElement.textContent = dateDisplay;
            }
        }

        // Submit absent request function
        // Variable to track if a submission is in progress
        let isSubmittingAbsence = false;
        
        async function submitAbsentRequest(event) {
            event.preventDefault();
            
            // Prevent double submission
            if (isSubmittingAbsence) {
                console.log('Submission already in progress...');
                return;
            }
            
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            const reason = document.getElementById('reason').value;
            
            if (!startDate || !endDate || !reason.trim()) {
                showErrorModal('Missing Information', 'Please fill in all fields');
                return;
            }
            
            isSubmittingAbsence = true;
            
            try {
                console.log('Submitting absence request:', { startDate, endDate, reason });
                
                const response = await fetch('/student/api/absences', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        start_date: startDate,
                        end_date: endDate,
                        reason: reason
                    })
                });
                
                console.log('Response status:', response.status);
                
                // Try to parse response as JSON
                let data;
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    data = await response.json();
                } else {
                    // If not JSON, get text and throw error
                    const text = await response.text();
                    console.error('Non-JSON response:', text);
                    throw new Error('Server error. Please check the console for details.');
                }
                
                if (!response.ok) {
                    throw new Error(data.message || `HTTP ${response.status}: Request failed`);
                }
                
                if (!data.success) {
                    throw new Error(data.message || 'Failed to submit absence request');
                }
                
                alert('✅ Leave request submitted successfully! You will be notified of the decision.');
                
                // Clear the form
                document.getElementById('absentForm').reset();
                
                // Reload absences list
                loadMyAbsences();
                
            } catch (error) {
                console.error('Error submitting absence request:', error);
                alert('❌ Error submitting request: ' + error.message);
            } finally {
                // Always reset the submission flag
                isSubmittingAbsence = false;
            }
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
            
            // Load dashboard data
            loadDashboardStats();
            loadMyRegistrations();
            loadTodayAttendance();
            loadMyAbsences();
            loadUpcomingEvents();
        });

        // Load dashboard statistics
        async function loadDashboardStats() {
            try {
                const response = await fetch('/student/api/events');
                const eventsData = await response.json();
                const events = eventsData.events || eventsData || [];
                
                const myRegsResponse = await fetch('/student/api/events/my-registrations');
                const myRegsData = await myRegsResponse.json();
                const myRegistrations = myRegsData.registrations || myRegsData || [];
                
                document.getElementById('totalEventsCount').textContent = events.length || '0';
                document.getElementById('registeredCount').textContent = myRegistrations.length || '0';
            } catch (error) {
                console.error('Error loading stats:', error);
                document.getElementById('totalEventsCount').textContent = '0';
                document.getElementById('registeredCount').textContent = '0';
            }
        }

        // Load my registered events
        async function loadMyRegistrations() {
            try {
                const response = await fetch('/student/api/events/my-registrations');
                const data = await response.json();
                const registrations = data.registrations || data || [];
                
                const container = document.getElementById('todayEventsContainer');
                
                if (!registrations || registrations.length === 0) {
                    container.innerHTML = `
                        <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
                            <div style="font-size: 48px; margin-bottom: 16px;">📋</div>
                            <h3 style="color: var(--text-primary); margin-bottom: 8px;">No Registered Events</h3>
                            <p>Register for events to see them here!</p>
                        </div>
                    `;
                    return;
                }
                
                container.innerHTML = registrations.map(reg => {
                    const event = reg.event;
                    const eventDate = new Date(event.event_date);
                    const startTime = event.start_time ? event.start_time.substring(0, 5) : '00:00';
                    
                    let statusClass = 'status-registered';
                    let statusText = 'REGISTERED';
                    let statusColor = '#3b82f6';
                    
                    if (reg.status === 'attended') {
                        statusClass = 'status-attended';
                        statusText = 'ATTENDED';
                        statusColor = '#10b981';
                    } else if (reg.status === 'missed') {
                        statusClass = 'status-absent';
                        statusText = 'MISSED';
                        statusColor = '#ef4444';
                    }
                    
                    return `
                        <div class=\"event-item\" style=\"border-left: 4px solid ${statusColor}; align-items: center;\">
                            <div class=\"event-time\" style=\"align-self: center;\">${startTime}</div>
                            <div class=\"event-details\">
                                <div class=\"event-title\">${event.title}</div>
                                <div class=\"event-location\">${event.location || 'TBA'}</div>
                                <div style=\"font-size: 12px; color: var(--text-secondary); margin-top: 4px;\">${eventDate.toLocaleDateString()}</div>
                            </div>
                            <div class=\"event-status ${statusClass}\" style=\"align-self: center;\">${statusText}</div>
                        </div>
                    `;
                }).join('');
                
            } catch (error) {
                console.error('Error loading registrations:', error);
                document.getElementById('todayEventsContainer').innerHTML = `
                    <div style="text-align: center; padding: 20px; color: #ef4444;">
                        <p>Error loading events. Please refresh the page.</p>
                    </div>
                `;
            }
        }

        // Load upcoming events
        // Load today's events
        async function loadTodayEvents() {
            try {
                const response = await fetch('/student/api/events/my-registrations');
                const data = await response.json();
                const registrations = data.registrations || data || [];
                
                const container = document.getElementById('todayEventsContainer');
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                
                // Filter registrations for today
                const todayEvents = registrations.filter(reg => {
                    if (!reg.event || !reg.event.event_date) return false;
                    const eventDate = new Date(reg.event.event_date);
                    eventDate.setHours(0, 0, 0, 0);
                    return eventDate.getTime() === today.getTime();
                });
                
                if (todayEvents.length === 0) {
                    container.innerHTML = `
                        <div style="text-align: center; padding: 40px 20px; color: var(--text-secondary);">
                            <p>No events scheduled for today</p>
                        </div>
                    `;
                    return;
                }
                
                container.innerHTML = todayEvents.map(reg => {
                    const event = reg.event;
                    const timeStr = event.start_time ? event.start_time.substring(0, 5) : event.event_time || 'TBA';
                    
                    return `
                        <div class="event-item">
                            <div class="event-time">${timeStr}</div>
                            <div class="event-details">
                                <div class="event-title">${event.title}</div>
                                <div class="event-location">${event.location || 'Location TBA'}</div>
                            </div>
                            <div class="event-status" style="background: #f0f9ff; color: #0284c7;">${event.location || 'Event'}</div>
                        </div>
                    `;
                }).join('');
                
            } catch (error) {
                console.error('Error loading today events:', error);
                document.getElementById('todayEventsContainer').innerHTML = `
                    <div style="text-align: center; padding: 20px; color: var(--text-secondary);">
                        <p>Error loading events</p>
                    </div>
                `;
            }
        }

        async function loadTimetableEvents() {
            try {
                const response = await fetch('/student/api/events');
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

        async function loadUpcomingEvents() {
            try {
                const response = await fetch('/student/api/events');
                const eventsData = await response.json();
                const events = eventsData.events || eventsData || [];
                
                const container = document.getElementById('upcomingEventsContainer');
                
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                
                // Filter for upcoming events (future dates only)
                const upcomingEvents = events.filter(event => {
                    if (!event.event_date) return false;
                    const eventDate = new Date(event.event_date);
                    eventDate.setHours(0, 0, 0, 0);
                    return eventDate > today;
                }).sort((a, b) => new Date(a.event_date) - new Date(b.event_date)).slice(0, 5);
                
                if (upcomingEvents.length === 0) {
                    container.innerHTML = `
                        <div style="text-align: center; padding: 20px; color: var(--text-secondary);">
                            <p>No upcoming events</p>
                        </div>
                    `;
                    return;
                }
                
                container.innerHTML = upcomingEvents.map(event => {
                    const eventDate = new Date(event.event_date);
                    const timeStr = event.start_time ? event.start_time.substring(0, 5) : event.event_time || 'TBA';
                    const dateStr = eventDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                    
                    return `
                        <div style="display: flex; align-items: center; gap: 16px; padding: 16px; background: #f8fafc; border-radius: 8px; margin-bottom: 16px; cursor: pointer; transition: background 0.2s;" 
                             onmouseover="this.style.background='#f1f5f9'" 
                             onmouseout="this.style.background='#f8fafc'"
                             onclick="showEventDetails(${event.id})">
                            <div style="width: 40px; height: 40px; background: #991b1b; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">📅</div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; color: #1e293b;">${event.title}</div>
                                <div style="color: #64748b; font-size: 14px;">${dateStr} @ ${timeStr}</div>
                            </div>
                        </div>
                    `;
                }).join('');
                
            } catch (error) {
                console.error('Error loading upcoming events:', error);
                document.getElementById('upcomingEventsContainer').innerHTML = `
                    <div style="text-align: center; padding: 20px; color: var(--text-secondary);">
                        <p>Error loading events</p>
                    </div>
                `;
            }
        }

        // Load today's attendance
        async function loadTodayAttendance() {
            try {
                const response = await fetch('/student/api/attendance/my-attendance');
                const data = await response.json();
                const attendances = data.attendance || data || [];
                
                const container = document.getElementById('attendanceList');
                const dateDisplay = document.getElementById('currentDateDisplay');
                
                // Set current date
                const today = new Date();
                const options = { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' };
                dateDisplay.textContent = today.toLocaleDateString('en-US', options);
                
                // Filter today's attendances
                const todayAttendances = attendances.filter(a => {
                    const attendanceDate = new Date(a.created_at || a.checked_in_at);
                    return attendanceDate.toDateString() === today.toDateString();
                });
                
                if (todayAttendances.length === 0) {
                    container.innerHTML += `
                        <div style="text-align: center; padding: 40px 20px; color: var(--text-secondary);">
                            <p>No attendance records for today</p>
                        </div>
                    `;
                    return;
                }
                
                todayAttendances.forEach(attendance => {
                    const event = attendance.event || {};
                    const checkInTime = attendance.checked_in_at || attendance.created_at;
                    const time = checkInTime ? new Date(checkInTime).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' }) : 'N/A';
                    const status = attendance.checked_in_at ? 'Present' : 'Absent';
                    const borderColor = status === 'Present' ? '#10b981' : '#ef4444';
                    const bgColor = status === 'Present' ? '#dcfce7' : '#fee2e2';
                    const textColor = status === 'Present' ? '#166534' : '#991b1b';
                    
                    container.innerHTML += `
                        <div class="event-item" style="
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            padding: 16px;
                            background: var(--bg-secondary);
                            border-radius: 8px;
                            border-left: 4px solid ${borderColor};
                            margin-bottom: 12px;
                        ">
                            <div>
                                <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px;">${event.title || 'Event'}</div>
                                <div style="font-size: 14px; color: var(--text-secondary);">${event.location || 'Location N/A'}</div>
                                <div style="font-size: 12px; color: var(--text-secondary);">Check In Time: ${time}</div>
                            </div>
                            <span style="
                                background: ${bgColor};
                                color: ${textColor};
                                padding: 4px 12px;
                                border-radius: 20px;
                                font-size: 12px;
                                font-weight: 600;
                            ">${status}</span>
                        </div>
                    `;
                });
            } catch (error) {
                console.error('Error loading attendance:', error);
            }
        }

        // Load my absences
        async function loadMyAbsences() {
            try {
                const response = await fetch('/student/api/absences');
                const data = await response.json();
                const absences = data.absences || data || [];
                
                const container = document.getElementById('absencesList');
                
                if (absences.length === 0) {
                    container.innerHTML = `
                        <div style="text-align: center; padding: 20px; color: var(--text-secondary);">
                            <p>No absence requests</p>
                        </div>
                    `;
                    return;
                }
                
                container.innerHTML = absences.map((absence, index) => {
                    const statusColors = {
                        'pending': { bg: '#fef3c7', text: '#92400e', label: 'Pending' },
                        'approved': { bg: '#dcfce7', text: '#166534', label: 'Approved' },
                        'rejected': { bg: '#fee2e2', text: '#991b1b', label: 'Rejected' }
                    };
                    
                    const statusConfig = statusColors[absence.status] || statusColors['pending'];
                    const absenceDate = new Date(absence.absence_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                    
                    // Store absence data for modal (for all rejected requests)
                    if (absence.status === 'rejected') {
                        window['absenceData_' + absence.id] = absence;
                    }
                    
                    return `
                        <div class="leave-item" style="
                            padding: 16px;
                            background: var(--bg-secondary);
                            border-radius: 8px;
                            border: 1px solid var(--border-color);
                            margin-bottom: 12px;
                        ">
                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                                <div style="flex: 1;">
                                    <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px;">${absence.reason || 'Absence Request'}</div>
                                    <div style="font-size: 14px; color: var(--text-secondary);">${absenceDate}</div>
                                </div>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span style="
                                        background: ${statusConfig.bg};
                                        color: ${statusConfig.text};
                                        padding: 4px 12px;
                                        border-radius: 20px;
                                        font-size: 12px;
                                        font-weight: 600;
                                    ">${statusConfig.label}</span>
                                    ${absence.status === 'rejected' ? `
                                        <button onclick="viewAbsenceReason(${absence.id})" style="
                                            background: #991b1b;
                                            color: white;
                                            border: none;
                                            padding: 6px 14px;
                                            border-radius: 6px;
                                            font-size: 12px;
                                            font-weight: 600;
                                            cursor: pointer;
                                            transition: all 0.2s ease;
                                        " onmouseover="this.style.background='#7f1d1d'" onmouseout="this.style.background='#991b1b'">
                                            Reason
                                        </button>
                                    ` : ''}
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            } catch (error) {
                console.error('Error loading absences:', error);
            }
        }

        // Show event details
        function showEventDetails(eventId) {
            // For now, redirect to registration page
            showPage('registration');
            // You can enhance this to show a modal with event details
        }
        
        // View absence reason modal
        function viewAbsenceReason(absenceId) {
            const absence = window['absenceData_' + absenceId];
            if (!absence) {
                console.error('Absence data not found for ID:', absenceId);
                return;
            }
            
            const absenceDate = new Date(absence.absence_date).toLocaleDateString('en-US', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            
            const modal = document.createElement('div');
            modal.style.cssText = `
                position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                background: rgba(0,0,0,0.7); display: flex; align-items: center; 
                justify-content: center; z-index: 10000; animation: fadeIn 0.2s ease;
            `;
            
            const modalContent = document.createElement('div');
            modalContent.style.cssText = `
                background: var(--bg-secondary); padding: 0; border-radius: 16px; 
                max-width: 500px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                border: 1px solid var(--border-color);
                animation: slideUp 0.3s ease;
            `;
            
            modalContent.innerHTML = `
                <style>
                    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
                    @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
                </style>
                <div style="background: linear-gradient(135deg, #dc2626, #991b1b); padding: 24px; border-radius: 16px 16px 0 0;">
                    <h3 style="margin: 0; color: white; font-size: 20px; font-weight: 700;">❌ Leave Request Rejected</h3>
                    <p style="margin: 8px 0 0 0; color: rgba(255,255,255,0.9); font-size: 14px;">Review the details and reason for rejection</p>
                </div>
                
                <div style="padding: 24px;">
                    <div style="background: var(--bg-primary); padding: 16px; border-radius: 12px; margin-bottom: 16px;">
                        <div style="font-weight: 700; color: var(--text-primary); font-size: 14px; margin-bottom: 12px;">📅 Request Details</div>
                        <div style="display: grid; gap: 8px; font-size: 13px;">
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: var(--text-secondary);">Date:</span>
                                <span style="color: var(--text-primary); font-weight: 600;">${absenceDate}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: var(--text-secondary);">Your Reason:</span>
                                <span style="color: var(--text-primary); font-weight: 600;">${absence.reason}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div style="background: #fef2f2; padding: 16px; border-radius: 12px; border-left: 4px solid #991b1b; margin-bottom: 20px;">
                        <div style="font-weight: 700; color: #991b1b; font-size: 14px; margin-bottom: 8px;">📝 Rejection Reason</div>
                        <p style="color: #7f1d1d; margin: 0; line-height: 1.6; font-size: 14px;">${absence.admin_notes || 'No reason provided'}</p>
                    </div>
                    
                    <button onclick="closeAbsenceModal()" style="
                        width: 100%;
                        background: linear-gradient(135deg, #991b1b, #b91c1c); 
                        color: white; 
                        border: none; 
                        padding: 12px 24px; 
                        border-radius: 8px; 
                        font-weight: 600; 
                        cursor: pointer; 
                        transition: all 0.2s ease; 
                        font-size: 14px;
                    " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(153,27,27,0.3)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                        Close
                    </button>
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
            if (modal) modal.remove();
        }
    </script>
</body>
</html>