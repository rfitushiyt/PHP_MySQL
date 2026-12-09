
<?php
session_start();

$isLoggedIn = isset($_SESSION['id']);
$username = $isLoggedIn ? ($_SESSION['username'] ?? 'Member') : '';
$initial = $isLoggedIn ? strtoupper(mb_substr($username, 0, 1, 'UTF-8')) : '';
$isAdmin = $isLoggedIn && isset($_SESSION['is_admin']) && (int)$_SESSION['is_admin'] === 1;

function clean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>How It Works | SkillSwap</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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
    --border: rgba(165,177,208,.14);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
    scroll-padding-top: 100px;
}

body {
    background: var(--bg);
    color: var(--white);
    font-family: 'DM Sans', sans-serif;
    overflow-x: hidden;
}

a {
    text-decoration: none;
}

.navbar {
    background: rgba(8,13,32,.94);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid var(--border);
    padding: 17px 0;
}

.navbar-brand {
    color: white;
    font-family: 'Manrope', sans-serif;
    font-size: 23px;
    font-weight: 800;
    letter-spacing: -1px;
}

.navbar-brand span {
    color: var(--electric);
}

.navbar-brand:hover {
    color: white;
}

.nav-link {
    color: #B4BED6;
    font-size: 13px;
    font-weight: 600;
    margin: 0 9px;
    transition: .3s;
}

.nav-link:hover,
.nav-link.active {
    color: var(--electric);
}

.nav-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.login-btn {
    color: white;
    font-size: 13px;
    font-weight: 700;
    padding: 10px 17px;
    border: 1px solid var(--border);
    border-radius: 8px;
    transition: .3s;
}

.login-btn:hover {
    color: var(--electric);
    border-color: var(--electric);
}

.register-btn,
.primary-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    background: linear-gradient(135deg,var(--blue),var(--purple));
    color: white;
    border: 1px solid transparent;
    border-radius: 8px;
    padding: 12px 21px;
    font-size: 13px;
    font-weight: 700;
    transition: .3s;
}

.register-btn:hover,
.primary-btn:hover {
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(99,133,255,.25);
}

.profile-dropdown {
    position: relative;
}

.profile-button {
    width: 43px;
    height: 43px;
    border-radius: 50%;
    border: 2px solid var(--electric);
    background: linear-gradient(135deg,var(--blue),var(--purple));
    color: white;
    font-weight: 800;
    cursor: pointer;
}

.profile-menu {
    display: none;
    position: absolute;
    top: 55px;
    right: 0;
    width: 215px;
    background: #111C38;
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 9px;
    z-index: 1000;
    box-shadow: 0 15px 40px rgba(0,0,0,.3);
}

.profile-dropdown:hover .profile-menu,
.profile-dropdown:focus-within .profile-menu {
    display: block;
}

.profile-menu a {
    display: block;
    color: var(--muted);
    padding: 11px;
    border-radius: 7px;
    font-size: 13px;
}

.profile-menu a:hover {
    background: rgba(99,133,255,.13);
    color: white;
}

.profile-menu .logout {
    color: #FF8997;
}

.hero {
    min-height: 660px;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    background:
        linear-gradient(90deg,rgba(8,13,32,.98) 0%,rgba(8,13,32,.88) 48%,rgba(8,13,32,.35) 100%),
        url('https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1900&q=90') center/cover;
}

.hero::after {
    content: "";
    position: absolute;
    width: 500px;
    height: 500px;
    border-radius: 50%;
    background: rgba(99,133,255,.13);
    filter: blur(100px);
    right: -120px;
    top: 50px;
}

.hero-content {
    position: relative;
    z-index: 2;
    padding: 100px 0;
}

.eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #AFC0FF;
    background: rgba(99,133,255,.12);
    border: 1px solid rgba(99,133,255,.22);
    padding: 9px 14px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.eyebrow i {
    color: var(--electric);
}

.hero h1 {
    font-family: 'Manrope',sans-serif;
    font-size: clamp(39px,6vw,68px);
    line-height: 1.12;
    font-weight: 800;
    letter-spacing: -3px;
    max-width: 700px;
    margin: 27px 0 20px;
}

.hero h1 span {
    background: linear-gradient(90deg,#6385FF,#A58BFF);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.hero-description {
    color: #C0CBE2;
    font-size: 15px;
    line-height: 1.9;
    max-width: 570px;
    margin-bottom: 30px;
}

.hero-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 13px;
}

.secondary-btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 12px 21px;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 8px;
    color: white;
    font-size: 13px;
    font-weight: 700;
    transition: .3s;
}

.secondary-btn:hover {
    color: white;
    background: rgba(255,255,255,.1);
}

.hero-stats {
    display: flex;
    flex-wrap: wrap;
    gap: 35px;
    margin-top: 55px;
}

.hero-stat strong {
    display: block;
    font-family: 'Manrope',sans-serif;
    font-size: 23px;
    font-weight: 800;
}

.hero-stat span {
    color: var(--muted);
    font-size: 11px;
}

.section {
    padding: 95px 0;
}

.section-label {
    color: var(--electric);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2.5px;
    text-transform: uppercase;
}

.section-title {
    font-family: 'Manrope',sans-serif;
    font-size: clamp(27px,4vw,39px);
    font-weight: 800;
    letter-spacing: -1.5px;
    margin: 13px 0;
}

.section-title span {
    color: var(--electric);
}

.section-description {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.9;
    max-width: 650px;
}

.center-description {
    margin: 0 auto;
}

.steps-section {
    background: var(--bg);
}

.step-card {
    position: relative;
    height: 100%;
    padding: 29px;
    border-radius: 15px;
    background: linear-gradient(145deg,#111C38,#0C1730);
    border: 1px solid var(--border);
    transition: .35s;
    overflow: hidden;
}

.step-card:hover {
    transform: translateY(-7px);
    border-color: rgba(99,133,255,.6);
    box-shadow: 0 18px 45px rgba(0,0,0,.2);
}

.step-number {
    color: rgba(99,133,255,.25);
    font-family: 'Manrope',sans-serif;
    font-size: 45px;
    font-weight: 800;
    position: absolute;
    top: 17px;
    right: 22px;
}

.step-icon {
    width: 53px;
    height: 53px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #AFC0FF;
    background: rgba(99,133,255,.13);
    border: 1px solid rgba(99,133,255,.2);
    border-radius: 12px;
    font-size: 20px;
    margin-bottom: 27px;
}

.step-card h4 {
    font-family: 'Manrope',sans-serif;
    font-size: 17px;
    font-weight: 800;
    margin-bottom: 12px;
}

.step-card p {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.9;
    margin: 0;
}

.photo-section {
    background: var(--secondary);
}

.feature-photo {
    width: 100%;
    height: 440px;
    object-fit: cover;
    border-radius: 18px;
    border: 1px solid var(--border);
}

.photo-content {
    padding: 20px 0 20px 25px;
}

.photo-content h2 {
    font-family: 'Manrope',sans-serif;
    font-size: clamp(27px,4vw,38px);
    font-weight: 800;
    line-height: 1.25;
    margin: 15px 0;
}

.photo-content h2 span {
    color: var(--electric);
}

.photo-content p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.9;
}

.check-line {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-top: 19px;
    color: #DCE4F8;
    font-size: 13px;
}

.check-line i {
    color: var(--electric);
    margin-top: 3px;
}

.exchange-section {
    background: var(--bg);
}

.exchange-box {
    background: linear-gradient(135deg,#111C38,#0B1731);
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 35px;
}

.member-card {
    height: 100%;
    background: #0A142B;
    border: 1px solid rgba(99,133,255,.2);
    border-radius: 13px;
    padding: 26px;
}

.member-avatar {
    width: 58px;
    height: 58px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg,var(--blue),var(--purple));
    font-family: 'Manrope',sans-serif;
    font-size: 20px;
    font-weight: 800;
    margin-bottom: 18px;
}

.member-card h5 {
    font-family: 'Manrope',sans-serif;
    font-size: 17px;
    font-weight: 800;
}

.member-card p {
    color: var(--muted);
    font-size: 12px;
}

.member-skill {
    display: inline-block;
    color: #B9C8FF;
    background: rgba(99,133,255,.13);
    border: 1px solid rgba(99,133,255,.2);
    border-radius: 6px;
    padding: 7px 10px;
    font-size: 11px;
    margin: 4px 3px 0 0;
}

.exchange-center {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: var(--electric);
    font-size: 31px;
}

.credit-section {
    background: var(--secondary);
}

.credit-panel {
    height: 100%;
    border-radius: 17px;
    padding: 34px;
    background: linear-gradient(135deg,rgba(52,87,213,.22),rgba(120,86,255,.17));
    border: 1px solid rgba(99,133,255,.25);
}

.credit-number {
    font-family: 'Manrope',sans-serif;
    font-size: 52px;
    font-weight: 800;
    color: #AFC0FF;
}

.credit-panel h4 {
    font-family: 'Manrope',sans-serif;
    font-size: 19px;
    font-weight: 800;
    margin: 15px 0;
}

.credit-panel p {
    color: var(--muted);
    font-size: 13px;
    line-height: 1.9;
}

.credit-photo {
    width: 100%;
    height: 360px;
    object-fit: cover;
    border-radius: 17px;
    border: 1px solid var(--border);
}

.game-section {
    background:
        radial-gradient(circle at 10% 20%,rgba(52,87,213,.12),transparent 35%),
        var(--bg);
}

.game-card {
    background: #111C38;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 28px;
    height: 100%;
}

.game-card h4 {
    font-family: 'Manrope',sans-serif;
    font-size: 18px;
    font-weight: 800;
    margin-bottom: 10px;
}

.game-card > p {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.8;
}

.game-label {
    display: inline-block;
    color: #AFC0FF;
    background: rgba(99,133,255,.12);
    padding: 6px 10px;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    margin-bottom: 17px;
}

.game-question {
    background: #0A142B;
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 17px;
    margin: 20px 0;
    color: #E6EBFA;
    font-size: 13px;
    line-height: 1.7;
}

.game-options {
    display: grid;
    gap: 9px;
}

.game-option {
    width: 100%;
    text-align: left;
    padding: 12px 14px;
    color: #DCE4F8;
    background: #0B1530;
    border: 1px solid #29395E;
    border-radius: 8px;
    font-size: 12px;
    transition: .2s;
}

.game-option:hover {
    border-color: var(--electric);
    background: rgba(52,87,213,.16);
}

.game-option.correct {
    border-color: #43C994;
    background: rgba(67,201,148,.12);
    color: #8BE3BC;
}

.game-option.wrong {
    border-color: #FF7485;
    background: rgba(255,116,133,.1);
    color: #FF9BA7;
}

.game-feedback {
    min-height: 40px;
    margin-top: 14px;
    font-size: 12px;
    line-height: 1.7;
    color: var(--muted);
}

.game-feedback.success {
    color: #8BE3BC;
}

.game-feedback.error {
    color: #FF9BA7;
}

.game-next {
    display: none;
    margin-top: 10px;
    border: none;
    background: var(--blue);
    color: white;
    padding: 9px 15px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 700;
}

.match-select {
    width: 100%;
    padding: 12px;
    background: #0B1530;
    color: white;
    border: 1px solid #29395E;
    border-radius: 8px;
    font-size: 12px;
    margin-bottom: 10px;
}

.match-result {
    margin-top: 14px;
    min-height: 38px;
    color: var(--muted);
    font-size: 12px;
    line-height: 1.7;
}

.steps-game-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: #0B1530;
    border: 1px solid #29395E;
    border-radius: 8px;
    margin-bottom: 9px;
    cursor: pointer;
    color: #DCE4F8;
    font-size: 12px;
    transition: .2s;
}

.steps-game-item:hover {
    border-color: var(--electric);
}

.steps-game-item.selected {
    background: rgba(99,133,255,.17);
    border-color: var(--electric);
}

.steps-game-item span {
    color: var(--electric);
    font-weight: 800;
}

.game-check {
    width: 100%;
    border: none;
    background: linear-gradient(135deg,var(--blue),var(--purple));
    color: white;
    padding: 11px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    margin-top: 10px;
}

.faq-section {
    background: var(--secondary);
}

.accordion-item {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 10px !important;
    margin-bottom: 12px;
    overflow: hidden;
}

.accordion-button {
    background: var(--card);
    color: white;
    font-size: 13px;
    font-weight: 700;
    padding: 19px;
    box-shadow: none !important;
}

.accordion-button:not(.collapsed) {
    background: #142345;
    color: #AFC0FF;
}

.accordion-button::after {
    filter: brightness(0) invert(1);
}

.accordion-body {
    background: #101B35;
    color: var(--muted);
    font-size: 12px;
    line-height: 1.9;
    padding: 18px 20px;
}

.cta {
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(99,133,255,.25);
    border-radius: 20px;
    padding: 75px 25px;
    text-align: center;
    background:
        linear-gradient(90deg,rgba(8,13,32,.94),rgba(11,31,59,.78)),
        url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=85') center/cover;
}

.cta h2 {
    font-family: 'Manrope',sans-serif;
    font-size: clamp(26px,4vw,39px);
    font-weight: 800;
    margin-bottom: 13px;
}

.cta p {
    color: #C0CBE2;
    font-size: 13px;
    margin-bottom: 25px;
}

footer {
    background: #060A17;
    border-top: 1px solid var(--border);
    padding: 35px 0;
}

footer p {
    color: var(--muted);
    font-size: 12px;
    margin: 7px 0 0;
}

.footer-links {
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: 22px;
}

.footer-links a {
    color: var(--muted);
    font-size: 12px;
}

.footer-links a:hover {
    color: var(--electric);
}

@media(max-width:991px) {
    .navbar-collapse {
        padding-top: 18px;
    }

    .nav-actions {
        padding-top: 15px;
        justify-content: flex-start;
    }

    .profile-dropdown {
        margin-top: 12px;
    }

    .photo-content {
        padding: 20px 0 0;
    }
}

@media(max-width:767px) {
    .hero {
        min-height: auto;
        background-position: 60% center;
    }

    .hero-content {
        padding: 110px 0 75px;
    }

    .hero h1 {
        letter-spacing: -1.5px;
    }

    .hero-stats {
        gap: 22px;
    }

    .section {
        padding: 65px 0;
    }

    .feature-photo {
        height: 300px;
    }

    .credit-photo {
        height: 280px;
    }

    .exchange-box {
        padding: 18px;
    }

    .exchange-center {
        padding: 15px 0;
        transform: rotate(90deg);
    }

    .footer-links {
        justify-content: flex-start;
    }
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="main.php">SKILL<span>SWAP</span></a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="main.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="features.php">Features</a></li>
                <li class="nav-item"><a class="nav-link active" href="howItWorks.php">How It Works</a></li>
            </ul>

            <div class="nav-actions">
                <?php if ($isLoggedIn): ?>
                    <div class="profile-dropdown">
                        <button class="profile-button" type="button" aria-label="Open profile menu">
                            <?php echo clean($initial); ?>
                        </button>

                        <div class="profile-menu">
                            <a href="dashboard1.php"><i class="fa-regular fa-user me-2"></i>My Profile</a>
                            <a href="dashboard1.php#account-settings"><i class="fa-solid fa-gear me-2"></i>Account Settings</a>
                            <a href="dashboard1.php#my-skills"><i class="fa-solid fa-layer-group me-2"></i>My Skills</a>
                            <?php if ($isAdmin): ?>
                                <a href="dashboard.php"><i class="fa-solid fa-chart-line me-2"></i>Admin Dashboard</a>
                            <?php endif; ?>
                            <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket me-2"></i>Log Out</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="login-btn">Log In</a>
                    <a href="register.php" class="register-btn">Get Started <i class="fa-solid fa-arrow-right"></i></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container hero-content">
        <span class="eyebrow"><i class="fa-solid fa-circle-play"></i> THE SKILLSWAP EXPERIENCE</span>

        <h1>Learn. Share.<br><span>Grow Together.</span></h1>

        <p class="hero-description">
            SkillSwap brings people together through the power of shared knowledge.
            Discover how to create your profile, find the right people and exchange
            skills without traditional payments.
        </p>

        <div class="hero-buttons">
            <a href="#steps" class="primary-btn">Explore How It Works <i class="fa-solid fa-arrow-down"></i></a>
            <a href="#practice" class="secondary-btn"><i class="fa-solid fa-gamepad"></i> Try Interactive Games</a>
        </div>

        <div class="hero-stats">
            <div class="hero-stat">
                <strong>01</strong>
                <span>Create your profile</span>
            </div>
            <div class="hero-stat">
                <strong>02</strong>
                <span>Share your skills</span>
            </div>
            <div class="hero-stat">
                <strong>03</strong>
                <span>Find your match</span>
            </div>
        </div>
    </div>
</section>

<section class="section steps-section" id="steps">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">Getting Started</span>
            <h2 class="section-title">Your Journey in <span>Four Steps</span></h2>
            <p class="section-description center-description">
                Getting started is simple. Follow these steps and discover
                how easy it is to become part of the SkillSwap community.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="step-card">
                    <span class="step-number">01</span>
                    <div class="step-icon"><i class="fa-solid fa-user-plus"></i></div>
                    <h4>Create an Account</h4>
                    <p>Register with your details and create your personal SkillSwap account.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="step-card">
                    <span class="step-number">02</span>
                    <div class="step-icon"><i class="fa-solid fa-layer-group"></i></div>
                    <h4>Add Your Skills</h4>
                    <p>Show what you can teach and choose the abilities you want to learn.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="step-card">
                    <span class="step-number">03</span>
                    <div class="step-icon"><i class="fa-solid fa-users"></i></div>
                    <h4>Discover Members</h4>
                    <p>Explore people with different abilities and find opportunities to exchange knowledge.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="step-card">
                    <span class="step-number">04</span>
                    <div class="step-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                    <h4>Start Learning</h4>
                    <p>Connect, arrange a learning session and help each other develop new skills.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section photo-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img class="feature-photo" src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1100&q=90" alt="Students collaborating and learning together">
            </div>

            <div class="col-lg-6">
                <div class="photo-content">
                    <span class="section-label">One Community, Many Skills</span>
                    <h2>Everyone Has Something <span>Worth Sharing.</span></h2>
                    <p>
                        You do not need to be an expert in everything.
                        SkillSwap gives you the opportunity to share what you already
                        know while discovering people who can teach you something new.
                    </p>

                    <div class="check-line">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Add skills you are confident teaching.</span>
                    </div>

                    <div class="check-line">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Choose skills you would like to improve.</span>
                    </div>

                    <div class="check-line">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Connect with members who have complementary interests.</span>
                    </div>

                    <a href="register.php" class="primary-btn mt-4">Create Your Profile <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section exchange-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">A Practical Example</span>
            <h2 class="section-title">How Does a <span>Skill Exchange</span> Work?</h2>
            <p class="section-description center-description">
                Two members can exchange different abilities and both benefit from the experience.
            </p>
        </div>

        <div class="exchange-box">
            <div class="row align-items-stretch g-3">
                <div class="col-md-5">
                    <div class="member-card">
                        <div class="member-avatar">A</div>
                        <h5>Alex</h5>
                        <p>Web Developer</p>
                        <span class="member-skill">Can Teach: PHP</span>
                        <p class="mt-4 mb-2">Wants to learn:</p>
                        <span class="member-skill">Graphic Design</span>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="exchange-center">
                        <i class="fa-solid fa-arrow-right-arrow-left"></i>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="member-card">
                        <div class="member-avatar">J</div>
                        <h5>Jordan</h5>
                        <p>Graphic Designer</p>
                        <span class="member-skill">Can Teach: Graphic Design</span>
                        <p class="mt-4 mb-2">Wants to learn:</p>
                        <span class="member-skill">PHP</span>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <p class="section-description center-description mb-0">
                    Alex teaches PHP, while Jordan shares graphic design knowledge.
                    Both members learn something new through the exchange.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="section credit-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="section-label">The Credit System</span>
                <h2 class="section-title">Knowledge Is Your <span>Currency.</span></h2>
                <p class="section-description">
                    SkillSwap is designed around exchanging knowledge instead of
                    traditional payments. Members can earn credits by teaching
                    and use available credits to participate in learning sessions.
                </p>

                <div class="credit-panel mt-4">
                    <div class="credit-number">+20</div>
                    <h4>Example: Earn Credits</h4>
                    <p class="mb-0">
                        A member completes a teaching session and receives
                        20 credits as an example of how the credit system can work.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <img class="credit-photo" src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1100&q=90" alt="Team sharing ideas during a collaborative session">
            </div>
        </div>
    </div>
</section>

<section class="section game-section" id="practice">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">Learn by Doing</span>
            <h2 class="section-title">Try the <span>SkillSwap Challenges.</span></h2>
            <p class="section-description center-description">
                Test your understanding with these short interactive activities.
                Learn how to use the platform while having fun.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="game-card">
                    <span class="game-label">CHALLENGE 01</span>
                    <h4>Teach or Learn?</h4>
                    <p>Understand the difference between the two skill types.</p>

                    <div class="game-question" id="quizQuestion">
                        You know HTML and want to share your knowledge with another member. Which option should you choose?
                    </div>

                    <div class="game-options" id="quizOptions">
                        <button class="game-option" onclick="answerQuiz(this, false)">I Want to Learn</button>
                        <button class="game-option" onclick="answerQuiz(this, true)">I Can Teach</button>
                    </div>

                    <div class="game-feedback" id="quizFeedback"></div>
                    <button class="game-next" id="quizNext" onclick="nextQuiz()">Next Question</button>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="game-card">
                    <span class="game-label">CHALLENGE 02</span>
                    <h4>Find the Right Match</h4>
                    <p>Choose the member who can teach you the skill you want to learn.</p>

                    <div class="game-question">
                        You want to learn Photoshop. Which member should you connect with?
                    </div>

                    <label class="form-label small text-light mb-2">Choose a member</label>
                    <select class="match-select" id="matchChoice">
                        <option value="">Select a member</option>
                        <option value="alex">Alex — PHP Developer</option>
                        <option value="jordan">Jordan — Photoshop Designer</option>
                        <option value="sam">Sam — Language Tutor</option>
                    </select>

                    <button class="game-check" onclick="checkMatch()">Check My Answer</button>
                    <div class="match-result" id="matchResult"></div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="game-card">
                    <span class="game-label">CHALLENGE 03</span>
                    <h4>Build Your Journey</h4>
                    <p>Select the correct order for getting started on SkillSwap.</p>

                    <div class="game-question">
                        Click the steps in the correct order, starting with the first thing a new member should do.
                    </div>

                    <div id="stepsGame">
                        <div class="steps-game-item" data-step="3" onclick="selectStep(this)">
                            <span>+</span> Find a member to exchange skills with
                        </div>
                        <div class="steps-game-item" data-step="1" onclick="selectStep(this)">
                            <span>+</span> Create an account
                        </div>
                        <div class="steps-game-item" data-step="4" onclick="selectStep(this)">
                            <span>+</span> Start exchanging knowledge
                        </div>
                        <div class="steps-game-item" data-step="2" onclick="selectStep(this)">
                            <span>+</span> Add your skills
                        </div>
                    </div>

                    <button class="game-check" onclick="checkSteps()">Check My Order</button>
                    <div class="match-result" id="stepsResult"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section faq-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">Need More Information?</span>
            <h2 class="section-title">Frequently Asked <span>Questions.</span></h2>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="accordion" id="faqAccordion">

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqOne">
                                Is SkillSwap free to use?
                            </button>
                        </h2>
                        <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                SkillSwap is designed around exchanging knowledge instead of traditional payments.
                                Members use the platform's credit system to participate in learning sessions.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwo">
                                What skills can I add?
                            </button>
                        </h2>
                        <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                You can add skills such as programming, web development, graphic design,
                                languages, photography, marketing, writing and more.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqThree">
                                Can I change my skills later?
                            </button>
                        </h2>
                        <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes. Visit My Profile to add, edit or delete the skills in your profile.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqFour">
                                How do I find someone to learn from?
                            </button>
                        </h2>
                        <div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Add the skills you want to learn to your profile and explore members
                                who can offer those skills.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqFive">
                                How do credits work?
                            </button>
                        </h2>
                        <div id="faqFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Members can earn credits by teaching and use their available credits
                                to take part in learning sessions, according to the platform's rules.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta">
            <span class="section-label">Your Next Step Starts Here</span>
            <h2>Ready to Share What You Know?</h2>
            <p>Join a community where everyone has something valuable to teach and learn.</p>

            <?php if ($isLoggedIn): ?>
                <a href="dashboard1.php" class="primary-btn">Go to My Profile <i class="fa-solid fa-arrow-right"></i></a>
            <?php else: ?>
                <a href="register.php" class="primary-btn">Join SkillSwap <i class="fa-solid fa-arrow-right"></i></a>
            <?php endif; ?>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-md-6">
                <a class="navbar-brand" href="main.php">SKILL<span>SWAP</span></a>
                <p>Share your skills. Grow together.</p>
            </div>

            <div class="col-md-6">
                <div class="footer-links">
                    <a href="main.php">Home</a>
                    <a href="about.php">About</a>
                    <a href="features.php">Features</a>
                    <a href="howItWorks.php">How It Works</a>
                    <?php if ($isLoggedIn): ?>
                        <a href="dashboard1.php">My Profile</a>
                    <?php else: ?>
                        <a href="login.php">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <hr style="border-color:rgba(165,177,208,.13);margin:25px 0 18px;">
        <p class="text-center mb-0">© 2026 SkillSwap. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const quizQuestions = [
    {
        question: "You know HTML and want to share your knowledge with another member. Which option should you choose?",
        options: ["I Want to Learn", "I Can Teach"],
        correct: 1,
        explanation: "Correct! Choose I Can Teach when you want to share a skill you already know."
    },
    {
        question: "You want to improve your Photoshop skills. Which option should you choose?",
        options: ["I Want to Learn", "I Can Teach"],
        correct: 0,
        explanation: "Exactly! Choose I Want to Learn for skills you would like to develop."
    },
    {
        question: "You know PHP and want to help another member learn it. What should you select?",
        options: ["I Want to Learn", "I Can Teach"],
        correct: 1,
        explanation: "That's right! You can offer PHP as a skill you can teach."
    }
];

let quizIndex = 0;

function answerQuiz(button, isCorrect) {
    const options = document.querySelectorAll('#quizOptions .game-option');
    const feedback = document.getElementById('quizFeedback');

    options.forEach(option => option.disabled = true);

    if (isCorrect) {
        button.classList.add('correct');
        feedback.textContent = quizQuestions[quizIndex].explanation;
        feedback.className = 'game-feedback success';
    } else {
        button.classList.add('wrong');
        options[quizQuestions[quizIndex].correct].classList.add('correct');
        feedback.textContent = 'Not quite. The highlighted answer is the correct choice. Try the next question!';
        feedback.className = 'game-feedback error';
    }

    document.getElementById('quizNext').style.display = 'inline-block';
}

function nextQuiz() {
    quizIndex = (quizIndex + 1) % quizQuestions.length;

    const question = quizQuestions[quizIndex];

    document.getElementById('quizQuestion').textContent = question.question;
    document.getElementById('quizOptions').innerHTML = `
        <button class="game-option" onclick="answerQuiz(this, ${question.correct === 0})">${question.options[0]}</button>
        <button class="game-option" onclick="answerQuiz(this, ${question.correct === 1})">${question.options[1]}</button>
    `;

    document.getElementById('quizFeedback').textContent = '';
    document.getElementById('quizFeedback').className = 'game-feedback';
    document.getElementById('quizNext').style.display = 'none';
}

function checkMatch() {
    const choice = document.getElementById('matchChoice').value;
    const result = document.getElementById('matchResult');

    if (choice === 'jordan') {
        result.textContent = 'Correct! Jordan can teach Photoshop, so this is the right match.';
        result.style.color = '#8BE3BC';
    } else if (choice === '') {
        result.textContent = 'Please choose a member first.';
        result.style.color = '#FF9BA7';
    } else {
        result.textContent = 'Not quite. Look for the member who offers Photoshop.';
        result.style.color = '#FF9BA7';
    }
}

let selectedSteps = [];

function selectStep(element) {
    const step = Number(element.dataset.step);

    if (selectedSteps.includes(step)) {
        selectedSteps = selectedSteps.filter(item => item !== step);
        element.classList.remove('selected');
    } else if (selectedSteps.length < 4) {
        selectedSteps.push(step);
        element.classList.add('selected');
    }

    document.getElementById('stepsResult').textContent =
        'Selected steps: ' + selectedSteps.length + ' / 4';
    document.getElementById('stepsResult').style.color = '#A5B1D0';
}

function checkSteps() {
    const result = document.getElementById('stepsResult');

    if (selectedSteps.length !== 4) {
        result.textContent = 'Select all four steps before checking your order.';
        result.style.color = '#FF9BA7';
        return;
    }

    const correctOrder = selectedSteps.every((step, index) => step === index + 1);

    if (correctOrder) {
        result.textContent = 'Excellent! You know how to get started on SkillSwap.';
        result.style.color = '#8BE3BC';
    } else {
        result.textContent = 'Almost! The correct order is: Create an account, Add your skills, Find a member, Start exchanging knowledge.';
        result.style.color = '#FF9BA7';
    }
}
</script>

</body>
</html>
