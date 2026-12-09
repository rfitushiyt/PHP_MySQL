<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

require_once "config.php";

$userId = (int)$_SESSION['id'];
$username = $_SESSION['username'] ?? "Member";
$initial = strtoupper(mb_substr($username, 0, 1, "UTF-8"));
$isAdmin = isset($_SESSION['is_admin']) && (int)$_SESSION['is_admin'] === 1;

$conn->exec("
    CREATE TABLE IF NOT EXISTS user_skills (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        skill_name VARCHAR(150) NOT NULL,
        category VARCHAR(100) NOT NULL,
        description TEXT NULL,
        skill_level VARCHAR(30) NOT NULL DEFAULT 'Beginner',
        skill_type VARCHAR(30) NOT NULL DEFAULT 'Teaching',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function clean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$message = $_SESSION['flash_message'] ?? "";
$messageType = $_SESSION['flash_type'] ?? "success";

unset($_SESSION['flash_message'], $_SESSION['flash_type']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Invalid request. Please refresh the page.");
    }

    $action = $_POST['action'] ?? "";

    if ($action === "update_username") {

        $newUsername = trim($_POST['username'] ?? "");

        if (!preg_match('/^[a-zA-Z0-9_.-]{3,30}$/', $newUsername)) {

            $_SESSION['flash_message'] = "Username must contain 3-30 characters and only letters, numbers, dots, underscores or hyphens.";
            $_SESSION['flash_type'] = "error";

        } else {

            $check = $conn->prepare("
                SELECT id FROM users
                WHERE username = :username AND id != :id
                LIMIT 1
            ");

            $check->execute([
                ':username' => $newUsername,
                ':id' => $userId
            ]);

            if ($check->fetch()) {

                $_SESSION['flash_message'] = "This username is already taken.";
                $_SESSION['flash_type'] = "error";

            } else {

                $update = $conn->prepare("
                    UPDATE users
                    SET username = :username
                    WHERE id = :id
                ");

                $update->execute([
                    ':username' => $newUsername,
                    ':id' => $userId
                ]);

                $_SESSION['username'] = $newUsername;

                $_SESSION['flash_message'] = "Username updated successfully.";
                $_SESSION['flash_type'] = "success";
            }
        }

        header("Location: dashboard1.php#account-settings");
        exit();
    }

    if ($action === "change_password") {

        $currentPassword = $_POST['current_password'] ?? "";
        $newPassword = $_POST['new_password'] ?? "";
        $confirmPassword = $_POST['confirm_password'] ?? "";

        $stmt = $conn->prepare("
            SELECT password FROM users
            WHERE id = :id
            LIMIT 1
        ");

        $stmt->execute([':id' => $userId]);
        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$account || !password_verify($currentPassword, $account['password'])) {

            $_SESSION['flash_message'] = "Current password is incorrect.";
            $_SESSION['flash_type'] = "error";

        } elseif (strlen($newPassword) < 8) {

            $_SESSION['flash_message'] = "New password must contain at least 8 characters.";
            $_SESSION['flash_type'] = "error";

        } elseif ($newPassword !== $confirmPassword) {

            $_SESSION['flash_message'] = "Passwords do not match.";
            $_SESSION['flash_type'] = "error";

        } else {

            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            $update = $conn->prepare("
                UPDATE users
                SET password = :password
                WHERE id = :id
            ");

            $update->execute([
                ':password' => $hashedPassword,
                ':id' => $userId
            ]);

            $_SESSION['flash_message'] = "Password changed successfully.";
            $_SESSION['flash_type'] = "success";
        }

        header("Location: dashboard1.php#account-settings");
        exit();
    }

    if ($action === "add" || $action === "update") {

        $skillId = (int)($_POST['skill_id'] ?? 0);
        $skillName = trim($_POST['skill_name'] ?? "");
        $category = trim($_POST['category'] ?? "");
        $description = trim($_POST['description'] ?? "");
        $skillLevel = $_POST['skill_level'] ?? "Beginner";
        $skillType = $_POST['skill_type'] ?? "Teaching";

        $allowedLevels = ["Beginner", "Intermediate", "Advanced"];
        $allowedTypes = ["Teaching", "Learning"];

        if (
            $skillName === "" ||
            strlen($skillName) > 150 ||
            $category === "" ||
            !in_array($skillLevel, $allowedLevels, true) ||
            !in_array($skillType, $allowedTypes, true) ||
            ($action === "update" && $skillId <= 0)
        ) {

            $_SESSION['flash_message'] = "Please complete all required fields correctly.";
            $_SESSION['flash_type'] = "error";

        } elseif ($action === "add") {

            $stmt = $conn->prepare("
                INSERT INTO user_skills
                (user_id, skill_name, category, description, skill_level, skill_type)
                VALUES
                (:user_id, :skill_name, :category, :description, :skill_level, :skill_type)
            ");

            $stmt->execute([
                ':user_id' => $userId,
                ':skill_name' => $skillName,
                ':category' => $category,
                ':description' => $description,
                ':skill_level' => $skillLevel,
                ':skill_type' => $skillType
            ]);

            $_SESSION['flash_message'] = "Your skill has been added successfully.";
            $_SESSION['flash_type'] = "success";

        } else {

            $stmt = $conn->prepare("
                UPDATE user_skills
                SET skill_name = :skill_name,
                    category = :category,
                    description = :description,
                    skill_level = :skill_level,
                    skill_type = :skill_type
                WHERE id = :id AND user_id = :user_id
            ");

            $stmt->execute([
                ':skill_name' => $skillName,
                ':category' => $category,
                ':description' => $description,
                ':skill_level' => $skillLevel,
                ':skill_type' => $skillType,
                ':id' => $skillId,
                ':user_id' => $userId
            ]);

            $_SESSION['flash_message'] = "Your skill has been updated successfully.";
            $_SESSION['flash_type'] = "success";
        }

        header("Location: dashboard1.php#my-skills");
        exit();
    }

    if ($action === "delete") {

        $skillId = (int)($_POST['skill_id'] ?? 0);

        $stmt = $conn->prepare("
            DELETE FROM user_skills
            WHERE id = :id AND user_id = :user_id
        ");

        $stmt->execute([
            ':id' => $skillId,
            ':user_id' => $userId
        ]);

        $_SESSION['flash_message'] = "Your skill has been deleted.";
        $_SESSION['flash_type'] = "success";

        header("Location: dashboard1.php#my-skills");
        exit();
    }
}

$userStmt = $conn->prepare("
    SELECT skills FROM users
    WHERE id = :user_id
    LIMIT 1
");

$userStmt->execute([':user_id' => $userId]);
$userData = $userStmt->fetch(PDO::FETCH_ASSOC);

$registrationSkill = trim($userData['skills'] ?? "");

$stmt = $conn->prepare("
    SELECT * FROM user_skills
    WHERE user_id = :user_id
    ORDER BY created_at DESC
");

$stmt->execute([':user_id' => $userId]);
$skills = $stmt->fetchAll(PDO::FETCH_ASSOC);

$showRegistrationSkill = $registrationSkill !== "";

foreach ($skills as $skill) {
    if (strcasecmp(trim($skill['skill_name']), $registrationSkill) === 0) {
        $showRegistrationSkill = false;
        break;
    }
}

$totalSkills = count($skills) + ($showRegistrationSkill ? 1 : 0);

$teachingCount = 0;
$learningCount = 0;

foreach ($skills as $skill) {
    if ($skill['skill_type'] === "Teaching") {
        $teachingCount++;
    } else {
        $learningCount++;
    }
}

if ($showRegistrationSkill) {
    $teachingCount++;
}

$editSkill = null;
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;

if ($editId > 0) {

    $stmt = $conn->prepare("
        SELECT * FROM user_skills
        WHERE id = :id AND user_id = :user_id
        LIMIT 1
    ");

    $stmt->execute([
        ':id' => $editId,
        ':user_id' => $userId
    ]);

    $editSkill = $stmt->fetch(PDO::FETCH_ASSOC);
}

$categories = [
    "Programming",
    "Web Development",
    "Graphic Design",
    "Languages",
    "Photography",
    "Marketing",
    "Business",
    "Music",
    "Writing",
    "Other"
];

$levels = ["Beginner", "Intermediate", "Advanced"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | SkillSwap</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
            --border: rgba(165,177,208,0.14);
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

        .navbar {
            background: rgba(8,13,32,0.96);
            backdrop-filter: blur(18px);
            padding: 17px 0;
            border-bottom: 1px solid var(--border);
        }

        .navbar-brand {
            font-family: 'Manrope', sans-serif;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -1px;
            color: white;
        }

        .navbar-brand span {
            color: var(--electric);
        }

        .navbar-brand:hover {
            color: white;
        }

        .nav-link {
            color: #B4BED6;
            font-size: 14px;
            margin: 0 10px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: var(--electric);
        }

        .profile-dropdown {
            position: relative;
        }

        .profile-button {
            width: 42px;
            height: 42px;
            border: 2px solid var(--electric);
            border-radius: 50%;
            background: linear-gradient(135deg,var(--blue),var(--purple));
            color: white;
            font-weight: 800;
            font-size: 16px;
            cursor: pointer;
        }

        .profile-menu {
            display: none;
            position: absolute;
            top: 53px;
            right: 0;
            width: 210px;
            background: #111C38;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px;
            z-index: 1000;
        }

        .profile-dropdown:hover .profile-menu,
        .profile-dropdown:focus-within .profile-menu {
            display: block;
        }

        .profile-menu a {
            display: block;
            color: var(--muted);
            text-decoration: none;
            font-size: 13px;
            padding: 10px;
            border-radius: 7px;
        }

        .profile-menu a:hover {
            background: rgba(52,87,213,0.2);
            color: white;
        }

        .profile-menu .logout {
            color: #FF8997;
        }

        .page-header {
            padding: 145px 0 70px;
            background:
                linear-gradient(90deg,rgba(8,13,32,.98),rgba(8,13,32,.83),rgba(8,13,32,.42)),
                url('https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1800&q=85') center 45%/cover;
            border-bottom: 1px solid var(--border);
        }

        .header-label {
            color: #AFC0FF;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 3px;
            margin-bottom: 17px;
        }

        .page-header h1 {
            font-family: 'Manrope',sans-serif;
            font-size: clamp(35px,5vw,54px);
            font-weight: 800;
            letter-spacing: -2px;
        }

        .page-header h1 span {
            color: var(--electric);
        }

        .page-header p {
            color: #C1CBE0;
            font-size: 15px;
            line-height: 1.8;
            max-width: 560px;
            margin-top: 16px;
        }

        .main-content {
            padding: 55px 0 100px;
        }

        .section-heading {
            font-family: 'Manrope',sans-serif;
            font-size: 23px;
            font-weight: 800;
        }

        .section-subtitle {
            color: var(--muted);
            font-size: 13px;
            margin-top: 7px;
        }

        .profile-card,.form-card,.stat-card,.skill-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 13px;
        }

        .profile-card {
            height: 100%;
            padding: 27px;
        }

        .profile-top {
            display: flex;
            align-items: center;
            gap: 17px;
            margin-bottom: 25px;
        }

        .large-avatar {
            width: 67px;
            height: 67px;
            min-width: 67px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: linear-gradient(135deg,var(--blue),var(--purple));
            border: 2px solid var(--electric);
            font-family: 'Manrope',sans-serif;
            font-size: 25px;
            font-weight: 800;
        }

        .profile-top h4 {
            font-size: 19px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .profile-top p {
            color: var(--muted);
            font-size: 12px;
            margin: 5px 0 0;
        }

        .profile-detail {
            padding: 15px 0;
            border-top: 1px solid var(--border);
        }

        .profile-detail span {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 5px;
        }

        .profile-detail strong {
            font-size: 13px;
            font-weight: 600;
        }

        .stat-card {
            height: 100%;
            padding: 22px;
        }

        .stat-card small {
            color: var(--muted);
            font-size: 12px;
        }

        .stat-card h3 {
            font-family: 'Manrope',sans-serif;
            font-size: 32px;
            font-weight: 800;
            color: var(--electric);
            margin: 12px 0 0;
        }

        .form-card {
            padding: 30px;
        }

        .form-label {
            color: #DCE4F8;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-control,.form-select {
            background: #0B1530;
            border: 1px solid #29395E;
            color: white;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 13px;
        }

        .form-control:focus,.form-select:focus {
            background: #0B1530;
            border-color: var(--electric);
            color: white;
            box-shadow: 0 0 0 3px rgba(99,133,255,.12);
        }

        .form-control::placeholder {
            color: #7886A8;
        }

        .form-select option {
            background: #111C38;
            color: white;
        }

        textarea.form-control {
            min-height: 115px;
            resize: vertical;
        }

        .btn-primary-custom {
            background: var(--blue);
            border: 1px solid var(--blue);
            color: white;
            border-radius: 8px;
            padding: 12px 23px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-primary-custom:hover {
            background: #4267E8;
            color: white;
            transform: translateY(-2px);
        }

        .btn-cancel {
            display: inline-block;
            color: var(--muted);
            text-decoration: none;
            padding: 12px 18px;
            font-size: 13px;
        }

        .btn-cancel:hover {
            color: white;
        }

        .skills-section {
            margin-top: 65px;
        }

        .skill-card {
            height: 100%;
            padding: 24px;
            transition: .3s;
        }

        .skill-card:hover {
            transform: translateY(-4px);
            border-color: rgba(99,133,255,.55);
        }

        .skill-type {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
        }

        .teaching {
            background: rgba(99,133,255,.15);
            color: #9CB1FF;
        }

        .learning {
            background: rgba(120,86,255,.17);
            color: #BCA9FF;
        }

        .skill-card h5 {
            font-family: 'Manrope',sans-serif;
            font-size: 18px;
            font-weight: 800;
            margin: 17px 0 7px;
            overflow-wrap: anywhere;
        }

        .skill-category {
            color: var(--electric);
            font-size: 12px;
            font-weight: 600;
        }

        .skill-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin: 16px 0;
            min-height: 45px;
            overflow-wrap: anywhere;
        }

        .skill-level {
            color: #D0D9F0;
            font-size: 11px;
            border-top: 1px solid var(--border);
            padding-top: 15px;
        }

        .skill-actions {
            display: flex;
            gap: 9px;
            margin-top: 17px;
        }

        .btn-edit {
            flex: 1;
            text-align: center;
            background: rgba(99,133,255,.13);
            color: #AFC0FF;
            border: 1px solid rgba(99,133,255,.3);
            border-radius: 7px;
            padding: 9px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-edit:hover {
            background: var(--blue);
            color: white;
        }

        .btn-delete {
            background: rgba(255,91,112,.09);
            color: #FF8997;
            border: 1px solid rgba(255,91,112,.22);
            border-radius: 7px;
            padding: 9px 13px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-delete:hover {
            background: #B83249;
            color: white;
        }

        .empty-state {
            background: var(--card);
            border: 1px dashed #40527A;
            border-radius: 12px;
            padding: 55px 20px;
            text-align: center;
        }

        .empty-state h5 {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            max-width: 420px;
            margin: 0 auto 20px;
        }

        .alert-custom {
            border-radius: 8px;
            padding: 13px 17px;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .alert-success-custom {
            background: rgba(37,170,115,.12);
            color: #82E0B4;
            border: 1px solid rgba(37,170,115,.3);
        }

        .alert-error-custom {
            background: rgba(255,91,112,.1);
            color: #FF9BA7;
            border: 1px solid rgba(255,91,112,.3);
        }

        footer {
            background: #060A17;
            border-top: 1px solid var(--border);
            padding: 28px 0;
        }

        footer p {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        @media(max-width:991px) {
            .navbar-collapse {
                padding-top: 18px;
            }

            .profile-dropdown {
                margin-top: 12px;
            }
        }

        @media(max-width:576px) {
            .page-header {
                padding: 125px 0 55px;
            }

            .main-content {
                padding-top: 35px;
            }

            .form-card,.profile-card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">

        <a class="navbar-brand" href="main.php">
            SKILL<span>SWAP</span>
        </a>

        <button class="navbar-toggler bg-light" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav mx-auto">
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
                    <a class="nav-link" href="howItWorks.php">How It Works</a>
                </li>

                <?php if ($isAdmin): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="profile-dropdown">
                <button class="profile-button" type="button">
                    <?php echo clean($initial); ?>
                </button>

                <div class="profile-menu">
                    <a href="dashboard1.php">My Profile</a>
                    <a href="dashboard1.php#account-settings">Account Settings</a>
                    <a href="dashboard1.php#my-skills">My Skills</a>
                    <a href="logout.php" class="logout">Log Out</a>
                </div>
            </div>

        </div>
    </div>
</nav>

<section class="page-header">
    <div class="container">
        <div class="header-label">YOUR PERSONAL SPACE</div>
        <h1>My <span>Profile.</span></h1>
        <p>
            Manage your account, update your personal information,
            show what you can teach, and keep track of everything you want to learn.
        </p>
    </div>
</section>

<main class="main-content">
    <div class="container">

        <?php if ($message !== ""): ?>
            <div class="alert-custom <?php echo $messageType === 'error' ? 'alert-error-custom' : 'alert-success-custom'; ?>">
                <?php echo clean($message); ?>
            </div>
        <?php endif; ?>

        <div class="row g-4 mb-5">

            <div class="col-lg-4">
                <div class="profile-card">

                    <div class="profile-top">
                        <div class="large-avatar">
                            <?php echo clean($initial); ?>
                        </div>

                        <div>
                            <h4><?php echo clean($username); ?></h4>
                            <p>SkillSwap Member</p>
                        </div>
                    </div>

                    <div class="profile-detail">
                        <span>USERNAME</span>
                        <strong><?php echo clean($username); ?></strong>
                    </div>

                    <div class="profile-detail">
                        <span>MEMBERSHIP</span>
                        <strong><?php echo $isAdmin ? 'Administrator' : 'Regular Member'; ?></strong>
                    </div>

                    <div class="profile-detail">
                        <span>PROFILE STATUS</span>
                        <strong>Active</strong>
                    </div>

                </div>
            </div>

            <div class="col-lg-8">
                <div class="row g-3 h-100">

                    <div class="col-md-4">
                        <div class="stat-card">
                            <small>Total Skills</small>
                            <h3><?php echo $totalSkills; ?></h3>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="stat-card">
                            <small>Skills I Teach</small>
                            <h3><?php echo $teachingCount; ?></h3>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="stat-card">
                            <small>Skills I Want to Learn</small>
                            <h3><?php echo $learningCount; ?></h3>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="profile-card">
                            <h5 class="fw-bold mb-2">Build Your Skill Profile</h5>
                            <p class="section-subtitle mb-0">
                                Add the skills you have and the skills you would like
                                to develop. Your profile helps other members understand
                                what you can exchange.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <section id="account-settings" class="mb-5">

            <div class="mb-4">
                <h2 class="section-heading">Account Settings</h2>
                <p class="section-subtitle">
                    Manage your account information and security.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-lg-6">
                    <div class="form-card h-100">
                        <h5 class="fw-bold mb-2">Change Username</h5>
                        <p class="section-subtitle mb-4">
                            Update your SkillSwap username.
                        </p>

                        <form method="POST" action="dashboard1.php">

                            <input type="hidden" name="csrf_token"
                                value="<?php echo clean($_SESSION['csrf_token']); ?>">

                            <input type="hidden" name="action"
                                value="update_username">

                            <div class="mb-4">
                                <label class="form-label">New Username</label>
                                <input type="text" name="username"
                                    class="form-control"
                                    value="<?php echo clean($username); ?>"
                                    minlength="3" maxlength="30"
                                    autocomplete="username" required>
                            </div>

                            <button type="submit" class="btn-primary-custom">
                                Save Username
                            </button>

                        </form>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="form-card h-100">
                        <h5 class="fw-bold mb-2">Change Password</h5>
                        <p class="section-subtitle mb-4">
                            Keep your account secure with a new password.
                        </p>

                        <form method="POST" action="dashboard1.php">

                            <input type="hidden" name="csrf_token"
                                value="<?php echo clean($_SESSION['csrf_token']); ?>">

                            <input type="hidden" name="action"
                                value="change_password">

                            <div class="mb-3">
                                <label class="form-label">Current Password</label>
                                <input type="password" name="current_password"
                                    class="form-control"
                                    autocomplete="current-password" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="new_password"
                                    class="form-control" minlength="8"
                                    autocomplete="new-password" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="confirm_password"
                                    class="form-control" minlength="8"
                                    autocomplete="new-password" required>
                            </div>

                            <button type="submit" class="btn-primary-custom">
                                Update Password
                            </button>

                        </form>
                    </div>
                </div>

            </div>
        </section>

        <section id="skill-form">

            <div class="mb-4">
                <h2 class="section-heading">
                    <?php echo $editSkill ? 'Edit Your Skill' : 'Add a New Skill'; ?>
                </h2>

                <p class="section-subtitle">
                    <?php echo $editSkill ? 'Update the information below.' : 'Tell the community what you can teach or what you want to learn.'; ?>
                </p>
            </div>

            <div class="form-card">

                <form method="POST" action="dashboard1.php">

                    <input type="hidden" name="csrf_token"
                        value="<?php echo clean($_SESSION['csrf_token']); ?>">

                    <input type="hidden" name="action"
                        value="<?php echo $editSkill ? 'update' : 'add'; ?>">

                    <?php if ($editSkill): ?>
                        <input type="hidden" name="skill_id"
                            value="<?php echo (int)$editSkill['id']; ?>">
                    <?php endif; ?>

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label class="form-label">Skill Name *</label>
                            <input type="text" name="skill_name"
                                class="form-control"
                                placeholder="e.g. Web Development"
                                maxlength="150" required
                                value="<?php echo $editSkill ? clean($editSkill['skill_name']) : ''; ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Category *</label>
                            <select name="category" class="form-select" required>
                                <option value="">Choose a category</option>

                                <?php
                                $selectedCategory = $editSkill['category'] ?? "";

                                if ($selectedCategory !== "" && !in_array($selectedCategory, $categories, true)):
                                ?>
                                    <option value="<?php echo clean($selectedCategory); ?>" selected>
                                        <?php echo clean($selectedCategory); ?>
                                    </option>
                                <?php endif; ?>

                                <?php foreach ($categories as $categoryOption): ?>
                                    <option value="<?php echo clean($categoryOption); ?>"
                                        <?php echo $selectedCategory === $categoryOption ? 'selected' : ''; ?>>
                                        <?php echo clean($categoryOption); ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Skill Level *</label>
                            <select name="skill_level" class="form-select" required>
                                <?php
                                $selectedLevel = $editSkill['skill_level'] ?? "Beginner";
                                foreach ($levels as $level):
                                ?>
                                    <option value="<?php echo clean($level); ?>"
                                        <?php echo $selectedLevel === $level ? 'selected' : ''; ?>>
                                        <?php echo clean($level); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Skill Type *</label>
                            <select name="skill_type" class="form-select" required>
                                <option value="Teaching"
                                    <?php echo ($editSkill['skill_type'] ?? 'Teaching') === 'Teaching' ? 'selected' : ''; ?>>
                                    I Can Teach
                                </option>

                                <option value="Learning"
                                    <?php echo ($editSkill['skill_type'] ?? '') === 'Learning' ? 'selected' : ''; ?>>
                                    I Want to Learn
                                </option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control"
                                placeholder="Write a short description about this skill..."><?php echo $editSkill ? clean($editSkill['description']) : ''; ?></textarea>
                        </div>

                        <div class="col-12 d-flex flex-wrap align-items-center gap-2">
                            <button type="submit" class="btn-primary-custom">
                                <?php echo $editSkill ? 'Save Changes' : 'Add Skill'; ?>
                            </button>

                            <?php if ($editSkill): ?>
                                <a href="dashboard1.php#skill-form" class="btn-cancel">
                                    Cancel Editing
                                </a>
                            <?php endif; ?>
                        </div>

                    </div>
                </form>
            </div>
        </section>

        <section class="skills-section" id="my-skills">

            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <h2 class="section-heading">My Skills</h2>
                    <p class="section-subtitle">
                        All the skills you have added to your profile.
                    </p>
                </div>

                <span class="skill-type teaching">
                    <?php echo $totalSkills; ?> TOTAL
                </span>
            </div>

            <?php if (count($skills) > 0 || $showRegistrationSkill): ?>

                <div class="row g-4">

                    <?php if ($showRegistrationSkill): ?>

                        <div class="col-md-6 col-lg-4">
                            <div class="skill-card">

                                <span class="skill-type teaching">
                                    REGISTRATION SKILL
                                </span>

                                <h5><?php echo clean($registrationSkill); ?></h5>

                                <div class="skill-category">
                                    Primary Skill
                                </div>

                                <p class="skill-description">
                                    This is the skill you selected when creating your SkillSwap account.
                                </p>

                                <div class="skill-level">
                                    Level:
                                    <strong>Not specified</strong>
                                </div>

                            </div>
                        </div>

                    <?php endif; ?>

                    <?php foreach ($skills as $skill): ?>

                        <div class="col-md-6 col-lg-4">
                            <div class="skill-card">

                                <span class="skill-type <?php echo $skill['skill_type'] === 'Teaching' ? 'teaching' : 'learning'; ?>">
                                    <?php echo $skill['skill_type'] === 'Teaching' ? 'I CAN TEACH' : 'I WANT TO LEARN'; ?>
                                </span>

                                <h5><?php echo clean($skill['skill_name']); ?></h5>

                                <div class="skill-category">
                                    <?php echo clean($skill['category']); ?>
                                </div>

                                <p class="skill-description">
                                    <?php echo $skill['description'] !== "" ? clean($skill['description']) : "No description added yet."; ?>
                                </p>

                                <div class="skill-level">
                                    Level:
                                    <strong><?php echo clean($skill['skill_level']); ?></strong>
                                </div>

                                <div class="skill-actions">

                                    <a href="dashboard1.php?edit=<?php echo (int)$skill['id']; ?>#skill-form"
                                        class="btn-edit">
                                        Edit Skill
                                    </a>

                                    <form method="POST" action="dashboard1.php"
                                        onsubmit="return confirm('Are you sure you want to delete this skill?');">

                                        <input type="hidden" name="csrf_token"
                                            value="<?php echo clean($_SESSION['csrf_token']); ?>">

                                        <input type="hidden" name="action" value="delete">

                                        <input type="hidden" name="skill_id"
                                            value="<?php echo (int)$skill['id']; ?>">

                                        <button type="submit" class="btn-delete">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </div>
                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-state">
                    <h5>Your Skill Profile Is Empty</h5>
                    <p>
                        You have not added any skills yet.
                        Use the form above to add your first skill
                        and start building your SkillSwap profile.
                    </p>
                    <a href="#skill-form" class="btn-primary-custom">
                        Add Your First Skill
                    </a>
                </div>

            <?php endif; ?>

        </section>

    </div>
</main>

<footer>
    <div class="container">
        <div class="row align-items-center gy-3">

            <div class="col-md-6">
                <a class="navbar-brand" href="main.php">
                    SKILL<span>SWAP</span>
                </a>
            </div>

            <div class="col-md-6 text-md-end">
                <p>© 2026 SkillSwap. All rights reserved.</p>
            </div>

        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
