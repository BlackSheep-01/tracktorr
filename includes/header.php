<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
    <title>TrackTorr 📁</title>
</head>


<body>
    <nav class="navbar">
        <div class="nav-left">
            <a href="<?= BASE_URL ?>index.php" class="logo">
                TrackTorr
                <img src="<?= BASE_URL ?>assets/inventory.png" alt="Home" class="logo-icon">
            </a>
        </div>

        <div class="nav-right">
            <?php if (!isset($_SESSION["userId"])): ?>
                <a href="auth/login.php">Login</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>auth/logout.php" onclick="return confirm('\nAre you sure you want to Log out ?')">Logout</a>
            <?php endif ?>
        </div>
    </nav>