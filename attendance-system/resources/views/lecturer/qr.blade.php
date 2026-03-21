@extends('layouts.app')

@section('content')
<div class="qr-page-wrapper">
    <!-- Animated Background -->
    <div class="qr-bg">
        <div class="floating-icon">
            <i class="bi bi-qr-code-scan"></i>
        </div>
        <div class="floating-icon">
            <i class="bi bi-clock-history"></i>
        </div>
        <div class="floating-icon">
            <i class="bi bi-shield-check"></i>
        </div>
        <div class="floating-icon">
            <i class="bi bi-link-45deg"></i>
        </div>
    </div>

    <!-- Main QR Container -->
    <div class="qr-container">
        <!-- Header Section -->
        <div class="qr-header">
            <div class="header-icon">
                <i class="bi bi-qr-code-scan"></i>
            </div>
            <h1 class="qr-title">QR Code Generated</h1>
            <p class="qr-subtitle">Share with students for today's attendance</p>
        </div>

        <!-- Time Alert -->
        <div class="time-alert">
            <div class="alert-icon">
                <i class="bi bi-clock-fill"></i>
            </div>
            <div class="alert-content">
                <h4>QR Code Expires In</h4>
                <div class="countdown-container">
                    <div class="time-unit">
                        <span class="time-value" id="minutes">30</span>
                        <span class="time-label">Minutes</span>
                    </div>
                    <div class="time-separator">:</div>
                    <div class="time-unit">
                        <span class="time-value" id="seconds">00</span>
                        <span class="time-label">Seconds</span>
                    </div>
                </div>
                <p class="alert-text">Scan or share before expiration</p>
            </div>
        </div>

        <!-- QR Code Display -->
        <div class="qr-display-section">
            <div class="qr-card">
                <div class="qr-card-header">
                    <h3>
                        <i class="bi bi-calendar-check"></i>
                        Today's Class - {{ $course->name ?? 'Course' }}
                    </h3>
                    <span class="course-code">{{ $course->code ?? 'N/A' }}</span>
                </div>
                
                <div class="qr-card-body">
                    <!-- QR Code Animation Container -->
                    <div class="qr-animation-container">
                        <div class="qr-frame">
                            <div class="qr-frame-corner top-left"></div>
                            <div class="qr-frame-corner top-right"></div>
                            <div class="qr-frame-corner bottom-left"></div>
                            <div class="qr-frame-corner bottom-right"></div>
                            
                            <!-- QR Code -->
                            <div class="qr-code-wrapper">
                                {!! QrCode::size(350)->generate($url) !!}
                                <div class="qr-scan-line"></div>
                            </div>
                        </div>
                        
                        <div class="qr-scan-instruction">
                            <i class="bi bi-phone"></i>
                            Scan with phone camera
                        </div>
                    </div>
                </div>
                
                <div class="qr-card-footer">
                    <div class="qr-stats">
                        <div class="stat-item">
                            <i class="bi bi-calendar-day"></i>
                            <span>{{ now()->format('F d, Y') }}</span>
                        </div>
                        <div class="stat-item">
                            <i class="bi bi-clock"></i>
                            <span>{{ now()->format('h:i A') }}</span>
                        </div>
                        <div class="stat-item">
                            <i class="bi bi-person-workspace"></i>
                            <span>Lecturer: {{ auth('lecturer')->user()->name ?? 'Lecturer' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alternative URL Section -->
            <div class="url-section">
                <div class="section-header">
                    <h3>
                        <i class="bi bi-link-45deg"></i>
                        Alternative Access Method
                    </h3>
                    <div class="url-badge">
                        <i class="bi bi-shield-check"></i>
                        Secure Link
                    </div>
                </div>
                
                <div class="url-display-container">
                    <div class="url-display">
                        <div class="url-icon">
                            <i class="bi bi-link"></i>
                        </div>
                        <div class="url-text">
                            <span class="full-url">{{ $url }}</span>
                        </div>
                        <button class="copy-btn" id="copy-btn" data-url="{{ $url }}">
                            <i class="bi bi-clipboard"></i>
                            Copy
                        </button>
                    </div>
                    
                    <div class="url-actions">
                        <a href="{{ $url }}" target="_blank" class="url-action-btn">
                            <i class="bi bi-box-arrow-up-right"></i>
                            Open Link
                        </a>
                        <button class="url-action-btn share-btn" id="share-btn">
                            <i class="bi bi-share"></i>
                            Share
                        </button>
                    </div>
                    
                    <p class="url-hint">
                        <i class="bi bi-info-circle"></i>
                        Students can click the link or scan the QR code with their phone camera
                    </p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-section">
            <div class="action-buttons">
                <a href="{{ url()->previous() }}" class="action-btn back-btn">
                    <i class="bi bi-arrow-left-circle"></i>
                    <span>Back to Dashboard</span>
                </a>
                
                <button class="action-btn download-btn" id="download-btn">
                    <i class="bi bi-download"></i>
                    <span>Download QR Code</span>
                </button>
                
                <button class="action-btn refresh-btn" onclick="window.location.reload()">
                    <i class="bi bi-arrow-clockwise"></i>
                    <span>Generate New Code</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    /* University QR Page Theme */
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
        --gradient-warning: linear-gradient(135deg, #ed8936 0%, #f6ad55 100%);
        --gradient-qr: linear-gradient(135deg, #2c5282 0%, #4299e1 100%);
    }

    /* Reset and Base */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .qr-page-wrapper {
        min-height: 100vh;
        padding: 0;
        position: relative;
        overflow-x: hidden;
        background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
    }

    /* Animated Background */
    .qr-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
        opacity: 0.1;
    }

    .floating-icon {
        position: absolute;
        font-size: 40px;
        color: rgba(44, 82, 130, 0.1);
        animation: float 8s ease-in-out infinite;
    }

    .floating-icon:nth-child(1) {
        top: 10%;
        left: 5%;
        animation-delay: 0s;
    }

    .floating-icon:nth-child(2) {
        top: 20%;
        right: 10%;
        animation-delay: 2s;
    }

    .floating-icon:nth-child(3) {
        bottom: 20%;
        left: 15%;
        animation-delay: 4s;
    }

    .floating-icon:nth-child(4) {
        bottom: 10%;
        right: 5%;
        animation-delay: 6s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
    }

    /* QR Container */
    .qr-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 40px;
        position: relative;
        z-index: 1;
        animation: fadeIn 0.8s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Header Section */
    .qr-header {
        text-align: center;
        margin: 50px 0 40px;
        animation: slideDown 0.6s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .header-icon {
        width: 80px;
        height: 80px;
        background: var(--gradient-qr);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        font-size: 40px;
        color: white;
        box-shadow: 0 10px 30px rgba(44, 82, 130, 0.3);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .qr-title {
        font-size: 42px;
        font-weight: 900;
        color: var(--siba-dark);
        margin-bottom: 15px;
        background: linear-gradient(135deg, var(--siba-dark) 0%, var(--siba-primary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .qr-subtitle {
        font-size: 18px;
        color: var(--siba-gray);
        font-weight: 500;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Time Alert */
    .time-alert {
        background: linear-gradient(135deg, rgba(237, 137, 54, 0.1) 0%, rgba(246, 173, 85, 0.1) 100%);
        border: 2px solid rgba(237, 137, 54, 0.3);
        border-left: 6px solid var(--warning-color);
        border-radius: 15px;
        padding: 25px 30px;
        margin-bottom: 40px;
        display: flex;
        align-items: center;
        gap: 25px;
        animation: slideInRight 0.6s ease-out 0.2s both;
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

    .alert-icon {
        width: 60px;
        height: 60px;
        background: var(--gradient-warning);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
        flex-shrink: 0;
    }

    .alert-content {
        flex: 1;
    }

    .alert-content h4 {
        font-size: 20px;
        font-weight: 700;
        color: var(--siba-dark);
        margin-bottom: 15px;
    }

    .countdown-container {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 10px;
    }

    .time-unit {
        display: flex;
        flex-direction: column;
        align-items: center;
        min-width: 80px;
    }

    .time-value {
        font-size: 36px;
        font-weight: 900;
        color: var(--warning-color);
        line-height: 1;
    }

    .time-label {
        font-size: 12px;
        color: var(--siba-gray);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 5px;
    }

    .time-separator {
        font-size: 30px;
        font-weight: 700;
        color: var(--warning-color);
        margin-top: -10px;
    }

    .alert-text {
        font-size: 14px;
        color: var(--siba-gray);
        font-weight: 500;
    }

    /* QR Display Section */
    .qr-display-section {
        margin-bottom: 50px;
        animation: fadeInUp 0.6s ease-out 0.4s both;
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

    /* QR Card */
    .qr-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(44, 82, 130, 0.15);
        border: 2px solid var(--siba-border);
        margin-bottom: 30px;
        transition: all 0.3s ease;
    }

    .qr-card:hover {
        box-shadow: 0 20px 60px rgba(44, 82, 130, 0.2);
        transform: translateY(-5px);
    }

    .qr-card-header {
        padding: 25px 30px;
        background: linear-gradient(135deg, var(--siba-light) 0%, #e2e8f0 100%);
        border-bottom: 2px solid var(--siba-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .qr-card-header h3 {
        font-size: 22px;
        font-weight: 800;
        color: var(--siba-dark);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .qr-card-header h3 i {
        color: var(--siba-primary);
    }

    .course-code {
        background: rgba(66, 153, 225, 0.1);
        color: var(--siba-primary);
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 14px;
        border: 2px solid rgba(66, 153, 225, 0.2);
    }

    .qr-card-body {
        padding: 40px 30px;
        text-align: center;
    }

    /* QR Animation Container */
    .qr-animation-container {
        position: relative;
        display: inline-block;
    }

    .qr-frame {
        position: relative;
        padding: 30px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(44, 82, 130, 0.1);
        border: 2px solid var(--siba-border);
    }

    .qr-frame-corner {
        position: absolute;
        width: 40px;
        height: 40px;
        border: 3px solid var(--siba-primary);
    }

    .qr-frame-corner.top-left {
        top: -2px;
        left: -2px;
        border-right: none;
        border-bottom: none;
        border-top-left-radius: 10px;
    }

    .qr-frame-corner.top-right {
        top: -2px;
        right: -2px;
        border-left: none;
        border-bottom: none;
        border-top-right-radius: 10px;
    }

    .qr-frame-corner.bottom-left {
        bottom: -2px;
        left: -2px;
        border-right: none;
        border-top: none;
        border-bottom-left-radius: 10px;
    }

    .qr-frame-corner.bottom-right {
        bottom: -2px;
        right: -2px;
        border-left: none;
        border-top: none;
        border-bottom-right-radius: 10px;
    }

    .qr-code-wrapper {
        position: relative;
        display: inline-block;
        overflow: hidden;
        border-radius: 10px;
    }

    .qr-scan-line {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, 
            transparent, 
            var(--siba-primary), 
            transparent);
        animation: scan 2s linear infinite;
        box-shadow: 0 0 10px rgba(66, 153, 225, 0.5);
    }

    @keyframes scan {
        0% { top: 0; opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { top: 100%; opacity: 0; }
    }

    .qr-scan-instruction {
        margin-top: 20px;
        font-size: 16px;
        color: var(--siba-gray);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-weight: 500;
    }

    .qr-scan-instruction i {
        font-size: 20px;
        color: var(--siba-primary);
    }

    .qr-card-footer {
        padding: 25px 30px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-top: 2px solid var(--siba-border);
    }

    .qr-stats {
        display: flex;
        justify-content: space-around;
        flex-wrap: wrap;
        gap: 20px;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        color: var(--siba-gray);
    }

    .stat-item i {
        color: var(--siba-primary);
        font-size: 16px;
    }

    .stat-item span {
        font-weight: 600;
        color: var(--siba-dark);
    }

    /* URL Section */
    .url-section {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(44, 82, 130, 0.15);
        border: 2px solid var(--siba-border);
    }

    .section-header {
        padding: 25px 30px;
        background: linear-gradient(135deg, var(--siba-light) 0%, #e2e8f0 100%);
        border-bottom: 2px solid var(--siba-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .section-header h3 {
        font-size: 22px;
        font-weight: 800;
        color: var(--siba-dark);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-header h3 i {
        color: var(--siba-primary);
    }

    .url-badge {
        background: rgba(56, 161, 105, 0.1);
        color: var(--success-color);
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 14px;
        border: 2px solid rgba(56, 161, 105, 0.2);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .url-display-container {
        padding: 30px;
    }

    .url-display {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border: 2px solid var(--siba-border);
        border-radius: 15px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        transition: all 0.3s ease;
    }

    .url-display:hover {
        border-color: rgba(66, 153, 225, 0.4);
        box-shadow: 0 5px 20px rgba(44, 82, 130, 0.1);
    }

    .url-icon {
        width: 50px;
        height: 50px;
        background: var(--gradient-qr);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: white;
        flex-shrink: 0;
    }

    .url-text {
        flex: 1;
        overflow: hidden;
    }

    .full-url {
        font-size: 16px;
        color: var(--siba-primary);
        font-weight: 500;
        word-break: break-all;
        line-height: 1.4;
    }

    .copy-btn {
        background: var(--gradient-qr);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .copy-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(44, 82, 130, 0.3);
    }

    .copy-btn.copied {
        background: var(--gradient-success);
    }

    .url-actions {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }

    .url-action-btn {
        flex: 1;
        padding: 14px 20px;
        background: var(--gradient-qr);
        color: white;
        text-decoration: none;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .url-action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(44, 82, 130, 0.3);
        color: white;
    }

    .share-btn {
        background: var(--gradient-success);
    }

    .url-hint {
        font-size: 14px;
        color: var(--siba-gray);
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 15px;
    }

    .url-hint i {
        color: var(--siba-primary);
        font-size: 16px;
    }

    /* Action Section */
    .action-section {
        margin-bottom: 60px;
        animation: fadeInUp 0.6s ease-out 0.6s both;
    }

    .action-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .action-btn {
        padding: 18px 35px;
        border: none;
        border-radius: 15px;
        font-size: 17px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 8px 25px rgba(44, 82, 130, 0.2);
    }

    .back-btn {
        background: var(--gradient-primary);
        color: white;
    }

    .download-btn {
        background: var(--gradient-success);
        color: white;
    }

    .refresh-btn {
        background: var(--gradient-warning);
        color: white;
    }

    .action-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(44, 82, 130, 0.3);
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .qr-container {
            padding: 0 30px;
        }
        
        .qr-title {
            font-size: 36px;
        }
        
        .qr-stats {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .action-btn {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        .qr-container {
            padding: 0 20px;
        }
        
        .qr-header {
            margin: 30px 0;
        }
        
        .qr-title {
            font-size: 32px;
        }
        
        .header-icon {
            width: 70px;
            height: 70px;
            font-size: 35px;
        }
        
        .time-alert {
            flex-direction: column;
            text-align: center;
            gap: 20px;
        }
        
        .countdown-container {
            justify-content: center;
        }
        
        .qr-card-header {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
        
        .url-display {
            flex-direction: column;
            text-align: center;
        }
        
        .copy-btn {
            width: 100%;
            justify-content: center;
        }
        
        .url-actions {
            flex-direction: column;
        }
    }

    @media (max-width: 480px) {
        .qr-container {
            padding: 0 15px;
        }
        
        .qr-title {
            font-size: 28px;
        }
        
        .qr-subtitle {
            font-size: 16px;
        }
        
        .time-value {
            font-size: 28px;
        }
        
        .qr-card-header h3,
        .section-header h3 {
            font-size: 20px;
            flex-direction: column;
            gap: 10px;
        }
        
        .qr-code-wrapper {
            max-width: 280px;
            overflow: hidden;
        }
        
        .qr-code-wrapper svg {
            width: 100%;
            height: auto;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Countdown Timer (30 minutes)
        let minutes = 30;
        let seconds = 0;
        
        const minutesElement = document.getElementById('minutes');
        const secondsElement = document.getElementById('seconds');
        
        function updateCountdown() {
            if (seconds === 0) {
                if (minutes === 0) {
                    // Timer expired
                    clearInterval(countdownInterval);
                    minutesElement.textContent = '00';
                    secondsElement.textContent = '00';
                    
                    // Show expired message
                    const timeAlert = document.querySelector('.time-alert');
                    timeAlert.innerHTML = `
                        <div class="alert-icon" style="background: var(--gradient-danger);">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <div class="alert-content">
                            <h4>QR Code Expired</h4>
                            <p class="alert-text">This QR code is no longer valid. Please generate a new one.</p>
                        </div>
                    `;
                    return;
                }
                minutes--;
                seconds = 59;
            } else {
                seconds--;
            }
            
            minutesElement.textContent = minutes.toString().padStart(2, '0');
            secondsElement.textContent = seconds.toString().padStart(2, '0');
            
            // Change color when less than 5 minutes
            if (minutes < 5) {
                document.querySelector('.time-value').style.color = 'var(--error-color)';
                document.querySelector('.time-separator').style.color = 'var(--error-color)';
            }
        }
        
        // Start countdown
        const countdownInterval = setInterval(updateCountdown, 1000);
        
        // Copy URL to clipboard
        const copyBtn = document.getElementById('copy-btn');
        if (copyBtn) {
            copyBtn.addEventListener('click', function() {
                const url = this.getAttribute('data-url');
                
                navigator.clipboard.writeText(url).then(() => {
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="bi bi-check-circle"></i> Copied!';
                    this.classList.add('copied');
                    
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.classList.remove('copied');
                    }, 2000);
                }).catch(err => {
                    console.error('Failed to copy: ', err);
                    // Fallback for older browsers
                    const textArea = document.createElement('textarea');
                    textArea.value = url;
                    document.body.appendChild(textArea);
                    textArea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textArea);
                    
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="bi bi-check-circle"></i> Copied!';
                    this.classList.add('copied');
                    
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.classList.remove('copied');
                    }, 2000);
                });
            });
        }
        
        // Share URL
        const shareBtn = document.getElementById('share-btn');
        if (shareBtn && navigator.share) {
            shareBtn.addEventListener('click', async function() {
                try {
                    await navigator.share({
                        title: 'Class Attendance QR Code',
                        text: 'Scan this QR code for today\'s class attendance',
                        url: '{{ $url }}'
                    });
                } catch (err) {
                    console.log('Error sharing:', err);
                }
            });
        } else {
            // Fallback for browsers without Web Share API
            shareBtn.addEventListener('click', function() {
                alert('Share this link: {{ $url }}');
            });
        }
        
        // Download QR Code
        const downloadBtn = document.getElementById('download-btn');
        if (downloadBtn) {
            downloadBtn.addEventListener('click', function() {
                const svg = document.querySelector('.qr-code-wrapper svg');
                const svgData = new XMLSerializer().serializeToString(svg);
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                const img = new Image();
                
                img.onload = function() {
                    canvas.width = img.width;
                    canvas.height = img.height;
                    ctx.drawImage(img, 0, 0);
                    
                    const pngFile = canvas.toDataURL('image/png');
                    const downloadLink = document.createElement('a');
                    downloadLink.download = 'QR-Code-{{ now()->format("Y-m-d") }}.png';
                    downloadLink.href = pngFile;
                    downloadLink.click();
                };
                
                img.src = 'data:image/svg+xml;base64,' + btoa(unescape(encodeURIComponent(svgData)));
                
                // Show feedback
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="bi bi-check-circle"></i> Downloaded!';
                this.disabled = true;
                
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.disabled = false;
                }, 2000);
            });
        }
        
        // Add animation to QR code on load
        const qrWrapper = document.querySelector('.qr-code-wrapper');
        if (qrWrapper) {
            qrWrapper.style.opacity = '0';
            qrWrapper.style.transform = 'scale(0.9)';
            
            setTimeout(() => {
                qrWrapper.style.transition = 'all 0.8s cubic-bezier(0.34, 1.56, 0.64, 1)';
                qrWrapper.style.opacity = '1';
                qrWrapper.style.transform = 'scale(1)';
            }, 500);
        }
        
        // Prevent form resubmission on page refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    });
</script>
@endsection