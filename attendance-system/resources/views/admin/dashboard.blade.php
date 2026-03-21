@extends('layouts.app')

@section('content')
<div class="university-admin-wrapper">
    <!-- Animated Background -->
    <div class="admin-bg">
        <div class="floating-icon">
            <i class="bi bi-gear-fill"></i>
        </div>
        <div class="floating-icon">
            <i class="bi bi-people-fill"></i>
        </div>
        <div class="floating-icon">
            <i class="bi bi-graph-up"></i>
        </div>
        <div class="floating-icon">
            <i class="bi bi-shield-check"></i>
        </div>
    </div>

    <!-- Main Admin Container -->
    <div class="admin-container">
        <!-- Header Section -->
        <div class="admin-header">
            <div class="header-icon">
                <img src="{{ asset('logo.png') }}" alt="Brand Logo" class="logo-image" style="width: 310px; height: auto;">
            </div>
            <h1 class="admin-title">Admin <span class="highlight">Dashboard</span></h1>
            <p class="admin-subtitle">Manage University Users & Registrations</p>
        </div>

        <!-- Action Cards Section -->
        <div class="action-grid">
            <!-- ADD STUDENT SECTION -->
            <div class="action-card success-card">
                <div class="card-header-gradient success-gradient">
                    <h4 class="card-title">
                        <i class="bi bi-person-plus-fill"></i>
                        Add New Student
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.add-student') }}" method="POST" class="admin-form">
                        @csrf
                        <div class="form-group-animated">
                            <div class="input-group-icon">
                                <i class="bi bi-person-badge"></i>
                                <input type="text" name="name" class="modern-input-admin" placeholder="Full Name" required>
                            </div>
                        </div>
                        
                        <div class="form-group-animated">
                            <div class="input-group-icon">
                                <i class="bi bi-envelope-at"></i>
                                <input type="email" name="email" class="modern-input-admin" placeholder="Email Address" required>
                            </div>
                        </div>
                        
                        <div class="form-group-animated">
                            <div class="input-group-icon">
                                <i class="bi bi-credit-card"></i>
                                <input type="text" name="student_id" class="modern-input-admin" placeholder="Student ID (e.g. STU001)" required>
                            </div>
                        </div>
                        
                        <div class="form-group-animated">
                            <div class="input-group-icon">
                                <i class="bi bi-lock"></i>
                                <input type="password" name="password" class="modern-input-admin" placeholder="Password" required minlength="6">
                            </div>
                        </div>
                        
                        <div class="form-group-animated">
                            <div class="input-group-icon">
                                <i class="bi bi-lock-fill"></i>
                                <input type="password" name="password_confirmation" class="modern-input-admin" placeholder="Confirm Password" required>
                            </div>
                        </div>
                        
                        <div class="form-group-animated">
                            <label class="form-label-styled">
                                <i class="bi bi-book-fill"></i>
                                Enroll in Courses
                            </label>
                            <select name="courses[]" class="modern-select" multiple size="4">
                                @foreach(\App\Models\Course::all() as $course)
                                    <option value="{{ $course->id }}">{{ $course->name }} ({{ $course->code }})</option>
                                @endforeach
                            </select>
                            <div class="form-hint">
                                <i class="bi bi-info-circle"></i>
                                Hold Ctrl (Cmd on Mac) to select multiple courses
                            </div>
                        </div>
                        
                        <button type="submit" class="admin-btn success-btn">
                            <i class="bi bi-person-add"></i>
                            <span>Add Student</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- ADD LECTURER SECTION -->
            <div class="action-card primary-card">
                <div class="card-header-gradient primary-gradient">
                    <h4 class="card-title">
                        <i class="bi bi-person-workspace"></i>
                        Add New Lecturer
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.add-lecturer') }}" method="POST" class="admin-form">
                        @csrf
                        <div class="form-group-animated">
                            <div class="input-group-icon">
                                <i class="bi bi-person-badge-fill"></i>
                                <input type="text" name="name" class="modern-input-admin" placeholder="Full Name" required>
                            </div>
                        </div>
                        
                        <div class="form-group-animated">
                            <div class="input-group-icon">
                                <i class="bi bi-envelope"></i>
                                <input type="email" name="email" class="modern-input-admin" placeholder="Email Address" required>
                            </div>
                        </div>
                        
                        <div class="form-group-animated">
                            <div class="input-group-icon">
                                <i class="bi bi-building"></i>
                                <input type="text" name="department" class="modern-input-admin" value="Computer Science" required>
                            </div>
                        </div>
                        
                        <div class="form-group-animated">
                            <div class="input-group-icon">
                                <i class="bi bi-lock"></i>
                                <input type="password" name="password" class="modern-input-admin" placeholder="Password" required minlength="6">
                            </div>
                        </div>
                        
                        <div class="form-group-animated">
                            <div class="input-group-icon">
                                <i class="bi bi-lock-fill"></i>
                                <input type="password" name="password_confirmation" class="modern-input-admin" placeholder="Confirm Password" required>
                            </div>
                        </div>
                        
                        <div class="form-group-animated">
                            <label class="form-label-styled">
                                <i class="bi bi-book-half"></i>
                                Assign to Courses
                            </label>
                            <select name="courses[]" class="modern-select" multiple size="4">
                                @foreach(\App\Models\Course::all() as $course)
                                    <option value="{{ $course->id }}">{{ $course->name }} ({{ $course->code }})</option>
                                @endforeach
                            </select>
                            <div class="form-hint">
                                <i class="bi bi-info-circle"></i>
                                Hold Ctrl (Cmd on Mac) to select multiple courses
                            </div>
                        </div>
                        
                        <button type="submit" class="admin-btn primary-btn">
                            <i class="bi bi-person-workspace"></i>
                            <span>Add Lecturer</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- PENDING REGISTRATIONS SECTION -->
        <div class="pending-section">
            <div class="section-header">
                <div class="section-title-container">
                    <i class="bi bi-clock-history"></i>
                    <h2 class="section-title">Pending Registrations</h2>
                </div>
                <div class="status-badges">
                    <span class="status-badge student-badge">
                        <i class="bi bi-people-fill"></i>
                        Students: {{ $pendingStudents->count() }}
                    </span>
                    <span class="status-badge lecturer-badge">
                        <i class="bi bi-person-workspace"></i>
                        Lecturers: {{ $pendingLecturers->count() }}
                    </span>
                </div>
            </div>

            <!-- PENDING STUDENTS -->
            <div class="pending-card student-pending">
                <div class="pending-card-header">
                    <h3 class="pending-title">
                        <i class="bi bi-person-fill text-success"></i>
                        Pending Students
                        <span class="count-badge">{{ $pendingStudents->count() }}</span>
                    </h3>
                </div>
                <div class="pending-card-body">
                    @if($pendingStudents->count() > 0)
                        <div class="modern-table-container">
                            <table class="modern-table">
                                <thead>
                                    <tr>
                                        <th><i class="bi bi-person"></i> Name</th>
                                        <th><i class="bi bi-envelope"></i> Email</th>
                                        <th><i class="bi bi-credit-card"></i> Student ID</th>
                                        <th><i class="bi bi-gear"></i> Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingStudents as $student)
                                        <tr>
                                            <td>
                                                <div class="user-info">
                                                    <div class="avatar avatar-success">
                                                        <i class="bi bi-person-fill"></i>
                                                    </div>
                                                    <div class="user-details">
                                                        <strong>{{ $student->name }}</strong>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $student->email }}</td>
                                            <td>
                                                <span class="id-badge">{{ $student->student_id }}</span>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <form action="{{ route('admin.approve-student', $student->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="action-btn approve-btn">
                                                            <i class="bi bi-check-circle-fill"></i>
                                                            Approve
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.reject-student', $student->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="action-btn reject-btn">
                                                            <i class="bi bi-x-circle-fill"></i>
                                                            Reject
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="bi bi-check-circle text-success"></i>
                            </div>
                            <h4>No Pending Students</h4>
                            <p>All student registrations have been processed</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- PENDING LECTURERS -->
            <div class="pending-card lecturer-pending">
                <div class="pending-card-header">
                    <h3 class="pending-title">
                        <i class="bi bi-person-workspace text-primary"></i>
                        Pending Lecturers
                        <span class="count-badge">{{ $pendingLecturers->count() }}</span>
                    </h3>
                </div>
                <div class="pending-card-body">
                    @if($pendingLecturers->count() > 0)
                        <div class="modern-table-container">
                            <table class="modern-table">
                                <thead>
                                    <tr>
                                        <th><i class="bi bi-person"></i> Name</th>
                                        <th><i class="bi bi-envelope"></i> Email</th>
                                        <th><i class="bi bi-building"></i> Department</th>
                                        <th><i class="bi bi-gear"></i> Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingLecturers as $lecturer)
                                        <tr>
                                            <td>
                                                <div class="user-info">
                                                    <div class="avatar avatar-primary">
                                                        <i class="bi bi-person-workspace"></i>
                                                    </div>
                                                    <div class="user-details">
                                                        <strong>{{ $lecturer->name }}</strong>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $lecturer->email }}</td>
                                            <td>
                                                <span class="dept-badge">{{ $lecturer->department }}</span>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <form action="{{ route('admin.approve-lecturer', $lecturer->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="action-btn approve-btn">
                                                            <i class="bi bi-check-circle-fill"></i>
                                                            Approve
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.reject-lecturer', $lecturer->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="action-btn reject-btn">
                                                            <i class="bi bi-x-circle-fill"></i>
                                                            Reject
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="bi bi-check-circle text-primary"></i>
                            </div>
                            <h4>No Pending Lecturers</h4>
                            <p>All lecturer registrations have been processed</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    /* University Admin Theme - Extended from previous styles */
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
        --gradient-danger: linear-gradient(135deg, #e53e3e 0%, #f56565 100%);
        --gradient-warning: linear-gradient(135deg, #ed8936 0%, #f6ad55 100%);
    }

    /* Reset and Base */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* Add to your admin dashboard styles */
.navbar {
    display: none !important;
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

    /* Hide default navbar if needed */
    .navbar, nav, header {
        position: relative;
        z-index: 1000;
    }

    /* Main Wrapper */
    .university-admin-wrapper {
        min-height: 100vh;
        padding: 40px 20px;
        position: relative;
        overflow-x: hidden;
    }

    /* Animated Background */
    .admin-bg {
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
        animation: float 8s ease-in-out infinite;
    }

    .floating-icon:nth-child(1) {
        top: 10%;
        left: 5%;
        animation-delay: 0s;
    }

    .floating-icon:nth-child(2) {
        top: 15%;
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

    /* Main Admin Container */
    .admin-container {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
        animation: slideInUp 0.8s ease-out;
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

    /* Header Section */
    .admin-header {
        text-align: center;
        margin-bottom: 50px;
        padding-bottom: 40px;
        border-bottom: 2px solid var(--siba-border);
        position: relative;
    }

    .admin-header::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 50%;
        transform: translateX(-50%);
        width: 150px;
        height: 4px;
        background: var(--gradient-primary);
        border-radius: 2px;
    }

    .header-icon {
        width: 320px;
        height: 160px;
        margin: 0 auto 25px;
        background: linear-gradient(135deg, #eee6ffff 0%, #bbb2f5ff 100%);
        border-radius: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #d1c6f6ff;
        box-shadow: 0 15px 40px rgba(89, 56, 161, 0.3);
        animation: pulse 2s infinite;
        position: relative;
        overflow: hidden;
        padding: 15px;
    }

    .admin-title {
        font-size: 42px;
        font-weight: 900;
        color: var(--siba-dark);
        margin-bottom: 15px;
        letter-spacing: -0.5px;
        background: linear-gradient(135deg, var(--siba-dark) 0%, var(--siba-primary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .highlight {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 44px;
    }

    .admin-subtitle {
        font-size: 20px;
        color: var(--siba-gray);
        font-weight: 500;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Action Grid */
    .action-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
        gap: 40px;
        margin-bottom: 60px;
    }

    /* Action Cards */
    .action-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(44, 82, 130, 0.15);
        transition: all 0.4s ease;
        border: 1px solid var(--siba-border);
    }

    .action-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 80px rgba(44, 82, 130, 0.25);
    }

    .success-card:hover {
        box-shadow: 0 30px 80px rgba(56, 161, 105, 0.25);
    }

    .primary-card:hover {
        box-shadow: 0 30px 80px rgba(44, 82, 130, 0.25);
    }

    .card-header-gradient {
        padding: 25px 30px;
        color: white;
    }

    .success-gradient {
        background: var(--gradient-success);
    }

    .primary-gradient {
        background: var(--gradient-primary);
    }

    .card-title {
        font-size: 22px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .card-title i {
        font-size: 26px;
    }

    .card-body {
        padding: 35px 30px;
    }

    /* Admin Form */
    .admin-form {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .form-group-animated {
        position: relative;
        animation: fadeInUp 0.5s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .input-group-icon {
        position: relative;
    }

    .input-group-icon i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--siba-gray);
        font-size: 18px;
        z-index: 2;
        transition: all 0.3s ease;
    }

    .modern-input-admin {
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

    .modern-input-admin:focus {
        border-color: var(--siba-primary);
        background: white;
        box-shadow: 0 0 0 4px rgba(44, 82, 130, 0.15);
        transform: translateY(-2px);
    }

    .modern-input-admin:focus + i {
        color: var(--siba-primary);
        animation: bounce 0.5s ease;
    }

    .form-label-styled {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        color: var(--siba-dark);
        margin-bottom: 10px;
        font-size: 16px;
    }

    .form-label-styled i {
        color: var(--siba-primary);
    }

    .modern-select {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid var(--siba-border);
        border-radius: 12px;
        font-size: 15px;
        color: var(--siba-text);
        background: var(--siba-light);
        transition: all 0.3s ease;
        outline: none;
        cursor: pointer;
    }

    .modern-select:focus {
        border-color: var(--siba-primary);
        background: white;
        box-shadow: 0 0 0 4px rgba(44, 82, 130, 0.15);
    }

    .form-hint {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: var(--siba-gray);
        margin-top: 8px;
        padding-left: 5px;
    }

    .form-hint i {
        font-size: 14px;
    }

    /* Admin Buttons */
    .admin-btn {
        padding: 18px 30px;
        border: none;
        border-radius: 12px;
        font-size: 17px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 10px;
    }

    .success-btn {
        background: var(--gradient-success);
        color: white;
        box-shadow: 0 10px 30px rgba(56, 161, 105, 0.3);
    }

    .primary-btn {
        background: var(--gradient-primary);
        color: white;
        box-shadow: 0 10px 30px rgba(44, 82, 130, 0.3);
    }

    .admin-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(44, 82, 130, 0.4);
    }

    .success-btn:hover {
        box-shadow: 0 15px 40px rgba(56, 161, 105, 0.4);
    }

    .primary-btn:hover {
        box-shadow: 0 15px 40px rgba(44, 82, 130, 0.4);
    }

    .admin-btn:active {
        transform: translateY(-1px);
    }

    /* Pending Section */
    .pending-section {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 20px 60px rgba(44, 82, 130, 0.15);
        margin-top: 20px;
        border: 1px solid var(--siba-border);
        animation: fadeIn 0.8s ease-out 0.3s both;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--siba-border);
    }

    .section-title-container {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .section-title-container i {
        font-size: 32px;
        color: var(--siba-primary);
    }

    .section-title {
        font-size: 28px;
        font-weight: 800;
        color: var(--siba-dark);
        margin: 0;
    }

    .status-badges {
        display: flex;
        gap: 20px;
    }

    .status-badge {
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
    }

    .student-badge {
        background: rgba(56, 161, 105, 0.1);
        color: var(--success-color);
        border: 2px solid rgba(56, 161, 105, 0.3);
    }

    .lecturer-badge {
        background: rgba(44, 82, 130, 0.1);
        color: var(--siba-primary);
        border: 2px solid rgba(44, 82, 130, 0.3);
    }

    /* Pending Cards */
    .pending-card {
        margin-bottom: 40px;
        border-radius: 16px;
        overflow: hidden;
        border: 2px solid var(--siba-border);
        transition: all 0.3s ease;
    }

    .pending-card:hover {
        border-color: var(--siba-primary);
        box-shadow: 0 15px 40px rgba(44, 82, 130, 0.1);
    }

    .student-pending:hover {
        border-color: var(--success-color);
    }

    .lecturer-pending:hover {
        border-color: var(--siba-primary);
    }

    .pending-card-header {
        padding: 20px 30px;
        background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
        border-bottom: 2px solid var(--siba-border);
    }

    .pending-title {
        font-size: 20px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 15px;
        color: var(--siba-dark);
    }

    .count-badge {
        background: var(--siba-primary);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 700;
        margin-left: 10px;
    }

    .student-pending .count-badge {
        background: var(--success-color);
    }

    .lecturer-pending .count-badge {
        background: var(--siba-primary);
    }

    .pending-card-body {
        padding: 30px;
    }

    /* Modern Table */
    .modern-table-container {
        overflow-x: auto;
        border-radius: 12px;
        border: 1px solid var(--siba-border);
    }

    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modern-table thead {
        background: linear-gradient(135deg, var(--siba-light) 0%, #e2e8f0 100%);
    }

    .modern-table th {
        padding: 18px 20px;
        text-align: left;
        font-weight: 700;
        color: var(--siba-dark);
        border-bottom: 2px solid var(--siba-border);
        font-size: 15px;
    }

    .modern-table th i {
        margin-right: 8px;
        color: var(--siba-primary);
    }

    .modern-table tbody tr {
        transition: all 0.3s ease;
    }

    .modern-table tbody tr:hover {
        background: linear-gradient(135deg, rgba(66, 153, 225, 0.05) 0%, rgba(44, 82, 130, 0.05) 100%);
        transform: translateX(5px);
    }

    .modern-table td {
        padding: 20px;
        border-bottom: 1px solid var(--siba-border);
        vertical-align: middle;
    }

    /* User Info */
    .user-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: white;
    }

    .avatar-success {
        background: var(--gradient-success);
    }

    .avatar-primary {
        background: var(--gradient-primary);
    }

    .user-details {
        display: flex;
        flex-direction: column;
    }

    /* Badges */
    .id-badge, .dept-badge {
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        display: inline-block;
    }

    .id-badge {
        background: rgba(56, 161, 105, 0.1);
        color: var(--success-color);
        border: 1px solid rgba(56, 161, 105, 0.3);
    }

    .dept-badge {
        background: rgba(44, 82, 130, 0.1);
        color: var(--siba-primary);
        border: 1px solid rgba(44, 82, 130, 0.3);
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 10px;
    }

    .action-buttons form {
        display: inline;
    }

    .action-btn {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        color: white;
    }

    .approve-btn {
        background: var(--gradient-success);
        box-shadow: 0 4px 15px rgba(56, 161, 105, 0.3);
    }

    .reject-btn {
        background: var(--gradient-danger);
        box-shadow: 0 4px 15px rgba(229, 62, 62, 0.3);
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
    }

    .action-btn:active {
        transform: translateY(0);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 50px 20px;
    }

    .empty-icon {
        font-size: 60px;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .empty-state h4 {
        font-size: 22px;
        color: var(--siba-dark);
        margin-bottom: 10px;
        font-weight: 700;
    }

    .empty-state p {
        color: var(--siba-gray);
        font-size: 16px;
        max-width: 400px;
        margin: 0 auto;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .action-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }
    }

    @media (max-width: 768px) {
        .university-admin-wrapper {
            padding: 20px 15px;
        }

        .admin-header {
            margin-bottom: 30px;
            padding-bottom: 30px;
        }

        .admin-title {
            font-size: 32px;
        }

        .highlight {
            font-size: 34px;
        }

        .admin-subtitle {
            font-size: 16px;
        }

        .header-icon {
            width: 120px;
            height: 60px;
        }

        .action-grid {
            gap: 20px;
        }

        .action-card {
            border-radius: 16px;
        }

        .card-body {
            padding: 25px 20px;
        }

        .card-title {
            font-size: 18px;
        }

        .modern-input-admin {
            padding: 16px 20px 16px 50px;
            font-size: 14px;
        }

        .pending-section {
            padding: 25px 20px;
        }

        .section-header {
            flex-direction: column;
            gap: 20px;
            align-items: flex-start;
        }

        .status-badges {
            width: 100%;
            justify-content: center;
        }

        .modern-table th,
        .modern-table td {
            padding: 15px 10px;
            font-size: 14px;
        }

        .action-buttons {
            flex-direction: column;
            gap: 8px;
        }

        .action-btn {
            width: 100%;
            justify-content: center;
        }

        .user-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
    }

    @media (max-width: 480px) {
        .admin-title {
            font-size: 28px;
        }

        .highlight {
            font-size: 30px;
        }

        .section-title {
            font-size: 22px;
        }

        .pending-card-header {
            padding: 15px 20px;
        }

        .pending-title {
            font-size: 18px;
        }

        .status-badge {
            padding: 8px 15px;
            font-size: 14px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add focus effects to inputs
        const inputs = document.querySelectorAll('.modern-input-admin, .modern-select');
        inputs.forEach((input, index) => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-5px)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
            
            // Staggered animation
            setTimeout(() => {
                input.style.opacity = '1';
                input.style.transform = 'translateY(0)';
            }, index * 50);
        });

        // Form submission loading states
        const forms = document.querySelectorAll('.admin-form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('.admin-btn');
                if (submitBtn) {
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing...';
                    submitBtn.disabled = true;
                    submitBtn.style.opacity = '0.8';
                    submitBtn.style.cursor = 'not-allowed';
                    
                    // Re-enable after 5 seconds (fallback)
                    setTimeout(() => {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                        submitBtn.style.opacity = '1';
                        submitBtn.style.cursor = 'pointer';
                    }, 5000);
                }
            });
        });

        // Table row hover effects
        const tableRows = document.querySelectorAll('.modern-table tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.backgroundColor = 'linear-gradient(135deg, rgba(66, 153, 225, 0.05) 0%, rgba(44, 82, 130, 0.05) 100%)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        });

        // Animate count badges
        const countBadges = document.querySelectorAll('.count-badge');
        countBadges.forEach(badge => {
            badge.style.transform = 'scale(0)';
            setTimeout(() => {
                badge.style.transition = 'transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1)';
                badge.style.transform = 'scale(1)';
            }, 300);
        });

        // Add floating animation to cards on load
        const actionCards = document.querySelectorAll('.action-card');
        actionCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1)';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 200 + 300);
        });

        // Initialize tooltips for info icons
        const infoIcons = document.querySelectorAll('.bi-info-circle');
        infoIcons.forEach(icon => {
            icon.addEventListener('mouseenter', function() {
                const parent = this.closest('.form-hint');
                if (parent) {
                    parent.style.transform = 'scale(1.05)';
                    parent.style.backgroundColor = 'rgba(66, 153, 225, 0.1)';
                }
            });
            
            icon.addEventListener('mouseleave', function() {
                const parent = this.closest('.form-hint');
                if (parent) {
                    parent.style.transform = 'scale(1)';
                    parent.style.backgroundColor = '';
                }
            });
        });
    });
</script>
@endsection