<?php
session_start();
require_once 'includes/config.php';
if (!isset($_SESSION['user_id']) || !is_admin()) {
    header("Location: login.php");
    exit();
}
$page_title = "Admin Dashboard - DOPA Maharashtra";
include 'includes/header.php';

$conn = getDbConnection();
$stats = ['users'=>0,'events'=>0,'messages'=>0,'subscribers'=>0];
if ($conn) {
    $stats['users']       = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
    $stats['events']      = $conn->query("SELECT COUNT(*) FROM events")->fetch_row()[0];
    $stats['messages']    = $conn->query("SELECT COUNT(*) FROM contact_messages WHERE status='new'")->fetch_row()[0];
    $stats['subscribers'] = $conn->query("SELECT COUNT(*) FROM newsletter_subscriptions WHERE status='active'")->fetch_row()[0];
    $conn->close();
}
?>

<section class="admin-dashboard">
    <div class="container">
        <div class="admin-header">
            <h2><i class="fas fa-tachometer-alt" style="color:var(--accent);"></i> Admin Dashboard</h2>
            <a href="dashboard.php" class="btn btn-outline" style="padding:0.6rem 1.5rem; font-size:0.9rem;"><i class="fas fa-arrow-left"></i> My Profile</a>
        </div>

        <div class="admin-stats-grid">
            <div class="admin-stat-card">
                <div class="admin-stat-number" style="color:var(--primary);"><?php echo $stats['users']; ?></div>
                <div class="admin-stat-label">Registered Members</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-number" style="color:var(--accent);"><?php echo $stats['events']; ?></div>
                <div class="admin-stat-label">Total Events</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-number" style="color:#e53e3e;"><?php echo $stats['messages']; ?></div>
                <div class="admin-stat-label">New Messages</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-number" style="color:var(--secondary);"><?php echo $stats['subscribers']; ?></div>
                <div class="admin-stat-label">Newsletter Subs</div>
            </div>
        </div>

        <div class="dash-card" style="background:white;">
            <h3><i class="fas fa-tools" style="color:var(--accent);"></i> Management</h3>
            <div class="admin-nav-grid">
                <a href="admin_events.php" class="admin-nav-card-link">
                    <div class="admin-nav-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div>
                        <div class="admin-nav-title">Manage Events</div>
                        <div class="admin-nav-desc">Add, edit, or delete events</div>
                    </div>
                </a>
                <a href="admin_users.php" class="admin-nav-card-link">
                    <div class="admin-nav-icon"><i class="fas fa-users"></i></div>
                    <div>
                        <div class="admin-nav-title">Manage Members</div>
                        <div class="admin-nav-desc">View and manage registered users</div>
                    </div>
                </a>
                <a href="admin_messages.php" class="admin-nav-card-link">
                    <div class="admin-nav-icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <div class="admin-nav-title">View Messages</div>
                        <div class="admin-nav-desc"><?php echo $stats['messages']; ?> new message(s) unread</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
