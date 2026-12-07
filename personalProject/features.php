<?php
session_start();

$isLoggedIn = isset($_SESSION['id']);
$username = $isLoggedIn ? ($_SESSION['username'] ?? 'User') : '';
$isAdmin = $isLoggedIn && isset($_SESSION['is_admin']) && (int)$_SESSION['is_admin'] === 1;
$initial = $isLoggedIn ? strtoupper(mb_substr($username, 0, 1, 'UTF-8')) : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Features | SkillSwap</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --background: #080D20;
            --secondary: #0B1F3B;
            --card: #111C38;
            --blue: #3457D5;
            --electric: #6385FF;
            --purple: #7856FF;
            --white: #FFFFFF;
            --muted: #A5B1D0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: var(--background);
            color: white;
            font-family: 'DM Sans', sans-serif;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        .navbar {
            background: rgba(8,13,32,0.94);
            backdrop-filter: blur(18px);
            padding: 18px 0;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        .navbar-brand {
            font-family: 'Manrope', sans-serif;
            font-size: 25px;
            font-weight: 800;
            color: white !important;
            letter-spacing: -1px;
        }

        .navbar-brand i {
            color: var(--electric);
            margin-right: 8px;
        }

        .navbar-nav {
            align-items: center;
            gap: 10px;
        }

        .nav-link {
            color: #C3CBE0 !important;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 13px !important;
            transition: 0.3s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--electric) !important;
        }

        .nav-join {
            background: linear-gradient(110deg,var(--blue),var(--purple));
            color: white !important;
            padding: 11px 22px !important;
            border-radius: 9px;
            margin-left: 8px;
        }

        .nav-join:hover {
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 7px 25px rgba(99,133,255,0.3);
        }

        .profile-btn {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: linear-gradient(135deg,var(--blue),var(--purple));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            border: 2px solid rgba(255,255,255,0.2);
        }

        .dropdown-menu {
            background: #111C38;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 8px;
            margin-top: 12px !important;
        }

        .dropdown-item {
            color: #D7DEF0;
            padding: 10px 13px;
            border-radius: 7px;
            font-size: 14px;
        }

        .dropdown-item:hover {
            background: rgba(99,133,255,0.13);
            color: white;
        }

        .dropdown-divider {
            border-color: rgba(255,255,255,0.1);
        }

        .navbar-toggler {
            border-color: rgba(255,255,255,0.2);
        }

        .navbar-toggler-icon {
            filter: invert(1);
        }

        .hero {
            position: relative;
            min-height: 650px;
            display: flex;
            align-items: center;
            padding: 100px 0;
            overflow: hidden;
            background:
                linear-gradient(90deg,rgba(8,13,32,0.98) 0%,rgba(8,13,32,0.91) 42%,rgba(8,13,32,0.3) 100%),
                url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1900&q=90') center/cover;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(80,90,255,0.15);
            filter: blur(130px);
            right: -120px;
            top: 40px;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 720px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #A9B9FF;
            background: rgba(99,133,255,0.12);
            border: 1px solid rgba(99,133,255,0.25);
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 27px;
        }

        .eyebrow span {
            width: 7px;
            height: 7px;
            background: #7D9AFF;
            border-radius: 50%;
            box-shadow: 0 0 12px #6385FF;
        }

        .hero h1 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(45px,6vw,76px);
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -3px;
            margin-bottom: 25px;
        }

        .gradient-text {
            background: linear-gradient(100deg,#6385FF,#A18AFF);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            color: #C0C9DF;
            font-size: 17px;
            line-height: 1.9;
            max-width: 580px;
            margin-bottom: 35px;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(110deg,var(--blue),var(--purple));
            color: white;
            padding: 15px 27px;
            border-radius: 9px;
            font-weight: 700;
            font-size: 14px;
            transition: 0.3s;
            border: none;
        }

        .primary-btn:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(99,133,255,0.3);
        }

        .secondary-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 14px;
            font-weight: 700;
            margin-left: 25px;
            transition: 0.3s;
        }

        .secondary-btn:hover {
            color: var(--electric);
        }

        .section {
            padding: 105px 0;
        }

        .section-label {
            color: var(--electric);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .section-title {
            font-family: 'Manrope',sans-serif;
            font-size: clamp(32px,4vw,47px);
            font-weight: 800;
            letter-spacing: -1.8px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .section-description {
            color: var(--muted);
            font-size: 15px;
            line-height: 1.9;
            max-width: 650px;
        }

        .feature-section {
            background: linear-gradient(180deg,#0B142B,#080D20);
        }

        .feature-card {
            position: relative;
            height: 100%;
            min-height: 280px;
            padding: 34px;
            background: linear-gradient(145deg,rgba(21,35,69,0.95),rgba(14,24,48,0.95));
            border: 1px solid rgba(255,255,255,0.075);
            border-radius: 17px;
            overflow: hidden;
            transition: 0.35s ease;
        }

        .feature-card::before {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            right: -90px;
            top: -90px;
            border-radius: 50%;
            background: rgba(99,133,255,0.1);
            filter: blur(30px);
            transition: 0.35s;
        }

        .feature-card:hover {
            transform: translateY(-9px);
            border-color: rgba(99,133,255,0.45);
            box-shadow: 0 20px 50px rgba(0,0,0,0.22);
        }

        .feature-card:hover::before {
            background: rgba(120,86,255,0.22);
        }

        .feature-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: linear-gradient(135deg,rgba(52,87,213,0.25),rgba(120,86,255,0.2));
            border: 1px solid rgba(99,133,255,0.22);
            color: #8DA5FF;
            font-size: 23px;
            margin-bottom: 27px;
        }

        .feature-card h3 {
            font-family: 'Manrope',sans-serif;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.85;
            margin: 0;
        }

        .number {
            position: absolute;
            right: 28px;
            bottom: 20px;
            color: rgba(255,255,255,0.06);
            font-family: 'Manrope',sans-serif;
            font-size: 55px;
            font-weight: 800;
        }

        .exchange-section {
            background: var(--background);
        }

        .exchange-image {
            width: 100%;
            height: 490px;
            object-fit: cover;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .benefit-list {
            margin-top: 30px;
        }

        .benefit {
            display: flex;
            align-items: flex-start;
            gap: 17px;
            margin-bottom: 24px;
        }

        .benefit-icon {
            width: 37px;
            height: 37px;
            min-width: 37px;
            border-radius: 10px;
            background: rgba(99,133,255,0.13);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--electric);
            font-size: 14px;
        }

        .benefit h4 {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .benefit p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        .process-section {
            background: #0B142B;
        }

        .process-card {
            text-align: center;
            padding: 35px 25px;
            height: 100%;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            background: rgba(17,28,56,0.7);
            transition: 0.3s;
        }

        .process-card:hover {
            transform: translateY(-7px);
            border-color: rgba(99,133,255,0.4);
        }

        .process-number {
            font-family: 'Manrope',sans-serif;
            font-size: 40px;
            font-weight: 800;
            color: rgba(99,133,255,0.35);
            margin-bottom: 18px;
        }

        .process-card h3 {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .process-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        .cta-section {
            padding: 110px 0;
            text-align: center;
            background:
                linear-gradient(rgba(8,13,32,0.88),rgba(8,13,32,0.95)),
                url('https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1800&q=90') center/cover;
        }

        .cta-section h2 {
            font-family: 'Manrope',sans-serif;
            font-size: clamp(32px,4vw,50px);
            font-weight: 800;
            letter-spacing: -1.8px;
            margin-bottom: 20px;
        }

        .cta-section p {
            color: #C0C9DF;
            max-width: 600px;
            margin: 0 auto 32px;
            line-height: 1.9;
        }

        footer {
            background: #060A17;
            padding: 55px 0 25px;
            border-top: 1px solid rgba(255,255,255,0.07);
        }

        .footer-brand {
            font-family: 'Manrope',sans-serif;
            font-size: 24px;
            font-weight: 800;
            color: white;
        }

        .footer-brand i {
            color: var(--electric);
            margin-right: 8px;
        }

        .footer-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            max-width: 330px;
            margin-top: 15px;
        }

        .footer-heading {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: var(--muted);
            font-size: 13px;
            transition: 0.3s;
        }

        .footer-links a:hover {
            color: var(--electric);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.08);
            margin-top: 40px;
            padding-top: 22px;
            color: #7F8AA8;
            font-size: 12px;
        }

        @media(max-width:991px) {
            .navbar-nav {
                align-items: flex-start;
                padding-top: 15px;
            }

            .nav-join {
                margin-left: 0;
                margin-top: 8px;
            }

            .hero {
                min-height: 560px;
            }
        }

        @media(max-width:576px) {
            .hero {
                padding: 85px 0;
            }

            .hero h1 {
                letter-spacing: -1.8px;
            }

            .section {
                padding: 75px 0;
            }

            .secondary-btn {
                margin: 20px 0 0;
            }

            .exchange-image {
                height: 320px;
            }

            .feature-card {
                min-height: 250px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="main.php">
            <i class="fa-solid fa-code"></i>SkillSwap
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="main.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="features.php">Features</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="howItWorks.html">How It Works</a>
                </li>

                <?php if ($isAdmin): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                <?php endif; ?>

                <?php if ($isLoggedIn): ?>
                    <li class="nav-item dropdown ms-lg-2">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                            <span class="profile-btn"><?= htmlspecialchars($initial) ?></span>
                            <span><?= htmlspecialchars($username) ?></span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="dashboard1.php">
                                    <i class="fa-regular fa-user me-2"></i>My Profile
                                </a>
                            </li>

                            <?php if ($isAdmin): ?>
                                <li>
                                    <a class="dropdown-item" href="dashboard.php">
                                        <i class="fa-solid fa-gauge-high me-2"></i>Admin Dashboard
                                    </a>
                                </li>
                            <?php endif; ?>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item" href="logout.php">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>Log Out
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Log In</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link nav-join" href="register.php">Join SkillSwap</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="eyebrow">
                <span></span>
                Everything You Need to Grow
            </div>

            <h1>
                Skills That Connect.
                <span class="gradient-text">Opportunities That Grow.</span>
            </h1>

            <p>
                Discover a smarter way to learn. SkillSwap brings people
                together to exchange knowledge, develop new abilities and
                build valuable connections without exchanging money.
            </p>

            <a href="#features" class="primary-btn">
                Explore Features <i class="fa-solid fa-arrow-down"></i>
            </a>

            <a href="#how-it-works" class="secondary-btn">
                See How It Works <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<section class="section feature-section" id="features">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label">What Makes Us Different</div>

            <h2 class="section-title">
                Everything You Need to
                <span class="gradient-text">Learn & Share.</span>
            </h2>

            <p class="section-description mx-auto">
                SkillSwap offers the tools to make learning more accessible,
                collaborative and meaningful.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                    <h3>Smart Skill Matching</h3>
                    <p>Discover people whose skills match your interests and learning goals, making every exchange more useful.</p>
                    <span class="number">01</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-arrows-rotate"></i></div>
                    <h3>Skill Exchange</h3>
                    <p>Exchange what you know for something you want to learn. No money needed, just knowledge and collaboration.</p>
                    <span class="number">02</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-comments"></i></div>
                    <h3>Direct Communication</h3>
                    <p>Connect with other members and discuss your learning goals before starting a skill exchange.</p>
                    <span class="number">03</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-star"></i></div>
                    <h3>Ratings & Reputation</h3>
                    <p>Build trust through feedback and ratings that recognize helpful members and positive experiences.</p>
                    <span class="number">04</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-calendar-check"></i></div>
                    <h3>Flexible Scheduling</h3>
                    <p>Organize your learning sessions and find suitable times to exchange skills with other members.</p>
                    <span class="number">05</span>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fa-solid fa-user-group"></i></div>
                    <h3>Growing Community</h3>
                    <p>Meet people with different experiences, discover new interests and grow through shared knowledge.</p>
                    <span class="number">06</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section exchange-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img
                    src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1100&q=90"
                    alt="People collaborating and sharing ideas"
                    class="exchange-image"
                >
            </div>

            <div class="col-lg-6">
                <div class="section-label">The SkillSwap Experience</div>

                <h2 class="section-title">
                    Your Knowledge Has
                    <span class="gradient-text">Real Value.</span>
                </h2>

                <p class="section-description">
                    Everyone has something they are good at. SkillSwap
                    transforms those abilities into opportunities to learn,
                    connect and develop.
                </p>

                <div class="benefit-list">
                    <div class="benefit">
                        <div class="benefit-icon"><i class="fa-solid fa-check"></i></div>
                        <div>
                            <h4>Learn Without Paying</h4>
                            <p>Exchange skills instead of spending money on every learning opportunity.</p>
                        </div>
                    </div>

                    <div class="benefit">
                        <div class="benefit-icon"><i class="fa-solid fa-check"></i></div>
                        <div>
                            <h4>Share Your Strengths</h4>
                            <p>Turn your knowledge into something valuable for another person.</p>
                        </div>
                    </div>

                    <div class="benefit">
                        <div class="benefit-icon"><i class="fa-solid fa-check"></i></div>
                        <div>
                            <h4>Build New Connections</h4>
                            <p>Meet people who are interested in the same skills and goals.</p>
                        </div>
                    </div>

                    <div class="benefit">
                        <div class="benefit-icon"><i class="fa-solid fa-check"></i></div>
                        <div>
                            <h4>Keep Growing</h4>
                            <p>Discover new abilities and improve through continuous learning.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section process-section" id="how-it-works">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label">Getting Started</div>
            <h2 class="section-title">
                Three Steps.
                <span class="gradient-text">Endless Possibilities.</span>
            </h2>
            <p class="section-description mx-auto">
                Start sharing your knowledge and discovering new skills in just a few simple steps.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="process-card">
                    <div class="process-number">01</div>
                    <h3>Create Your Account</h3>
                    <p>Join SkillSwap and create your personal profile to introduce your abilities.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="process-card">
                    <div class="process-number">02</div>
                    <h3>Discover Skills</h3>
                    <p>Explore different skills and find people who can help you learn.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="process-card">
                    <div class="process-number">03</div>
                    <h3>Start Exchanging</h3>
                    <p>Share your knowledge, learn something new and grow together.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="section-label">Your Skills Matter</div>

        <h2>
            Ready to Turn Knowledge<br>
            Into <span class="gradient-text">Opportunity?</span>
        </h2>

        <p>
            Join SkillSwap and become part of a community where everyone
            has something to teach and something to learn.
        </p>

        <?php if ($isLoggedIn): ?>
            <a href="main.php" class="primary-btn">
                Explore SkillSwap <i class="fa-solid fa-arrow-right"></i>
            </a>
        <?php else: ?>
            <a href="register.php" class="primary-btn">
                Get Started <i class="fa-solid fa-arrow-right"></i>
            </a>
        <?php endif; ?>
    </div>
</section>

<footer>
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <a href="main.php" class="footer-brand">
                    <i class="fa-solid fa-code"></i>SkillSwap
                </a>

                <p class="footer-description">
                    A community built on sharing knowledge, exchanging skills
                    and helping people grow together.
                </p>
            </div>

            <div class="col-6 col-lg-2">
                <h5 class="footer-heading">Explore</h5>
                <ul class="footer-links">
                    <li><a href="main.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="features.php">Features</a></li>
                    <li><a href="howItWorks.html">How It Works</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h5 class="footer-heading">Account</h5>
                <ul class="footer-links">
                    <?php if ($isLoggedIn): ?>
                        <li><a href="dashboard1.php">My Profile</a></li>
                        <li><a href="logout.php">Log Out</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Log In</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="col-lg-3">
                <h5 class="footer-heading">Our Purpose</h5>
                <p class="footer-description mt-0">
                    Learn something new. Share what you know. Grow together.
                </p>
            </div>
        </div>

        <div class="footer-bottom d-flex justify-content-between flex-wrap gap-2">
            <span>© 2026 SkillSwap. All rights reserved.</span>
            <span>Built for people who love learning.</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
