<?php
if (!isset($page_title)) {
    $page_title = "Doctor of Pharmacy Association Maharashtra";
}
require_once __DIR__ . '/config.php';

$current_page = basename($_SERVER['PHP_SELF']);
$is_admin_dir = (basename(dirname($_SERVER['PHP_SELF'])) === 'admin');
$base_path    = $is_admin_dir ? '../' : '';

function is_active($page) {
    global $current_page;
    return $current_page === $page ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Doctor of Pharmacy Association Maharashtra - Advancing Pharm.D recognition, clinical excellence, and pharmaceutical education across India.">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="<?php echo $base_path; ?>index.php">
                    <img src="<?php echo $base_path; ?>assets/images/logo.jpeg" alt="DOPA-MH Logo">
                    <span class="logo-text">DOPA Maharashtra</span>
                </a>
            </div>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <ul class="nav-menu" id="navMenu">
                <li><a href="<?php echo $base_path; ?>index.php" class="nav-link <?php echo is_active('index.php'); ?>">Home</a></li>
                <li><a href="<?php echo $base_path; ?>about.php" class="nav-link <?php echo is_active('about.php'); ?>">About</a></li>
                <li><a href="<?php echo $base_path; ?>membership.php" class="nav-link <?php echo is_active('membership.php'); ?>">Membership</a></li>
                <li><a href="<?php echo $base_path; ?>events.php" class="nav-link <?php echo is_active('events.php'); ?>">Events</a></li>
                <li><a href="<?php echo $base_path; ?>board.php" class="nav-link <?php echo is_active('board.php'); ?>">Leadership</a></li>
                <li><a href="<?php echo $base_path; ?>contact.php" class="nav-link <?php echo is_active('contact.php'); ?>">Contact</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="<?php echo $base_path; ?>dashboard.php" class="nav-link <?php echo is_active('dashboard.php'); ?>">Dashboard</a></li>
                    <li><a href="<?php echo $base_path; ?>logout.php" class="nav-link">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?php echo $base_path; ?>login.php" class="btn btn-nav">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <main class="main-content">
