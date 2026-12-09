
<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['id']) || !isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['is_admin']) || (int)$_SESSION['is_admin'] !== 1) {
    header("Location: dashboard1.php");
    exit();
}

$currentAdminId = (int)$_SESSION['id'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function clean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirectWithMessage($message, $type = 'success') {
    $_SESSION['dashboard_message'] = $message;
    $_SESSION['dashboard_message_type'] = $type;

    header("Location: dashboard.php");
    exit();
}

$message = $_SESSION['dashboard_message'] ?? '';
$messageType = $_SESSION['dashboard_message_type'] ?? 'success';

unset($_SESSION['dashboard_message'], $_SESSION['dashboard_message_type']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        redirectWithMessage("Invalid request. Please try again.", "danger");
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'update') {

        $userId = filter_var($_POST['user_id'] ?? '', FILTER_VALIDATE_INT);
        $name = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $roleValue = $_POST['is_admin'] ?? '0';

        if (!$userId || $userId < 1 || $name === '' || $username === '') {
            redirectWithMessage("Please complete all required fields.", "danger");
        }

        if (!in_array((string)$roleValue, ['0', '1'], true)) {
            redirectWithMessage("Invalid account role.", "danger");
        }

        $isAdmin = (int)$roleValue;

        if ($userId === $currentAdminId && $isAdmin !== 1) {
            redirectWithMessage("You cannot remove your own administrator role.", "danger");
        }

        $checkUser = $conn->prepare(
            "SELECT id FROM users WHERE id = ? LIMIT 1"
        );
        $checkUser->execute([$userId]);

        if (!$checkUser->fetch(PDO::FETCH_ASSOC)) {
            redirectWithMessage("This user no longer exists.", "danger");
        }

        $checkUsername = $conn->prepare(
            "SELECT id FROM users WHERE username = ? AND id != ? LIMIT 1"
        );
        $checkUsername->execute([$username, $userId]);

        if ($checkUsername->fetch(PDO::FETCH_ASSOC)) {
            redirectWithMessage("This username is already being used.", "danger");
        }

        $adminCount = (int)$conn->query(
            "SELECT COUNT(*) FROM users WHERE is_admin = 1"
        )->fetchColumn();

        if ($isAdmin === 0 && $adminCount <= 1) {
            redirectWithMessage("The platform must have at least one administrator.", "danger");
        }

        $update = $conn->prepare(
            "UPDATE users
             SET name = ?, username = ?, is_admin = ?
             WHERE id = ?"
        );

        $update->execute([
            $name,
            $username,
            $isAdmin,
            $userId
        ]);

        if ($userId === $currentAdminId) {
            $_SESSION['username'] = $username;
            $_SESSION['is_admin'] = $isAdmin;
        }

        redirectWithMessage("User information updated successfully.", "success");
    }

    elseif ($action === 'delete') {

        $userId = filter_var($_POST['user_id'] ?? '', FILTER_VALIDATE_INT);

        if (!$userId || $userId < 1) {
            redirectWithMessage("Invalid user selected.", "danger");
        }

        if ($userId === $currentAdminId) {
            redirectWithMessage("You cannot delete your own account.", "danger");
        }

        try {
            $conn->beginTransaction();

            $checkUser = $conn->prepare(
                "SELECT id FROM users WHERE id = ? LIMIT 1"
            );
            $checkUser->execute([$userId]);

            if (!$checkUser->fetch(PDO::FETCH_ASSOC)) {
                $conn->rollBack();
                redirectWithMessage("This user has already been deleted or does not exist.", "danger");
            }

            $deleteSkills = $conn->prepare(
                "DELETE FROM user_skills WHERE user_id = ?"
            );
            $deleteSkills->execute([$userId]);

            $deleteUser = $conn->prepare(
                "DELETE FROM users WHERE id = ?"
            );
            $deleteUser->execute([$userId]);

            $conn->commit();

            redirectWithMessage("User and their skills deleted successfully.", "success");

        } catch (PDOException $e) {

            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            redirectWithMessage("Could not delete this user. Please try again.", "danger");
        }
    }

    else {
        redirectWithMessage("Invalid action.", "danger");
    }
}

$sql = "
    SELECT
        u.id,
        u.name,
        u.username,
        u.is_admin,
        GROUP_CONCAT(
            DISTINCT us.skill_name
            ORDER BY us.skill_name
            SEPARATOR ', '
        ) AS skills
    FROM users u
    LEFT JOIN user_skills us ON u.id = us.user_id
    GROUP BY u.id, u.name, u.username, u.is_admin
    ORDER BY u.id DESC
";

$selectUsers = $conn->prepare($sql);
$selectUsers->execute();

$users_data = $selectUsers->fetchAll(PDO::FETCH_ASSOC);

$totalUsers = count($users_data);
$totalAdmins = 0;
$totalMembers = 0;

foreach ($users_data as $user) {
    if ((int)$user['is_admin'] === 1) {
        $totalAdmins++;
    } else {
        $totalMembers++;
    }
}

$totalSkills = (int)$conn->query(
    "SELECT COUNT(DISTINCT user_id) FROM user_skills"
)->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | SkillSwap</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --bg: #080D20;
            --sidebar: #0B1530;
            --card: #111C38;
            --card-light: #172448;
            --blue: #6385FF;
            --blue-dark: #3457D5;
            --purple: #7856FF;
            --text: #FFFFFF;
            --muted: #A5B1D0;
            --border: rgba(120, 148, 255, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        .navbar {
            height: 76px;
            background: rgba(11, 21, 48, 0.96);
            border-bottom: 1px solid var(--border);
            padding: 0 35px;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(15px);
        }

        .navbar-brand {
            font-family: 'Manrope', sans-serif;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 1px;
            color: white;
            text-decoration: none;
        }

        .navbar-brand span {
            color: var(--blue);
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-avatar {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--blue-dark), var(--purple));
            font-weight: 800;
        }

        .welcome-text {
            color: var(--muted);
            font-size: 13px;
        }

        .logout-btn {
            color: white;
            text-decoration: none;
            border: 1px solid rgba(120, 86, 255, 0.4);
            background: rgba(120, 86, 255, 0.12);
            border-radius: 9px;
            padding: 10px 16px;
            font-size: 12px;
            font-weight: 700;
            transition: .25s;
        }

        .logout-btn:hover {
            background: var(--purple);
            color: white;
        }

        .layout {
            display: flex;
            min-height: calc(100vh - 76px);
        }

        .sidebar {
            width: 245px;
            flex-shrink: 0;
            background: var(--sidebar);
            border-right: 1px solid var(--border);
            padding: 32px 19px;
        }

        .sidebar-title {
            color: #7183B3;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            margin: 10px 12px 20px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #9BAACA;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            transition: .25s;
        }

        .sidebar a i {
            width: 17px;
            text-align: center;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            color: white;
            background: linear-gradient(110deg, rgba(52, 87, 213, .27), rgba(120, 86, 255, .14));
        }

        .sidebar a.active {
            border: 1px solid rgba(99, 133, 255, .2);
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 38px;
        }

        .heading-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .eyebrow {
            color: var(--blue);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .page-heading h1 {
            font-family: 'Manrope', sans-serif;
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(120, 86, 255, .13);
            border: 1px solid rgba(120, 86, 255, .3);
            color: #B6A5FF;
            padding: 9px 14px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #152344, #101A34);
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 23px;
            transition: .3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(99, 133, 255, .55);
        }

        .stat-card::after {
            content: "";
            position: absolute;
            width: 100px;
            height: 100px;
            right: -35px;
            bottom: -45px;
            background: rgba(99, 133, 255, .09);
            filter: blur(25px);
            border-radius: 50%;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: rgba(99, 133, 255, .14);
            color: var(--blue);
            font-size: 17px;
            margin-bottom: 19px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 7px;
        }

        .stat-number {
            font-family: 'Manrope', sans-serif;
            font-size: 31px;
            font-weight: 800;
        }

        .section-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            margin-top: 28px;
            overflow: hidden;
        }

        .section-top {
            padding: 25px 27px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            border-bottom: 1px solid var(--border);
        }

        .section-top h2 {
            font-family: 'Manrope', sans-serif;
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .section-top p {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        .search-wrap {
            position: relative;
            width: 260px;
        }

        .search-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #7D8DB7;
            font-size: 13px;
        }

        .search-input {
            width: 100%;
            background: #0B1530;
            border: 1px solid #263B68;
            color: white;
            border-radius: 10px;
            padding: 11px 13px 11px 38px;
            font-size: 12px;
            outline: none;
        }

        .search-input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(99, 133, 255, .1);
        }

        .search-input::placeholder {
            color: #7D8DB7;
        }

        .table-responsive {
            padding: 0 12px 12px;
        }

        .table {
            color: #DCE4FF;
            margin: 0;
            vertical-align: middle;
            min-width: 760px;
        }

        .table thead th {
            color: #8198D4;
            background: transparent;
            border-bottom: 1px solid #263B68;
            padding: 17px 15px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        .table tbody td {
            background: transparent;
            color: #DCE4FF;
            border-bottom: 1px solid rgba(99, 133, 255, .09);
            padding: 16px 15px;
            font-size: 12px;
        }

        .table tbody tr:hover td {
            background: rgba(99, 133, 255, .045);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .user-id {
            color: var(--blue) !important;
            font-weight: 800;
        }

        .user-name {
            font-weight: 700;
            color: white;
        }

        .user-handle {
            color: #8D9DBD;
        }

        .role-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
        }

        .admin-role {
            color: #B9A8FF;
            background: rgba(120, 86, 255, .15);
            border: 1px solid rgba(120, 86, 255, .2);
        }

        .member-role {
            color: #91AAFF;
            background: rgba(52, 87, 213, .15);
            border: 1px solid rgba(99, 133, 255, .2);
        }

        .empty-skills {
            color: #7182A7;
            font-style: italic;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            border: 1px solid transparent;
            font-size: 12px;
            transition: .25s;
        }

        .edit-btn {
            color: #8FAAFF;
            background: rgba(52, 87, 213, .15);
            border-color: rgba(99, 133, 255, .2);
        }

        .edit-btn:hover {
            background: var(--blue-dark);
            color: white;
        }

        .delete-btn {
            color: #FF8499;
            background: rgba(255, 82, 112, .1);
            border-color: rgba(255, 82, 112, .2);
        }

        .delete-btn:hover {
            background: #D83E60;
            color: white;
        }

        .modal-content {
            background: #111C38;
            color: white;
            border: 1px solid rgba(99, 133, 255, .25);
            border-radius: 17px;
        }

        .modal-header,
        .modal-footer {
            border-color: var(--border);
            padding: 20px 24px;
        }

        .modal-title {
            font-family: 'Manrope', sans-serif;
            font-size: 18px;
            font-weight: 800;
        }

        .modal-body {
            padding: 25px;
        }

        .btn-close {
            filter: invert(1);
        }

        .form-label {
            color: #A5B1D0;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            background: #0B1530;
            border: 1px solid #2B3E69;
            color: white;
            border-radius: 9px;
            padding: 11px 13px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            background: #0B1530;
            color: white;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(99, 133, 255, .1);
        }

        .form-select option {
            background: #111C38;
            color: white;
        }

        .btn-save {
            background: linear-gradient(110deg, var(--blue-dark), var(--purple));
            color: white;
            border: none;
            border-radius: 9px;
            padding: 10px 19px;
            font-size: 12px;
            font-weight: 800;
        }

        .btn-save:hover {
            color: white;
            opacity: .9;
        }

        .btn-cancel {
            color: #A5B1D0;
            background: #1B294A;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 10px 17px;
            font-size: 12px;
        }

        .btn-delete-confirm {
            color: white;
            background: #D83E60;
            border: none;
            border-radius: 9px;
            padding: 10px 18px;
            font-size: 12px;
            font-weight: 700;
        }

        .alert {
            border-radius: 11px;
            font-size: 13px;
        }

        .footer {
            text-align: center;
            color: #7182A7;
            font-size: 11px;
            padding: 28px 0 5px;
        }

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .sidebar {
                width: 210px;
            }
        }

        @media (max-width: 767px) {
            .navbar {
                padding: 0 17px;
            }

            .welcome-text {
                display: none;
            }

            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 15px;
                border-right: none;
                border-bottom: 1px solid var(--border);
                display: flex;
                gap: 6px;
                overflow-x: auto;
            }

            .sidebar-title {
                display: none;
            }

            .sidebar a {
                white-space: nowrap;
                margin: 0;
                padding: 11px 13px;
                font-size: 11px;
            }

            .main-content {
                padding: 25px 15px;
            }

            .stats-grid {
                gap: 11px;
            }

            .stat-card {
                padding: 17px;
            }

            .stat-number {
                font-size: 25px;
            }

            .section-top {
                padding: 20px;
            }

            .search-wrap {
                width: 100%;
            }

            .page-heading h1 {
                font-size: 25px;
            }
        }

        @media (max-width: 400px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<nav class="navbar d-flex justify-content-between align-items-center">
    <a class="navbar-brand" href="main.php">SKILL<span>SWAP</span></a>

    <div class="admin-profile">
        <span class="welcome-text">
            Welcome, <?= clean($_SESSION['username']) ?>
        </span>

        <div class="admin-avatar">
            <?= clean(strtoupper(substr($_SESSION['username'], 0, 1))) ?>
        </div>

        <a href="logout.php" class="logout-btn">
            <i class="fa-solid fa-arrow-right-from-bracket me-1"></i>
            Sign Out
        </a>
    </div>
</nav>

<div class="layout">

    <aside class="sidebar">
        <p class="sidebar-title">ADMINISTRATION</p>

        <a href="dashboard.php" class="active">
            <i class="fa-solid fa-chart-pie"></i>
            Dashboard
        </a>

        <a href="main.php">
            <i class="fa-solid fa-house"></i>
            Main Website
        </a>

        <a href="about.php">
            <i class="fa-solid fa-circle-info"></i>
            About SkillSwap
        </a>

        <a href="features.php">
            <i class="fa-solid fa-layer-group"></i>
            Features
        </a>

        <a href="howItWorks.php">
            <i class="fa-solid fa-circle-play"></i>
            How It Works
        </a>

        <a href="dashboard1.php">
            <i class="fa-solid fa-user"></i>
            My Profile
        </a>
    </aside>

    <main class="main-content">

        <div class="heading-row">
            <div class="page-heading">
                <div class="eyebrow">SKILLSWAP CONTROL CENTER</div>
                <h1>Admin Dashboard</h1>
                <p>Manage your community, monitor accounts and keep everything organized.</p>
            </div>

            <div class="admin-badge">
                <i class="fa-solid fa-shield-halved"></i>
                ADMINISTRATOR ACCESS
            </div>
        </div>

        <?php if ($message !== ""): ?>
            <div class="alert alert-<?= clean($messageType) ?> alert-dismissible fade show" role="alert">
                <?= clean($message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-users"></i>
                </div>
                <p class="stat-label">Total Users</p>
                <div class="stat-number"><?= $totalUsers ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-user-group"></i>
                </div>
                <p class="stat-label">Regular Members</p>
                <div class="stat-number"><?= $totalMembers ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <p class="stat-label">Administrators</p>
                <div class="stat-number"><?= $totalAdmins ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fa-solid fa-lightbulb"></i>
                </div>
                <p class="stat-label">Users With Skills</p>
                <div class="stat-number"><?= $totalSkills ?></div>
            </div>

        </div>

        <section class="section-card">

            <div class="section-top">
                <div>
                    <h2>Registered Users</h2>
                    <p>View, edit and manage all accounts on your platform.</p>
                </div>

                <div class="search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input
                        type="text"
                        id="userSearch"
                        class="search-input"
                        placeholder="Search by name, username or skill..."
                    >
                </div>
            </div>

            <div class="table-responsive">
                <table class="table" id="usersTable">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>USER</th>
                            <th>USERNAME</th>
                            <th>SKILLS</th>
                            <th>ROLE</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($users_data as $user): ?>

                        <tr>
                            <td class="user-id">#<?= (int)$user['id'] ?></td>

                            <td>
                                <div class="user-name"><?= clean($user['name']) ?></div>
                            </td>

                            <td>
                                <span class="user-handle">@<?= clean($user['username']) ?></span>
                            </td>

                            <td>
                                <?php if (!empty($user['skills'])): ?>
                                    <?= clean($user['skills']) ?>
                                <?php else: ?>
                                    <span class="empty-skills">No skills added</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if ((int)$user['is_admin'] === 1): ?>
                                    <span class="role-badge admin-role">Administrator</span>
                                <?php else: ?>
                                    <span class="role-badge member-role">Member</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <button
                                        type="button"
                                        class="action-btn edit-btn"
                                        title="Edit user"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal"
                                        data-id="<?= (int)$user['id'] ?>"
                                        data-name="<?= clean($user['name']) ?>"
                                        data-username="<?= clean($user['username']) ?>"
                                        data-admin="<?= (int)$user['is_admin'] ?>"
                                    >
                                        <i class="fa-solid fa-pen"></i>
                                    </button>

                                    <?php if ((int)$user['id'] !== $currentAdminId): ?>
                                        <button
                                            type="button"
                                            class="action-btn delete-btn"
                                            title="Delete user"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-id="<?= (int)$user['id'] ?>"
                                            data-name="<?= clean($user['name']) ?>"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    <?php endif; ?>

                                </div>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    <?php if ($totalUsers === 0): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                No registered users found.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>

                </table>

                <div id="noResults" class="text-center py-4" style="display:none;color:#8191B5;font-size:13px;">
                    No users match your search.
                </div>
            </div>

        </section>

        <div class="footer">
            © 2026 SkillSwap. All rights reserved.
        </div>

    </main>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= clean($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="user_id" id="editUserId">

                <div class="modal-header">
                    <h5 class="modal-title">Edit User Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" id="editName" class="form-control" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" id="editUsername" class="form-control" maxlength="50" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Account Role</label>
                        <select name="is_admin" id="editAdmin" class="form-select">
                            <option value="0">Regular Member</option>
                            <option value="1">Administrator</option>
                        </select>
                    </div>

                    <p class="mt-3 mb-0" style="color:#8293B8;font-size:11px;">
                        Changes will be saved directly to the users database table.
                    </p>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-save">
                        <i class="fa-solid fa-check me-1"></i>
                        Save Changes
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= clean($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="user_id" id="deleteUserId">

                <div class="modal-header">
                    <h5 class="modal-title">Delete User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="text-center py-2">
                        <div style="width:55px;height:55px;margin:0 auto 17px;display:grid;place-items:center;border-radius:15px;background:rgba(255,82,112,.12);color:#FF8499;font-size:21px;">
                            <i class="fa-solid fa-trash"></i>
                        </div>

                        <h6 style="font-weight:800;">Are you sure?</h6>

                        <p style="color:#A5B1D0;font-size:12px;margin-top:10px;">
                            You are about to delete
                            <strong id="deleteUserName" style="color:white;"></strong>.
                            This action cannot be undone.
                        </p>
                    </div>
                </div>

                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-delete-confirm">Delete User</button>
                </div>

            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const editModal = document.getElementById("editModal");

    editModal.addEventListener("show.bs.modal", function (event) {
        const button = event.relatedTarget;

        document.getElementById("editUserId").value = button.dataset.id;
        document.getElementById("editName").value = button.dataset.name;
        document.getElementById("editUsername").value = button.dataset.username;
        document.getElementById("editAdmin").value = button.dataset.admin;
    });

    const deleteModal = document.getElementById("deleteModal");

    deleteModal.addEventListener("show.bs.modal", function (event) {
        const button = event.relatedTarget;

        document.getElementById("deleteUserId").value = button.dataset.id;
        document.getElementById("deleteUserName").textContent = button.dataset.name;
    });

    const searchInput = document.getElementById("userSearch");
    const tableRows = document.querySelectorAll("#usersTable tbody tr");
    const noResults = document.getElementById("noResults");

    searchInput.addEventListener("input", function () {
        const searchValue = this.value.toLowerCase().trim();
        let visibleRows = 0;

        tableRows.forEach(function (row) {
            const matches = row.textContent.toLowerCase().includes(searchValue);

            row.style.display = matches ? "" : "none";

            if (matches) {
                visibleRows++;
            }
        });

        noResults.style.display = visibleRows === 0 ? "block" : "none";
    });
</script>

</body>
</html>
