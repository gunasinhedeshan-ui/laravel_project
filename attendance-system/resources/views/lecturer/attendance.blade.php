@extends('layouts.app')

@section('content')
<div class="attendance-wrapper">
    <!-- Animated Background -->
    <div class="attendance-bg">
        <div class="floating-icon">
            <i class="bi bi-calendar-check"></i>
        </div>
        <div class="floating-icon">
            <i class="bi bi-clock-history"></i>
        </div>
        <div class="floating-icon">
            <i class="bi bi-people-fill"></i>
        </div>
        <div class="floating-icon">
            <i class="bi bi-graph-up"></i>
        </div>
    </div>

    <!-- Main Attendance Container -->
    <div class="attendance-container">
        <!-- Header Section -->
        <div class="attendance-header">
            <div class="header-content">
                <div class="header-main">
                    <h1 class="attendance-title">
                        <i class="bi bi-calendar-check-fill"></i>
                        Attendance Record
                    </h1>
                    <p class="attendance-subtitle">
                        <i class="bi bi-book-fill"></i>
                        Course: <span class="course-name">{{ $course->name ?? 'Introduction to Programming' }}</span>
                        <span class="course-code">({{ $course->code ?? 'CS101' }})</span>
                    </p>
                </div>
                
                <div class="header-stats">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div class="stat-content">
                            <span class="stat-number">{{ $attendances->count() }}</span>
                            <span class="stat-label">Total Records</span>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-calendar-date"></i>
                        </div>
                        <div class="stat-content">
                            <span class="stat-number">
                                @if($attendances->count() > 0)
                                    {{ $attendances->unique('date')->count() }}
                                @else
                                    0
                                @endif
                            </span>
                            <span class="stat-label">Session Days</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Content -->
        <div class="attendance-content">
            @if($attendances->count() > 0)
                <!-- Attendance Table -->
                <div class="attendance-table-container">
                    <div class="table-header">
                        <div class="table-title">
                            <h3><i class="bi bi-table"></i> Attendance Details</h3>
                        </div>
                        <div class="table-actions">
                            <span class="record-count">
                                <i class="bi bi-list-check"></i>
                                {{ $attendances->count() }} records found
                            </span>
                        </div>
                    </div>
                    
                    <div class="modern-table-wrapper">
                        <table class="modern-attendance-table">
                            <thead>
                                <tr>
                                    <th class="date-column">
                                        <i class="bi bi-calendar"></i>
                                        Date
                                    </th>
                                    <th class="time-column">
                                        <i class="bi bi-clock"></i>
                                        Time
                                    </th>
                                    <th class="student-column">
                                        <i class="bi bi-person"></i>
                                        Student Name
                                    </th>
                                    <th class="id-column">
                                        <i class="bi bi-credit-card"></i>
                                        Student ID
                                    </th>
                                    <th class="status-column">
                                        <i class="bi bi-check-circle"></i>
                                        Status
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attendances as $attendance)
                                <tr class="attendance-row">
                                    <td class="date-cell">
                                        <div class="date-display">
                                            <span class="date-day">{{ \Carbon\Carbon::parse($attendance->date)->format('d') }}</span>
                                            <div class="date-details">
                                                <span class="date-month">{{ \Carbon\Carbon::parse($attendance->date)->format('M') }}</span>
                                                <span class="date-year">{{ \Carbon\Carbon::parse($attendance->date)->format('Y') }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="time-cell">
                                        <span class="time-display">
                                            <i class="bi bi-clock-fill"></i>
                                            {{ \Carbon\Carbon::parse($attendance->time)->format('h:i A') }}
                                        </span>
                                    </td>
                                    <td class="student-cell">
                                        <div class="student-info">
                                            <div class="student-avatar">
                                                <i class="bi bi-person-circle"></i>
                                            </div>
                                            <div class="student-details">
                                                <span class="student-name">{{ $attendance->student->name }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="id-cell">
                                        <span class="student-id-badge">{{ $attendance->student->student_id }}</span>
                                    </td>
                                    <td class="status-cell">
                                        <span class="status-badge present">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Present
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Summary Section -->
                    <div class="attendance-summary">
                        <div class="summary-card">
                            <div class="summary-icon">
                                <i class="bi bi-bar-chart-fill"></i>
                            </div>
                            <div class="summary-content">
                                <h4>Attendance Summary</h4>
                                <div class="summary-stats">
                                    <div class="summary-stat">
                                        <span class="stat-value">{{ $attendances->count() }}</span>
                                        <span class="stat-label">Total Marks</span>
                                    </div>
                                    <div class="summary-stat">
                                        <span class="stat-value">
                                            @if($attendances->count() > 0)
                                                {{ $attendances->unique('student_id')->count() }}
                                            @else
                                                0
                                            @endif
                                        </span>
                                        <span class="stat-label">Students</span>
                                    </div>
                                    <div class="summary-stat">
                                        <span class="stat-value">
                                            @if($attendances->count() > 0)
                                                {{ $attendances->unique('date')->count() }}
                                            @else
                                                0
                                            @endif
                                        </span>
                                        <span class="stat-label">Days</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="empty-attendance-state">
                    <div class="empty-icon">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                    <h3>No Attendance Records</h3>
                    <p class="empty-text">No attendance has been recorded for this course yet.</p>
                    <div class="empty-actions">
                        <a href="javascript:void(0)" class="empty-action-btn" onclick="window.history.back()">
                            <i class="bi bi-arrow-left"></i>
                            Go Back to Courses
                        </a>
                        <a href="/lecturer/dashboard" class="empty-action-btn secondary">
                            <i class="bi bi-speedometer2"></i>
                            Return to Dashboard
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Action Buttons -->
        <div class="action-section">
            <div class="action-buttons">
                <a href="{{ url()->previous() }}" class="action-btn back-btn">
                    <i class="bi bi-arrow-left-circle"></i>
                    <span>Back to Previous</span>
                </a>
                
                @if($attendances->count() > 0)
                <button class="action-btn export-btn" id="export-btn">
                    <i class="bi bi-download"></i>
                    <span>Export Report</span>
                </button>
                
                <button class="action-btn print-btn" id="print-btn">
                    <i class="bi bi-printer"></i>
                    <span>Print</span>
                </button>
                @endif
                
                <a href="/lecturer/dashboard" class="action-btn dashboard-btn">
                    <i class="bi bi-house-door"></i>
                    <span>Dashboard</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    /* University Attendance Theme */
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
        --gradient-attendance: linear-gradient(135deg, #2c5282 0%, #4299e1 100%);
    }

    /* Reset and Base */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .attendance-wrapper {
        min-height: 100vh;
        padding: 0;
        position: relative;
        overflow-x: hidden;
        background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
    }

    /* Animated Background */
    .attendance-bg {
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

    /* Attendance Container */
    .attendance-container {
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

    /* Header Section */
    .attendance-header {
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

    .header-main {
        flex: 1;
    }

    .attendance-title {
        font-size: 42px;
        font-weight: 900;
        color: var(--siba-dark);
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 20px;
        background: linear-gradient(135deg, var(--siba-dark) 0%, var(--siba-primary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .attendance-title i {
        font-size: 44px;
        background: var(--gradient-attendance);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .attendance-subtitle {
        font-size: 18px;
        color: var(--siba-gray);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .attendance-subtitle i {
        color: var(--siba-primary);
    }

    .course-name {
        font-weight: 700;
        color: var(--siba-primary);
    }

    .course-code {
        background: rgba(66, 153, 225, 0.1);
        color: var(--siba-primary);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        border: 1px solid rgba(66, 153, 225, 0.2);
    }

    /* Header Stats */
    .header-stats {
        display: flex;
        gap: 20px;
    }

    .stat-card {
        background: white;
        border-radius: 18px;
        padding: 20px 25px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 8px 30px rgba(44, 82, 130, 0.1);
        border: 2px solid var(--siba-border);
        min-width: 180px;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(44, 82, 130, 0.15);
        border-color: rgba(66, 153, 225, 0.3);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        background: var(--gradient-attendance);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: white;
        box-shadow: 0 6px 20px rgba(44, 82, 130, 0.3);
    }

    .stat-content {
        display: flex;
        flex-direction: column;
    }

    .stat-number {
        font-size: 28px;
        font-weight: 800;
        color: var(--siba-dark);
        line-height: 1;
    }

    .stat-label {
        font-size: 13px;
        color: var(--siba-gray);
        font-weight: 500;
        margin-top: 4px;
    }

    /* Attendance Content */
    .attendance-content {
        margin-bottom: 50px;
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

    /* Table Container */
    .attendance-table-container {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(44, 82, 130, 0.1);
        border: 2px solid var(--siba-border);
        animation: slideInUp 0.6s ease-out;
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .table-header {
        padding: 25px 30px;
        background: linear-gradient(135deg, var(--siba-light) 0%, #e2e8f0 100%);
        border-bottom: 2px solid var(--siba-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .table-title h3 {
        font-size: 22px;
        font-weight: 800;
        color: var(--siba-dark);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .table-title i {
        color: var(--siba-primary);
        font-size: 24px;
    }

    .record-count {
        background: rgba(66, 153, 225, 0.1);
        color: var(--siba-primary);
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 14px;
        border: 2px solid rgba(66, 153, 225, 0.2);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Modern Table */
    .modern-table-wrapper {
        overflow-x: auto;
        padding: 0;
    }

    .modern-attendance-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modern-attendance-table thead {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .modern-attendance-table th {
        padding: 20px 25px;
        text-align: left;
        font-weight: 700;
        color: var(--siba-dark);
        border-bottom: 2px solid var(--siba-border);
        font-size: 15px;
        white-space: nowrap;
    }

    .modern-attendance-table th i {
        margin-right: 10px;
        color: var(--siba-primary);
        font-size: 16px;
    }

    .modern-attendance-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid var(--siba-border);
    }

    .modern-attendance-table tbody tr:hover {
        background: linear-gradient(135deg, rgba(66, 153, 225, 0.05) 0%, rgba(44, 82, 130, 0.05) 100%);
        transform: translateX(5px);
    }

    .modern-attendance-table td {
        padding: 20px 25px;
        vertical-align: middle;
    }

    /* Date Column */
    .date-cell {
        min-width: 120px;
    }

    .date-display {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .date-day {
        font-size: 28px;
        font-weight: 800;
        color: var(--siba-dark);
        min-width: 40px;
        text-align: center;
    }

    .date-details {
        display: flex;
        flex-direction: column;
    }

    .date-month {
        font-size: 14px;
        font-weight: 600;
        color: var(--siba-primary);
        text-transform: uppercase;
    }

    .date-year {
        font-size: 12px;
        color: var(--siba-gray);
    }

    /* Time Column */
    .time-cell {
        min-width: 120px;
    }

    .time-display {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 16px;
        background: rgba(66, 153, 225, 0.1);
        border-radius: 50px;
        color: var(--siba-primary);
        font-weight: 600;
        font-size: 14px;
    }

    .time-display i {
        font-size: 14px;
    }

    /* Student Column */
    .student-cell {
        min-width: 250px;
    }

    .student-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .student-avatar {
        width: 45px;
        height: 45px;
        background: var(--gradient-attendance);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: white;
        box-shadow: 0 4px 15px rgba(44, 82, 130, 0.3);
    }

    .student-details {
        display: flex;
        flex-direction: column;
    }

    .student-name {
        font-weight: 600;
        color: var(--siba-dark);
        font-size: 16px;
    }

    /* ID Column */
    .id-cell {
        min-width: 150px;
    }

    .student-id-badge {
        padding: 8px 16px;
        background: rgba(56, 161, 105, 0.1);
        color: var(--success-color);
        border-radius: 20px;
        font-weight: 700;
        font-size: 14px;
        border: 1px solid rgba(56, 161, 105, 0.3);
    }

    /* Status Column */
    .status-cell {
        min-width: 120px;
    }

    .status-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .status-badge.present {
        background: rgba(56, 161, 105, 0.1);
        color: var(--success-color);
        border: 1px solid rgba(56, 161, 105, 0.3);
    }

    .status-badge.absent {
        background: rgba(229, 62, 62, 0.1);
        color: var(--error-color);
        border: 1px solid rgba(229, 62, 62, 0.3);
    }

    .status-badge i {
        font-size: 14px;
    }

    /* Summary Section */
    .attendance-summary {
        padding: 30px;
        border-top: 2px solid var(--siba-border);
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .summary-card {
        display: flex;
        align-items: center;
        gap: 25px;
        max-width: 600px;
        margin: 0 auto;
    }

    .summary-icon {
        width: 70px;
        height: 70px;
        background: var(--gradient-attendance);
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
        box-shadow: 0 8px 25px rgba(44, 82, 130, 0.3);
    }

    .summary-content {
        flex: 1;
    }

    .summary-content h4 {
        font-size: 20px;
        font-weight: 700;
        color: var(--siba-dark);
        margin-bottom: 15px;
    }

    .summary-stats {
        display: flex;
        gap: 30px;
    }

    .summary-stat {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 800;
        color: var(--siba-dark);
        line-height: 1;
    }

    .stat-label {
        font-size: 13px;
        color: var(--siba-gray);
        font-weight: 500;
        margin-top: 5px;
    }

    /* Empty State */
    .empty-attendance-state {
        text-align: center;
        padding: 80px 40px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(44, 82, 130, 0.1);
        border: 2px dashed var(--siba-border);
        animation: fadeIn 0.8s ease-out;
    }

    .empty-icon {
        font-size: 80px;
        color: var(--siba-gray);
        margin-bottom: 30px;
        opacity: 0.5;
    }

    .empty-attendance-state h3 {
        font-size: 28px;
        color: var(--siba-dark);
        margin-bottom: 15px;
        font-weight: 700;
    }

    .empty-text {
        color: var(--siba-gray);
        font-size: 16px;
        margin-bottom: 40px;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.6;
    }

    .empty-actions {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .empty-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 30px;
        background: var(--gradient-attendance);
        color: white;
        text-decoration: none;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(44, 82, 130, 0.3);
        border: none;
        cursor: pointer;
    }

    .empty-action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(44, 82, 130, 0.4);
        color: white;
    }

    .empty-action-btn.secondary {
        background: var(--gradient-success);
        box-shadow: 0 6px 20px rgba(56, 161, 105, 0.3);
    }

    /* Action Section */
    .action-section {
        margin-bottom: 50px;
        animation: fadeInUp 0.6s ease-out 0.4s both;
    }

    .action-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .action-btn {
        padding: 16px 32px;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 6px 20px rgba(44, 82, 130, 0.2);
    }

    .back-btn {
        background: var(--gradient-primary);
        color: white;
    }

    .export-btn {
        background: var(--gradient-success);
        color: white;
    }

    .print-btn {
        background: var(--gradient-warning);
        color: white;
    }

    .dashboard-btn {
        background: linear-gradient(135deg, #718096 0%, #a0aec0 100%);
        color: white;
    }

    .action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .attendance-container {
            padding: 0 30px;
        }
        
        .header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 30px;
        }
        
        .header-stats {
            width: 100%;
            justify-content: flex-start;
        }
    }

    @media (max-width: 992px) {
        .attendance-title {
            font-size: 36px;
        }
        
        .attendance-subtitle {
            font-size: 16px;
        }
        
        .stat-card {
            min-width: 160px;
            padding: 18px 20px;
        }
        
        .stat-number {
            font-size: 24px;
        }
        
        .summary-stats {
            gap: 20px;
        }
        
        .stat-value {
            font-size: 24px;
        }
    }

    @media (max-width: 768px) {
        .attendance-container {
            padding: 0 20px;
        }
        
        .attendance-header {
            margin: 30px 0 40px;
        }
        
        .attendance-title {
            font-size: 32px;
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .attendance-title i {
            font-size: 36px;
        }
        
        .stat-card {
            flex: 1;
            min-width: auto;
            padding: 15px;
        }
        
        .stat-icon {
            width: 45px;
            height: 45px;
            font-size: 20px;
        }
        
        .table-header {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
            padding: 20px;
        }
        
        .modern-attendance-table th,
        .modern-attendance-table td {
            padding: 15px 20px;
        }
        
        .date-display {
            flex-direction: column;
            gap: 5px;
            align-items: flex-start;
        }
        
        .date-day {
            font-size: 24px;
        }
        
        .student-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        
        .summary-card {
            flex-direction: column;
            text-align: center;
            gap: 20px;
        }
        
        .summary-stats {
            justify-content: center;
        }
        
        .empty-actions {
            flex-direction: column;
        }
        
        .empty-action-btn {
            width: 100%;
            justify-content: center;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .action-btn {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .attendance-container {
            padding: 0 15px;
        }
        
        .attendance-title {
            font-size: 28px;
        }
        
        .attendance-subtitle {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        
        .header-stats {
            flex-direction: column;
        }
        
        .stat-card {
            width: 100%;
        }
        
        .empty-attendance-state {
            padding: 60px 20px;
        }
        
        .empty-icon {
            font-size: 60px;
        }
        
        .empty-attendance-state h3 {
            font-size: 24px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add animation to attendance rows
        const attendanceRows = document.querySelectorAll('.attendance-row');
        attendanceRows.forEach((row, index) => {
            row.style.opacity = '0';
            row.style.transform = 'translateX(-20px)';
            
            setTimeout(() => {
                row.style.transition = 'all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1)';
                row.style.opacity = '1';
                row.style.transform = 'translateX(0)';
            }, index * 50 + 300);
        });

        // Export button functionality
        const exportBtn = document.getElementById('export-btn');
        if (exportBtn) {
            exportBtn.addEventListener('click', function() {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="bi bi-hourglass-split"></i> Preparing...';
                this.disabled = true;
                this.style.opacity = '0.7';
                this.style.cursor = 'wait';
                
                // Simulate export process
                setTimeout(() => {
                    alert('Export feature would generate CSV/Excel file here');
                    this.innerHTML = originalText;
                    this.disabled = false;
                    this.style.opacity = '1';
                    this.style.cursor = 'pointer';
                }, 1500);
            });
        }

        // Print button functionality
        const printBtn = document.getElementById('print-btn');
        if (printBtn) {
            printBtn.addEventListener('click', function() {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="bi bi-hourglass-split"></i> Preparing...';
                this.disabled = true;
                
                // Simulate print preparation
                setTimeout(() => {
                    window.print();
                    this.innerHTML = originalText;
                    this.disabled = false;
                }, 1000);
            });
        }

        // Add hover effect to stat cards
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                const icon = this.querySelector('.stat-icon');
                icon.style.transform = 'scale(1.1) rotate(5deg)';
            });
            
            card.addEventListener('mouseleave', function() {
                const icon = this.querySelector('.stat-icon');
                icon.style.transform = 'scale(1) rotate(0deg)';
            });
        });

        // Add click effect to action buttons
        const actionBtns = document.querySelectorAll('.action-btn');
        actionBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    if (!this.disabled) {
                        this.style.transform = '';
                    }
                }, 200);
            });
        });

        // Highlight today's date in the table
        const today = new Date();
        const todayFormatted = today.toISOString().split('T')[0];
        
        attendanceRows.forEach(row => {
            const dateCell = row.querySelector('.date-cell');
            if (dateCell) {
                const dateText = dateCell.textContent;
                // You can add logic here to highlight today's date if needed
            }
        });
    });
</script>
@endsection