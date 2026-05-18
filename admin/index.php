<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$page_title = "Admin Dashboard - Doctor of Pharmacy Association Maharashtra";
include '../includes/header.php';

// Fetch quick stats
$conn = getDbConnection();
$stats = [
    'users' => 0,
    'events' => 0,
    'messages' => 0,
    'subscribers' => 0
];

if ($conn) {
    $stats['users'] = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
    $stats['events'] = $conn->query("SELECT COUNT(*) FROM events")->fetch_row()[0];
    $stats['messages'] = $conn->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'new'")->fetch_row()[0];
    $stats['subscribers'] = $conn->query("SELECT COUNT(*) FROM newsletter_subscriptions WHERE status = 'active'")->fetch_row()[0];
    $conn->close();
}
?>

<section class="admin-dashboard" style="padding: 4rem 2rem; background: var(--bg-secondary); min-height: 80vh;">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2>Admin Dashboard</h2>
            <a href="../dashboard.php" class="btn btn-secondary" style="color: var(--primary); border-color: var(--primary);">Back to My Profile</a>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
            <!-- Stat Cards -->
            <div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid var(--border-color); text-align: center; box-shadow: var(--shadow-sm);">
                <div style="font-size: 3rem; color: var(--primary); font-weight: bold;"><?php echo $stats['users']; ?></div>
                <div style="color: var(--text-secondary); text-transform: uppercase; font-size: 0.9rem; font-weight: 600;">Registered Members</div>
            </div>
            
            <div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid var(--border-color); text-align: center; box-shadow: var(--shadow-sm);">
                <div style="font-size: 3rem; color: var(--accent); font-weight: bold;"><?php echo $stats['events']; ?></div>
                <div style="color: var(--text-secondary); text-transform: uppercase; font-size: 0.9rem; font-weight: 600;">Total Events</div>
            </div>
            
            <div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid var(--border-color); text-align: center; box-shadow: var(--shadow-sm);">
                <div style="font-size: 3rem; color: var(--secondary); font-weight: bold;"><?php echo $stats['messages']; ?></div>
                <div style="color: var(--text-secondary); text-transform: uppercase; font-size: 0.9rem; font-weight: 600;">New Messages</div>
            </div>
            
            <div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid var(--border-color); text-align: center; box-shadow: var(--shadow-sm);">
                <div style="font-size: 3rem; color: var(--primary-light); font-weight: bold;"><?php echo $stats['subscribers']; ?></div>
                <div style="color: var(--text-secondary); text-transform: uppercase; font-size: 0.9rem; font-weight: 600;">Newsletter Subs</div>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr; gap: 2rem;">
            <!-- Admin Navigation -->
            <div style="background: white; padding: 2rem; border-radius: 8px; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                <h3 style="margin-bottom: 1.5rem; color: var(--primary-dark); border-bottom: 2px solid var(--bg-accent); padding-bottom: 0.5rem;">Quick Management Links</h3>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 1rem;">
                    <li><a href="events.php" style="color: var(--primary); font-weight: 500; font-size: 1.1rem; text-decoration: none;">📅 Manage Events</a> - Add, edit, or delete events.</li>
                    <li><a href="users.php" style="color: var(--primary); font-weight: 500; font-size: 1.1rem; text-decoration: none;">👥 Manage Users</a> - View and manage registered members.</li>
                    <li><a href="messages.php" style="color: var(--primary); font-weight: 500; font-size: 1.1rem; text-decoration: none;">✉️ View Messages</a> - Read messages submitted via the Contact form.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
