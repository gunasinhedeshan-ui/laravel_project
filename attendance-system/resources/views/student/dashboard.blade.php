@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Header with gradient and animation -->
    <div class="dashboard-header text-center mb-5">
        <h1 class="welcome-title animate__animated animate__fadeInDown">
            Welcome back, <span class="gradient-text">{{ Auth::guard('student')->user()->name }}</span>!
        </h1>
        <p class="welcome-subtitle animate__animated animate__fadeInUp">
            Here's what you're currently studying
        </p>
    </div>

    <!-- Subjects Section -->
    <div class="subjects-section">
        <div class="section-header mb-5">
            <h3 class="section-title">
                <i class="fas fa-book-open me-3"></i>
                Your Enrolled Subjects
                <span class="badge subject-count animate__animated animate__bounceIn">{{ $courses->count() }}</span>
            </h3>
            <div class="section-line"></div>
        </div>

        @if($courses->count() > 0)
            <div class="row g-4">
                @foreach($courses as $course)
                    <div class="col-lg-4 col-md-6">
                        <div class="course-card animate__animated animate__fadeInUp" 
                             style="animation-delay: {{ $loop->index * 0.1 }}s">
                            <div class="card-inner">
                                <!-- Card Header -->
                                <div class="card-header">
                                    <div class="subject-icon">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                    <div class="subject-code">
                                        {{ $course->code }}
                                    </div>
                                </div>
                                
                                <!-- Card Body -->
                                <div class="card-body">
                                    <h4 class="subject-title">{{ $course->name }}</h4>
                                    
                                    <!-- Progress Section with fixed spacing -->
                                    <div class="progress-section mt-4 mb-4">
                                        <div class="progress-label">
                                            <span class="progress-text">Progress</span>
                                            <span class="progress-percentage">{{ rand(60, 95) }}%</span>
                                        </div>
                                        <div class="progress-wrapper">
                                            <div class="progress">
                                                <div class="progress-bar" style="width: {{ rand(60, 95) }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Card Footer with proper margin -->
                                <div class="card-footer mt-3">
                                    <a href="{{ route('student.subject', $course->id) }}" 
                                       class="subject-btn">
                                        <span>Open Subject</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                                
                                <!-- Decorative Elements -->
                                <div class="card-corner"></div>
                                <div class="card-dots">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state animate__animated animate__fadeIn">
                <div class="empty-state-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h4 class="empty-state-title">No Subjects Enrolled</h4>
                <p class="empty-state-text">
                    You are not enrolled in any subjects yet. Contact your administrator to get started.
                </p>
                <button class="btn-empty-state">
                    <i class="fas fa-info-circle me-2"></i>
                    Need Help?
                </button>
            </div>
        @endif
    </div>
</div>

<style>
    /* Custom Variables */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --card-gradient: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
        --shadow-primary: 0 20px 40px rgba(102, 126, 234, 0.1);
        --shadow-hover: 0 30px 60px rgba(102, 126, 234, 0.2);
    }

    /* Dashboard Header */
    .dashboard-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 3rem 2rem;
        border-radius: 20px;
        margin-bottom: 3rem;
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
        background-size: 30px 30px;
        animation: float 20s linear infinite;
    }

    .welcome-title {
        font-size: 3.5rem;
        font-weight: 800;
        color: white;
        margin-bottom: 1rem;
        position: relative;
        z-index: 2;
        text-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }

    .gradient-text {
        background: linear-gradient(45deg, #f093fb, #f5576c);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        display: inline-block;
    }

    .welcome-subtitle {
        font-size: 1.2rem;
        color: rgba(255,255,255,0.9);
        position: relative;
        z-index: 2;
    }

    /* Subjects Section */
    .subjects-section {
        position: relative;
        z-index: 1;
    }

    .section-header {
        text-align: center;
    }

    .section-title {
        font-size: 2.2rem;
        font-weight: 700;
        color: #2d3748;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        position: relative;
        padding-bottom: 1rem;
    }

    .subject-count {
        background: var(--secondary-gradient);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 1rem;
        margin-left: 1rem;
        box-shadow: 0 5px 15px rgba(245, 87, 108, 0.3);
    }

    .section-line {
        width: 100px;
        height: 4px;
        background: var(--primary-gradient);
        margin: 0 auto;
        border-radius: 2px;
        position: relative;
        overflow: hidden;
    }

    .section-line::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);
        animation: shimmer 2s infinite;
    }

    /* Course Cards */
    .course-card {
        perspective: 1500px;
        height: 100%;
    }

    .card-inner {
        background: var(--card-gradient);
        border-radius: 20px;
        padding: 2rem;
        height: 100%;
        position: relative;
        overflow: hidden;
        border: none;
        box-shadow: var(--shadow-primary);
        transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
        transform-style: preserve-3d;
        display: flex;
        flex-direction: column;
    }

    .course-card:hover .card-inner {
        transform: translateY(-15px) rotateX(5deg);
        box-shadow: var(--shadow-hover);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-shrink: 0;
    }

    .subject-icon {
        width: 60px;
        height: 60px;
        background: var(--primary-gradient);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }

    .subject-code {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9rem;
        letter-spacing: 1px;
    }

    /* Card Body with proper spacing */
    .card-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        padding: 0;
    }

    .subject-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 1.5rem;
        line-height: 1.4;
        min-height: 3.5rem;
        flex-shrink: 0;
    }

    /* Fixed Progress Section */
    .progress-section {
        margin: 1.5rem 0;
        padding: 1rem 0;
        border-top: 1px solid rgba(0,0,0,0.05);
        border-bottom: 1px solid rgba(0,0,0,0.05);
        flex-shrink: 0;
    }

    .progress-label {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.75rem;
        font-size: 0.95rem;
        font-weight: 500;
        color: #4a5568;
    }

    .progress-text {
        color: #718096;
    }

    .progress-percentage {
        color: #667eea;
        font-weight: 600;
    }

    .progress-wrapper {
        width: 100%;
    }

    .progress {
        height: 10px;
        background: rgba(102, 126, 234, 0.1);
        border-radius: 10px;
        overflow: hidden;
        position: relative;
    }

    .progress-bar {
        background: var(--primary-gradient);
        height: 100%;
        border-radius: 10px;
        position: relative;
        transition: width 1.5s ease;
    }

    .progress-bar::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        animation: shimmer 2s infinite;
    }

    /* Card Footer with proper spacing */
    .card-footer {
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px solid rgba(0,0,0,0.05);
        flex-shrink: 0;
    }

    /* Subject Button with fixed height */
    .subject-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-gradient);
        color: white;
        text-decoration: none;
        padding: 0.875rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s ease;
        border: none;
        position: relative;
        overflow: hidden;
        font-size: 1rem;
        height: 48px;
    }

    .subject-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: 0.5s;
    }

    .subject-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .subject-btn:hover::before {
        left: 100%;
    }

    .subject-btn i {
        margin-left: 10px;
        transition: transform 0.3s ease;
    }

    .subject-btn:hover i {
        transform: translateX(5px);
    }

    /* Decorative Elements */
    .card-corner {
        position: absolute;
        top: 0;
        right: 0;
        width: 80px;
        height: 80px;
        background: linear-gradient(45deg, transparent 50%, rgba(102, 126, 234, 0.05) 50%);
        border-radius: 0 20px 0 50px;
    }

    .card-dots {
        position: absolute;
        bottom: 1rem;
        right: 1rem;
        display: flex;
        gap: 4px;
    }

    .card-dots span {
        width: 6px;
        height: 6px;
        background: rgba(102, 126, 234, 0.3);
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    .card-dots span:nth-child(2) { animation-delay: 0.4s; }
    .card-dots span:nth-child(3) { animation-delay: 0.8s; }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 20px;
        border: 2px dashed #dee2e6;
    }

    .empty-state-icon {
        font-size: 5rem;
        color: #adb5bd;
        margin-bottom: 2rem;
        animation: float 3s ease-in-out infinite;
    }

    .empty-state-title {
        font-size: 2rem;
        color: #495057;
        margin-bottom: 1rem;
        font-weight: 600;
    }

    .empty-state-text {
        color: #6c757d;
        font-size: 1.1rem;
        max-width: 500px;
        margin: 0 auto 2rem;
        line-height: 1.6;
    }

    .btn-empty-state {
        background: var(--secondary-gradient);
        color: white;
        border: none;
        padding: 1rem 2rem;
        border-radius: 15px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-empty-state:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(245, 87, 108, 0.3);
    }

    /* Animations */
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    @keyframes pulse {
        0%, 100% { opacity: 0.3; }
        50% { opacity: 1; }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .welcome-title {
            font-size: 2.5rem;
        }
        
        .section-title {
            font-size: 1.8rem;
        }
        
        .card-inner {
            padding: 1.5rem;
        }
        
        .subject-title {
            font-size: 1.3rem;
            min-height: auto;
        }
        
        .subject-btn {
            height: 44px;
            padding: 0.75rem 1.25rem;
        }
    }
    
    @media (max-width: 576px) {
        .subject-title {
            font-size: 1.2rem;
        }
        
        .progress-section {
            padding: 0.75rem 0;
            margin: 1rem 0;
        }
        
        .subject-btn {
            height: 42px;
            font-size: 0.95rem;
        }
    }
</style>

<!-- Add FontAwesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- Add Animate.css for animations -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

@endsection