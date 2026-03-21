<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Confirmed | Success</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        html, body {
            width: 100%;
            overflow-x: hidden; /* Prevent horizontal scroll */
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            text-align: center;
        }
        
        .success-container {
            background-color: white;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 50px 40px;
            max-width: 600px;
            width: 100%;
            position: relative;
            overflow: hidden;
            animation: fadeIn 0.8s ease-out;
            margin: 0 auto;
        }
        
        .success-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(to right, #2ecc71, #1abc9c, #2ecc71);
            background-size: 200% 100%;
            animation: shimmer 3s infinite linear;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        .success-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #2ecc71, #1abc9c);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 30px;
            position: relative;
            animation: iconPop 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 20px rgba(46, 204, 113, 0.3);
        }
        
        .success-icon::after {
            content: '';
            position: absolute;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            border: 2px dashed rgba(46, 204, 113, 0.4);
            animation: spin 20s linear infinite;
        }
        
        @keyframes iconPop {
            0% { transform: scale(0); }
            80% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .success-icon i {
            font-size: 60px;
            color: white;
            animation: checkmark 0.5s ease-out 0.3s both;
        }
        
        @keyframes checkmark {
            0% { transform: scale(0); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        
        h1 {
            color: #27ae60;
            font-size: 2.8rem;
            margin-bottom: 15px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            background: linear-gradient(to right, #27ae60, #2ecc71);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            line-height: 1.2;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        .greeting {
            color: #333;
            font-size: 1.4rem;
            margin-bottom: 25px;
            line-height: 1.5;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        .student-name {
            color: #27ae60;
            font-weight: 700;
            background-color: rgba(46, 204, 113, 0.1);
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-block;
            word-wrap: break-word;
            overflow-wrap: break-word;
            max-width: 100%;
        }
        
        .details-card {
            background-color: #f8f9fa;
            border-radius: 16px;
            padding: 25px;
            margin: 30px 0;
            border-left: 5px solid #2ecc71;
            text-align: left;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        .details-card h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        .details-card h3 i {
            color: #2ecc71;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px dashed #e0e0e0;
            flex-wrap: wrap;
        }
        
        .detail-row:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .detail-label {
            flex: 0 0 40%;
            color: #7f8c8d;
            font-weight: 500;
            min-width: 150px;
        }
        
        .detail-value {
            flex: 1;
            color: #2c3e50;
            font-weight: 600;
            min-width: 0;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        .dashboard-button {
            display: inline-block;
            background: linear-gradient(to right, #27ae60, #2ecc71);
            color: white;
            text-decoration: none;
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            margin-top: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(46, 204, 113, 0.3);
            position: relative;
            overflow: hidden;
            z-index: 1;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        .dashboard-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(to right, #2ecc71, #27ae60);
            transition: all 0.4s ease;
            z-index: -1;
        }
        
        .dashboard-button:hover::before {
            left: 0;
        }
        
        .dashboard-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(46, 204, 113, 0.4);
        }
        
        .dashboard-button i {
            margin-right: 10px;
            transition: transform 0.3s ease;
        }
        
        .dashboard-button:hover i {
            transform: translateX(5px);
        }
        
        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background-color: #f1c40f;
            top: 0;
            opacity: 0;
            pointer-events: none;
        }
        
        .footer-note {
            margin-top: 30px;
            color: #95a5a6;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        @media (max-width: 768px) {
            .success-container {
                padding: 40px 25px;
                margin: 0 15px;
            }
            
            h1 {
                font-size: 2.2rem;
            }
            
            .success-icon {
                width: 100px;
                height: 100px;
            }
            
            .success-icon i {
                font-size: 50px;
            }
            
            .success-icon::after {
                width: 120px;
                height: 120px;
            }
            
            .dashboard-button {
                padding: 14px 30px;
                font-size: 1rem;
                width: 100%;
                text-align: center;
            }
            
            .detail-label {
                flex: 0 0 100%;
                margin-bottom: 5px;
            }
            
            .detail-value {
                flex: 0 0 100%;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .success-container {
                padding: 30px 20px;
                margin: 0 10px;
                border-radius: 20px;
            }
            
            h1 {
                font-size: 1.8rem;
            }
            
            .greeting {
                font-size: 1.2rem;
            }
            
            .details-card {
                padding: 20px 15px;
            }
            
            .footer-note {
                font-size: 0.85rem;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        
        <h1>Attendance Marked Successfully!</h1>
        
        <p class="greeting">
            Hello <span class="student-name">{{ $student->name }}</span>, your attendance has been recorded successfully.
        </p>
        
        <div class="details-card">
            <h3><i class="fas fa-clipboard-check"></i> Attendance Details</h3>
            
            <div class="detail-row">
                <div class="detail-label">Student Name:</div>
                <div class="detail-value">{{ $student->name }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Status:</div>
                <div class="detail-value" style="color:#27ae60; font-weight:700;">
                    <i class="fas fa-check-circle"></i> Present
                </div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Confirmation Time:</div>
                <div class="detail-value">{{ now()->format('F j, Y \a\t g:i A') }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Confirmation ID:</div>
                <div class="detail-value">ATT-{{ strtoupper(Str::random(8)) }}</div>
            </div>
        </div>
        
        <a href="/student/dashboard" class="dashboard-button">
            <i class="fas fa-tachometer-alt"></i> Back to Dashboard
        </a>
        
        <p class="footer-note">
            <i class="fas fa-info-circle"></i> This confirmation has been recorded in the system.
        </p>
    </div>
    
    <script>
        // Simple confetti animation
        document.addEventListener('DOMContentLoaded', function() {
            const colors = ['#2ecc71', '#3498db', '#f1c40f', '#9b59b6', '#e74c3c'];
            
            for (let i = 0; i < 30; i++) { // Reduced number for performance
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + 'vw';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.width = Math.random() * 8 + 3 + 'px';
                confetti.style.height = confetti.style.width;
                
                document.body.appendChild(confetti);
                
                // Animate confetti
                const animation = confetti.animate([
                    { 
                        transform: 'translateY(0) translateX(0) rotate(0deg)',
                        opacity: 1
                    },
                    { 
                        transform: `translateY(${Math.random() * 300 + 100}px) translateX(${Math.random() * 200 - 100}px) rotate(${Math.random() * 360}deg)`,
                        opacity: 0
                    }
                ], {
                    duration: 2000,
                    delay: Math.random() * 500,
                    easing: 'ease-out'
                });
            }
        });
    </script>
</body>
</html>