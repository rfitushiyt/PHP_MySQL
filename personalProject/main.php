<?php
session_start();

$isLoggedIn = isset($_SESSION['id']);
$username = $isLoggedIn ? $_SESSION['username'] : "";

$initial = $isLoggedIn
    ? strtoupper(mb_substr($username, 0, 1, "UTF-8"))
    : "";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SkillSwap | Exchange Skills</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800&family=Poppins:wght@300;400;500;600;700,800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #080D20;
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

        body {
            background: var(--bg);
            color: var(--white);
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        html {
            scroll-behavior: smooth;
        }

        .navbar {
            background: rgba(8, 13, 32, 0.95);
            padding: 18px 0;
            border-bottom: 1px solid rgba(99, 133, 255, 0.15);
        }

        .navbar-brand {
            font-family: 'Orbitron', sans-serif;
            font-weight: 800;
            font-size: 23px;
            color: white;
            letter-spacing: 2px;
        }

        .navbar-brand span {
            color: var(--electric);
        }

        .nav-link {
            color: var(--muted);
            margin: 0 10px;
            font-size: 14px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: var(--electric);
        }

        .nav-profile-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-dropdown {
            position: relative;
        }

        .profile-button {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 2px solid var(--electric);
            background: linear-gradient(135deg, var(--blue), var(--purple));
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 17px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 0 20px #6385FF40;
            transition: 0.3s;
        }

        .profile-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 25px #6385FF80;
        }

        .profile-menu {
            position: absolute;
            top: 58px;
            right: 0;
            width: 235px;
            padding: 12px;
            background: #111C38;
            border: 1px solid #6385FF50;
            border-radius: 14px;
            box-shadow: 0 18px 45px #00000070;
            display: none;
            z-index: 2000;
        }

        .profile-dropdown:hover .profile-menu,
        .profile-dropdown:focus-within .profile-menu {
            display: block;
        }

        .profile-info {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 8px 5px 13px;
        }

        .profile-menu-initial {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--blue), var(--purple));
            color: white;
            font-weight: 700;
        }

        .profile-info strong {
            display: block;
            color: white;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .profile-info small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        .profile-divider {
            height: 1px;
            background: #26365B;
            margin: 5px 0 8px;
        }

        .profile-menu a {
            display: block;
            padding: 10px;
            border-radius: 8px;
            color: var(--muted);
            text-decoration: none;
            font-size: 12px;
            transition: 0.2s;
        }

        .profile-menu a:hover {
            background: #3457D530;
            color: white;
        }

        .profile-menu a.logout-link {
            color: #FF8997;
        }

        .nav-auth-link {
            color: var(--muted);
            text-decoration: none;
            border: 1px solid var(--electric);
            padding: 10px 20px;
            border-radius: 9px;
            transition: 0.3s;
        }

        .nav-auth-link:hover {
            color: white;
            background: var(--blue);
        }

        .btn-main {
            background: linear-gradient(135deg, var(--blue), var(--purple));
            color: white;
            border: none;
            padding: 11px 25px;
            border-radius: 9px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-main:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 0 22px #6385FF70;
        }

        .btn-outline-custom {
            border: 1px solid var(--electric);
            color: white;
            padding: 11px 25px;
            border-radius: 9px;
            transition: 0.3s;
        }

        .btn-outline-custom:hover {
            background: var(--blue);
            color: white;
        }

        .hero {
            min-height: 90vh;
            display: flex;
            align-items: center;
            position: relative;
            background:
                radial-gradient(circle at 80% 40%, #3457D530, transparent 35%),
                radial-gradient(circle at 10% 80%, #7856FF20, transparent 30%);
        }

        .hero-label {
            display: inline-block;
            background: #3457D525;
            border: 1px solid #6385FF55;
            color: var(--electric);
            padding: 8px 17px;
            border-radius: 30px;
            font-size: 12px;
            letter-spacing: 1px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: clamp(42px, 6vw, 75px);
            font-weight: 800;
            line-height: 1.15;
        }

        .hero h1 span {
            background: linear-gradient(90deg, #6385FF, #A18AFF);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            color: var(--muted);
            font-size: 16px;
            line-height: 1.9;
            max-width: 540px;
            margin: 25px 0 30px;
        }

        .hero-visual {
            background: linear-gradient(145deg, #14264B, #10162F);
            border: 1px solid #6385FF40;
            border-radius: 25px;
            padding: 35px;
            box-shadow: 0 0 60px #3457D525;
        }

        .match-card {
            background: #1B2948;
            padding: 20px;
            border-radius: 14px;
            margin-top: 15px;
            border: 1px solid #3457D550;
        }

        .match-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--blue), var(--purple));
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 22px;
        }

        .match-card p {
            margin: 0;
            font-size: 12px;
        }

        .stats {
            padding: 45px 0;
            background: #0B1530;
            border-top: 1px solid #26365B;
            border-bottom: 1px solid #26365B;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 800;
            color: var(--electric);
        }

        .stat-label {
            color: var(--muted);
            font-size: 13px;
        }

        .section-padding {
            padding: 100px 0;
        }

        .section-subtitle {
            color: var(--electric);
            font-size: 12px;
            letter-spacing: 3px;
            font-weight: 600;
        }

        .section-title {
            font-size: clamp(30px, 4vw, 45px);
            font-weight: 800;
            margin: 15px 0;
        }

        .section-description {
            color: var(--muted);
            max-width: 600px;
            margin: auto;
            line-height: 1.8;
        }

        .feature-card {
            height: 100%;
            background: var(--card);
            border: 1px solid #26365B;
            border-radius: 17px;
            padding: 30px;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            border-color: var(--electric);
            box-shadow: 0 0 25px #3457D530;
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #3457D530;
            border-radius: 14px;
            font-size: 25px;
            margin-bottom: 22px;
        }

        .feature-card h5 {
            font-weight: 700;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .step-card {
            background: #111C38;
            border: 1px solid #26365B;
            padding: 30px;
            border-radius: 15px;
            height: 100%;
        }

        .step-number {
            font-family: 'Orbitron', sans-serif;
            font-size: 35px;
            font-weight: 800;
            color: var(--electric);
            margin-bottom: 20px;
        }

        .step-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .cta-box {
            background: linear-gradient(120deg, #172D62, #30205E);
            border: 1px solid #6385FF55;
            border-radius: 25px;
            padding: 65px 25px;
            text-align: center;
        }

        .cta-box p {
            color: #C1CBE8;
            margin: 20px auto 25px;
            max-width: 550px;
        }

        footer {
            background: #060A17;
            border-top: 1px solid #26365B;
            padding: 35px 0;
        }

        footer p {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        footer a {
            color: var(--muted);
            text-decoration: none;
            font-size: 13px;
            margin-left: 20px;
        }

        footer a:hover {
            color: var(--electric);
        }

        @media(max-width: 768px) {
            .hero {
                padding: 90px 0 60px;
            }

            .hero-visual {
                margin-top: 45px;
            }

            .section-padding {
                padding: 70px 0;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top">

        <div class="container">

            <a class="navbar-brand" href="#">
                SKILL<span>SWAP</span>
            </a>

            <button class="navbar-toggler bg-light"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="main.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
                <li class="nav-item"><a class="nav-link" href="features.html">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="howItWorks.html">How It Works</a></li>
                <li class="nav-item"><a class="nav-link" href="dashboard1.php">My Dashboard</a></li>
                </ul>

                <div class="nav-profile-area">

                    <?php if ($isLoggedIn): ?>

                        <div class="profile-dropdown">

                            <button class="profile-button" type="button" aria-label="Open profile menu">
                                <?php echo htmlspecialchars($initial, ENT_QUOTES, 'UTF-8'); ?>
                            </button>

                            <div class="profile-menu">

                                <div class="profile-info">
                                    <span class="profile-menu-initial">
                                        <?php echo htmlspecialchars($initial, ENT_QUOTES, 'UTF-8'); ?>
                                    </span>

                                    <div>
                                        <strong><?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></strong>
                                        <small>SkillSwap Member</small>
                                    </div>
                                </div>

                                <div class="profile-divider"></div>

                                <a href="profile.php">My Profile</a>
                                <a href="my-skills.html">My Skills</a>
                                <a href="logout.php" class="logout-link">Log Out</a>

                            </div>

                        </div>

                    <?php else: ?>

                        <a href="login.php" class="nav-auth-link">Sign In</a>
                        <a href="register.php" class="btn btn-main">Get Started</a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </nav>

    <section class="hero">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-6">

                    <div class="hero-label">
                        ✦ LEARN • SHARE • GROW
                    </div>

                    <h1>
                        Your Skills Are
                        <span>Worth Sharing.</span>
                    </h1>

                    <p>
                        Discover a smarter way to learn. Exchange your
                        knowledge with people around the world and develop
                        new skills without spending money.
                    </p>

                    <div class="d-flex flex-wrap gap-3">

                        <a href="<?php echo $isLoggedIn ? 'features.html' : 'register.php'; ?>" class="btn btn-main">
                            <?php echo $isLoggedIn ? 'Explore Skills →' : 'Start Swapping →'; ?>
                        </a>

                        <a href="#about" class="btn btn-outline-custom">
                            Explore More
                        </a>

                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="hero-visual">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <small class="text-info">SMART MATCHING</small>
                                <h4 class="fw-bold mt-2">Your Perfect Match</h4>
                            </div>

                            <span class="badge bg-success">98% Match</span>

                        </div>

                        <div class="match-card">

                            <div class="d-flex align-items-center gap-3">

                                <div class="match-icon">💻</div>

                                <div>
                                    <h6 class="fw-bold mb-1">PHP Development</h6>
                                    <p>Learn this skill</p>
                                </div>

                            </div>

                        </div>

                        <div class="text-center my-3">

                            <span class="text-info fs-3">⇅</span>

                            <p class="text-info small mb-0">
                                SKILL EXCHANGE
                            </p>

                        </div>

                        <div class="match-card">

                            <div class="d-flex align-items-center gap-3">

                                <div class="match-icon">🎨</div>

                                <div>
                                    <h6 class="fw-bold mb-1">Photoshop</h6>
                                    <p>Teach this skill</p>
                                </div>

                            </div>

                        </div>

                        <div class="text-center mt-4">

                            <span class="text-info small">
                                ✦ Two people. Two skills. One perfect match.
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="stats">

        <div class="container">

            <div class="row text-center g-4">

                <div class="col-6 col-lg-3">
                    <div class="stat-number">2,450+</div>
                    <div class="stat-label">Active Learners</div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-number">850+</div>
                    <div class="stat-label">Available Skills</div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-number">1,200+</div>
                    <div class="stat-label">Skill Exchanges</div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="stat-number">4.9/5</div>
                    <div class="stat-label">Average Rating</div>
                </div>

            </div>

        </div>

    </section>

    <section class="section-padding" id="about">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <div class="section-subtitle">ABOUT SKILLSWAP</div>

                    <h2 class="section-title">
                        Knowledge Is Better
                        <span class="text-blue">When Shared.</span>
                    </h2>

                    <p class="text-secondary" style="line-height: 2;">

                        SkillSwap is a skill-sharing platform that connects
                        people who want to learn with people who are ready
                        to teach.

                        Instead of paying money, users exchange their
                        knowledge and help each other grow.

                    </p>

                    <a href="<?php echo $isLoggedIn ? 'features.html' : 'register.php'; ?>" class="btn btn-main mt-3">
                        <?php echo $isLoggedIn ? 'Explore Features →' : 'Join Our Community →'; ?>
                    </a>

                </div>

                <div class="col-lg-6">

                    <div class="feature-card">

                        <h4 class="fw-bold mb-4">Why SkillSwap?</h4>

                        <div class="d-flex gap-3 mb-4">

                            <div class="feature-icon">🤝</div>

                            <div>
                                <h6 class="fw-bold">Learn Together</h6>
                                <p>Connect with people who share your interests.</p>
                            </div>

                        </div>

                        <div class="d-flex gap-3 mb-4">

                            <div class="feature-icon">💎</div>

                            <div>
                                <h6 class="fw-bold">No Money Needed</h6>
                                <p>Exchange skills using a credit-based system.</p>
                            </div>

                        </div>

                        <div class="d-flex gap-3">

                            <div class="feature-icon">🚀</div>

                            <div>
                                <h6 class="fw-bold">Grow Your Potential</h6>
                                <p>Develop your abilities and discover new opportunities.</p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="section-padding" id="features"
        style="background: #0B1530;">

        <div class="container">

            <div class="text-center mb-5">

                <div class="section-subtitle">OUR FEATURES</div>

                <h2 class="section-title">
                    Everything You Need To
                    <span class="text-blue">Grow.</span>
                </h2>

                <p class="section-description">
                    Powerful tools designed to make skill exchange
                    simple, organized and rewarding.
                </p>

            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">🎯</div>
                        <h5>Smart Matching</h5>
                        <p>Automatically find people whose skills match what you want to learn.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">💎</div>
                        <h5>Credit System</h5>
                        <p>Earn credits by teaching others and use them to learn new skills.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">💬</div>
                        <h5>Live Chat</h5>
                        <p>Communicate with other members and organize your learning sessions.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">⭐</div>
                        <h5>Reviews & Ratings</h5>
                        <p>Build your reputation through feedback and reviews from other users.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">📅</div>
                        <h5>Smart Calendar</h5>
                        <p>Schedule lessons and manage your upcoming learning sessions.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">👤</div>
                        <h5>Personal Profiles</h5>
                        <p>Showcase your abilities, experience and the skills you want to develop.</p>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <section class="section-padding" id="how">

        <div class="container">

            <div class="text-center mb-5">

                <div class="section-subtitle">GET STARTED</div>

                <h2 class="section-title">
                    How Does It <span class="text-blue">Work?</span>
                </h2>

                <p class="section-description">
                    Starting your skill-sharing journey takes only four simple steps.
                </p>

            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-3">
                    <div class="step-card">
                        <div class="step-number">01</div>
                        <h5>Create Account</h5>
                        <p>Sign up and create your personal SkillSwap profile.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="step-card">
                        <div class="step-number">02</div>
                        <h5>Add Your Skills</h5>
                        <p>Select what you can teach and what you want to learn.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="step-card">
                        <div class="step-number">03</div>
                        <h5>Find Your Match</h5>
                        <p>Discover people who are looking for exactly what you offer.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="step-card">
                        <div class="step-number">04</div>
                        <h5>Start Learning</h5>
                        <p>Exchange knowledge, earn credits and grow together.</p>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <section class="pb-5">

        <div class="container">

            <div class="cta-box">

                <div class="section-subtitle">YOUR JOURNEY STARTS HERE</div>

                <h2 class="section-title mt-3">
                    Ready To Exchange
                    <span class="text-info">Your Skills?</span>
                </h2>

                <p>
                    Join a community where everyone has something
                    valuable to teach and something new to learn.
                </p>

                <a href="<?php echo $isLoggedIn ? 'features.html' : 'register.php'; ?>" class="btn btn-main">
                    <?php echo $isLoggedIn ? 'Explore SkillSwap →' : 'Create Your Free Account →'; ?>
                </a>

            </div>

        </div>

    </section>

    <footer>

        <div class="container">

            <div class="row align-items-center gy-3">

                <div class="col-md-6">

                    <a class="navbar-brand" href="#">
                        SKILL<span>SWAP</span>
                    </a>

                    <p class="mt-2">
                        Learn. Share. Grow. Together.
                    </p>

                </div>

                <div class="col-md-6 text-md-end">

                    <a href="#about">About</a>
                    <a href="#features">Features</a>
                    <a href="#how">How It Works</a>

                    <p class="mt-3">
                        © 2026 SkillSwap. All rights reserved.
                    </p>

                </div>

            </div>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
