<?php
session_start();

$isLoggedIn = isset($_SESSION['id']);
$username = $isLoggedIn ? $_SESSION['username'] : "";
$isAdmin = $isLoggedIn && isset($_SESSION['is_admin']) && (int)$_SESSION['is_admin'] === 1;
$initial = $isLoggedIn ? strtoupper(mb_substr($username, 0, 1, "UTF-8")) : "";

$mainLink = $isLoggedIn ? "features.php" : "register.php";
$mainText = $isLoggedIn ? "Explore Skills" : "Get Started";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillSwap | Exchange Skills, Grow Together</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --background: #080D20;
            --surface: #101A35;
            --surface-light: #152344;
            --blue: #4569F5;
            --blue-light: #7290FF;
            --purple: #8058FF;
            --white: #FFFFFF;
            --muted: #A8B4D2;
            --border: rgba(139, 160, 255, 0.14);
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
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--white);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        .container {
            max-width: 1200px;
        }

        .navbar {
            padding: 19px 0;
            background: rgba(8, 13, 32, 0.88);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .navbar-brand {
            font-family: 'Manrope', sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
            color: white !important;
        }

        .brand-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 37px;
            height: 37px;
            margin-right: 8px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--blue), var(--purple));
            box-shadow: 0 5px 22px rgba(89, 102, 255, 0.35);
        }

        .navbar-nav {
            gap: 8px;
        }

        .navbar-nav .nav-link {
            color: #B9C3DE !important;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 13px !important;
            transition: .3s;
        }

        .navbar-nav .nav-link:hover {
            color: white !important;
        }

        .nav-button {
            background: linear-gradient(110deg, var(--blue), var(--purple));
            color: white !important;
            border-radius: 10px;
            padding: 11px 21px !important;
            box-shadow: 0 5px 20px rgba(82, 91, 255, .25);
            transition: .3s;
        }

        .nav-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(82, 91, 255, .4);
        }

        .profile-toggle {
            display: flex;
            align-items: center;
            gap: 9px;
            color: white;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 30px;
            padding: 5px 13px 5px 6px;
            font-weight: 600;
        }

        .profile-circle {
            width: 34px;
            height: 34px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--blue), var(--purple));
            font-weight: 800;
        }

        .dropdown-menu {
            background: #121D3A;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 9px;
            margin-top: 12px !important;
            box-shadow: 0 15px 40px rgba(0,0,0,.3);
        }

        .dropdown-item {
            color: #DCE4FF;
            padding: 10px 13px;
            border-radius: 8px;
            font-size: 14px;
        }

        .dropdown-item:hover {
            background: #202F58;
            color: white;
        }

        .dropdown-divider {
            border-color: var(--border);
        }

        .navbar-toggler {
            border-color: var(--border);
        }

        .navbar-toggler-icon {
            filter: invert(1);
        }

        .hero {
            position: relative;
            min-height: 690px;
            display: flex;
            align-items: center;
            overflow: hidden;
            padding: 110px 0 100px;
            background:
                radial-gradient(ellipse at 15% 35%, rgba(53, 83, 210, .20), transparent 40%),
                radial-gradient(ellipse at 85% 65%, rgba(119, 71, 225, .17), transparent 40%),
                var(--background);
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            border: 1px solid rgba(114, 144, 255, .09);
            top: -230px;
            right: -100px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #AFC0FF;
            background: rgba(75, 103, 225, .12);
            border: 1px solid rgba(112, 139, 255, .24);
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 25px;
        }

        .eyebrow span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #8C9FFF;
            box-shadow: 0 0 12px #8C9FFF;
        }

        .hero h1 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(43px, 5.2vw, 69px);
            line-height: 1.12;
            font-weight: 800;
            letter-spacing: -3px;
            margin-bottom: 25px;
        }

        .gradient-text {
            background: linear-gradient(100deg, #7295FF, #A17BFF, #C09AFF);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-description {
            color: var(--muted);
            font-size: 17px;
            line-height: 1.9;
            max-width: 510px;
            margin-bottom: 34px;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(110deg, #4569F5, #8058FF);
            color: white;
            font-weight: 700;
            padding: 16px 25px;
            border-radius: 11px;
            transition: .3s;
            box-shadow: 0 8px 28px rgba(77, 91, 245, .3);
        }

        .primary-btn:hover {
            color: white;
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(77, 91, 245, .45);
        }

        .secondary-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-weight: 600;
            padding: 15px 20px;
            transition: .3s;
        }

        .secondary-btn:hover {
            color: #9DABFF;
        }

        .hero-image-wrap {
            position: relative;
            padding: 15px;
        }

        .hero-image {
            width: 100%;
            height: 440px;
            object-fit: cover;
            border-radius: 25px;
            filter: saturate(.82) contrast(1.05);
            box-shadow: 0 25px 70px rgba(0,0,0,.4);
        }

        .image-overlay {
            position: absolute;
            inset: 15px;
            border-radius: 25px;
            background: linear-gradient(135deg, rgba(39, 75, 205, .28), rgba(110, 58, 190, .35));
            pointer-events: none;
        }

        .image-border {
            position: absolute;
            inset: 0;
            border: 1px solid rgba(151, 166, 255, .25);
            border-radius: 29px;
            transform: rotate(3deg);
            z-index: -1;
        }

        .floating-card {
            position: absolute;
            left: -25px;
            bottom: 45px;
            background: rgba(17, 29, 59, .94);
            border: 1px solid rgba(141, 161, 255, .2);
            backdrop-filter: blur(15px);
            padding: 17px 20px;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0,0,0,.3);
        }

        .floating-card i {
            color: #91A6FF;
            margin-right: 8px;
        }

        .floating-card strong {
            font-size: 14px;
        }

        .floating-card small {
            display: block;
            color: var(--muted);
            margin-top: 5px;
            font-size: 11px;
        }

        .stats-section {
            padding: 30px 0;
            background: #0D1630;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .stat-item {
            text-align: center;
            padding: 14px;
        }

        .stat-item h3 {
            font-family: 'Manrope', sans-serif;
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 5px;
            background: linear-gradient(100deg, #8DA7FF, #B08AFF);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-item p {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        .section {
            padding: 110px 0;
        }

        .section-label {
            color: #8FA5FF;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .section-title {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(32px, 4vw, 46px);
            font-weight: 800;
            letter-spacing: -1.7px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .section-description {
            color: var(--muted);
            line-height: 1.9;
            font-size: 15px;
        }

        .about-image-wrap {
            position: relative;
            padding: 12px;
        }

        .about-image {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 22px;
            filter: saturate(.8) contrast(1.05);
        }

        .about-image-overlay {
            position: absolute;
            inset: 12px;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(42, 73, 190, .22), rgba(119, 68, 200, .3));
            pointer-events: none;
        }

        .about-image-wrap::before {
            content: "";
            position: absolute;
            inset: 0;
            border: 1px solid rgba(125, 148, 255, .23);
            border-radius: 25px;
            transform: rotate(-3deg);
            z-index: -1;
        }

        .about-points {
            margin-top: 28px;
        }

        .about-point {
            display: flex;
            gap: 13px;
            margin-bottom: 18px;
            color: #DCE4FF;
            font-size: 14px;
            align-items: center;
        }

        .about-point i {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 8px;
            color: #A7B6FF;
            background: rgba(87, 111, 245, .16);
        }

        .features-section {
            background:
                radial-gradient(ellipse at 50% 0%, rgba(72, 77, 180, .13), transparent 55%),
                #0B132A;
            border-top: 1px solid rgba(255,255,255,.04);
            border-bottom: 1px solid rgba(255,255,255,.04);
        }

        .feature-card {
            height: 100%;
            padding: 32px 27px;
            background: linear-gradient(145deg, #14203F, #101A34);
            border: 1px solid var(--border);
            border-radius: 18px;
            transition: .35s;
            position: relative;
            overflow: hidden;
        }

        .feature-card::after {
            content: "";
            position: absolute;
            width: 130px;
            height: 130px;
            right: -75px;
            bottom: -75px;
            border-radius: 50%;
            background: rgba(92, 105, 255, .13);
            transition: .35s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            border-color: rgba(124, 145, 255, .48);
            box-shadow: 0 18px 40px rgba(0,0,0,.2);
        }

        .feature-card:hover::after {
            transform: scale(1.6);
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            font-size: 21px;
            color: #B4C2FF;
            background: linear-gradient(135deg, rgba(65, 103, 245, .24), rgba(129, 83, 255, .22));
            border: 1px solid rgba(134, 151, 255, .17);
            margin-bottom: 25px;
        }

        .feature-card h4 {
            font-family: 'Manrope', sans-serif;
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
            margin: 0;
        }

        .steps-section {
            position: relative;
        }

        .step-card {
            position: relative;
            text-align: center;
            padding: 25px 18px;
        }

        .step-number {
            width: 62px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 23px;
            border-radius: 19px;
            background: linear-gradient(135deg, var(--blue), var(--purple));
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 20px;
            box-shadow: 0 9px 25px rgba(82, 91, 245, .28);
        }

        .step-card h4 {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 17px;
            margin-bottom: 12px;
        }

        .step-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .step-line {
            position: absolute;
            top: 55px;
            left: 72%;
            width: 56%;
            height: 1px;
            background: linear-gradient(90deg, #536FEA, rgba(128, 88, 255, .1));
        }

        .cta-section {
            padding: 40px 0 110px;
        }

        .cta-box {
            position: relative;
            overflow: hidden;
            padding: 75px 55px;
            border-radius: 25px;
            background:
                linear-gradient(105deg, rgba(18, 39, 100, .97), rgba(62, 43, 137, .92)),
                url('https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1500&q=85') center/cover;
            border: 1px solid rgba(157, 169, 255, .24);
            box-shadow: 0 25px 65px rgba(0,0,0,.24);
        }

        .cta-box::before {
            content: "";
            position: absolute;
            width: 330px;
            height: 330px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -80px;
            top: -150px;
        }

        .cta-content {
            position: relative;
            z-index: 2;
        }

        .cta-box h2 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(30px, 4vw, 43px);
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 16px;
        }

        .cta-box p {
            color: #D1D9FF;
            line-height: 1.8;
            max-width: 570px;
            margin-bottom: 28px;
        }

        .cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 25px;
            background: white;
            color: #263B9C;
            border-radius: 10px;
            font-weight: 800;
            transition: .3s;
        }

        .cta-btn:hover {
            background: #E6E9FF;
            color: #263B9C;
            transform: translateY(-3px);
        }

        footer {
            background: #060A17;
            border-top: 1px solid var(--border);
            padding: 65px 0 25px;
        }

        .footer-brand {
            font-family: 'Manrope', sans-serif;
            font-size: 24px;
            font-weight: 800;
            color: white;
            margin-bottom: 17px;
        }

        .footer-description {
            color: #8794B5;
            font-size: 13px;
            line-height: 1.9;
            max-width: 330px;
        }

        .footer-heading {
            font-family: 'Manrope', sans-serif;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 21px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 13px;
        }

        .footer-links a {
            color: #8996B6;
            font-size: 13px;
            transition: .3s;
        }

        .footer-links a:hover {
            color: #A6B6FF;
            padding-left: 4px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.07);
            margin-top: 45px;
            padding-top: 23px;
            color: #74809F;
            font-size: 12px;
        }

        .social-links {
            display: flex;
            gap: 10px;
        }

        .social-links a {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #121D37;
            border: 1px solid var(--border);
            color: #A9B7E7;
            transition: .3s;
        }

        .social-links a:hover {
            background: #344FBB;
            color: white;
            transform: translateY(-3px);
        }

        @media (max-width: 991px) {
            .navbar-nav {
                padding-top: 15px;
                gap: 2px;
            }

            .navbar-nav .nav-link {
                padding: 10px 5px !important;
            }

            .hero {
                padding: 90px 0 75px;
            }

            .hero-image-wrap {
                margin-top: 45px;
            }

            .hero-image {
                height: 380px;
            }

            .step-line {
                display: none;
            }

            .section {
                padding: 80px 0;
            }
        }

        @media (max-width: 767px) {
            .hero h1 {
                letter-spacing: -2px;
            }

            .hero-description {
                font-size: 15px;
            }

            .hero-image {
                height: 300px;
            }

            .floating-card {
                left: 0;
                bottom: 25px;
            }

            .section {
                padding: 70px 0;
            }

            .about-image {
                height: 310px;
            }

            .cta-box {
                padding: 50px 27px;
            }

            .stat-item h3 {
                font-size: 25px;
            }

            .footer-column {
                margin-bottom: 30px;
            }
        }

        @media (max-width: 420px) {
            .hero h1 {
                font-size: 39px;
            }

            .hero-actions {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
            }

            .hero-image {
                height: 250px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="main.php">
            <span class="brand-icon"><i class="fa-solid fa-arrows-rotate"></i></span>SkillSwap
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link" href="main.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="features.php">Features</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="howItWorks.html">How It Works</a>
                </li>

                <?php if ($isLoggedIn): ?>

                    <?php if ($isAdmin): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">Dashboard</a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item dropdown ms-lg-2">
                        <button class="profile-toggle dropdown-toggle" data-bs-toggle="dropdown">
                            <span class="profile-circle"><?php echo htmlspecialchars($initial); ?></span>
                            <span><?php echo htmlspecialchars($username); ?></span>
                        </button>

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
                                <a class="dropdown-item text-danger" href="logout.php">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>Log Out
                                </a>
                            </li>
                        </ul>
                    </li>

                <?php else: ?>

                    <li class="nav-item ms-lg-2">
                        <a class="nav-link" href="login.php">Log In</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-button" href="register.php">Join SkillSwap</a>
                    </li>

                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <div class="eyebrow">
                    <span></span>
                    Learn. Share. Grow.
                </div>

                <h1>
                    Your Skills Have
                    <span class="gradient-text">More Value</span>
                    Than You Think.
                </h1>

                <p class="hero-description">
                    Share what you know, discover what others can teach you,
                    and build meaningful connections through the power of
                    skill exchange. No money. Just knowledge.
                </p>

                <div class="hero-actions d-flex align-items-center flex-wrap gap-2">
                    <a href="<?php echo $mainLink; ?>" class="primary-btn">
                        <?php echo $mainText; ?>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <a href="about.php" class="secondary-btn">
                        Discover SkillSwap
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-image-wrap">
                    <div class="image-border"></div>
                    <img
                        src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1200&q=90"
                        class="hero-image"
                        alt="People collaborating and sharing ideas"
                    >
                    <div class="image-overlay"></div>

                    <div class="floating-card">
                        <strong><i class="fa-solid fa-graduation-cap"></i> Knowledge connects us</strong>
                        <small>Learn something new. Teach something valuable.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-6 col-md-3 stat-item">
                <h3>01</h3>
                <p>Share Your Skills</p>
            </div>
            <div class="col-6 col-md-3 stat-item">
                <h3>02</h3>
                <p>Discover New Talents</p>
            </div>
            <div class="col-6 col-md-3 stat-item">
                <h3>03</h3>
                <p>Connect With People</p>
            </div>
            <div class="col-6 col-md-3 stat-item">
                <h3>∞</h3>
                <p>Opportunities to Grow</p>
            </div>
        </div>
    </div>
</section>

<section class="section" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-image-wrap">
                    <img
                        src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1100&q=90"
                        class="about-image"
                        alt="Students working together"
                    >
                    <div class="about-image-overlay"></div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="section-label">ABOUT SKILLSWAP</div>

                <h2 class="section-title">
                    A Smarter Way to
                    <span class="gradient-text">Learn Together.</span>
                </h2>

                <p class="section-description">
                    Everyone knows something that someone else wants to learn.
                    SkillSwap brings people together to exchange their abilities,
                    share experiences, and help each other grow.
                </p>

                <p class="section-description">
                    Instead of paying for lessons, you can exchange your knowledge
                    with another person. You teach what you know and learn what
                    you have always wanted to discover.
                </p>

                <div class="about-points">
                    <div class="about-point">
                        <i class="fa-solid fa-check"></i>
                        <span>Exchange skills without spending money</span>
                    </div>
                    <div class="about-point">
                        <i class="fa-solid fa-check"></i>
                        <span>Connect with people who share your interests</span>
                    </div>
                    <div class="about-point">
                        <i class="fa-solid fa-check"></i>
                        <span>Develop your abilities through real collaboration</span>
                    </div>
                </div>

                <a href="about.php" class="primary-btn mt-3">
                    Learn More <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="section features-section" id="features">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label">WHAT WE OFFER</div>
            <h2 class="section-title">
                Everything You Need to
                <span class="gradient-text">Grow.</span>
            </h2>
            <p class="section-description mx-auto" style="max-width: 600px;">
                More than just a platform. A community where knowledge,
                creativity, and collaboration come together.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <h4>Smart Skill Matching</h4>
                    <p>
                        Discover people whose skills match what you want to learn
                        and find opportunities to exchange knowledge.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-comments"></i>
                    </div>
                    <h4>Direct Communication</h4>
                    <p>
                        Connect with other members, discuss ideas, and organize
                        your skill exchanges with ease.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <h4>Ratings & Reputation</h4>
                    <p>
                        Build trust through feedback and let your learning
                        experiences speak for themselves.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                    <h4>Skill-Based Credits</h4>
                    <p>
                        Focus on exchanging knowledge and earning opportunities
                        through your contributions.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <h4>Flexible Scheduling</h4>
                    <p>
                        Arrange convenient times for your learning sessions
                        and make every exchange count.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h4>A Growing Community</h4>
                    <p>
                        Meet people with different talents, exchange perspectives,
                        and become part of a learning community.
                    </p>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="features.php" class="secondary-btn">
                Explore All Features <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<section class="section steps-section" id="how-it-works">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label">SIMPLE PROCESS</div>
            <h2 class="section-title">
                How <span class="gradient-text">SkillSwap</span> Works
            </h2>
            <p class="section-description mx-auto" style="max-width: 560px;">
                Getting started is simple. Four steps can open the door
                to a completely new learning experience.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="step-card">
                    <div class="step-line"></div>
                    <div class="step-number">01</div>
                    <h4>Create Your Account</h4>
                    <p>Join the community and create your personal profile.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="step-card">
                    <div class="step-line"></div>
                    <div class="step-number">02</div>
                    <h4>Add Your Skills</h4>
                    <p>Share what you can teach and what you want to learn.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="step-card">
                    <div class="step-line"></div>
                    <div class="step-number">03</div>
                    <h4>Find Your Match</h4>
                    <p>Discover members with skills that complement yours.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="step-card">
                    <div class="step-number">04</div>
                    <h4>Start Exchanging</h4>
                    <p>Connect, share knowledge, and grow together.</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="howItWorks.html" class="secondary-btn">
                See How It Works <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-box">
            <div class="cta-content">
                <div class="section-label" style="color: #C4CEFF;">YOUR NEXT CHAPTER STARTS HERE</div>

                <h2>
                    Your Knowledge Can
                    <br>Open New Doors.
                </h2>

                <p>
                    You have skills worth sharing, and there is always something
                    new to learn. Join a community where everyone has something
                    valuable to offer.
                </p>

                <a href="<?php echo $mainLink; ?>" class="cta-btn">
                    <?php echo $mainText; ?>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <div class="row">
            <div class="col-lg-5 footer-column">
                <div class="footer-brand">
                    <span class="brand-icon"><i class="fa-solid fa-arrows-rotate"></i></span>SkillSwap
                </div>

                <p class="footer-description">
                    A community built around sharing knowledge, discovering
                    new abilities, and growing together. Because everyone
                    has something valuable to teach.
                </p>

                <div class="social-links mt-4">
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="col-6 col-lg-2 footer-column">
                <h5 class="footer-heading">Explore</h5>
                <ul class="footer-links">
                    <li><a href="main.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="features.php">Features</a></li>
                    <li><a href="howItWorks.html">How It Works</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2 footer-column">
                <h5 class="footer-heading">Account</h5>
                <ul class="footer-links">
                    <?php if ($isLoggedIn): ?>
                        <li><a href="dashboard1.php">My Profile</a></li>
                        <li><a href="features.php">Explore Skills</a></li>
                        <li><a href="logout.php">Log Out</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Log In</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="col-lg-3 footer-column">
                <h5 class="footer-heading">Our Mission</h5>
                <p class="footer-description">
                    Making learning accessible through collaboration
                    and the exchange of skills.
                </p>
            </div>
        </div>

        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>© <?php echo date("Y"); ?> SkillSwap. All rights reserved.</span>
            <span>Built for people who believe in sharing knowledge.</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
