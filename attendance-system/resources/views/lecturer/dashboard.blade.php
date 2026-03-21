@extends('layouts.app')

@section('content')
<div class="lecturer-dashboard-wrapper">
    <!-- Animated Background -->
    <div class="dashboard-bg">
        <div class="floating-icon">
            <i class="bi bi-mortarboard"></i>
        </div>
        <div class="floating-icon">
            <i class="bi bi-qr-code-scan"></i>
        </div>
        <div class="floating-icon">
            <i class="bi bi-calendar-check"></i>
        </div>
        <div class="floating-icon">
            <i class="bi bi-graph-up"></i>
        </div>
    </div>

    <!-- Main Dashboard Container -->
    <div class="dashboard-container">
        <!-- Header Section -->
        <div class="lecturer-header">
            <div class="header-content">
                <div class="welcome-section">
                    <h1 class="dashboard-title">
                        <i class="bi bi-person-workspace"></i>
                        Lecturer Dashboard
                    </h1>
                    <p class="dashboard-subtitle">
                        Welcome back, <span class="lecturer-name">{{ auth('lecturer')->user()->name ?? 'Lecturer' }}</span>
                    </p>
                </div>
                
                <div class="dashboard-stats">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-book-fill"></i>
                        </div>
                        <div class="stat-content">
                            <span class="stat-number">{{ $courses->count() }}</span>
                            <span class="stat-label">Courses Assigned</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Courses Section -->
        <div class="courses-section">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="bi bi-book-half"></i>
                    My Courses
                </h2>
                <div class="section-actions">
                    <span class="course-count">{{ $courses->count() }} Course{{ $courses->count() !== 1 ? 's' : '' }}</span>
                </div>
            </div>

            <!-- Courses Grid -->
            <div class="courses-grid">
                @foreach($courses as $course)
                <div class="course-card">
                    <div class="course-card-header">
                        <div class="course-code-badge">
                            <span>{{ $course->code }}</span>
                        </div>
                        <div class="course-status">
                            <span class="status-indicator active"></span>
                            <span class="status-text">Active</span>
                        </div>
                    </div>
                    
                    <div class="course-card-body">
                        <h3 class="course-name">{{ $course->name }}</h3>
                        <p class="course-description">{{ $course->code }} - Lecture Course</p>
                        
                        <div class="course-meta">
                            <div class="meta-item">
                                <i class="bi bi-people-fill"></i>
                                <span>Enrolled Students</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="course-card-footer">
                        <div class="action-buttons">
                            <!-- Generate QR Code Button - FIXED -->
                            <form action="/lecturer/generate-qr/{{$course->id}}" method="POST" class="action-form">
                                @csrf
                                <button type="submit" class="action-btn generate-btn" id="generate-qr-{{$course->id}}">
                                    <i class="bi bi-qr-code-scan"></i>
                                    <span>Generate QR Code for Today</span>
                                </button>
                            </form>
                            
                            <!-- View Attendance Button -->
                            <a href="/lecturer/attendance/{{$course->id}}" class="action-btn view-btn">
                                <i class="bi bi-calendar-check"></i>
                                <span>View Attendance</span>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if($courses->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="bi bi-book"></i>
                </div>
                <h3>No Courses Assigned</h3>
                <p>You haven't been assigned to any courses yet.</p>
                <a href="/contact-admin" class="empty-action-btn">
                    <i class="bi bi-envelope"></i>
                    Contact Administrator
                </a>
            </div>
            @endif
        </div>

        <!-- Quick Actions Section -->
        <div class="quick-actions-section">
            <h2 class="section-title">
                <i class="bi bi-lightning-fill"></i>
                Quick Actions
            </h2>
            
            <div class="quick-actions-grid">
                <a href="/lecturer/profile" class="quick-action-card">
                    <div class="action-icon">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div class="action-content">
                        <h3>Profile Settings</h3>
                        <p>Update your personal information</p>
                    </div>
                    <i class="bi bi-chevron-right action-arrow"></i>
                </a>
                
                <a href="/lecturer/attendance-report" class="quick-action-card">
                    <div class="action-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div class="action-content">
                        <h3>Reports</h3>
                        <p>Generate attendance reports</p>
                    </div>
                    <i class="bi bi-chevron-right action-arrow"></i>
                </a>
                
                <a href="/lecturer/help" class="quick-action-card">
                    <div class="action-icon">
                        <i class="bi bi-question-circle"></i>
                    </div>
                    <div class="action-content">
                        <h3>Help & Support</h3>
                        <p>Get assistance and guidance</p>
                    </div>
                    <i class="bi bi-chevron-right action-arrow"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    /* University Lecturer Dashboard Theme */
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
        --gradient-lecturer: linear-gradient(135deg, #2c5282 0%, #4299e1 100%);
        --gradient-card: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
    }

    /* Reset and Base */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .lecturer-dashboard-wrapper {
        min-height: 100vh;
        padding: 0;
        position: relative;
        overflow-x: hidden;
        background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
    }

    /* Animated Background */
    .dashboard-bg {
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

    /* Dashboard Container */
    .dashboard-container {
        max-width: 1400px;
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

    /* Lecturer Header */
    .lecturer-header {
        margin: 40px 0 50px;
        padding-bottom: 30px;
        border-bottom: 2px solid var(--siba-border);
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

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 40px;
    }

    .welcome-section {
        flex: 1;
    }

    .dashboard-title {
        font-size: 42px;
        font-weight: 900;
        color: var(--siba-dark);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 20px;
        background: linear-gradient(135deg, var(--siba-dark) 0%, var(--siba-primary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .dashboard-title i {
        font-size: 44px;
        background: var(--gradient-lecturer);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .dashboard-subtitle {
        font-size: 20px;
        color: var(--siba-gray);
        font-weight: 500;
    }

    .lecturer-name {
        font-weight: 700;
        color: var(--siba-primary);
        position: relative;
    }

    .lecturer-name::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 100%;
        height: 2px;
        background: var(--gradient-lecturer);
        border-radius: 1px;
    }

    /* Dashboard Stats */
    .dashboard-stats {
        display: flex;
        gap: 20px;
    }

    .stat-card {
        background: var(--gradient-card);
        border-radius: 20px;
        padding: 25px 30px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 10px 40px rgba(44, 82, 130, 0.1);
        border: 2px solid var(--siba-border);
        min-width: 220px;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 50px rgba(44, 82, 130, 0.15);
        border-color: rgba(66, 153, 225, 0.3);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        background: var(--gradient-lecturer);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
        box-shadow: 0 6px 20px rgba(44, 82, 130, 0.3);
    }

    .stat-content {
        display: flex;
        flex-direction: column;
    }

    .stat-number {
        font-size: 32px;
        font-weight: 800;
        color: var(--siba-dark);
        line-height: 1;
    }

    .stat-label {
        font-size: 14px;
        color: var(--siba-gray);
        font-weight: 500;
        margin-top: 5px;
    }

    /* Courses Section */
    .courses-section {
        margin-bottom: 60px;
        animation: fadeInUp 0.6s ease-out 0.2s both;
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

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
    }

    .section-title {
        font-size: 28px;
        font-weight: 800;
        color: var(--siba-dark);
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .section-title i {
        color: var(--siba-primary);
        font-size: 30px;
    }

    .section-actions {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .course-count {
        background: rgba(66, 153, 225, 0.1);
        color: var(--siba-primary);
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 14px;
        border: 2px solid rgba(66, 153, 225, 0.2);
    }

    /* Courses Grid */
    .courses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
    }

    /* Course Card */
    .course-card {
        background: var(--gradient-card);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(44, 82, 130, 0.1);
        border: 2px solid var(--siba-border);
        transition: all 0.4s ease;
        animation: cardAppear 0.5s ease-out;
        animation-fill-mode: both;
    }

    @keyframes cardAppear {
        from {
            opacity: 0;
            transform: translateY(20px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .course-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 60px rgba(44, 82, 130, 0.2);
        border-color: rgba(66, 153, 225, 0.4);
    }

    .course-card-header {
        padding: 25px 30px 20px;
        background: linear-gradient(135deg, var(--siba-light) 0%, #e2e8f0 100%);
        border-bottom: 2px solid var(--siba-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .course-code-badge {
        background: var(--gradient-lecturer);
        color: white;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 15px;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 15px rgba(44, 82, 130, 0.3);
    }

    .course-status {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .status-indicator {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--success-color);
        position: relative;
    }

    .status-indicator.active {
        background: var(--success-color);
        animation: pulse 2s infinite;
    }

    .status-indicator.active::after {
        content: '';
        position: absolute;
        top: -3px;
        left: -3px;
        right: -3px;
        bottom: -3px;
        border-radius: 50%;
        background: rgba(56, 161, 105, 0.3);
        z-index: -1;
        animation: pulseRing 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }

    @keyframes pulseRing {
        0% { transform: scale(1); opacity: 0.5; }
        100% { transform: scale(1.5); opacity: 0; }
    }

    .status-text {
        font-size: 13px;
        font-weight: 600;
        color: var(--success-color);
    }

    .course-card-body {
        padding: 30px;
    }

    .course-name {
        font-size: 22px;
        font-weight: 800;
        color: var(--siba-dark);
        margin-bottom: 10px;
        line-height: 1.3;
    }

    .course-description {
        color: var(--siba-gray);
        font-size: 14px;
        margin-bottom: 20px;
        line-height: 1.5;
    }

    .course-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid var(--siba-border);
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: var(--siba-gray);
    }

    .meta-item i {
        color: var(--siba-primary);
        font-size: 14px;
    }

    .course-card-footer {
        padding: 0 30px 30px;
    }

    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .action-form {
        display: contents;
    }

    .action-btn {
        padding: 15px 20px;
        border: none;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        width: 100%;
    }

    .generate-btn {
        background: var(--gradient-lecturer);
        color: white;
        box-shadow: 0 6px 20px rgba(44, 82, 130, 0.3);
    }

    .generate-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(44, 82, 130, 0.4);
    }

    .view-btn {
        background: var(--gradient-success);
        color: white;
        box-shadow: 0 6px 20px rgba(56, 161, 105, 0.3);
    }

    .view-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(56, 161, 105, 0.4);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 80px 40px;
        background: var(--gradient-card);
        border-radius: 20px;
        border: 2px dashed var(--siba-border);
        animation: fadeIn 0.8s ease-out;
    }

    .empty-icon {
        font-size: 80px;
        color: var(--siba-gray);
        margin-bottom: 30px;
        opacity: 0.5;
    }

    .empty-state h3 {
        font-size: 28px;
        color: var(--siba-dark);
        margin-bottom: 15px;
        font-weight: 700;
    }

    .empty-state p {
        color: var(--siba-gray);
        font-size: 16px;
        margin-bottom: 30px;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }

    .empty-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 30px;
        background: var(--gradient-lecturer);
        color: white;
        text-decoration: none;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(44, 82, 130, 0.3);
    }

    .empty-action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(44, 82, 130, 0.4);
        color: white;
    }

    /* Quick Actions Section */
    .quick-actions-section {
        margin-bottom: 60px;
        animation: fadeInUp 0.6s ease-out 0.4s both;
    }

    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    .quick-action-card {
        background: var(--gradient-card);
        border-radius: 18px;
        padding: 25px;
        display: flex;
        align-items: center;
        gap: 20px;
        text-decoration: none;
        border: 2px solid var(--siba-border);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .quick-action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, 
            transparent, 
            rgba(66, 153, 225, 0.1), 
            transparent);
        transition: left 0.6s ease;
    }

    .quick-action-card:hover::before {
        left: 100%;
    }

    .quick-action-card:hover {
        transform: translateY(-5px);
        border-color: rgba(66, 153, 225, 0.4);
        box-shadow: 0 15px 40px rgba(44, 82, 130, 0.15);
    }

    .action-icon {
        width: 60px;
        height: 60px;
        background: var(--gradient-lecturer);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
        flex-shrink: 0;
    }

    .action-content {
        flex: 1;
    }

    .action-content h3 {
        font-size: 18px;
        font-weight: 700;
        color: var(--siba-dark);
        margin-bottom: 5px;
    }

    .action-content p {
        font-size: 13px;
        color: var(--siba-gray);
        line-height: 1.4;
    }

    .action-arrow {
        color: var(--siba-gray);
        font-size: 20px;
        transition: transform 0.3s ease;
    }

    .quick-action-card:hover .action-arrow {
        transform: translateX(5px);
        color: var(--siba-primary);
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .dashboard-container {
            padding: 0 30px;
        }
        
        .courses-grid {
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        }
    }

    @media (max-width: 992px) {
        .header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 30px;
        }
        
        .dashboard-stats {
            width: 100%;
        }
        
        .stat-card {
            flex: 1;
        }
        
        .courses-grid {
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        }
        
        .quick-actions-grid {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 0 20px;
        }
        
        .lecturer-header {
            margin: 30px 0 40px;
        }
        
        .dashboard-title {
            font-size: 32px;
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .dashboard-title i {
            font-size: 36px;
        }
        
        .dashboard-subtitle {
            font-size: 16px;
        }
        
        .stat-card {
            padding: 20px;
            gap: 15px;
            min-width: auto;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            font-size: 24px;
        }
        
        .stat-number {
            font-size: 28px;
        }
        
        .section-title {
            font-size: 24px;
        }
        
        .courses-grid {
            grid-template-columns: 1fr;
            gap: 25px;
        }
        
        .quick-actions-grid {
            grid-template-columns: 1fr;
        }
        
        .empty-state {
            padding: 60px 30px;
        }
        
        .empty-icon {
            font-size: 60px;
        }
        
        .empty-state h3 {
            font-size: 24px;
        }
    }

    @media (max-width: 480px) {
        .dashboard-container {
            padding: 0 15px;
        }
        
        .dashboard-title {
            font-size: 28px;
        }
        
        .dashboard-subtitle {
            font-size: 15px;
        }
        
        .stat-card {
            padding: 15px;
        }
        
        .stat-icon {
            width: 45px;
            height: 45px;
            font-size: 20px;
        }
        
        .stat-number {
            font-size: 24px;
        }
        
        .course-card-header,
        .course-card-body,
        .course-card-footer {
            padding: 20px;
        }
        
        .course-name {
            font-size: 20px;
        }
        
        .action-btn {
            padding: 14px 18px;
            font-size: 14px;
        }
        
        .quick-action-card {
            padding: 20px;
        }
        
        .action-icon {
            width: 50px;
            height: 50px;
            font-size: 20px;
        }
    }

    /* Animation delays for course cards */
    .course-card:nth-child(1) { animation-delay: 0.1s; }
    .course-card:nth-child(2) { animation-delay: 0.2s; }
    .course-card:nth-child(3) { animation-delay: 0.3s; }
    .course-card:nth-child(4) { animation-delay: 0.4s; }
    .course-card:nth-child(5) { animation-delay: 0.5s; }
    .course-card:nth-child(6) { animation-delay: 0.6s; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add hover effects to course cards
        const courseCards = document.querySelectorAll('.course-card');
        courseCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px) scale(0.95)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1)';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0) scale(1)';
            }, index * 100 + 300);
        });

        // Add click effects to action buttons
        const actionButtons = document.querySelectorAll('.action-btn');
        actionButtons.forEach(button => {
            button.addEventListener('click', function() {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 200);
            });
        });

        // FIXED: QR Code Generation - Simplified loading state
        const generateBtns = document.querySelectorAll('.generate-btn');
        generateBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Add a quick visual feedback without blocking form submission
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="bi bi-hourglass-split"></i> Generating...';
                
                // Allow form to submit immediately
                // The form submission will handle the actual QR generation
                
                // Reset button text after 3 seconds if form doesn't submit (fallback)
                setTimeout(() => {
                    this.innerHTML = originalText;
                }, 3000);
            });
        });

        // Add animation to stat card on load
        const statCard = document.querySelector('.stat-card');
        if (statCard) {
            setTimeout(() => {
                statCard.style.opacity = '0';
                statCard.style.transform = 'translateX(20px)';
                
                setTimeout(() => {
                    statCard.style.transition = 'all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1)';
                    statCard.style.opacity = '1';
                    statCard.style.transform = 'translateX(0)';
                }, 100);
            }, 400);
        }
    });
</script>
@endsection