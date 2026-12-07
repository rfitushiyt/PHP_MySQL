<?php
session_start();

$isLoggedIn = isset($_SESSION['id']);
$username = $isLoggedIn ? $_SESSION['username'] : "";
$isAdmin = $isLoggedIn && isset($_SESSION['is_admin']) && (int)$_SESSION['is_admin'] === 1;
$initial = $isLoggedIn ? strtoupper(mb_substr($username, 0, 1, "UTF-8")) : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | SkillSwap</title>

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
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        .navbar {
            background: rgba(8, 13, 32, 0.94);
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
            background: linear-gradient(110deg, var(--blue), var(--purple));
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
            background: linear-gradient(135deg, var(--blue), var(--purple));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 16px;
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
            min-height: 590px;
            display: flex;
            align-items: center;
            position: relative;
            padding: 100px 0 85px;
            background:
                linear-gradient(90deg, rgba(8,13,32,0.98) 5%, rgba(8,13,32,0.88) 45%, rgba(8,13,32,0.35) 100%),
                url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1800&q=90') center/cover no-repeat;
        }

        .hero-content {
            max-width: 680px;
        }

        .eyebrow {
            color: var(--electric);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(43px, 6vw, 70px);
            line-height: 1.12;
            font-weight: 800;
            letter-spacing: -2.5px;
            margin-bottom: 25px;
        }

        .gradient-text {
            background: linear-gradient(100deg, #6385FF, #A18AFF);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            color: #C0C9DF;
            font-size: 17px;
            line-height: 1.9;
            max-width: 570px;
            margin-bottom: 32px;
        }

        .primary-btn {
            display: inline-block;
            background: linear-gradient(110deg, var(--blue), var(--purple));
            color: white;
            padding: 14px 27px;
            border-radius: 9px;
            font-weight: 700;
            font-size: 14px;
            transition: 0.3s;
        }

        .primary-btn:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(99,133,255,0.3);
        }

        .outline-btn {
            display: inline-block;
            border: 1px solid rgba(255,255,255,0.25);
            color: white;
            padding: 13px 25px;
            border-radius: 9px;
            font-weight: 700;
            font-size: 14px;
            margin-left: 10px;
            transition: 0.3s;
        }

        .outline-btn:hover {
            background: rgba(255,255,255,0.08);
            color: white;
        }

        .section {
            padding: 100px 0;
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
            font-family: 'Manrope', sans-serif;
            font-size: clamp(32px, 4vw, 46px);
            font-weight: 800;
            letter-spacing: -1.5px;
            line-height: 1.2;
            margin-bottom: 22px;
        }

        .section-description {
            color: var(--muted);
            line-height: 1.9;
            font-size: 15px;
        }

        .who-image {
            width: 100%;
            height: 440px;
            object-fit: cover;
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .about-content {
            padding-left: 35px;
        }

        .stats {
            display: flex;
            gap: 35px;
            margin-top: 35px;
            flex-wrap: wrap;
        }

        .stat h3 {
            font-family: 'Manrope', sans-serif;
            font-size: 32px;
            font-weight: 800;
            color: var(--electric);
            margin-bottom: 5px;
        }

        .stat p {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        .mission-section {
            background: linear-gradient(180deg, #0B142B, #0B1F3B);
        }

        .mission-card {
            height: 100%;
            background: rgba(17,28,56,0.85);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            padding: 38px;
            transition: 0.3s;
        }

        .mission-card:hover {
            transform: translateY(-7px);
            border-color: rgba(99,133,255,0.4);
        }

        .mission-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            background: rgba(99,133,255,0.13);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--electric);
            font-size: 22px;
            margin-bottom: 25px;
        }

        .mission-card h3 {
            font-family: 'Manrope', sans-serif;
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .mission-card p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
            margin: 0;
        }

        .values-section {
            background: var(--background);
        }

        .value-card {
            padding: 28px;
            height: 100%;
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 14px;
            transition: 0.3s;
        }

        .value-card:hover {
            transform: translateY(-5px);
            border-color: rgba(120,86,255,0.5);
        }

        .value-card i {
            color: var(--electric);
            font-size: 25px;
            margin-bottom: 20px;
        }

        .value-card h4 {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .value-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        .how-section {
            background: #0B142B;
        }

        .how-image {
            width: 100%;
            height: 440px;
            object-fit: cover;
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .step {
            display: flex;
            gap: 20px;
            margin-bottom: 28px;
        }

        .step-number {
            min-width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--blue), var(--purple));
            font-weight: 800;
        }

        .step h4 {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .step p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
            margin: 0;
        }

        .cta-section {
            padding: 100px 0;
            text-align: center;
            background:
                linear-gradient(rgba(8,13,32,0.88), rgba(8,13,32,0.94)),
                url('https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1800&q=90') center/cover no-repeat;
        }

        .cta-section h2 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(32px, 4vw, 48px);
            font-weight: 800;
            letter-spacing: -1.5px;
            margin-bottom: 18px;
        }

        .cta-section p {
            color: #C0C9DF;
            max-width: 600px;
            margin: 0 auto 30px;
            line-height: 1.8;
        }

        footer {
            background: #060A17;
            padding: 55px 0 25px;
            border-top: 1px solid rgba(255,255,255,0.07);
        }

        .footer-brand {
            font-family: 'Manrope', sans-serif;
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

        @media (max-width: 991px) {
            .navbar-nav {
                align-items: flex-start;
                padding-top: 15px;
            }

            .nav-join {
                margin-left: 0;
                margin-top: 8px;
            }

            .about-content {
                padding-left: 0;
                margin-top: 35px;
            }

            .hero {
                min-height: 540px;
            }
        }

        @media (max-width: 576px) {
            .hero {
                padding: 80px 0;
            }

            .hero h1 {
                letter-spacing: -1.5px;
            }

            .section {
                padding: 70px 0;
            }

            .who-image,
            .how-image {
                height: 300px;
            }

            .mission-card {
                padding: 27px;
            }

            .stats {
                gap: 25px;
            }

            .outline-btn {
                margin: 12px 0 0;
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
                    <a class="nav-link active" href="about.php">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="features.php">Features</a>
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
            <div class="eyebrow">Get to know us</div>

            <h1>
                Connecting People Through
                <span class="gradient-text">Knowledge.</span>
            </h1>

            <p>
                SkillSwap is a community where people exchange their skills,
                share knowledge and grow together. We believe everyone has
                something valuable to teach and something new to learn.
            </p>

            <a href="#who-we-are" class="primary-btn">Discover Our Story</a>
            <a href="#mission" class="outline-btn">Our Mission</a>
        </div>
    </div>
</section>

<section class="section" id="who-we-are">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img
                    src="https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1100&q=90"
                    alt="People working together"
                    class="who-image"
                >
            </div>

            <div class="col-lg-6">
                <div class="about-content">
                    <div class="section-label">Who We Are</div>

                    <h2 class="section-title">
                        More Than Just a Platform.
                        <span class="gradient-text">A Community.</span>
                    </h2>

                    <p class="section-description">
                        SkillSwap was created with one simple idea: learning
                        should be accessible to everyone. Instead of paying
                        for every new skill, people can exchange what they
                        already know with others who want to learn.
                    </p>

                    <p class="section-description mt-3">
                        Whether you are good at programming, graphic design,
                        languages or communication, your knowledge has value.
                        SkillSwap gives you the opportunity to share it.
                    </p>

                    <div class="stats">
                        <div class="stat">
                            <h3>01</h3>
                            <p>Shared Knowledge</p>
                        </div>

                        <div class="stat">
                            <h3>02</h3>
                            <p>Mutual Learning</p>
                        </div>

                        <div class="stat">
                            <h3>03</h3>
                            <p>Real Connections</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section mission-section" id="mission">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label">Our Purpose</div>
            <h2 class="section-title">Mission & Vision</h2>
            <p class="section-description mx-auto" style="max-width: 620px;">
                We want to make knowledge sharing a natural part of everyday life.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>

                    <h3>Our Mission</h3>

                    <p>
                        Our mission is to create a space where people can
                        exchange skills without money, learn from one another
                        and build meaningful connections through shared
                        knowledge and collaboration.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fa-solid fa-eye"></i>
                    </div>

                    <h3>Our Vision</h3>

                    <p>
                        Our vision is a world where everyone has the opportunity
                        to learn new things, develop their abilities and share
                        their knowledge, regardless of their background or
                        financial situation.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section values-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label">What Matters to Us</div>
            <h2 class="section-title">The Values Behind SkillSwap</h2>
            <p class="section-description mx-auto" style="max-width: 620px;">
                Everything we do is built around a few important principles.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="value-card">
                    <i class="fa-solid fa-handshake"></i>
                    <h4>Collaboration</h4>
                    <p>We believe people achieve more when they work and learn together.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="value-card">
                    <i class="fa-solid fa-lightbulb"></i>
                    <h4>Knowledge</h4>
                    <p>Every skill is valuable, and every person has something to teach.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="value-card">
                    <i class="fa-solid fa-users"></i>
                    <h4>Community</h4>
                    <p>We bring people together and help them build useful connections.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="value-card">
                    <i class="fa-solid fa-arrow-trend-up"></i>
                    <h4>Growth</h4>
                    <p>We encourage continuous learning and personal development.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section how-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="section-label">Simple Process</div>

                <h2 class="section-title">
                    How SkillSwap
                    <span class="gradient-text">Works.</span>
                </h2>

                <p class="section-description mb-4">
                    Getting started is easy. Find someone whose skills match
                    what you want to learn and start exchanging knowledge.
                </p>

                <div class="step">
                    <div class="step-number">01</div>
                    <div>
                        <h4>Create Your Profile</h4>
                        <p>Introduce yourself and add the skills you can offer.</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">02</div>
                    <div>
                        <h4>Find Your Match</h4>
                        <p>Discover people who have the skills you want to learn.</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">03</div>
                    <div>
                        <h4>Exchange Skills</h4>
                        <p>Share your knowledge and learn something new in return.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <img
                    src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1100&q=90"
                    alt="Team collaborating on a project"
                    class="how-image"
                >
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="section-label">Your Next Step</div>

        <h2>Have a Skill Worth Sharing?</h2>

        <p>
            Join a community where knowledge has no limits.
            Share what you know, discover new abilities and grow together.
        </p>

        <?php if ($isLoggedIn): ?>
            <a href="features.php" class="primary-btn">Explore SkillSwap</a>
        <?php else: ?>
            <a href="register.php" class="primary-btn">Join SkillSwap Today</a>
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
