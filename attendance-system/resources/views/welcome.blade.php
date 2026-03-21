<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to SIBA Campus | Sri Lanka</title>
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        :root {
            --siba-primary: #1a237e;
            --siba-accent: #ff6b6b;
            --siba-light: #e8eaf6;
            --siba-dark: #0d1443;
        }
        body {
            font-family: 'Instrument Sans', sans-serif;
            line-height: 1.7;
            color: #333;
            background-color: #f9f9f9;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        /* ====== Header with Login Button ====== */
        .main-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(13, 20, 67, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
        }
        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-logo {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }
        .header-logo-symbol {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ffd93d, var(--siba-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .header-logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
        }
        .nav-links {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }
        .nav-link {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateY(-2px);
        }
        .nav-button {
            background: linear-gradient(135deg, #4a00e0, #8e2de2);
            color: white;
            border: none;
            padding: 0.75rem 1.75rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(142, 45, 226, 0.3);
            text-decoration: none;
            display: inline-block;
        }
        .nav-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(142, 45, 226, 0.4);
        }
        
        /* ====== Hero Section with Learning GIF ====== */
        .hero-section {
            position: relative;
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
            color: white;
            margin-top: 70px; /* Offset for fixed header */
        }
        .gif-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            object-fit: cover;
            pointer-events: none;
        }
        /* Fallback solid color in case GIF fails to load */
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--siba-dark) 0%, var(--siba-primary) 100%);
            z-index: 0;
        }
        /* Overlay to ensure text is readable */
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(13, 20, 67, 0.75);
            z-index: 2;
        }
        .hero-content {
            position: relative;
            z-index: 3;
            max-width: 1200px;
            padding: 2rem;
        }
        .campus-logo {
            margin-bottom: 2rem;
        }
        .logo-symbol {
            font-size: 4rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ffd93d, var(--siba-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            margin-bottom: 1rem;
        }
        .campus-title {
            font-size: 4.5rem;
            font-weight: 900;
            margin-bottom: 1rem;
            line-height: 1.1;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
        }
        .campus-subtitle {
            font-size: 1.8rem;
            font-weight: 400;
            color: var(--siba-light);
            margin-bottom: 2rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        .tagline {
            font-size: 1.3rem;
            font-weight: 300;
            font-style: italic;
            margin-bottom: 3rem;
            border-left: 4px solid var(--siba-accent);
            padding-left: 1.5rem;
            text-align: left;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            flex-wrap: wrap;
            margin-top: 4rem;
        }
        .stat-item {
            text-align: center;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            min-width: 180px;
        }
        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            color: #ffd93d;
            display: block;
            line-height: 1;
        }
        .stat-label {
            font-size: 1rem;
            font-weight: 500;
            color: var(--siba-light);
            margin-top: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* ====== Main Content Sections ====== */
        .content-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }
        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--siba-primary);
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, var(--siba-accent), #ffd93d);
            margin: 1rem auto;
            border-radius: 2px;
        }
        
        /* ----- Storytelling Section ----- */
        .story-section {
            margin-bottom: 5rem;
        }
        .story-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }
        .story-text h3 {
            font-size: 1.8rem;
            color: var(--siba-dark);
            margin-bottom: 1rem;
        }
        .story-text p {
            margin-bottom: 1.5rem;
            color: #555;
            font-size: 1.1rem;
        }
        .story-highlight {
            background-color: var(--siba-light);
            border-left: 5px solid var(--siba-accent);
            padding: 1.5rem;
            border-radius: 0 10px 10px 0;
            margin: 2rem 0;
        }
        .story-image img {
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(26, 35, 126, 0.15);
        }
        
        /* ----- Campus Life Preview ----- */
        .campus-life-section {
            margin-bottom: 5rem;
        }
        .life-tags {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 3rem;
        }
        .life-tag {
            background: var(--siba-light);
            padding: 0.8rem 1.8rem;
            border-radius: 50px;
            font-weight: 600;
            color: var(--siba-primary);
            border: 2px solid transparent;
            transition: all 0.3s ease;
            cursor: default;
        }
        .life-tag:hover {
            border-color: var(--siba-accent);
            transform: translateY(-5px);
            box-shadow: 0 7px 15px rgba(255, 107, 107, 0.2);
        }
        .campus-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        .campus-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }
        .campus-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .card-image {
            height: 200px;
            width: 100%;
            background-color: #ddd;
            background-size: cover;
            background-position: center;
        }
        .card-content {
            padding: 1.8rem;
        }
        .card-content h4 {
            font-size: 1.4rem;
            color: var(--siba-dark);
            margin-bottom: 0.8rem;
        }
        .card-content p {
            color: #666;
            font-size: 1rem;
        }
        
        /* ----- Call to Action ----- */
        .cta-section {
            text-align: center;
            background: linear-gradient(135deg, var(--siba-light), #ffffff);
            padding: 4rem 2rem;
            border-radius: 25px;
            margin-top: 4rem;
        }
        .cta-title {
            font-size: 2.2rem;
            color: var(--siba-dark);
            margin-bottom: 1.5rem;
        }
        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 2.5rem;
            flex-wrap: wrap;
        }
        .btn {
            padding: 1rem 2.5rem;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }
        .btn-primary {
            background: linear-gradient(to right, var(--siba-primary), var(--siba-dark));
            color: white;
        }
        .btn-primary:hover {
            box-shadow: 0 10px 25px rgba(26, 35, 126, 0.4);
            transform: translateY(-3px);
        }
        .btn-secondary {
            background: white;
            color: var(--siba-primary);
            border: 2px solid var(--siba-light);
        }
        .btn-secondary:hover {
            border-color: var(--siba-primary);
            background-color: #f0f2ff;
        }
        
        /* ====== Footer ====== */
        .main-footer {
            background-color: var(--siba-dark);
            color: white;
            padding: 3rem 2rem;
            text-align: center;
        }
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2.5rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }
        .footer-links a {
            color: var(--siba-light);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .footer-links a:hover {
            color: #ffd93d;
        }
        .copyright {
            margin-top: 2rem;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95rem;
        }
        
        /* ====== Responsive Design ====== */
        @media (max-width: 992px) {
            .campus-title { font-size: 3.5rem; }
            .story-content { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .main-header { padding: 0.8rem 1rem; }
            .header-container { flex-direction: column; gap: 1rem; }
            .header-logo-text { font-size: 1.3rem; }
            .nav-links { width: 100%; justify-content: center; }
            .campus-title { font-size: 2.8rem; }
            .campus-subtitle { font-size: 1.4rem; }
            .hero-stats { gap: 1.5rem; }
            .stat-item { min-width: 140px; padding: 1rem; }
            .section-title { font-size: 2rem; }
            .life-tags { gap: 0.8rem; }
            .life-tag { padding: 0.6rem 1.4rem; font-size: 0.95rem; }
            .cta-buttons { flex-direction: column; align-items: center; }
            .btn { width: 100%; max-width: 300px; justify-content: center; }
        }
    </style>
</head>
<body>
    <!-- Fixed Header with Login Button -->
    <header class="main-header">
        <div class="header-container">
            <div class="header-logo">
                <div class="header-logo-symbol">S</div>
                <div class="header-logo-text">SIBA Campus</div>
            </div>
            <div class="nav-links">
                <a href="#" class="nav-link">Home</a>
                <a href="#" class="nav-link">About</a>
                <a href="#" class="nav-link">Contact</a>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="nav-button">
                            Dashboard <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="nav-button">
                            Log In <i class="fas fa-sign-in-alt ml-2"></i>
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <!-- Hero/Welcome Section with Learning GIF -->
    <section class="hero-section">
        <!-- Updated GIF showing students learning -->
        <img class="gif-background" src="https://media.giphy.com/media/3o7abAHdYvZdBNnGZq/giphy.gif" alt="Students learning in classroom background" onerror="this.style.display='none'">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="campus-logo">
                <div class="logo-symbol">S</div>
                <h1 class="campus-title">SIBA CAMPUS</h1>
                <h2 class="campus-subtitle">Sri Lanka</h2>
                <p class="tagline">A vibrant, intimate college where small classes nurture big futures and every student is known by name.</p>
            </div>
            <!-- Key Stats - Builds credibility -->
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-number">9:1</span>
                    <span class="stat-label">Student to Teacher Ratio</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">18-36</span>
                    <span class="stat-label">Month Accelerated Programs</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">100%</span>
                    <span class="stat-label">Lifetime Placement Assistance</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Page Content -->
    <div class="content-wrapper">
        <!-- Storytelling Section -->
        <section class="story-section">
            <h2 class="section-title">Your Journey Starts Here</h2>
            <div class="story-content">
                <div class="story-text">
                    <h3>Welcome to Our World of Education</h3>
                    <p>SIBA Campus is more than just a place of study; it's a remarkable journey of personal growth, academic exploration, and unforgettable experiences.</p>
                    <div class="story-highlight">
                        <p>We believe every student already possesses unique talents. Our mission is to help you develop your passion—whether for business, design, or arts—into a meaningful and successful career.</p>
                    </div>
                    <p>University life at SIBA is an exhilarating adventure, deliberately designed to be personal and focused. Dive into a kaleidoscope of learning and tradition in the heart of Sri Lanka.</p>
                </div>
                <div class="story-image">
                    <!-- Placeholder for a campus/daily life image -->
                    <div style="width:100%; height:350px; background-color:#e0e0e0; border-radius:15px; display:flex; align-items:center; justify-content:center; color:var(--siba-primary); font-weight:bold;">
                        [Image: SIBA Campus or Student Life]
                    </div>
                </div>
            </div>
        </section>

        <!-- Campus Life & Atmosphere -->
        <section class="campus-life-section">
            <h2 class="section-title">The SIBA Experience</h2>
            <p style="text-align:center; max-width:800px; margin:0 auto 2rem; color:#555; font-size:1.1rem;">Our atmosphere is intimate, friendly, and rich with character—a focused environment for students who are serious about their future.</p>

            <!-- Tags describing campus vibe -->
            <div class="life-tags">
                <span class="life-tag">Elegant</span>
                <span class="life-tag">Charming</span>
                <span class="life-tag">Traditional</span>
                <span class="life-tag">Academic</span>
                <span class="life-tag">Futuristic</span>
                <span class="life-tag">Vibrant</span>
            </div>

            <!-- Campus Feature Grid -->
            <div class="campus-grid">
                <div class="campus-card">
                    <div class="card-image" style="background-color:#bbdefb;"></div>
                    <div class="card-content">
                        <h4><i class="fas fa-user-graduate" style="color:var(--siba-accent); margin-right:10px;"></i> Focused Degree Programs</h4>
                        <p>Choose from targeted programs in Business, Fashion, Graphic & Interior Design, designed for real-world success.</p>
                    </div>
                </div>
                <div class="campus-card">
                    <div class="card-image" style="background-color:#c8e6c9;"></div>
                    <div class="card-content">
                        <h4><i class="fas fa-building" style="color:var(--siba-accent); margin-right:10px;"></i> A Unique Urban Campus</h4>
                        <p>Learn in a dynamic environment with high ceilings, exposed brick, and ample natural light, full of character and energy.</p>
                    </div>
                </div>
                <div class="campus-card">
                    <div class="card-image" style="background-color:#fff9c4;"></div>
                    <div class="card-content">
                        <h4><i class="fas fa-hands-helping" style="color:var(--siba-accent); margin-right:10px;"></i> A Culture of Care</h4>
                        <p>Benefit from small class sizes, teachers active in their fields, and a transparent, no-hidden-fees policy.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Call to Action Section -->
        <section class="cta-section">
            <h2 class="cta-title">Ready to Explore Life at SIBA?</h2>
            <p style="font-size:1.2rem; color:#555; max-width:700px; margin:0 auto;">Tell us a bit about yourself and your interests to discover how your journey could begin.</p>
            <div class="cta-buttons">
                <a href="#" class="btn btn-primary">
                    <i class="fas fa-book-open"></i> Explore Our Programs
                </a>
                <a href="#" class="btn btn-secondary">
                    <i class="fas fa-map-marked-alt"></i> Discover Campus Life
                </a>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-links">
            <a href="#">About SIBA</a>
            <a href="#">Academics</a>
            <a href="#">Admissions</a>
            <a href="#">Student Life</a>
            <a href="#">Contact</a>
        </div>
        <p class="copyright">
            © 2023 SIBA Campus, Sri Lanka. All rights reserved.<br>
            <small style="opacity:0.8;">Excellence in Education Since 1999</small>
        </p>
    </footer>

    <script>
        // Simple script to handle GIF fallback more robustly
        document.addEventListener('DOMContentLoaded', function() {
            const gif = document.querySelector('.gif-background');
            gif.onerror = function() {
                // If GIF fails, hide it. The CSS gradient fallback will show.
                this.style.opacity = '0';
            };
        });
    </script>
</body>
</html>