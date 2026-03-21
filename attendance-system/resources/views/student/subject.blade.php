@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Course Header -->
    <div class="course-header animate__animated animate__fadeInDown">
        <div class="course-badge">
            <i class="fas fa-book-open"></i>
        </div>
        <h1 class="course-title">{{ $course->name }}</h1>
        <div class="course-code">{{ $course->code }}</div>
        <div class="header-decoration">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="content-wrapper">
        <!-- QR Code Section -->
        <div class="qr-section animate__animated animate__fadeInUp">
            @if($activeQr)
                @php
                    $url = url('/mark-attendance?token=' . $activeQr->token);
                    $timeLeft = \Carbon\Carbon::now()->diffInMinutes($activeQr->expires_at);
                    $progressWidth = min(($timeLeft / 60) * 100, 100); // Assuming 60 minutes total
                @endphp

                <div class="active-class-container">
                    <!-- Status Badge -->
                    <div class="status-badge animate__animated animate__pulse animate__infinite">
                        <i class="fas fa-bolt"></i>
                        CLASS ACTIVE
                    </div>

                    <!-- Timer Section -->
                    <div class="timer-section">
                        <div class="timer-progress">
                            <div class="timer-bar" style="width: {{ $progressWidth }}%"></div>
                        </div>
                        <div class="timer-text">
                            <i class="fas fa-clock"></i>
                            Expires in <span class="countdown">{{ $timeLeft }}</span> minutes
                        </div>
                    </div>

                    <!-- QR Code Display -->
                    <div class="qr-code-container">
                        <div class="qr-frame">
                            <div class="qr-pulse"></div>
                            <div class="qr-outer">
                                <div class="qr-inner">
                                    {!! QrCode::size(300)->generate($url) !!}
                                </div>
                            </div>
                            <div class="qr-corner qr-corner-tl"></div>
                            <div class="qr-corner qr-corner-tr"></div>
                            <div class="qr-corner qr-corner-bl"></div>
                            <div class="qr-corner qr-corner-br"></div>
                        </div>
                        <div class="qr-instruction">
                            Scan this QR code to mark your attendance
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <a href="{{ $url }}" class="attendance-btn primary-btn animate__animated animate__pulse animate__infinite">
                            <i class="fas fa-check-circle"></i>
                            <span>Mark Attendance Now</span>
                            <div class="btn-glow"></div>
                        </a>

                        <button type="button" class="scan-btn secondary-btn" id="openScannerBtn">
                            <i class="fas fa-camera"></i>
                            <span>Scan with Camera</span>
                            <div class="btn-wave"></div>
                        </button>
                    </div>

                    <!-- Alternative Methods -->
                    <div class="alternative-methods">
                        <div class="method-item">
                            <i class="fas fa-link"></i>
                            <span>Direct Link: </span>
                            <a href="{{ $url }}" class="direct-link">{{ Str::limit($url, 40) }}</a>
                        </div>
                    </div>
                </div>

            @else
                <!-- Inactive Class State -->
                <div class="inactive-class-container animate__animated animate__fadeIn">
                    <div class="inactive-icon">
                        <i class="fas fa-moon"></i>
                    </div>
                    <h3>Class Not Active</h3>
                    <p class="inactive-message">
                        No active class session at the moment.<br>
                        Please wait for your lecturer to start the class and generate the QR code.
                    </p>
                    <div class="waiting-animation">
                        <div class="dot"></div>
                        <div class="dot"></div>
                        <div class="dot"></div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Attendance Progress -->
        <div class="attendance-section animate__animated animate__fadeInUp">
            <div class="attendance-header">
                <h3><i class="fas fa-chart-line"></i> Your Attendance Performance</h3>
                <div class="attendance-stats">
                    <span class="stat-label">Current Percentage</span>
                    <span class="stat-value {{ $attendancePercentage >= 75 ? 'text-success' : 'text-warning' }}">
                        {{ $attendancePercentage }}%
                    </span>
                </div>
            </div>

            <div class="progress-container">
                <div class="progress-labels">
                    <span>0%</span>
                    <span class="{{ $attendancePercentage >= 75 ? 'success-text' : 'warning-text' }}">
                        {{ $attendancePercentage }}%
                    </span>
                    <span>100%</span>
                </div>
                
                <div class="progress-track">
                    <div class="progress-fill {{ $attendancePercentage >= 75 ? 'success-fill' : 'warning-fill' }}"
                         style="width: {{ $attendancePercentage }}%">
                        <div class="progress-glow"></div>
                        <div class="progress-marker">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                    <div class="progress-milestones">
                        <div class="milestone {{ $attendancePercentage >= 75 ? 'active' : '' }}" style="left: 75%">
                            <div class="milestone-dot"></div>
                            <span class="milestone-label">Target</span>
                        </div>
                    </div>
                </div>

                <div class="progress-footer">
                    @if($attendancePercentage >= 75)
                        <div class="success-message">
                            <i class="fas fa-trophy"></i>
                            Excellent! You're meeting the attendance requirement.
                        </div>
                    @else
                        <div class="warning-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            Keep attending classes to reach the 75% target.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CUSTOM QR SCANNER MODAL (FIXED VERSION) -->
<div id="customScannerModal" class="custom-scanner-modal">
    <div class="custom-scanner-modal-content">
        <div class="custom-scanner-modal-header">
            <div class="scanner-title">
                <i class="fas fa-qrcode"></i>
                <h5>Scan QR Code - {{ $course->name }}</h5>
            </div>
            <button type="button" class="custom-scanner-close" id="closeScannerBtn">&times;</button>
        </div>
        <div class="custom-scanner-modal-body">
            <div class="scanner-container">
                <div id="qr-reader" class="scanner-viewport">
                    <div class="scanner-overlay">
                        <div class="scanner-frame">
                            <div class="corner corner-tl"></div>
                            <div class="corner corner-tr"></div>
                            <div class="corner corner-bl"></div>
                            <div class="corner corner-br"></div>
                            <div class="scan-line"></div>
                        </div>
                    </div>
                </div>
                <div id="qr-result" class="scanner-result"></div>
            </div>
            <div class="scanner-instructions">
                <i class="fas fa-lightbulb"></i>
                <p>Position the QR code within the frame to scan automatically</p>
            </div>
        </div>
        <div class="custom-scanner-modal-footer">
            <button type="button" class="scanner-btn" id="closeScannerBtn2">
                <i class="fas fa-times"></i> Close Scanner
            </button>
        </div>
    </div>
</div>

<!-- SCANNER LIBRARY -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.7/html5-qrcode.min.js"></script>

<style>
    /* Custom Variables */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #00b09b 0%, #96c93d 100%);
        --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --dark-bg: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        --card-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        --card-shadow-hover: 0 30px 60px rgba(0, 0, 0, 0.2);
    }

    /* Course Header */
    .course-header {
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
        padding: 2rem;
        background: var(--dark-bg);
        border-radius: 20px;
        color: white;
        overflow: hidden;
    }

    .course-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);
        background-size: 30px 30px;
        animation: float 20s linear infinite;
    }

    .course-badge {
        width: 80px;
        height: 80px;
        background: var(--primary-gradient);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
        box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
    }

    .course-title {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        background: linear-gradient(45deg, #fff, #a5b4fc);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .course-code {
        display: inline-block;
        background: rgba(255, 255, 255, 0.1);
        padding: 0.5rem 1.5rem;
        border-radius: 50px;
        font-size: 1.2rem;
        letter-spacing: 2px;
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .header-decoration {
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 5px;
    }

    .header-decoration span {
        width: 30px;
        height: 4px;
        background: var(--primary-gradient);
        border-radius: 2px;
    }

    .header-decoration span:nth-child(2) {
        width: 20px;
    }

    .header-decoration span:nth-child(3) {
        width: 10px;
    }

    /* QR Section */
    .qr-section {
        margin-bottom: 3rem;
    }

    .active-class-container {
        background: white;
        border-radius: 25px;
        padding: 2.5rem;
        box-shadow: var(--card-shadow);
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(102, 126, 234, 0.1);
    }

    .active-class-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--success-gradient);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: var(--success-gradient);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 20px rgba(0, 176, 155, 0.3);
    }

    /* Timer Section */
    .timer-section {
        background: rgba(0, 176, 155, 0.05);
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        border: 2px solid rgba(0, 176, 155, 0.1);
    }

    .timer-progress {
        height: 8px;
        background: rgba(0, 176, 155, 0.1);
        border-radius: 4px;
        overflow: hidden;
        margin-bottom: 1rem;
    }

    .timer-bar {
        height: 100%;
        background: var(--success-gradient);
        border-radius: 4px;
        position: relative;
        transition: width 1s ease;
    }

    .timer-bar::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        animation: shimmer 2s infinite;
    }

    .timer-text {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: #00b09b;
        font-size: 1.2rem;
        font-weight: 600;
    }

    .countdown {
        font-size: 1.5rem;
        font-weight: 800;
        color: #007a63;
    }

    /* QR Code Display */
    .qr-code-container {
        position: relative;
        margin: 2rem 0;
        text-align: center;
    }

    .qr-frame {
        display: inline-block;
        position: relative;
        padding: 20px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .qr-pulse {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 350px;
        height: 350px;
        border-radius: 20px;
        background: var(--success-gradient);
        opacity: 0.1;
        animation: pulse 2s infinite;
    }

    .qr-outer {
        background: white;
        padding: 15px;
        border-radius: 15px;
        display: inline-block;
        position: relative;
        z-index: 1;
    }

    .qr-inner {
        background: white;
        padding: 10px;
        border-radius: 10px;
        display: inline-block;
    }

    .qr-corner {
        position: absolute;
        width: 30px;
        height: 30px;
        border: 3px solid #667eea;
    }

    .qr-corner-tl {
        top: 0;
        left: 0;
        border-right: none;
        border-bottom: none;
        border-radius: 10px 0 0 0;
    }

    .qr-corner-tr {
        top: 0;
        right: 0;
        border-left: none;
        border-bottom: none;
        border-radius: 0 10px 0 0;
    }

    .qr-corner-bl {
        bottom: 0;
        left: 0;
        border-right: none;
        border-top: none;
        border-radius: 0 0 0 10px;
    }

    .qr-corner-br {
        bottom: 0;
        right: 0;
        border-left: none;
        border-top: none;
        border-radius: 0 0 10px 0;
    }

    .qr-instruction {
        margin-top: 1.5rem;
        color: #666;
        font-size: 1.1rem;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 1.5rem;
        justify-content: center;
        margin: 2.5rem 0;
    }

    .primary-btn, .secondary-btn {
        position: relative;
        padding: 1.25rem 2.5rem;
        border: none;
        border-radius: 15px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        text-decoration: none;
        min-width: 250px;
        justify-content: center;
    }

    .primary-btn {
        background: var(--success-gradient);
        color: white;
        box-shadow: 0 15px 30px rgba(0, 176, 155, 0.3);
    }

    .secondary-btn {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 15px 30px rgba(102, 126, 234, 0.3);
    }

    .btn-glow, .btn-wave {
        position: absolute;
        inset: 0;
        border-radius: 15px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .btn-glow {
        background: radial-gradient(circle at center, rgba(255,255,255,0.3) 0%, transparent 70%);
    }

    .btn-wave {
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        background-size: 200% 100%;
        animation: wave 2s infinite;
    }

    .primary-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(0, 176, 155, 0.4);
    }

    .primary-btn:hover .btn-glow {
        opacity: 1;
    }

    .secondary-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(102, 126, 234, 0.4);
    }

    /* Alternative Methods */
    .alternative-methods {
        background: rgba(102, 126, 234, 0.05);
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 2rem;
    }

    .method-item {
        display: flex;
        align-items: center;
        gap: 15px;
        color: #555;
        font-size: 1rem;
    }

    .direct-link {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .direct-link:hover {
        color: #764ba2;
        text-decoration: underline;
    }

    /* Inactive Class State */
    .inactive-class-container {
        text-align: center;
        padding: 4rem 2rem;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 25px;
        border: 2px dashed #dee2e6;
    }

    .inactive-icon {
        font-size: 5rem;
        color: #adb5bd;
        margin-bottom: 2rem;
        animation: float 3s ease-in-out infinite;
    }

    .inactive-message {
        color: #6c757d;
        font-size: 1.2rem;
        max-width: 500px;
        margin: 0 auto 2rem;
        line-height: 1.6;
    }

    .waiting-animation {
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .waiting-animation .dot {
        width: 15px;
        height: 15px;
        background: var(--primary-gradient);
        border-radius: 50%;
        animation: bounce 1.4s infinite;
    }

    .waiting-animation .dot:nth-child(2) { animation-delay: 0.2s; }
    .waiting-animation .dot:nth-child(3) { animation-delay: 0.4s; }

    /* Attendance Progress Section */
    .attendance-section {
        background: white;
        border-radius: 25px;
        padding: 2.5rem;
        box-shadow: var(--card-shadow);
    }

    .attendance-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .attendance-header h3 {
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 1.8rem;
        color: #2d3748;
    }

    .attendance-stats {
        text-align: right;
    }

    .stat-label {
        display: block;
        color: #718096;
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
    }

    .text-success { color: #00b09b !important; }
    .text-warning { color: #f5576c !important; }

    /* Progress Bar */
    .progress-container {
        margin-top: 2rem;
    }

    .progress-labels {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        color: #718096;
        font-weight: 600;
    }

    .success-text { color: #00b09b; }
    .warning-text { color: #f5576c; }

    .progress-track {
        height: 25px;
        background: rgba(0, 0, 0, 0.05);
        border-radius: 15px;
        position: relative;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 15px;
        position: relative;
        transition: width 1.5s ease;
    }

    .success-fill {
        background: var(--success-gradient);
    }

    .warning-fill {
        background: var(--warning-gradient);
    }

    .progress-glow {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        animation: shimmer 2s infinite;
    }

    .progress-marker {
        position: absolute;
        right: -20px;
        top: 50%;
        transform: translateY(-50%);
        width: 40px;
        height: 40px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        color: #2d3748;
    }

    .progress-milestones {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }

    .milestone {
        position: absolute;
        top: -25px;
        transform: translateX(-50%);
        text-align: center;
    }

    .milestone-dot {
        width: 12px;
        height: 12px;
        background: #cbd5e0;
        border-radius: 50%;
        margin: 0 auto 5px;
    }

    .milestone.active .milestone-dot {
        background: #00b09b;
        box-shadow: 0 0 0 4px rgba(0, 176, 155, 0.2);
    }

    .milestone-label {
        font-size: 0.8rem;
        color: #718096;
    }

    .progress-footer {
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e2e8f0;
    }

    .success-message, .warning-message {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 1rem 1.5rem;
        border-radius: 15px;
        font-size: 1.1rem;
        font-weight: 500;
    }

    .success-message {
        background: rgba(0, 176, 155, 0.1);
        color: #007a63;
    }

    .warning-message {
        background: rgba(245, 87, 108, 0.1);
        color: #c53030;
    }

    /* CUSTOM SCANNER MODAL STYLES */
    .custom-scanner-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.85);
        z-index: 9999;
        overflow-y: auto;
        animation: fadeIn 0.3s ease;
    }

    .custom-scanner-modal-content {
        background: white;
        border-radius: 20px;
        width: 95%;
        max-width: 700px;
        margin: 30px auto;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4);
        overflow: hidden;
        animation: slideUp 0.4s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .custom-scanner-modal-header {
        background: var(--dark-bg);
        color: white;
        padding: 1.5rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .custom-scanner-close {
        background: none;
        border: none;
        color: white;
        font-size: 32px;
        cursor: pointer;
        padding: 0;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    .custom-scanner-close:hover {
        background-color: rgba(255, 255, 255, 0.2);
        transform: scale(1.1);
    }

    .custom-scanner-modal-body {
        padding: 2rem;
    }

    .custom-scanner-modal-footer {
        padding: 1.5rem 2rem;
        background: #f8f9fa;
        border-top: 1px solid #e9ecef;
        text-align: right;
    }

    /* Scanner Container */
    .scanner-container {
        text-align: center;
    }

    .scanner-viewport {
        width: 100%;
        max-width: 500px;
        height: 400px;
        margin: 0 auto;
        border-radius: 15px;
        overflow: hidden;
        position: relative;
        background: #1a1a2e;
    }

    .scanner-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 300px;
        height: 300px;
        pointer-events: none; /* Allow clicks to pass through */
    }

    .scanner-frame {
        position: relative;
        width: 100%;
        height: 100%;
        border: 2px solid rgba(255, 255, 255, 0.1);
        pointer-events: none; /* Allow clicks to pass through */
    }

    .corner {
        position: absolute;
        width: 30px;
        height: 30px;
        border: 3px solid #667eea;
        pointer-events: none; /* Allow clicks to pass through */
    }

    .corner-tl {
        top: -2px;
        left: -2px;
        border-right: none;
        border-bottom: none;
        border-radius: 10px 0 0 0;
    }

    .corner-tr {
        top: -2px;
        right: -2px;
        border-left: none;
        border-bottom: none;
        border-radius: 0 10px 0 0;
    }

    .corner-bl {
        bottom: -2px;
        left: -2px;
        border-right: none;
        border-top: none;
        border-radius: 0 0 0 10px;
    }

    .corner-br {
        bottom: -2px;
        right: -2px;
        border-left: none;
        border-top: none;
        border-radius: 0 0 10px 0;
    }

    .scan-line {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--success-gradient);
        animation: scan 2s infinite;
        pointer-events: none; /* Allow clicks to pass through */
    }

    .scanner-result {
        margin-top: 1.5rem;
        min-height: 60px;
    }

    .scanner-instructions {
        background: rgba(102, 126, 234, 0.05);
        border-radius: 10px;
        padding: 1rem;
        margin-top: 1.5rem;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #555;
    }

    .scanner-btn {
        background: var(--primary-gradient);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .scanner-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }

    /* Animations */
    @keyframes float {
        0% { transform: translate(0, 0) rotate(0deg); }
        100% { transform: translate(-100px, -100px) rotate(360deg); }
    }

    @keyframes pulse {
        0% { transform: translate(-50%, -50%) scale(1); opacity: 0.1; }
        50% { transform: translate(-50%, -50%) scale(1.1); opacity: 0.15; }
        100% { transform: translate(-50%, -50%) scale(1); opacity: 0.1; }
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    @keyframes wave {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-15px); }
    }

    @keyframes scan {
        0% { top: 0; }
        100% { top: 100%; }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .course-title {
            font-size: 2.2rem;
        }
        
        .action-buttons {
            flex-direction: column;
            align-items: center;
        }
        
        .primary-btn, .secondary-btn {
            min-width: 100%;
        }
        
        .qr-pulse {
            width: 280px;
            height: 280px;
        }
        
        .attendance-header {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
        
        .scanner-viewport {
            height: 300px;
        }
        
        .custom-scanner-modal-content {
            width: 98%;
            margin: 10px auto;
        }
        
        .custom-scanner-modal-body {
            padding: 1.5rem;
        }
    }

    @media (max-width: 576px) {
        .course-header {
            padding: 1.5rem;
        }
        
        .course-title {
            font-size: 1.8rem;
        }
        
        .active-class-container {
            padding: 1.5rem;
        }
        
        .attendance-section {
            padding: 1.5rem;
        }
        
        .scanner-viewport {
            height: 250px;
        }
        
        .scanner-overlay {
            width: 250px;
            height: 250px;
        }
    }
</style>

<!-- Add FontAwesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Add Animate.css for animations -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Get elements
    const customModal = document.getElementById('customScannerModal');
    const openScannerBtn = document.getElementById('openScannerBtn');
    const closeScannerBtn = document.getElementById('closeScannerBtn');
    const closeScannerBtn2 = document.getElementById('closeScannerBtn2');
    const qrResult = document.getElementById('qr-result');
    
    let scanner = null;
    
    // Function to open modal
    function openScannerModal() {
        customModal.style.display = 'block';
        document.body.style.overflow = 'hidden';
        
        // Initialize scanner after a short delay
        setTimeout(initializeScanner, 100);
    }
    
    // Function to close modal
    function closeScannerModal() {
        customModal.style.display = 'none';
        document.body.style.overflow = '';
        
        // Stop scanner
        if (scanner) {
            scanner.stop().then(() => {
                scanner = null;
                qrResult.innerHTML = '';
            }).catch(console.error);
        }
    }
    
    // Function to initialize scanner
    function initializeScanner() {
        qrResult.innerHTML = `
            <div class="alert alert-info d-flex align-items-center gap-2">
                <i class="fas fa-sync fa-spin"></i>
                <span>Initializing camera...</span>
            </div>
        `;
        
        // Clear previous scanner if exists
        if (scanner) {
            scanner.stop();
        }
        
        scanner = new Html5Qrcode("qr-reader");
        
        scanner.start(
            { facingMode: "environment" }, 
            { 
                fps: 10, 
                qrbox: { 
                    width: 250, 
                    height: 250 
                } 
            },
            (decodedText) => {
                if (decodedText.includes('mark-attendance')) {
                    qrResult.innerHTML = `
                        <div class="alert alert-success d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>Success!</strong><br>
                                Redirecting to attendance page...
                            </div>
                        </div>
                    `;
                    
                    scanner.stop();
                    
                    setTimeout(() => {
                        window.location.href = decodedText;
                    }, 1500);
                }
            },
            (err) => {
                console.warn("Scan error:", err);
            }
        )
        .catch(err => {
            qrResult.innerHTML = `
                <div class="alert alert-danger d-flex align-items-center gap-2">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>
                        <strong>Camera Error:</strong><br>
                        ${err.message || 'Cannot access camera'}
                    </div>
                </div>
            `;
        });
    }
    
    // Event listeners
    if (openScannerBtn) {
        openScannerBtn.addEventListener('click', openScannerModal);
    }
    
    if (closeScannerBtn) {
        closeScannerBtn.addEventListener('click', closeScannerModal);
    }
    
    if (closeScannerBtn2) {
        closeScannerBtn2.addEventListener('click', closeScannerModal);
    }
    
    // Close modal when clicking outside
    customModal.addEventListener('click', function(event) {
        if (event.target === customModal) {
            closeScannerModal();
        }
    });
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && customModal.style.display === 'block') {
            closeScannerModal();
        }
    });
    
    // Update countdown timer
    const countdownElement = document.querySelector('.countdown');
    if (countdownElement) {
        let minutes = parseInt(countdownElement.textContent);
        setInterval(() => {
            if (minutes > 0) {
                minutes--;
                countdownElement.textContent = minutes;
                
                // Update progress bar
                const progressWidth = (minutes / 60) * 100;
                document.querySelector('.timer-bar').style.width = `${Math.max(0, progressWidth)}%`;
            }
        }, 60000);
    }
});
</script>
@endsection