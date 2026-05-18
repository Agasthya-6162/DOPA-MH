<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$page_title = "Dashboard - Doctor of Pharmacy Association Maharashtra";
require_once 'includes/config.php';
include 'includes/header.php';

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_details = [];
$registered_events = [];

$conn = getDbConnection();
if ($conn) {
    $stmt = $conn->prepare("SELECT email, phone, membership_type, membership_status, registration_date FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) $user_details = $result->fetch_assoc();
    $stmt->close();

    $ev = $conn->prepare("SELECT e.title, e.event_date, e.location, er.status FROM events e JOIN event_registrations er ON e.id = er.event_id WHERE er.user_id = ? ORDER BY e.event_date DESC");
    $ev->bind_param("i", $user_id);
    $ev->execute();
    $ev_result = $ev->get_result();
    while ($row = $ev_result->fetch_assoc()) $registered_events[] = $row;
    $ev->close();
    $conn->close();
}

$status = $user_details['membership_status'] ?? 'pending';
$status_class = $status === 'active' ? 'status-active' : ($status === 'pending' ? 'status-pending' : 'status-expired');
?>

<section class="dashboard-section">
    <div class="container">
        <div style="margin-bottom:2.5rem;">
            <h2 style="font-family:var(--font-display); font-size:1.9rem; color:var(--primary-dark); font-weight:800; margin-bottom:0.35rem;">
                Welcome back, <?php echo htmlspecialchars($user_name); ?>!
            </h2>
            <p style="color:var(--text-secondary); font-size:1.05rem;">Manage your DOPA-MH membership and activities.</p>
        </div>

        <div class="dashboard-grid">
            <!-- Profile Card -->
            <div class="dash-card">
                <h3><i class="fas fa-user-circle" style="color:var(--accent);"></i> Profile</h3>
                <?php if (!empty($user_details)): ?>
                <ul class="profile-list">
                    <li><strong>Email</strong><span><?php echo htmlspecialchars($user_details['email']); ?></span></li>
                    <li><strong>Phone</strong><span><?php echo htmlspecialchars($user_details['phone'] ?: 'Not provided'); ?></span></li>
                    <li><strong>Membership</strong><span style="text-transform:capitalize;"><?php echo htmlspecialchars($user_details['membership_type']); ?></span></li>
                    <li><strong>Status</strong><span class="status-badge <?php echo $status_class; ?>"><?php echo htmlspecialchars($status); ?></span></li>
                    <li><strong>Member Since</strong><span><?php echo date('M d, Y', strtotime($user_details['registration_date'])); ?></span></li>
                </ul>
                <?php else: ?>
                <p style="color:var(--text-secondary);">Could not load profile details.</p>
                <?php endif; ?>
                <div style="margin-top:2rem; display:flex; flex-direction:column; gap:0.75rem;">
                    <a href="contact.php" class="btn btn-outline" style="width:100%; padding:0.65rem; font-size:0.9rem; border-radius:var(--radius-sm);"><i class="fas fa-headset"></i> Contact Support</a>
                    <a href="logout.php" class="btn" style="width:100%; padding:0.65rem; font-size:0.9rem; border-radius:var(--radius-sm); background:var(--bg-accent); color:var(--text-secondary); border:1px solid var(--border-color);"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>

            <!-- Events & Admin -->
            <div style="display:flex; flex-direction:column; gap:1.5rem;">
                <div class="dash-card">
                    <h3><i class="fas fa-calendar-check" style="color:var(--accent);"></i> My Events</h3>
                    <?php if (!empty($registered_events)): ?>
                        <?php foreach ($registered_events as $event): ?>
                        <div class="event-row">
                            <div>
                                <h4><?php echo htmlspecialchars($event['title']); ?></h4>
                                <p><i class="fas fa-calendar"></i> <?php echo date('F d, Y', strtotime($event['event_date'])); ?> &nbsp;·&nbsp; <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?></p>
                            </div>
                            <span class="status-badge status-active" style="flex-shrink:0;"><?php echo htmlspecialchars($event['status']); ?></span>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                    <div style="text-align:center; padding:2.5rem 1rem; background:var(--bg-accent); border-radius:var(--radius-sm);">
                        <i class="fas fa-calendar-times" style="font-size:2rem; color:var(--text-light); display:block; margin-bottom:1rem;"></i>
                        <p style="color:var(--text-secondary); margin-bottom:1rem;">No registered events yet.</p>
                        <a href="events.php" class="btn btn-primary" style="padding:0.55rem 1.5rem; font-size:0.9rem;"><i class="fas fa-search"></i> Browse Events</a>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if (is_admin()): ?>
                <div class="dash-card" style="border-top:3px solid var(--accent);">
                    <h3><i class="fas fa-cog" style="color:var(--accent);"></i> Admin Controls</h3>
                    <p style="color:var(--text-secondary); margin-bottom:1.5rem;">You have administrator access to manage the site.</p>
                    <a href="admin_dashboard.php" class="btn btn-primary"><i class="fas fa-tachometer-alt"></i> Open Admin Panel</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
