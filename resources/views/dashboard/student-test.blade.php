<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Dashboard - Event Horizon</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8fafc;
            min-height: 100vh;
        }

        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: white;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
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
            background: linear-gradient(135deg, #991b1b, #b91c1c);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
        }

        .logo-text {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
        }

        .nav-section {
            padding: 24px 0 12px 24px;
        }

        .nav-title {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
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
            color: #64748b;
            text-decoration: none;
            border-radius: 8px 0 0 8px;
            transition: all 0.2s ease;
            margin-right: 16px;
            position: relative;
        }

        .nav-link:hover {
            color: #991b1b;
            background: rgba(153, 27, 27, 0.05);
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
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header-left h1 {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
        }

        .profile-dropdown {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 8px;
            transition: background-color 0.2s ease;
            user-select: none;
        }

        .profile-dropdown:hover {
            background-color: #f8fafc;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            min-width: 200px;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.2s ease;
            margin-top: 8px;
        }

        .dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 16px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .dropdown-avatar {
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

        .dropdown-info h4 {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }

        .dropdown-info p {
            font-size: 12px;
            color: #64748b;
            margin: 2px 0 0 0;
        }

        .dropdown-item {
            padding: 12px 16px;
            cursor: pointer;
            transition: background-color 0.2s ease;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            font-size: 14px;
            color: #374151;
        }

        .dropdown-item:hover {
            background-color: #f8fafc;
        }

        .dropdown-item:last-child {
            border-radius: 0 0 12px 12px;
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
            color: #1e293b;
        }

        .user-info p {
            font-size: 12px;
            color: #64748b;
        }

        /* Dashboard Content */
        .dashboard-content {
            flex: 1;
            padding: 32px;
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
            background: white;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .stat-header {
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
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
            background: white;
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
            color: #1e293b;
            margin-bottom: 16px;
        }

        .card-content {
            padding: 0 24px 24px 24px;
        }

        /* Events List */
        .event-item {
            display: flex;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .event-item:last-child {
            border-bottom: none;
        }

        .event-time {
            font-weight: 600;
            color: #1e293b;
            min-width: 80px;
            font-size: 14px;
        }

        .event-details {
            flex: 1;
        }

        .event-title {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .event-location {
            font-size: 14px;
            color: #64748b;
        }

        .event-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-absent {
            background: #fef2f2;
            color: #dc2626;
        }

        .status-attended {
            background: #f0fdf4;
            color: #16a34a;
        }

        .status-today {
            background: #fef3c7;
            color: #d97706;
        }

        /* Tasks Section */
        .task-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .task-item:last-child {
            border-bottom: none;
        }

        .task-checkbox {
            width: 18px;
            height: 18px;
            border: 2px solid #d1d5db;
            border-radius: 4px;
            position: relative;
        }

        .task-content {
            flex: 1;
        }

        .task-title {
            font-weight: 500;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .task-date {
            font-size: 12px;
            color: #64748b;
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

        /* Recent Activity */
        .activity-item {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: white;
        }

        .activity-icon.check { background: #16a34a; }
        .activity-icon.schedule { background: #0284c7; }
        .activity-icon.absent { background: #dc2626; }

        .activity-content {
            flex: 1;
        }

        .activity-text {
            font-size: 14px;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .activity-time {
            font-size: 12px;
            color: #64748b;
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
            background: white;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .calendar-header {
            display: flex;
            align-items: center;
            justify-content: between;
            padding: 20px;
            border-bottom: 1px solid #f1f5f9;
        }

        .calendar-title {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 1px;
            background: #f1f5f9;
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
            background: white;
            padding: 12px 8px;
            min-height: 60px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            position: relative;
        }

        .calendar-day-number {
            font-size: 14px;
            font-weight: 500;
            color: #1e293b;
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

        /* Current page indicator */
        .nav-link.active {
            color: #991b1b;
            background: rgba(153, 27, 27, 0.1);
            font-weight: 600;
        }

        .test-notice {
            background: #fef3c7;
            color: #92400e;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #fcd34d;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-icon">E</div>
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
                            <a href="#" class="nav-link">
                                <svg class="nav-icon" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Attendance
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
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
                    <div class="profile-dropdown" onclick="toggleDropdown(event)" style="position: relative;">
                        <div class="user-info">
                            <h3>Juan Dela Cruz</h3>
                            <p>Student</p>
                        </div>
                        <div class="user-avatar">JD</div>
                    </div>
                    <div class="dropdown-menu" id="profileDropdown">
                        <div class="dropdown-header">
                            <div class="dropdown-avatar">JD</div>
                            <div class="dropdown-info">
                                <h4>Juan Dela Cruz</h4>
                                <p>Student</p>
                            </div>
                        </div>
                        <button class="dropdown-item" onclick="showPage('profile'); toggleDropdown();">
                            Profile
                        </button>
                        <button class="dropdown-item" onclick="logout();">
                            Log out
                        </button>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                
                <div class="test-notice">
                    <span>⚠️</span>
                    <strong>Test Mode:</strong> This is a preview of the dashboard without authentication. <a href="/student-login" style="color: #991b1b; text-decoration: underline;">Login here</a> for full functionality.
                </div>
                
                <!-- Dashboard Page -->
                <div id="dashboard-page" class="page">
                    <div class="page-title">
                        Welcome, Juan!
                    </div>

                    <!-- Stats Cards -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-header">TOTAL EVENTS</div>
                            <div class="stat-value">09</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-header">ATTENDANCE</div>
                            <div class="stat-value">95%</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-header">MISSED EVENTS</div>
                            <div class="stat-value">01</div>
                        </div>
                    </div>

                    <!-- Content Grid -->
                    <div class="content-grid">
                        <!-- Today's Events -->
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">Today's Events</h2>
                            </div>
                            <div class="card-content">
                                <div class="event-item">
                                    <div class="event-time">08:00 AM</div>
                                    <div class="event-details">
                                        <div class="event-title">Sample Name Event</div>
                                        <div class="event-location">COMP 401</div>
                                    </div>
                                    <div class="event-status status-absent">ABSENT</div>
                                </div>
                                <div class="event-item">
                                    <div class="event-time">10:30 AM</div>
                                    <div class="event-details">
                                        <div class="event-title">Mobile App Development</div>
                                        <div class="event-location">COMP 201</div>
                                    </div>
                                    <div class="event-status status-attended">ATTENDED</div>
                                </div>
                                <div class="event-item">
                                    <div class="event-time">01:00 PM</div>
                                    <div class="event-details">
                                        <div class="event-title">Database Management</div>
                                        <div class="event-location">COMP 401</div>
                                    </div>
                                    <div class="event-status status-today">Today</div>
                                </div>
                                <div class="event-item">
                                    <div class="event-time">05:00 PM</div>
                                    <div class="event-details">
                                        <div class="event-title">Software Engineering</div>
                                        <div class="event-location">COMP 401</div>
                                    </div>
                                    <div class="event-status status-today">Today</div>
                                </div>
                            </div>
                        </div>

                        <!-- Tasks and Recent Activity -->
                        <div style="display: flex; flex-direction: column; gap: 24px;">
                            <!-- Tasks -->
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Tasks</h2>
                                    <div style="color: #64748b; font-size: 12px; text-transform: uppercase; font-weight: 600;">PRIORITY</div>
                                </div>
                                <div class="card-content">
                                    <div class="task-item">
                                        <div class="task-checkbox"></div>
                                        <div class="task-content">
                                            <div class="task-title">Event Registration Pending</div>
                                            <div class="task-date">May 18 - 08:30 AM</div>
                                        </div>
                                        <div class="priority-high">HIGH</div>
                                    </div>
                                    <div class="task-item">
                                        <div class="task-checkbox"></div>
                                        <div class="task-content">
                                            <div class="task-title">Check in for COMP 401</div>
                                            <div class="task-date">May 18 - 10:30 AM</div>
                                        </div>
                                        <div class="priority-normal">NORMAL</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Recent Activity -->
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Recent Activity</h2>
                                </div>
                                <div class="card-content">
                                    <div class="activity-item">
                                        <div class="activity-icon check">✓</div>
                                        <div class="activity-content">
                                            <div class="activity-text">Checked in for CTTE</div>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-icon schedule">📅</div>
                                        <div class="activity-content">
                                            <div class="activity-text">Checked schedule</div>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-icon absent">✗</div>
                                        <div class="activity-content">
                                            <div class="activity-text">Absent</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Page -->
                <div id="profile-page" class="page hidden">
                    <div class="page-title">
                        Your Profile
                        <div style="font-size: 16px; font-weight: 500; opacity: 0.8; margin-top: 8px;">
                            View and manage your personal information and account details.
                        </div>
                    </div>

                    <div class="card" style="width: 100%;">
                        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 200px; position: relative;">
                            <div style="position: absolute; bottom: -50px; left: 50%; transform: translateX(-50%);">
                                <div style="width: 120px; height: 120px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 36px; font-weight: 700; color: #991b1b; box-shadow: 0 8px 25px rgba(0,0,0,0.15);">JD</div>
                            </div>
                        </div>
                        
                        <div style="padding: 80px 40px 40px; text-align: center;">
                            <h2 style="font-size: 28px; font-weight: 700; color: #1e293b; margin-bottom: 8px;">Juan Dela Cruz</h2>
                            <p style="color: #64748b; margin-bottom: 8px;">juandelacruz@gmail.com</p>
                            <p style="color: #64748b; margin-bottom: 32px;">Bachelor of Science in Information Technology (BSIT)</p>
                            <p style="color: #64748b; margin-bottom: 32px;">Year 3 • 2021-00947-SM-0</p>
                        </div>

                        <div style="padding: 0 40px 40px;">
                            <h3 style="font-size: 18px; font-weight: 700; color: #1e293b; margin-bottom: 24px;">Personal</h3>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 32px; margin-bottom: 40px;">
                                <div>
                                    <label style="font-size: 14px; color: #64748b; font-weight: 600;">SURNAME</label>
                                    <div style="color: #1e293b; font-weight: 500;">Juan</div>
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: #64748b; font-weight: 600;">GENDER</label>
                                    <div style="color: #1e293b; font-weight: 500;">Male</div>
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: #64748b; font-weight: 600;">ORG</label>
                                    <div style="color: #1e293b; font-weight: 500;">ISITE</div>
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: #64748b; font-weight: 600;">RELIGION</label>
                                    <div style="color: #1e293b; font-weight: 500;">Catholic</div>
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: #64748b; font-weight: 600;">NICKNAMES</label>
                                    <div style="color: #1e293b; font-weight: 500;">Huan</div>
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: #64748b; font-weight: 600;">DATE OF BIRTH</label>
                                    <div style="color: #1e293b; font-weight: 500;">01/01/2001</div>
                                </div>
                            </div>

                            <h3 style="font-size: 18px; font-weight: 700; color: #1e293b; margin-bottom: 24px;">Contact</h3>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 32px;">
                                <div>
                                    <label style="font-size: 14px; color: #64748b; font-weight: 600;">EMAIL</label>
                                    <div style="color: #1e293b; font-weight: 500;">juandelacruz@gmail.com</div>
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: #64748b; font-weight: 600;">POSTAL ADDRESS</label>
                                    <div style="color: #1e293b; font-weight: 500;">3022 Santa Maria<br>Cayombo<br>Bulacan</div>
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: #64748b; font-weight: 600;">MOBILE NUMBER</label>
                                    <div style="color: #1e293b; font-weight: 500;">0234567891</div>
                                </div>
                                <div>
                                    <label style="font-size: 14px; color: #64748b; font-weight: 600;">ALTERNATE MOBILE NUMBER</label>
                                    <div style="color: #1e293b; font-weight: 500;">0509876543</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Registration Page -->
                <div id="registration-page" class="page hidden">
                    <div class="page-title">
                        Registration
                        <div style="font-size: 16px; font-weight: 500; opacity: 0.8; margin-top: 8px;">
                            Register for upcoming events and classes below.
                        </div>
                    </div>

                    <div style="margin-bottom: 32px;">
                        <h2 style="font-size: 20px; font-weight: 700; color: #1e293b; margin-bottom: 24px;">Registration</h2>
                        
                        <div class="card" style="margin-bottom: 24px; padding: 24px; display: flex; align-items: center; gap: 16px;">
                            <div style="width: 48px; height: 48px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center;">📱</div>
                            <div style="flex: 1;">
                                <h3 style="font-weight: 600; color: #1e293b; margin-bottom: 4px;">Generate QR</h3>
                                <p style="color: #64748b; font-size: 14px;">Create a QR code with your selected event.</p>
                            </div>
                            <button style="padding: 8px 16px; background: #991b1b; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">→</button>
                        </div>

                        <div style="background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden;">
                            <div style="padding: 24px; border-bottom: 1px solid #f1f5f9;">
                                <h3 style="font-size: 18px; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 8px;">
                                    Event Hub
                                    <span style="color: #991b1b;">→</span>
                                </h3>
                                <p style="color: #64748b; font-size: 14px;">Browse upcoming events</p>
                            </div>
                        </div>

                        <div class="card" style="margin-top: 24px; padding: 24px; display: flex; align-items: center; gap: 16px;">
                            <div style="width: 48px; height: 48px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center;">📋</div>
                            <div style="flex: 1;">
                                <h3 style="font-weight: 600; color: #1e293b; margin-bottom: 4px;">Registration Guidelines</h3>
                                <p style="color: #64748b; font-size: 14px;">Read instruction on how to register your courses</p>
                            </div>
                            <button style="padding: 8px 16px; background: #991b1b; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">→</button>
                        </div>

                        <div class="card" style="margin-top: 24px; padding: 24px; display: flex; align-items: center; gap: 16px;">
                            <div style="width: 48px; height: 48px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center;">📄</div>
                            <div style="flex: 1;">
                                <h3 style="font-weight: 600; color: #1e293b; margin-bottom: 4px;">Get Registration Slip</h3>
                                <p style="color: #64748b; font-size: 14px;">Download course registration slip</p>
                            </div>
                            <button style="padding: 8px 16px; background: #991b1b; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">→</button>
                        </div>

                        <div class="card" style="margin-top: 24px; padding: 24px; display: flex; align-items: center; gap: 16px;">
                            <div style="width: 48px; height: 48px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center;">📚</div>
                            <div style="flex: 1;">
                                <h3 style="font-weight: 600; color: #1e293b; margin-bottom: 4px;">Previous Registrations</h3>
                                <p style="color: #64748b; font-size: 14px;">View past course registrations</p>
                            </div>
                            <button style="padding: 8px 16px; background: #991b1b; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer;">→</button>
                        </div>
                    </div>
                </div>

                <!-- Timetable Page -->
                <div id="timetable-page" class="page hidden">
                    <div class="page-title">
                        Timetable
                        <div style="font-size: 16px; font-weight: 500; opacity: 0.8; margin-top: 8px;">
                            Stay on top of your schedule and upcoming events.
                        </div>
                    </div>

                    <div class="calendar-container" style="margin-bottom: 32px;">
                        <div class="calendar-header">
                            <div class="calendar-title">December 2025</div>
                        </div>
                        <div class="calendar-grid">
                            <div class="calendar-day-header">Sun</div>
                            <div class="calendar-day-header">Mon</div>
                            <div class="calendar-day-header">Tue</div>
                            <div class="calendar-day-header">Wed</div>
                            <div class="calendar-day-header">Thu</div>
                            <div class="calendar-day-header">Fri</div>
                            <div class="calendar-day-header">Sat</div>
                            
                            <div class="calendar-day"><div class="calendar-day-number">1</div></div>
                            <div class="calendar-day">
                                <div class="calendar-day-number">2</div>
                                <div class="calendar-event"></div>
                            </div>
                            <div class="calendar-day">
                                <div class="calendar-day-number">3</div>
                                <div class="calendar-event"></div>
                            </div>
                            <div class="calendar-day">
                                <div class="calendar-day-number">4</div>
                                <div class="calendar-event"></div>
                            </div>
                            <div class="calendar-day"><div class="calendar-day-number">5</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">6</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">7</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">8</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">9</div></div>
                            <div class="calendar-day">
                                <div class="calendar-day-number">10</div>
                                <div class="calendar-event"></div>
                            </div>
                            <div class="calendar-day"><div class="calendar-day-number">11</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">12</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">13</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">14</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">15</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">16</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">17</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">18</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">19</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">20</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">21</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">22</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">23</div></div>
                            <div class="calendar-day">
                                <div class="calendar-day-number">24</div>
                                <div class="calendar-event"></div>
                            </div>
                            <div class="calendar-day"><div class="calendar-day-number">25</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">26</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">27</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">28</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">29</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">30</div></div>
                            <div class="calendar-day"><div class="calendar-day-number">31</div></div>
                        </div>
                    </div>

                    <!-- Classes Schedule -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Classes</h2>
                        </div>
                        <div class="card-content">
                            <div class="event-item">
                                <div class="event-time">8:00 AM</div>
                                <div class="event-details">
                                    <div class="event-title">Advanced Web Development</div>
                                    <div class="event-location">COMP 301</div>
                                </div>
                                <div class="event-status" style="background: #f0f9ff; color: #0284c7;">PUP GYM</div>
                            </div>
                            <div class="event-item">
                                <div class="event-time">10:30 AM</div>
                                <div class="event-details">
                                    <div class="event-title">Mobile App Development</div>
                                    <div class="event-location">COMP 305</div>
                                </div>
                                <div class="event-status" style="background: #f0fdf4; color: #16a34a;">In Progress</div>
                            </div>
                            <div class="event-item">
                                <div class="event-time">1:00 PM</div>
                                <div class="event-details">
                                    <div class="event-title">Database Management</div>
                                    <div class="event-location">COMP 203</div>
                                </div>
                                <div class="event-status" style="background: #fef3c7; color: #d97706;">Postponed</div>
                            </div>
                            <div class="event-item">
                                <div class="event-time">2:00 PM</div>
                                <div class="event-details">
                                    <div class="event-title">Software Engineering</div>
                                    <div class="event-location">COMP 401</div>
                                </div>
                                <div class="event-status" style="background: #fef2f2; color: #dc2626;">Room 401</div>
                            </div>
                        </div>
                    </div>

                    <!-- Upcoming Events -->
                    <div class="card" style="margin-top: 32px;">
                        <div class="card-header">
                            <h2 class="card-title">Upcoming Events</h2>
                        </div>
                        <div class="card-content">
                            <div style="display: flex; align-items: center; gap: 16px; padding: 16px; background: #f8fafc; border-radius: 8px; margin-bottom: 16px;">
                                <div style="width: 40px; height: 40px; background: #991b1b; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">📈</div>
                                <div style="flex: 1;">
                                    <div style="font-weight: 600; color: #1e293b;">Level-Up Seminar</div>
                                    <div style="color: #64748b; font-size: 14px;">May 31 @ 10:00 AM</div>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 16px; padding: 16px; background: #f8fafc; border-radius: 8px; margin-bottom: 16px;">
                                <div style="width: 40px; height: 40px; background: #991b1b; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">💡</div>
                                <div style="flex: 1;">
                                    <div style="font-weight: 600; color: #1e293b;">Innovation Fair</div>
                                    <div style="color: #64748b; font-size: 14px;">June 15 @ 8:00 AM</div>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 16px; padding: 16px; background: #f8fafc; border-radius: 8px;">
                                <div style="width: 40px; height: 40px; background: #991b1b; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">🗳️</div>
                                <div style="flex: 1;">
                                    <div style="font-weight: 600; color: #1e293b;">College Elections</div>
                                    <div style="color: #64748b; font-size: 14px;">June 19 from 8:00 AM to 5:00 PM</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function showPage(pageId) {
            // Hide all pages
            const pages = document.querySelectorAll('.page');
            pages.forEach(page => page.classList.add('hidden'));

            // Show selected page
            document.getElementById(pageId + '-page').classList.remove('hidden');

            // Update nav active state
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => link.classList.remove('active'));
            
            // Find and activate the clicked nav item
            const activeLink = Array.from(navLinks).find(link => 
                link.getAttribute('onclick')?.includes(pageId)
            );
            if (activeLink) {
                activeLink.classList.add('active');
            }

            // Update page title
            const titles = {
                'dashboard': 'Event Horizon',
                'profile': 'Your Profile',
                'registration': 'Registration',
                'timetable': 'Timetable'
            };
            document.getElementById('page-title').textContent = titles[pageId] || 'Event Horizon';
            
            // Close dropdown when switching pages
            const dropdown = document.getElementById('profileDropdown');
            if (dropdown) {
                dropdown.classList.remove('show');
            }
        }

        // Profile dropdown functionality
        function toggleDropdown(event) {
            console.log('toggleDropdown called'); // Debug log
            event = event || window.event;
            if (event) {
                event.stopPropagation();
                event.preventDefault();
            }
            
            const dropdown = document.getElementById('profileDropdown');
            if (dropdown) {
                dropdown.classList.toggle('show');
                console.log('Dropdown toggled, current state:', dropdown.classList.contains('show')); // Debug log
            } else {
                console.log('Dropdown element not found'); // Debug log
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('profileDropdown');
            const profileDropdown = document.querySelector('.profile-dropdown');
            
            if (dropdown && profileDropdown && !profileDropdown.contains(event.target)) {
                dropdown.classList.remove('show');
            }
        });

        // Logout functionality
        function logout() {
            if (confirm('Are you sure you want to log out?')) {
                window.location.href = '/student-login';
            }
        }

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            showPage('dashboard');
        });
    </script>
</body>
</html>