@extends('layouts.app')

@section('content')
<div class="university-registration-wrapper">
    <!-- Animated Background -->
    <div class="registration-bg">
        <div class="floating-icon">
            <i class="bi bi-mortarboard"></i>
        </div>
        <div class="floating-icon">
            <i class="bi bi-book"></i>
        </div>
        <div class="floating-icon">
            <i class="bi bi-pencil"></i>
        </div>
        <div class="floating-icon">
            <i class="bi bi-laptop"></i>
        </div>
    </div>

    <!-- Main Registration Card - LARGER SIZE -->
    <div class="registration-card extra-wide-card">
        <!-- Header Section -->
        <div class="registration-header">
            <div class="header-icon">
                <img src="{{ asset('logo.png') }}" alt="Brand Logo" class="logo-image"style="width: 150px; height: auto;">
            </div>
            <h1 class="registration-title">Join <span class="highlight">SIBA Campus</span></h1>
            <p class="registration-subtitle">Begin your academic journey with us</p>
        </div>

        <!-- Success/Error Messages -->
        <div class="messages-container">
            @if(session('success'))
                <div class="alert-message success">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>
                        <strong>Registration Successful!</strong>
                        <p>{{ session('success') }}</p>
                    </div>
                    <button type="button" class="close-btn">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert-message error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <strong>Registration Failed</strong>
                        <p>{{ session('error') }}</p>
                    </div>
                    <button type="button" class="close-btn">&times;</button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert-message warning">
                    <i class="bi bi-exclamation-octagon-fill"></i>
                    <div>
                        <strong>Please fix the following errors:</strong>
                        <ul class="error-list">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>

        <!-- Progress Steps -->
        <div class="progress-steps">
            <div class="step active">
                <div class="step-number">1</div>
                <span class="step-label">Account</span>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <span class="step-label">Profile</span>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <span class="step-label">Verification</span>
            </div>
        </div>

        <!-- Registration Form -->
        <form method="POST" action="{{ url('/register/student') }}" class="registration-form">
            @csrf

            <!-- Form Grid for Extra Wide Card - ALL 3 FIELDS IN FIRST ROW -->
            <div class="form-grid-extra-wide">
                <!-- Row 1 - Full Name, Email, Student ID -->
                <div class="form-row-3col">
                    <!-- Full Name -->
                    <div class="form-group-3col">
                        <div class="input-group-3col">
                            <div class="input-icon">
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <input type="text" 
                                   name="name" 
                                   class="modern-input-3col" 
                                   placeholder="Full Name"
                                   value="{{ old('name') }}"
                                   required
                                   autocomplete="name"
                                   autofocus>
                        </div>
                        <div class="input-hint">Complete name as per records</div>
                    </div>

                    <!-- Email -->
                    <div class="form-group-3col">
                        <div class="input-group-3col">
                            <div class="input-icon">
                                <i class="bi bi-envelope-at"></i>
                            </div>
                            <input type="email" 
                                   name="email" 
                                   class="modern-input-3col" 
                                   placeholder="Email Address"
                                   value="{{ old('email') }}"
                                   required
                                   autocomplete="email">
                        </div>
                        <div class="input-hint">University email preferred</div>
                    </div>

                    <!-- Student ID -->
                    <div class="form-group-3col">
                        <div class="input-group-3col">
                            <div class="input-icon">
                                <i class="bi bi-credit-card"></i>
                            </div>
                            <input type="text" 
                                   name="student_id" 
                                   class="modern-input-3col" 
                                   placeholder="Student ID"
                                   value="{{ old('student_id') }}"
                                   required
                                   autocomplete="off">
                        </div>
                        <div class="input-hint">Your student ID number</div>
                    </div>
                </div>

                <!-- Row 2 - Password fields -->
                <div class="form-row-2col">
                    <!-- Password -->
                    <div class="form-group-2col">
                        <div class="input-group-2col">
                            <div class="input-icon">
                                <i class="bi bi-lock"></i>
                            </div>
                            <input type="password" 
                                   name="password" 
                                   id="password-input"
                                   class="modern-input-2col" 
                                   placeholder="Create Password"
                                   required
                                   autocomplete="new-password">
                            <button type="button" class="password-toggle">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength-container">
                            <div class="strength-labels">
                                <span class="strength-label">Password Strength:</span>
                                <span class="strength-value" id="strength-text">None</span>
                            </div>
                            <div class="strength-meter">
                                <div class="strength-bar" id="strength-bar"></div>
                            </div>
                            <div class="strength-requirements">
                                <span class="requirement" id="length-req">✓ 8+ characters</span>
                                <span class="requirement" id="uppercase-req">✓ Uppercase letter</span>
                                <span class="requirement" id="number-req">✓ Number</span>
                                <span class="requirement" id="special-req">✓ Special character</span>
                            </div>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group-2col">
                        <div class="input-group-2col">
                            <div class="input-icon">
                                <i class="bi bi-lock-fill"></i>
                            </div>
                            <input type="password" 
                                   name="password_confirmation" 
                                   id="confirm-password"
                                   class="modern-input-2col" 
                                   placeholder="Confirm Password"
                                   required
                                   autocomplete="new-password">
                            <button type="button" class="password-toggle">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="password-match" id="password-match">
                            <i class="bi bi-check-circle"></i>
                            <span>Passwords match</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Terms Agreement -->
            <div class="terms-agreement">
                <label class="terms-checkbox">
                    <input type="checkbox" name="terms" id="terms-checkbox" required>
                    <span class="checkbox-custom"></span>
                    <span class="terms-text">
                        I agree to the 
                        <a href="/terms" class="terms-link">Terms of Service</a> and 
                        <a href="/privacy" class="terms-link">Privacy Policy</a>
                    </span>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="registration-btn" id="submit-btn">
                <span class="btn-text">Complete Registration</span>
                <i class="bi bi-arrow-right-circle"></i>
            </button>

            <!-- Divider -->
            <div class="form-divider">
                <span>Already a member?</span>
            </div>

            <!-- Login Link -->
            <div class="login-link-container">
                <a href="{{ url('/login') }}" class="login-link">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Sign in to your account
                </a>
            </div>
        </form>

        <!-- Footer -->
        <div class="registration-footer">
            <div class="security-info">
                <i class="bi bi-shield-check"></i>
                <span>Your data is securely encrypted</span>
            </div>
            <div class="support-info">
                Need help? Contact 
                <a href="mailto:admissions@siba.edu" class="support-link">admissions@siba.edu</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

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
    }

    /* Reset and Base */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body, html {
        height: 100%;
        overflow-x: hidden;
    }

    body {
        font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
        background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
        color: var(--siba-text);
        position: relative;
    }

    /* Hide default navbar */
    .navbar, nav, header {
        display: none !important;
    }

    /* Main Wrapper */
    .university-registration-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        position: relative;
        overflow: hidden;
    }

    /* Animated Background */
    .registration-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
    }

    .floating-icon {
        position: absolute;
        font-size: 40px;
        color: rgba(44, 82, 130, 0.1);
        animation: float 6s ease-in-out infinite;
    }

    .floating-icon:nth-child(1) {
        top: 10%;
        left: 10%;
        animation-delay: 0s;
    }

    .floating-icon:nth-child(2) {
        top: 20%;
        right: 15%;
        animation-delay: 2s;
    }

    .floating-icon:nth-child(3) {
        bottom: 15%;
        left: 20%;
        animation-delay: 4s;
    }

    .floating-icon:nth-child(4) {
        bottom: 25%;
        right: 10%;
        animation-delay: 1s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(10deg); }
    }

    /* Main Registration Card - EXTRA WIDE VERSION */
    .registration-card.extra-wide-card {
        width: 100%;
        max-width: 1000px; /* Increased to 1000px */
        background: white;
        border-radius: 24px; /* Slightly larger radius */
        box-shadow: 0 25px 70px rgba(44, 82, 130, 0.2); /* Stronger shadow */
        padding: 55px 70px; /* Increased padding */
        position: relative;
        z-index: 1;
        animation: slideInUp 0.8s ease-out;
        border: 1px solid var(--siba-border);
        margin: 0 auto;
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Header Section - Adjusted for wider card */
    .registration-header {
        text-align: center;
        margin-bottom: 45px; /* Increased margin */
        padding-bottom: 35px; /* Increased padding */
        border-bottom: 2px solid var(--siba-border);
        position: relative;
    }

    .registration-header::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px; /* Wider underline */
        height: 4px;
        background: var(--gradient-primary);
        border-radius: 2px;
    }

  .header-icon {
    width: 155px; /* Increased from 100px */
    height: 80px; /* Increased from 100px */
    margin: 0 auto 25px;
    background: linear-gradient(135deg, #eee6ffff 0%, #bbb2f5ff 100%);
    border-radius: 25px; /* Slightly larger radius */
    display: flex;
    align-items: center;
    justify-content: center;
    border: 3px solid #d1c6f6ff;
    box-shadow: 0 15px 40px rgba(89, 56, 161, 0.3);
    animation: pulse 2s infinite;
    position: relative;
    overflow: hidden;
    padding: 15px; /* Keep reasonable padding */
}



    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .registration-title {
        font-size: 36px; /* Larger title */
        font-weight: 800;
        color: var(--siba-dark);
        margin-bottom: 12px;
        letter-spacing: -0.5px;
    }

    .highlight {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 38px; /* Slightly larger highlight */
    }

    .registration-subtitle {
        font-size: 18px; /* Larger subtitle */
        color: var(--siba-gray);
        font-weight: 500;
    }

    /* Messages Container */
    .messages-container {
        margin-bottom: 35px; /* Increased margin */
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .alert-message {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 22px; /* Slightly larger padding */
        border-radius: 14px; /* Larger radius */
        margin-bottom: 18px;
        animation: slideInRight 0.5s ease-out;
        position: relative;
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

    .alert-message.success {
        background: linear-gradient(135deg, rgba(56, 161, 105, 0.1) 0%, rgba(72, 187, 120, 0.1) 100%);
        border: 2px solid rgba(56, 161, 105, 0.3);
        border-left: 6px solid var(--success-color);
    }

    .alert-message.error {
        background: linear-gradient(135deg, rgba(229, 62, 62, 0.1) 0%, rgba(245, 101, 101, 0.1) 100%);
        border: 2px solid rgba(229, 62, 62, 0.3);
        border-left: 6px solid var(--error-color);
    }

    .alert-message.warning {
        background: linear-gradient(135deg, rgba(237, 137, 54, 0.1) 0%, rgba(246, 173, 85, 0.1) 100%);
        border: 2px solid rgba(237, 137, 54, 0.3);
        border-left: 6px solid var(--warning-color);
    }

    .alert-message i {
        font-size: 26px; /* Slightly larger icons */
        flex-shrink: 0;
        margin-top: 2px;
    }

    .alert-message.success i {
        color: var(--success-color);
    }

    .alert-message.error i {
        color: var(--error-color);
    }

    .alert-message.warning i {
        color: var(--warning-color);
    }

    .alert-message strong {
        display: block;
        font-size: 17px; /* Slightly larger */
        font-weight: 700;
        margin-bottom: 5px;
        color: var(--siba-dark);
    }

    .alert-message p,
    .error-list {
        font-size: 15px; /* Slightly larger */
        color: var(--siba-text);
        line-height: 1.5;
    }

    .error-list {
        list-style: none;
        padding-left: 0;
        margin-top: 10px;
    }

    .error-list li {
        position: relative;
        padding-left: 22px; /* Slightly larger */
        margin-bottom: 6px;
    }

    .error-list li::before {
        content: '•';
        position: absolute;
        left: 0;
        color: var(--warning-color);
        font-weight: bold;
        font-size: 18px;
    }

    .close-btn {
        background: none;
        border: none;
        font-size: 26px; /* Slightly larger */
        color: var(--siba-gray);
        cursor: pointer;
        padding: 0;
        width: 26px;
        height: 26px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: color 0.3s ease;
        position: absolute;
        top: 18px;
        right: 18px;
    }

    .close-btn:hover {
        color: var(--siba-dark);
    }

    /* Progress Steps */
    .progress-steps {
        display: flex;
        justify-content: space-between;
        margin-bottom: 45px; /* Increased margin */
        position: relative;
        padding: 0 30px; /* Increased padding */
        max-width: 500px; /* Wider steps */
        margin-left: auto;
        margin-right: auto;
    }

    .progress-steps::before {
        content: '';
        position: absolute;
        top: 18px; /* Adjusted position */
        left: 70px; /* Adjusted for wider container */
        right: 70px;
        height: 4px; /* Thicker line */
        background: var(--siba-border);
        z-index: 0;
    }

    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 1;
    }

    .step-number {
        width: 36px; /* Larger step numbers */
        height: 36px;
        border-radius: 50%;
        background: var(--siba-light);
        border: 3px solid var(--siba-border);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800; /* Bolder */
        font-size: 16px; /* Larger font */
        color: var(--siba-gray);
        margin-bottom: 10px;
        transition: all 0.3s ease;
    }

    .step.active .step-number {
        background: var(--gradient-primary);
        border-color: var(--siba-primary);
        color: white;
        transform: scale(1.15); /* Slightly larger scale */
        box-shadow: 0 6px 20px rgba(44, 82, 130, 0.4);
    }

    .step-label {
        font-size: 13px; /* Slightly larger */
        font-weight: 700; /* Bolder */
        color: var(--siba-gray);
        text-transform: uppercase;
        letter-spacing: 0.8px; /* Slightly more spacing */
    }

    .step.active .step-label {
        color: var(--siba-primary);
    }

    /* Form Grid for Extra Wide Card */
    .form-grid-extra-wide {
        width: 100%;
        margin-bottom: 35px; /* Increased margin */
    }

    /* 3 Column Row (Full Name, Email, Student ID) */
    .form-row-3col {
        display: flex;
        gap: 25px; /* Adjusted gap */
        margin-bottom: 30px; /* Increased margin */
        animation: slideInUp 0.5s ease-out;
        animation-fill-mode: both;
    }

    .form-row-3col:nth-child(1) { animation-delay: 0.1s; }

    .form-group-3col {
        flex: 1;
        min-width: 0; /* Allows flex items to shrink properly */
    }

    .input-group-3col {
        position: relative;
    }

    /* 2 Column Row (Password fields) */
    .form-row-2col {
        display: flex;
        gap: 25px; /* Same gap as 3col row */
        margin-bottom: 0;
        animation: slideInUp 0.5s ease-out;
        animation-fill-mode: both;
    }

    .form-row-2col:nth-child(2) { animation-delay: 0.2s; }

    .form-group-2col {
        flex: 1;
    }

    .input-group-2col {
        position: relative;
    }

    /* Common input styles for both 3col and 2col */
    .input-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--siba-gray);
        font-size: 18px;
        z-index: 2;
        transition: color 0.3s ease;
    }

    .modern-input-3col,
    .modern-input-2col {
        width: 100%;
        padding: 18px 20px 18px 55px;
        border: 2px solid var(--siba-border);
        border-radius: 12px;
        font-size: 15px;
        color: var(--siba-text);
        background: var(--siba-light);
        transition: all 0.3s ease;
        outline: none;
        font-weight: 500;
    }

    .modern-input-3col:focus,
    .modern-input-2col:focus {
        border-color: var(--siba-primary);
        background: white;
        box-shadow: 0 0 0 4px rgba(44, 82, 130, 0.15); /* Slightly stronger shadow */
        transform: translateY(-3px); /* Slightly larger lift */
    }

    .modern-input-3col:focus + .input-icon,
    .modern-input-2col:focus + .input-icon {
        color: var(--siba-primary);
        animation: bounce 0.5s ease;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(-50%) scale(1); }
        50% { transform: translateY(-50%) scale(1.2); }
    }

    .input-hint {
        font-size: 12px;
        color: var(--siba-gray);
        margin-top: 8px;
        padding-left: 5px;
        transition: color 0.3s ease;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .modern-input-3col:focus ~ .input-hint,
    .modern-input-2col:focus ~ .input-hint {
        color: var(--siba-primary);
    }

    /* Password Toggle */
    .password-toggle {
        position: absolute;
        right: 18px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--siba-gray);
        font-size: 18px;
        cursor: pointer;
        padding: 0;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: color 0.3s ease;
        z-index: 2;
    }

    .password-toggle:hover {
        color: var(--siba-primary);
    }

    /* Password Strength Container */
    .password-strength-container {
        margin-top: 15px; /* Increased margin */
        padding: 18px; /* Increased padding */
        background: var(--siba-light);
        border-radius: 12px; /* Larger radius */
        border: 1px solid var(--siba-border);
    }

    .strength-labels {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px; /* Increased margin */
    }

    .strength-label {
        font-size: 14px; /* Slightly larger */
        font-weight: 600;
        color: var(--siba-dark);
    }

    .strength-value {
        font-size: 14px; /* Slightly larger */
        font-weight: 700;
        padding: 4px 12px; /* Slightly larger padding */
        border-radius: 20px;
        transition: all 0.3s ease;
    }

    .strength-value.none {
        color: var(--siba-gray);
        background: rgba(113, 128, 150, 0.1);
    }

    .strength-value.weak {
        color: #e53e3e;
        background: rgba(229, 62, 62, 0.1);
    }

    .strength-value.fair {
        color: #ed8936;
        background: rgba(237, 137, 54, 0.1);
    }

    .strength-value.good {
        color: #4299e1;
        background: rgba(66, 153, 225, 0.1);
    }

    .strength-value.strong {
        color: #38a169;
        background: rgba(56, 161, 105, 0.1);
    }

    .strength-meter {
        height: 8px; /* Thicker meter */
        background: var(--siba-border);
        border-radius: 4px;
        overflow: hidden;
        margin-bottom: 15px; /* Increased margin */
        position: relative;
    }

    .strength-bar {
        height: 100%;
        width: 0%;
        border-radius: 4px;
        transition: all 0.4s ease;
        background: var(--siba-gray);
    }

    .strength-bar.weak {
        width: 25%;
        background: #e53e3e;
    }

    .strength-bar.fair {
        width: 50%;
        background: #ed8936;
    }

    .strength-bar.good {
        width: 75%;
        background: #4299e1;
    }

    .strength-bar.strong {
        width: 100%;
        background: #38a169;
    }

    .strength-requirements {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px; /* Increased gap */
    }

    .requirement {
        font-size: 12px; /* Slightly larger */
        color: var(--siba-gray);
        display: flex;
        align-items: center;
        gap: 6px; /* Increased gap */
        transition: all 0.3s ease;
    }

    .requirement i {
        font-size: 11px;
        opacity: 0.5;
    }

    .requirement.met {
        color: var(--success-color);
    }

    .requirement.met i {
        opacity: 1;
        color: var(--success-color);
    }

    /* Password Match Indicator */
    .password-match {
        margin-top: 10px; /* Increased margin */
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px; /* Slightly larger */
        color: var(--siba-gray);
        opacity: 0;
        transition: all 0.3s ease;
    }

    .password-match.visible {
        opacity: 1;
    }

    .password-match.matching {
        color: var(--success-color);
    }

    .password-match.not-matching {
        color: var(--error-color);
    }

    .password-match i {
        font-size: 15px; /* Slightly larger */
    }

    /* Terms Agreement */
    .terms-agreement {
        margin-bottom: 35px; /* Increased margin */
        animation: fadeIn 0.6s ease-out 0.6s both;
    }

    .terms-checkbox {
        display: flex;
        align-items: center;
        gap: 15px;
        cursor: pointer;
        color: var(--siba-text);
        font-size: 15px; /* Slightly larger */
    }

    .terms-checkbox input[type="checkbox"] {
        display: none;
    }

    .checkbox-custom {
        width: 22px; /* Slightly larger */
        height: 22px;
        border: 2px solid var(--siba-border);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .terms-checkbox input:checked + .checkbox-custom {
        background: var(--gradient-primary);
        border-color: var(--siba-primary);
    }

    .checkbox-custom::after {
        content: '✓';
        color: white;
        font-size: 13px; /* Slightly larger */
        font-weight: bold;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .terms-checkbox input:checked + .checkbox-custom::after {
        opacity: 1;
    }

    .terms-link {
        color: var(--siba-primary);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .terms-link:hover {
        color: var(--siba-dark);
        text-decoration: underline;
    }

    /* Registration Button */
    .registration-btn {
        width: 100%;
        padding: 22px; /* Increased padding */
        background: linear-gradient(135deg, #442c82ff 0%, #5c42e1ff 100%);
        box-shadow: 0 12px 35px rgba(44, 82, 130, 0.35);
        color: white;
        border: none;
        border-radius: 14px; /* Larger radius */
        font-size: 18px; /* Larger font */
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px; /* Increased gap */
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 35px; /* Increased margin */
        letter-spacing: 0.6px; /* Slightly more spacing */
        text-transform: uppercase;
        /*animation: pulse 2s infinite;*/
        box-shadow: 0 12px 35px rgba(56, 105, 161, 0.35); /* Stronger shadow */
    }

    .registration-btn:hover {
        transform: translateY(-4px); /* Larger lift */
        box-shadow: 0 18px 45px rgba(56, 100, 161, 0.5); /* Stronger shadow */
    }

    .registration-btn:active {
        transform: translateY(-2px);
    }

    .registration-btn i {
        font-size: 22px; /* Larger icon */
        transition: transform 0.3s ease;
    }

    .registration-btn:hover i {
        transform: translateX(6px); /* Slightly larger movement */
    }

    /* Form Divider */
    .form-divider {
        display: flex;
        align-items: center;
        margin: 35px 0; /* Increased margin */
        color: var(--siba-gray);
        font-size: 15px; /* Slightly larger */
        font-weight: 500;
    }

    .form-divider::before,
    .form-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--siba-border);
    }

    .form-divider span {
        padding: 0 25px; /* Increased padding */
        background: white;
    }

    /* Login Link */
    .login-link-container {
        text-align: center;
        margin-bottom: 35px; /* Increased margin */
    }

    .login-link {
        display: inline-flex;
        align-items: center;
        gap: 12px; /* Increased gap */
        color: var(--siba-primary);
        font-weight: 600;
        font-size: 16px; /* Slightly larger */
        text-decoration: none;
        padding: 15px 30px; /* Increased padding */
        border: 2px solid var(--siba-border);
        border-radius: 12px; /* Larger radius */
        transition: all 0.3s ease;
    }

    .login-link:hover {
        background: var(--siba-light);
        border-color: var(--siba-primary);
        transform: translateY(-3px); /* Larger lift */
        box-shadow: 0 8px 20px rgba(44, 82, 130, 0.15); /* Stronger shadow */
    }

    .login-link i {
        font-size: 20px; /* Larger icon */
    }

    /* Footer */
    .registration-footer {
        padding-top: 30px; /* Increased padding */
        border-top: 1px solid var(--siba-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14px; /* Slightly larger */
        color: var(--siba-gray);
    }

    .security-info {
        display: flex;
        align-items: center;
        gap: 10px; /* Increased gap */
    }

    .security-info i {
        color: var(--success-color);
        font-size: 18px; /* Larger icon */
    }

    .support-link {
        color: var(--siba-primary);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .support-link:hover {
        color: var(--siba-dark);
        text-decoration: underline;
    }

    /* Responsive Design */
    @media (max-width: 1100px) {
        .registration-card.extra-wide-card {
            max-width: 900px;
            padding: 45px 50px;
        }
        
        .form-row-3col {
            flex-wrap: wrap;
        }
        
        .form-group-3col {
            flex: 0 0 calc(50% - 12.5px); /* 2 columns */
        }
        
        .form-row-3col .form-group-3col:last-child {
            flex: 0 0 100%; /* Student ID full width */
            margin-top: 10px;
        }
    }

    @media (max-width: 768px) {
        .registration-card.extra-wide-card {
            max-width: 95%;
            padding: 35px 30px;
        }
        
        .registration-title {
            font-size: 30px;
        }
        
        .highlight {
            font-size: 32px;
        }
        
        .registration-subtitle {
            font-size: 16px;
        }
        
        .header-icon {
            width: 75px;
            height: 75px;
            font-size: 36px;
        }
        
        .form-row-3col,
        .form-row-2col {
            flex-direction: column;
            gap: 20px;
        }
        
        .form-group-3col,
        .form-group-2col {
            width: 100%;
        }
        
        .modern-input-3col,
        .modern-input-2col {
            padding: 16px 20px 16px 50px;
        }
        
        .registration-btn {
            padding: 20px;
            font-size: 16px;
        }
        
        .registration-footer {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
        
        .progress-steps {
            max-width: 350px;
        }
        
        .progress-steps::before {
            left: 50px;
            right: 50px;
        }
        
        .strength-requirements {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .registration-card.extra-wide-card {
            padding: 30px 25px;
        }
        
        .registration-title {
            font-size: 26px;
        }
        
        .highlight {
            font-size: 28px;
        }
        
        .registration-subtitle {
            font-size: 15px;
        }
        
        .alert-message {
            padding: 18px;
        }
        
        .modern-input-3col,
        .modern-input-2col {
            font-size: 14px;
        }
        
        .registration-btn {
            padding: 18px;
            font-size: 15px;
        }
        
        .login-link {
            padding: 12px 25px;
            font-size: 15px;
        }
        
        .progress-steps {
            max-width: 300px;
            padding: 0 15px;
        }
        
        .progress-steps::before {
            left: 40px;
            right: 40px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Hide default navbar
        document.querySelectorAll('.navbar, nav, header').forEach(el => {
            el.style.display = 'none';
        });

        // Password toggle functionality
        const passwordToggles = document.querySelectorAll('.password-toggle');
        passwordToggles.forEach(toggle => {
            toggle.addEventListener('click', function() {
                const input = this.parentElement.querySelector('.modern-input-2col');
                const icon = this.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                }
            });
        });

        // Password Strength Meter
        const passwordInput = document.getElementById('password-input');
        const confirmPasswordInput = document.getElementById('confirm-password');
        const strengthBar = document.getElementById('strength-bar');
        const strengthText = document.getElementById('strength-text');
        const passwordMatch = document.getElementById('password-match');
        
        // Requirement elements
        const lengthReq = document.getElementById('length-req');
        const uppercaseReq = document.getElementById('uppercase-req');
        const numberReq = document.getElementById('number-req');
        const specialReq = document.getElementById('special-req');

        function checkPasswordStrength(password) {
            let score = 0;
            const requirements = {
                length: false,
                uppercase: false,
                number: false,
                special: false
            };

            // Check length
            if (password.length >= 8) {
                score += 25;
                requirements.length = true;
                lengthReq.classList.add('met');
                lengthReq.innerHTML = '<i class="bi bi-check-circle"></i> 8+ characters';
            } else {
                lengthReq.classList.remove('met');
                lengthReq.innerHTML = '<i class="bi bi-circle"></i> 8+ characters';
            }

            // Check uppercase
            if (/[A-Z]/.test(password)) {
                score += 25;
                requirements.uppercase = true;
                uppercaseReq.classList.add('met');
                uppercaseReq.innerHTML = '<i class="bi bi-check-circle"></i> Uppercase letter';
            } else {
                uppercaseReq.classList.remove('met');
                uppercaseReq.innerHTML = '<i class="bi bi-circle"></i> Uppercase letter';
            }

            // Check number
            if (/[0-9]/.test(password)) {
                score += 25;
                requirements.number = true;
                numberReq.classList.add('met');
                numberReq.innerHTML = '<i class="bi bi-check-circle"></i> Number';
            } else {
                numberReq.classList.remove('met');
                numberReq.innerHTML = '<i class="bi bi-circle"></i> Number';
            }

            // Check special character
            if (/[^A-Za-z0-9]/.test(password)) {
                score += 25;
                requirements.special = true;
                specialReq.classList.add('met');
                specialReq.innerHTML = '<i class="bi bi-check-circle"></i> Special character';
            } else {
                specialReq.classList.remove('met');
                specialReq.innerHTML = '<i class="bi bi-circle"></i> Special character';
            }

            // Update strength bar and text
            strengthBar.classList.remove('weak', 'fair', 'good', 'strong');
            strengthText.classList.remove('weak', 'fair', 'good', 'strong');
            
            if (password.length === 0) {
                strengthBar.style.width = '0%';
                strengthBar.style.backgroundColor = '';
                strengthText.textContent = 'None';
                strengthText.className = 'strength-value none';
            } else if (score < 50) {
                strengthBar.style.width = '25%';
                strengthBar.classList.add('weak');
                strengthText.textContent = 'Weak';
                strengthText.className = 'strength-value weak';
            } else if (score < 75) {
                strengthBar.style.width = '50%';
                strengthBar.classList.add('fair');
                strengthText.textContent = 'Fair';
                strengthText.className = 'strength-value fair';
            } else if (score < 100) {
                strengthBar.style.width = '75%';
                strengthBar.classList.add('good');
                strengthText.textContent = 'Good';
                strengthText.className = 'strength-value good';
            } else {
                strengthBar.style.width = '100%';
                strengthBar.classList.add('strong');
                strengthText.textContent = 'Strong';
                strengthText.className = 'strength-value strong';
            }

            return score;
        }

        function checkPasswordMatch() {
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;
            
            if (confirmPassword.length === 0) {
                passwordMatch.classList.remove('visible', 'matching', 'not-matching');
                return;
            }
            
            passwordMatch.classList.add('visible');
            
            if (password === confirmPassword) {
                passwordMatch.classList.remove('not-matching');
                passwordMatch.classList.add('matching');
                passwordMatch.innerHTML = '<i class="bi bi-check-circle"></i> Passwords match';
            } else {
                passwordMatch.classList.remove('matching');
                passwordMatch.classList.add('not-matching');
                passwordMatch.innerHTML = '<i class="bi bi-x-circle"></i> Passwords do not match';
            }
        }

        // Event listeners for password strength
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                checkPasswordStrength(this.value);
                checkPasswordMatch();
            });
            
            // Initial check
            checkPasswordStrength(passwordInput.value);
        }

        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', checkPasswordMatch);
        }

        // Close alert messages
        const closeButtons = document.querySelectorAll('.close-btn');
        closeButtons.forEach(button => {
            button.addEventListener('click', function() {
                this.parentElement.style.opacity = '0';
                this.parentElement.style.transform = 'translateX(20px)';
                setTimeout(() => {
                    this.parentElement.style.display = 'none';
                }, 300);
            });
        });

        // Form validation feedback
        const form = document.querySelector('.registration-form');
        const submitBtn = document.getElementById('submit-btn');
        
        if (form && submitBtn) {
            form.addEventListener('submit', function(e) {
                const btnText = submitBtn.querySelector('.btn-text');
                const originalText = btnText.textContent;
                
                // Check terms agreement
                const termsCheckbox = document.getElementById('terms-checkbox');
                if (!termsCheckbox.checked) {
                    e.preventDefault();
                    alert('Please agree to the Terms of Service and Privacy Policy');
                    return;
                }
                
                // Show loading state
                btnText.textContent = 'Creating Account...';
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.8';
                submitBtn.style.cursor = 'not-allowed';
                
                // Re-enable after 3 seconds (fallback in case form submission fails)
                setTimeout(() => {
                    btnText.textContent = originalText;
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                    submitBtn.style.cursor = 'pointer';
                }, 3000);
            });
        }

        // Add focus effects to inputs
        const inputs = document.querySelectorAll('.modern-input-3col, .modern-input-2col');
        inputs.forEach((input, index) => {
            input.addEventListener('focus', function() {
                this.parentElement.parentElement.style.transform = 'translateY(-5px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.parentElement.style.transform = 'translateY(0)';
            });
            
            // Staggered animation
            setTimeout(() => {
                input.style.opacity = '1';
                input.style.transform = 'translateY(0)';
            }, index * 100 + 500);
        });
    });
</script>
@endsection