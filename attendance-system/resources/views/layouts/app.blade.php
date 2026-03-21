<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBA Campus | @yield('title', 'Management System')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* University Theme */
        :root {
            --siba-primary: #2c5282;
            --siba-secondary: #38a169;
            --siba-accent: #4299e1;
            --siba-light: #f7fafc;
            --siba-dark: #1a365d;
            --siba-border: #e2e8f0;
            --siba-text: #2d3748;
            --siba-gray: #718096;
            --success-color: #38a169;
            --warning-color: #ed8936;
            --error-color: #e53e3e;
            --gradient-primary: linear-gradient(135deg, #2c5282 0%, #4299e1 100%);
            --gradient-success: linear-gradient(135deg, #38a169 0%, #48bb78 100%);
            --gradient-admin: linear-gradient(135deg, #442c82 0%, #5c42e1 100%);
            --gradient-lecturer: linear-gradient(135deg, #2c5282 0%, #4299e1 100%);
            --gradient-student: linear-gradient(135deg, #38a169 0%, #48bb78 100%);
        }

        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
            color: var(--siba-text);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background */
        .main-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            opacity: 0.3;
        }

        .floating-shape {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(66, 153, 225, 0.1) 0%, rgba(66, 153, 225, 0) 70%);
            animation: floatShape 20s infinite linear;
        }

        .floating-shape:nth-child(1) {
            width: 300px;
            height: 300px;
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .floating-shape:nth-child(2) {
            width: 200px;
            height: 200px;
            top: 60%;
            right: 10%;
            animation-delay: 5s;
            background: radial-gradient(circle, rgba(56, 161, 105, 0.1) 0%, rgba(56, 161, 105, 0) 70%);
        }

        .floating-shape:nth-child(3) {
            width: 150px;
            height: 150px;
            bottom: 20%;
            left: 20%;
            animation-delay: 10s;
            background: radial-gradient(circle, rgba(237, 137, 54, 0.1) 0%, rgba(237, 137, 54, 0) 70%);
        }

        @keyframes floatShape {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.3;
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
                opacity: 0.5;
            }
        }

        /* Main Navigation Bar */
        .main-navbar {
            background: white;
            box-shadow: 0 4px 30px rgba(44, 82, 130, 0.15);
            border-bottom: 3px solid transparent;
            border-image: var(--gradient-primary);
            border-image-slice: 1;
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 0 40px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            animation: slideDown 0.5s ease-out;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Logo and Brand Section */
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo-container {
            width: 60px;
            height: 60px;
            background: var(--gradient-admin);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 25px rgba(89, 56, 161, 0.3);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .logo-container:hover {
            transform: scale(1.05) rotate(5deg);
            box-shadow: 0 12px 35px rgba(89, 56, 161, 0.4);
        }

        .logo-container::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, 
                transparent 30%, 
                rgba(255,255,255,0.2) 50%, 
                transparent 70%);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .logo-icon {
            font-size: 28px;
            color: white;
            z-index: 1;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .main-title {
            font-size: 24px;
            font-weight: 900;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
            line-height: 1.2;
            position: relative;
            display: inline-block;
        }

        .main-title::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--gradient-primary);
            border-radius: 2px;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .main-title:hover::after {
            transform: scaleX(1);
        }

        .brand-subtitle {
            font-size: 12px;
            color: var(--siba-gray);
            font-weight: 500;
            margin-top: 2px;
            letter-spacing: 0.5px;
        }

        /* User Info Section */
        .user-info-section {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .user-badge {
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            box-shadow: 0 4px 15px rgba(44, 82, 130, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .user-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.3), 
                transparent);
            transition: left 0.5s ease;
        }

        .user-badge:hover::before {
            left: 100%;
        }

        .user-badge.admin {
            background: var(--gradient-admin);
            color: white;
        }

        .user-badge.lecturer {
            background: var(--gradient-lecturer);
            color: white;
        }

        .user-badge.student {
            background: var(--gradient-success);
            color: white;
        }

        .user-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(44, 82, 130, 0.2);
        }

        .user-badge i {
            font-size: 16px;
        }

        /* Logout Button */
        .logout-form {
            display: inline;
        }

        .logout-btn {
            padding: 12px 28px;
            background: linear-gradient(135deg, #e53e3e 0%, #f56565 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(229, 62, 62, 0.3);
            position: relative;
            overflow: hidden;
        }

        .logout-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.3), 
                transparent);
            transition: left 0.5s ease;
        }

        .logout-btn:hover::before {
            left: 100%;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(229, 62, 62, 0.4);
        }

        .logout-btn:active {
            transform: translateY(0);
        }

        .logout-btn i {
            font-size: 16px;
        }

        /* Main Content Container */
        .main-container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 40px;
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Alert Messages */
        .alert-container {
            margin-bottom: 30px;
        }

        .alert-message {
            padding: 20px 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideInRight 0.5s ease-out;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            border: none;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert-message::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 6px;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(56, 161, 105, 0.1) 0%, rgba(72, 187, 120, 0.1) 100%);
            border: 2px solid rgba(56, 161, 105, 0.2);
        }

        .alert-success::before {
            background: var(--gradient-success);
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(229, 62, 62, 0.1) 0%, rgba(245, 101, 101, 0.1) 100%);
            border: 2px solid rgba(229, 62, 62, 0.2);
        }

        .alert-danger::before {
            background: var(--gradient-danger);
        }

        .alert-icon {
            font-size: 24px;
            flex-shrink: 0;
        }

        .alert-success .alert-icon {
            color: var(--success-color);
        }

        .alert-danger .alert-icon {
            color: var(--error-color);
        }

        .alert-content {
            flex: 1;
        }

        .alert-title {
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 5px;
            color: var(--siba-dark);
        }

        .alert-text {
            font-size: 14px;
            color: var(--siba-text);
            line-height: 1.5;
        }

        /* Close Button for Alerts */
        .alert-close {
            background: none;
            border: none;
            color: var(--siba-gray);
            font-size: 20px;
            cursor: pointer;
            padding: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.3s ease;
        }

        .alert-close:hover {
            color: var(--siba-dark);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .main-navbar {
                padding: 0 25px;
                height: 70px;
            }
            
            .main-container {
                padding: 0 25px;
            }
            
            .main-title {
                font-size: 20px;
            }
            
            .logo-container {
                width: 50px;
                height: 50px;
            }
            
            .user-info-section {
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .main-navbar {
                padding: 0 20px;
                height: 65px;
                flex-direction: column;
                height: auto;
                padding: 15px 20px;
                gap: 15px;
            }
            
            .nav-brand {
                width: 100%;
                justify-content: center;
            }
            
            .user-info-section {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .main-container {
                padding: 0 20px;
                margin: 20px auto;
            }
            
            .main-title {
                font-size: 18px;
            }
            
            .brand-subtitle {
                font-size: 11px;
            }
            
            .logo-container {
                width: 45px;
                height: 45px;
            }
            
            .logo-icon {
                font-size: 24px;
            }
            
            .user-badge, .logout-btn {
                padding: 8px 16px;
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            .main-navbar {
                padding: 0 15px;
            }
            
            .main-container {
                padding: 0 15px;
            }
            
            .nav-brand {
                gap: 15px;
            }
            
            .main-title {
                font-size: 16px;
            }
            
            .brand-subtitle {
                font-size: 10px;
            }
            
            .user-info-section {
                gap: 10px;
            }
            
            .alert-message {
                padding: 15px 20px;
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .alert-icon {
                font-size: 20px;
            }
        }

        /* Animation for page transitions */
        .page-transition {
            animation: pageFadeIn 0.5s ease-out;
        }

        @keyframes pageFadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--siba-light);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gradient-primary);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #2c5282 0%, #2c5282 100%);
        }

        /* Selection color */
        ::selection {
            background: rgba(66, 153, 225, 0.3);
            color: var(--siba-dark);
        }

        /* Focus styles */
        *:focus {
            outline: 2px solid var(--siba-accent);
            outline-offset: 2px;
        }

        *:focus:not(:focus-visible) {
            outline: none;
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="main-bg">
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
    </div>

    <!-- Main Navigation -->
    <nav class="main-navbar">
        <!-- Logo and Brand -->
        <div class="nav-brand">
            <div class="logo-container">
                <i class="bi bi-mortarboard-fill logo-icon"></i>
            </div>
            <div class="brand-text">
                <h1 class="main-title">SIBA Campus</h1>
                <span class="brand-subtitle">Management System</span>
            </div>
        </div>

        <!-- User Information and Actions -->
        <div class="user-info-section">
            <!-- User Role Badge -->
            @auth('admin')
                <span class="user-badge admin">
                    <i class="bi bi-shield-check"></i>
                    <span>Administrator</span>
                </span>
            @endauth
            
            @auth('lecturer')
                <span class="user-badge lecturer">
                    <i class="bi bi-person-workspace"></i>
                    <span>Lecturer: {{ auth('lecturer')->user()->name }}</span>
                </span>
            @endauth
            
            @auth('student')
                <span class="user-badge student">
                    <i class="bi bi-person-circle"></i>
                    <span>Student: {{ auth('student')->user()->name }}</span>
                </span>
            @endauth

            <!-- Logout Button -->
            <form action="/logout" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content Area -->
    <div class="main-container page-transition">
        <!-- Alert Messages Container -->
        <div class="alert-container">
            @if(session('success'))
                <div class="alert-message alert-success">
                    <i class="bi bi-check-circle-fill alert-icon"></i>
                    <div class="alert-content">
                        <div class="alert-title">Success!</div>
                        <div class="alert-text">{{ session('success') }}</div>
                    </div>
                    <button type="button" class="alert-close">&times;</button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert-message alert-danger">
                    <i class="bi bi-exclamation-triangle-fill alert-icon"></i>
                    <div class="alert-content">
                        <div class="alert-title">Error!</div>
                        <div class="alert-text">{{ session('error') }}</div>
                    </div>
                    <button type="button" class="alert-close">&times;</button>
                </div>
            @endif
        </div>

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Close alert messages
            const closeButtons = document.querySelectorAll('.alert-close');
            closeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const alert = this.closest('.alert-message');
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateX(20px)';
                    setTimeout(() => {
                        alert.style.display = 'none';
                    }, 300);
                });
            });

            // Auto-hide success alerts after 5 seconds
            const successAlerts = document.querySelectorAll('.alert-success');
            successAlerts.forEach(alert => {
                setTimeout(() => {
                    if (alert.style.display !== 'none') {
                        alert.style.opacity = '0';
                        alert.style.transform = 'translateX(20px)';
                        setTimeout(() => {
                            alert.style.display = 'none';
                        }, 300);
                    }
                }, 5000);
            });

            // Add hover effect to logo
            const logoContainer = document.querySelector('.logo-container');
            logoContainer.addEventListener('mouseenter', function() {
                this.style.animation = 'shine 1.5s ease';
            });

            logoContainer.addEventListener('mouseleave', function() {
                this.style.animation = '';
            });

            // REMOVED: Logout button JavaScript that was showing "Logging out..."
            // Now the button will submit the form immediately without any loading state

            // Add scroll effect to navbar
            let lastScroll = 0;
            const navbar = document.querySelector('.main-navbar');
            
            window.addEventListener('scroll', function() {
                const currentScroll = window.pageYOffset;
                
                if (currentScroll <= 0) {
                    navbar.style.boxShadow = '0 4px 30px rgba(44, 82, 130, 0.15)';
                    navbar.style.transform = 'translateY(0)';
                    return;
                }
                
                if (currentScroll > lastScroll && currentScroll > 100) {
                    // Scrolling down past 100px
                    navbar.style.transform = 'translateY(-100%)';
                } else {
                    // Scrolling up
                    navbar.style.transform = 'translateY(0)';
                    navbar.style.boxShadow = '0 4px 30px rgba(44, 82, 130, 0.2)';
                }
                
                lastScroll = currentScroll;
            });

            // Add keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // Escape to close alerts
                if (e.key === 'Escape') {
                    closeButtons.forEach(btn => btn.click());
                }
            });

            // Add page load animation
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease';
            
            setTimeout(() => {
                document.body.style.opacity = '1';
            }, 100);
            
            // Prevent form resubmission on page refresh
            if (window.history.replaceState) {
                window.history.replaceState(null, null, window.location.href);
            }
        });
    </script>
</body>
</html>