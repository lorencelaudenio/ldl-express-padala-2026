<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user_name'] ?? null;
$role = $_SESSION['role'] ?? null;
?>

<!DOCTYPE html>
<html>
<head>
    <title>LDL Express Padala</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<div class="topbar">

    <div class="logo">
        <a href="/index.php" class="logo-link">
            LDL Express Padala
        </a>
    </div>

    <!-- 🔥 HAMBURGER BUTTON -->
    <div class="menu-toggle" onclick="toggleMenu()">
        ☰
    </div>

    <div class="nav" id="navMenu">

        <div class="nav">

            <!-- ALWAYS PUBLIC -->
            <a href="/index.php">Home</a>
            <a href="/track.php">Track</a>

            <!-- ONLY FOR GUESTS -->
            <?php if (!$user): ?>
                <a href="/login.php">Login</a>
                <a href="/register.php">Register</a>
            <?php endif; ?>

            <!-- ONLY FOR LOGGED IN USERS -->
            <?php if ($user): ?>
                <!-- ADMIN / AGENT ONLY -->
                <?php if ($role === 'admin' || $role === 'agent'): ?>
                    <a href="/send.php">Send Money</a>
                    <a href="/claim.php">Claim</a>
                    <a href="/admin/dashboard.php">Dashboard</a>
                <?php endif; ?>
            <?php endif; ?>

        </div>

        <div class="user">

            <?php if ($user): ?>
                👤 <?= htmlspecialchars($user) ?>

                <?php if ($role === 'admin'): ?>
                    <span class="badge admin">Admin</span>
                <?php elseif ($role === 'agent'): ?>
                    <span class="badge agent">Agent</span>
                <?php else: ?>
                    <span class="badge customer">Customer</span>
                <?php endif; ?>

                <!-- 🔥 SHOW BRANCH -->
                <?php if (!empty($_SESSION['branch_name'])): ?>
                    <span class="badge branch">
                        <?= htmlspecialchars($_SESSION['branch_name']) ?>
                        (<?= htmlspecialchars($_SESSION['branch_city']) ?>)
                    </span>
                <?php endif; ?>

                <?php if ($role === 'admin'): ?>
                    <a href="/admin/settings.php">Admin Settings</a>
                <?php endif; ?>

                |
                <a href="/logout.php">Logout</a>
                <?php else: ?>

                    <a href="/login.php" class="login-cta">Login</a>
                    <a href="/register.php" class="register-cta">Create Account</a>

                <?php endif; ?>

        </div>
    </div>

</div>

<div class="container">