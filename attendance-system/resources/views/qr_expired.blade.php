<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Expired | Access Denied</title>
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
            height: 100%;
            overflow-x: hidden;
        }
        
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            text-align: center;
            position: relative;
        }
        
        .expired-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(231, 76, 60, 0.2),
                        0 0 0 1px rgba(255, 255, 255, 0.1) inset;
            padding: 60px 50px;
            max-width: 700px;
            width: 100%;
            position: relative;
            overflow: hidden;
            animation: fadeIn 0.8s ease-out;
            z-index: 2;
        }
        
        .expired-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(231, 76, 60, 0.05) 50%, transparent 70%);
            animation: shine 3s infinite linear;
            pointer-events: none;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        
        @keyframes shine {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        .warning-icon {
            width: 160px;
            height: 160px;
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 40px;
            position: relative;
            animation: pulse 2s infinite ease-in-out;
            box-shadow: 0 15px 30px rgba(231, 76, 60, 0.4),
                        0 0 0 10px rgba(231, 76, 60, 0.1);
        }
        
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 15px 30px rgba(231, 76, 60, 0.4), 0 0 0 10px rgba(231, 76, 60, 0.1); }
            50% { transform: scale(1.05); box-shadow: 0 20px 40px rgba(231, 76, 60, 0.5), 0 0 0 15px rgba(231, 76, 60, 0.15); }
            100% { transform: scale(1); box-shadow: 0 15px 30px rgba(231, 76, 60, 0.4), 0 0 0 10px rgba(231, 76, 60, 0.1); }
        }
        
        .warning-icon i {
            font-size: 80px;
            color: white;
            animation: shake 0.5s ease-in-out infinite alternate;
        }
        
        @keyframes shake {
            0% { transform: rotate(-5deg); }
            100% { transform: rotate(5deg); }
        }
        
        .warning-icon::after {
            content: '!';
            position: absolute;
            font-size: 100px;
            font-weight: 900;
            color: rgba(255, 255, 255, 0.1);
            font-family: 'Montserrat', sans-serif;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-10px) scale(1.1); }
        }
        
        h1 {
            color: #e74c3c;
            font-size: 3.2rem;
            margin-bottom: 20px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
            line-height: 1.2;
            position: relative;
            display: inline-block;
        }
        
        h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(to right, transparent, #e74c3c, transparent);
            border-radius: 2px;
        }
        
        .error-message {
            color: #555;
            font-size: 1.4rem;
            margin-bottom: 40px;
            line-height: 1.6;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            padding: 0 20px;
        }
        
        .highlight {
            color: #e74c3c;
            font-weight: 700;
            background: rgba(231, 76, 60, 0.1);
            padding: 3px 10px;
            border-radius: 5px;
            display: inline-block;
        }
        
        .details-box {
            background: linear-gradient(135deg, #f9f9f9 0%, #f0f0f0 100%);
            border-radius: 16px;
            padding: 30px;
            margin: 40px 0;
            border-left: 6px solid #e74c3c;
            text-align: left;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }
        
        .details-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transform: translateX(-100%);
            animation: scan 2s infinite;
        }
        
        @keyframes scan {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        .details-box h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .details-box h3 i {
            color: #e74c3c;
        }
        
        .reasons-list {
            list-style: none;
            padding-left: 0;
        }
        
        .reasons-list li {
            margin-bottom: 15px;
            padding-left: 30px;
            position: relative;
            color: #555;
            font-size: 1.1rem;
        }
        
        .reasons-list li::before {
            content: '×';
            position: absolute;
            left: 0;
            color: #e74c3c;
            font-weight: bold;
            font-size: 1.3rem;
        }
        
        .back-button {
            display: inline-block;
            background: linear-gradient(to right, #e74c3c, #c0392b);
            color: white;
            text-decoration: none;
            padding: 18px 50px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.2rem;
            margin-top: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(231, 76, 60, 0.4);
            position: relative;
            overflow: hidden;
            z-index: 1;
            letter-spacing: 0.5px;
        }
        
        .back-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(to right, #c0392b, #e74c3c);
            transition: all 0.4s ease;
            z-index: -1;
        }
        
        .back-button:hover::before {
            left: 0;
        }
        
        .back-button:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 30px rgba(231, 76, 60, 0.5);
        }
        
        .back-button i {
            margin-right: 12px;
            transition: transform 0.3s ease;
        }
        
        .back-button:hover i {
            transform: translateX(-5px);
        }
        
        .footer-note {
            margin-top: 40px;
            color: #888;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .floating-particles {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: 1;
        }
        
        .particle {
            position: absolute;
            width: 6px;
            height: 6px;
            background-color: rgba(231, 76, 60, 0.3);
            border-radius: 50%;
            animation: floatParticle 15s infinite linear;
        }
        
        @keyframes floatParticle {
            0% {
                transform: translateY(100vh) translateX(0) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 0.7;
            }
            90% {
                opacity: 0.7;
            }
            100% {
                transform: translateY(-100px) translateX(100px) rotate(360deg);
                opacity: 0;
            }
        }
        
        @media (max-width: 768px) {
            .expired-container {
                padding: 50px 30px;
            }
            
            h1 {
                font-size: 2.5rem;
            }
            
            .warning-icon {
                width: 140px;
                height: 140px;
            }
            
            .warning-icon i {
                font-size: 70px;
            }
            
            .error-message {
                font-size: 1.2rem;
            }
            
            .back-button {
                padding: 16px 40px;
                font-size: 1.1rem;
                width: 100%;
                text-align: center;
            }
            
            .details-box {
                padding: 25px 20px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .expired-container {
                padding: 40px 25px;
                border-radius: 20px;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            .warning-icon {
                width: 120px;
                height: 120px;
                margin-bottom: 30px;
            }
            
            .warning-icon i {
                font-size: 60px;
            }
            
            .error-message {
                font-size: 1.1rem;
                padding: 0 10px;
            }
            
            .footer-note {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
    <!-- Floating particles in background -->
    <div class="floating-particles" id="particles"></div>
    
    <div class="expired-container">
        <div class="warning-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        
        <h1>QR Code Expired</h1>
        
        <p class="error-message">
            The QR code you scanned is <span class="highlight">no longer valid</span> or has been <span class="highlight">used already</span>. 
            Please request a new QR code from your instructor.
        </p>
        
        <div class="details-box">
            <h3><i class="fas fa-info-circle"></i> Possible Reasons:</h3>
            <ul class="reasons-list">
                <li>The QR code has exceeded its validity period</li>
                <li>This QR code has already been used for attendance</li>
                <li>The QR code was generated for a different session</li>
                <li>Technical error in QR code generation</li>
            </ul>
        </div>
        
        <a href="/student/dashboard" class="back-button">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        
        <p class="footer-note">
            <i class="fas fa-shield-alt"></i> For security purposes, QR codes expire after a set time period
        </p>
    </div>
    
    <script>
        // Create floating particles
        document.addEventListener('DOMContentLoaded', function() {
            const particlesContainer = document.getElementById('particles');
            const colors = ['#e74c3c', '#c0392b', '#e67e22', '#d35400'];
            
            // Create particles
            for (let i = 0; i < 40; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + 'vw';
                particle.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                particle.style.width = Math.random() * 8 + 2 + 'px';
                particle.style.height = particle.style.width;
                particle.style.opacity = Math.random() * 0.5 + 0.2;
                particle.style.animationDelay = Math.random() * 5 + 's';
                particle.style.animationDuration = Math.random() * 10 + 10 + 's';
                
                particlesContainer.appendChild(particle);
            }
            
            // Add red screen flash effect on load
            const flash = document.createElement('div');
            flash.style.position = 'fixed';
            flash.style.top = '0';
            flash.style.left = '0';
            flash.style.width = '100%';
            flash.style.height = '100%';
            flash.style.backgroundColor = 'rgba(231, 76, 60, 0.3)';
            flash.style.zIndex = '9999';
            flash.style.pointerEvents = 'none';
            flash.style.animation = 'flashEffect 0.8s ease-out forwards';
            
            document.body.appendChild(flash);
            
            // Add CSS for flash animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes flashEffect {
                    0% { opacity: 1; }
                    100% { opacity: 0; display: none; }
                }
            `;
            document.head.appendChild(style);
            
            // Remove flash element after animation
            setTimeout(() => {
                flash.remove();
            }, 1000);
        });
    </script>
</body>
</html>