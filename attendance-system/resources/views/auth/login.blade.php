@extends('layouts.app')

@section('content')
<div class="login-wrapper">
    <!-- Animated Background -->
    <div class="bg-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
    </div>

    <!-- Wide Login Container -->
    <div class="wide-login-container">
        <!-- Left Panel - Welcome/Branding -->
        <div class="login-brand-panel">
            <div class="brand-content">
                <center><div class="brand-logo">
                    <img src="{{ asset('logo.png') }}" alt="Brand Logo" class="logo-image"style="width: 150px; height: auto;">
                </div></center>
                <h1 class="brand-title">SIBA Campus<br>Sri Lanka</h1>
                <p class="brand-subtitle">Manage Your things</p>
                <div class="brand-features">
                    <div class="feature">
                        <i class="bi bi-shield-check"></i>
                        <span>Secure Login</span>
                    </div>
                    <div class="feature">
                        <i class="bi bi-clock-history"></i>
                        <span>Real-time Upgrade</span>
                    </div>
                    <div class="feature">
                        <i class="bi bi-graph-up"></i>
                        <span>Managable Dashboard</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel - Login Form -->
        <div class="login-form-panel">
            <div class="form-header">
                <h2>Welcome Back</h2>
                <p>Enter your credentials to continue</p>
            </div>

            <form method="POST" action="/login" class="compact-form">
                @csrf
                
                <div class="form-group">
                    <label for="email">
                        <i class="bi bi-envelope-fill"></i>
                        Email Address
                    </label>
                    <input type="email" 
                           name="email" 
                           id="email"
                           class="form-control-wide" 
                           placeholder="you@example.com" 
                           required
                           autocomplete="email"
                           autofocus>
                </div>

                <div class="form-group">
                    <label for="password">
                        <i class="bi bi-lock-fill"></i>
                        Password
                    </label>
                    <input type="password" 
                           name="password" 
                           id="password"
                           class="form-control-wide" 
                           placeholder="Enter your password" 
                           required
                           autocomplete="current-password">
                </div>

                <div class="form-actions">
                    <div class="remember-section">
                        <input type="checkbox" id="rememberMe">
                        <label for="rememberMe">Keep me logged in</label>
                    </div>
                    <a href="#" class="forgot-password">Forgot Password?</a>
                </div>

                <button type="submit" class="login-btn-wide">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Sign In to Dashboard
                </button>

                <div class="form-divider">
                    <span>New User?</span>
                </div>

                <div class="registration-buttons">
                    <a href="/register/student" class="reg-btn student-reg">
                        <i class="bi bi-mortarboard-fill"></i>
                        <div>
                            <span class="reg-title">Student</span>
                            <span class="reg-sub">Create student account</span>
                        </div>
                        <i class="bi bi-chevron-right"></i>
                    </a>

                    <a href="/register/lecturer" class="reg-btn lecturer-reg">
                        <i class="bi bi-person-badge-fill"></i>
                        <div>
                            <span class="reg-title">Lecturer</span>
                            <span class="reg-sub">Create lecturer account</span>
                        </div>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </form>

            <div class="form-footer">
                <p>© {{ date('Y') }} Attendance System v2.0</p>
                <div class="footer-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                    <a href="#">Support</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    /* Reset and Base */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body, html {
        height: 100%;
        overflow: hidden;
    }

    body {
        margin: 0;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
    }

    /* Hide navbar completely */
    .navbar, nav, header, .app-header {
        display: none !important;
    }

    /* Animated Background */
    .login-wrapper {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        overflow: hidden;
    }

    .bg-shapes {
        position: absolute;
        width: 100%;
        height: 100%;
        pointer-events: none;
    }

    .shape {
        position: absolute;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        filter: blur(40px);
    }

    .shape-1 {
        width: 400px;
        height: 400px;
        top: -150px;
        right: -150px;
    }

    .shape-2 {
        width: 300px;
        height: 300px;
        bottom: -100px;
        left: -100px;
    }

    .shape-3 {
        width: 200px;
        height: 200px;
        top: 50%;
        left: 10%;
    }

    .shape-4 {
        width: 150px;
        height: 150px;
        bottom: 30%;
        right: 15%;
    }

    /* Wide Container - Horizontal Layout */
    .wide-login-container {
        display: flex;
        width: 100%;
        max-width: 1100px;
        height: 580px;
        background: white;
        border-radius: 24px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        overflow: hidden;
        position: relative;
        z-index: 1;
        animation: slideUp 0.6s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Left Brand Panel - 40% width */
    .login-brand-panel {
        flex: 0 0 40%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 50px 40px;
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .login-brand-panel::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }

    .brand-content {
        position: relative;
        z-index: 1;
    }

    .brand-logo {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 30px;
        font-size: 36px;
        backdrop-filter: blur(10px);
    }

    .brand-title {
        font-size: 36px;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 15px;
        letter-spacing: -0.5px;
    }

    .brand-subtitle {
        font-size: 16px;
        opacity: 0.9;
        margin-bottom: 40px;
        line-height: 1.5;
    }

    .brand-features {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .feature {
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 15px;
    }

    .feature i {
        font-size: 20px;
        background: rgba(255, 255, 255, 0.2);
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Right Form Panel - 60% width */
    .login-form-panel {
        flex: 0 0 60%;
        padding: 50px 60px;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
        max-height: 580px;
    }

    .form-header {
        margin-bottom: 40px;
    }

    .form-header h2 {
        font-size: 32px;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 8px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .form-header p {
        color: #718096;
        font-size: 15px;
    }

    /* Compact Form */
    .compact-form {
        flex: 1;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #4a5568;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .form-group label i {
        color: #667eea;
        font-size: 16px;
    }

    .form-control-wide {
        width: 100%;
        padding: 16px 20px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 15px;
        background: #f8fafc;
        transition: all 0.3s ease;
        outline: none;
    }

    .form-control-wide:focus {
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .form-control-wide::placeholder {
        color: #a0aec0;
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .remember-section {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .remember-section input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: #667eea;
        cursor: pointer;
    }

    .remember-section label {
        color: #4a5568;
        font-size: 14px;
        cursor: pointer;
    }

    .forgot-password {
        color: #667eea;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .forgot-password:hover {
        color: #764ba2;
        text-decoration: underline;
    }

    /* Login Button */
    .login-btn-wide {
        width: 100%;
        padding: 18px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 30px;
    }

    .login-btn-wide:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
    }

    .login-btn-wide i {
        font-size: 18px;
    }

    /* Divider */
    .form-divider {
        display: flex;
        align-items: center;
        margin: 30px 0;
        color: #a0aec0;
        font-size: 14px;
        font-weight: 500;
    }

    .form-divider::before,
    .form-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e2e8f0;
    }

    .form-divider span {
        padding: 0 15px;
        background: white;
    }

    /* Registration Buttons */
    .registration-buttons {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-bottom: 30px;
    }

    .reg-btn {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 18px 20px;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 2px solid #e2e8f0;
        background: #f8fafc;
    }

    .reg-btn:hover {
        transform: translateY(-2px);
        border-color: transparent;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .reg-btn i:first-child {
        font-size: 24px;
    }

    .reg-btn i:last-child {
        margin-left: auto;
        color: #a0aec0;
        transition: transform 0.3s ease;
    }

    .reg-btn:hover i:last-child {
        transform: translateX(5px);
        color: #667eea;
    }

    .reg-title {
        display: block;
        font-weight: 600;
        color: #2d3748;
        font-size: 15px;
    }

    .reg-sub {
        display: block;
        font-size: 13px;
        color: #718096;
        margin-top: 2px;
    }

    .student-reg:hover {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(5, 150, 105, 0.1) 100%);
        border-color: #10b981;
    }

    .lecturer-reg:hover {
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, rgba(2, 132, 199, 0.1) 100%);
        border-color: #0ea5e9;
    }

    /* Form Footer */
    .form-footer {
        margin-top: auto;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
        text-align: center;
        color: #718096;
        font-size: 13px;
    }

    .form-footer p {
        margin-bottom: 10px;
    }

    .footer-links {
        display: flex;
        justify-content: center;
        gap: 20px;
    }

    .footer-links a {
        color: #718096;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .footer-links a:hover {
        color: #667eea;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .wide-login-container {
            max-width: 900px;
            height: 540px;
        }
        
        .login-brand-panel {
            padding: 40px 30px;
        }
        
        .login-form-panel {
            padding: 40px 50px;
        }
    }

    @media (max-width: 768px) {
        .login-wrapper {
            padding: 0;
            overflow-y: auto;
        }
        
        .wide-login-container {
            flex-direction: column;
            max-width: 100%;
            height: auto;
            min-height: 100vh;
            border-radius: 0;
        }
        
        .login-brand-panel {
            flex: 0 0 auto;
            padding: 40px 30px;
        }
        
        .login-form-panel {
            flex: 1;
            padding: 40px 30px;
            max-height: none;
        }
        
        .form-header h2 {
            font-size: 28px;
        }
    }

    @media (max-width: 480px) {
        .login-brand-panel {
            padding: 30px 20px;
        }
        
        .login-form-panel {
            padding: 30px 20px;
        }
        
        .brand-title {
            font-size: 28px;
        }
        
        .form-header h2 {
            font-size: 24px;
        }
        
        .form-control-wide,
        .login-btn-wide,
        .reg-btn {
            padding: 14px;
        }
    }

    /* Remove scrollbar but keep functionality */
    .login-form-panel::-webkit-scrollbar {
        width: 6px;
    }

    .login-form-panel::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .login-form-panel::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }

    .login-form-panel::-webkit-scrollbar-thumb:hover {
        background: #a1a1a1;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Remove any existing navbar
        const navElements = document.querySelectorAll('.navbar, nav, header, .app-header');
        navElements.forEach(el => {
            el.style.display = 'none';
            el.remove();
        });

        // Add smooth animations
        const formGroups = document.querySelectorAll('.form-group');
        formGroups.forEach((group, index) => {
            group.style.opacity = '0';
            group.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                group.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                group.style.opacity = '1';
                group.style.transform = 'translateY(0)';
            }, index * 100 + 200);
        });

        // Add input focus effects
        const inputs = document.querySelectorAll('.form-control-wide');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Add button hover effects
        const buttons = document.querySelectorAll('.login-btn-wide, .reg-btn');
        buttons.forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.3s ease';
            });
        });

        // Preload form for smooth experience
        window.addEventListener('load', function() {
            document.body.style.opacity = '1';
        });
    });
</script>
@endsection