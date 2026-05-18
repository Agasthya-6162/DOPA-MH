<?php
session_start();
require_once 'includes/config.php';
if (!isset($_SESSION['user_id']) || !is_admin()) { header("Location: login.php"); exit(); }
$page_title = "Manage Events - Admin";
include 'includes/header.php';

$success = ''; $error = '';
$conn = getDbConnection();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $title    = sanitize_input($_POST['title'] ?? '');
        $desc     = sanitize_input($_POST['description'] ?? '');
        $date     = sanitize_input($_POST['event_date'] ?? '');
        $time     = sanitize_input($_POST['event_time'] ?? '');
        $loc      = sanitize_input($_POST['location'] ?? '');
        $type     = sanitize_input($_POST['event_type'] ?? 'seminar');
        if ($title && $date) {
            $stmt = $conn->prepare("INSERT INTO events (title, description, event_date, event_time, location, event_type) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param("ssssss", $title, $desc, $date, $time, $loc, $type);
            $stmt->execute() ? $success = "Event added successfully." : $error = "Failed to add event.";
            $stmt->close();
        } else { $error = "Title and date are required."; }
    } elseif ($action === 'delete' && isset($_POST['event_id'])) {
        $id = intval($_POST['event_id']);
        $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute() ? $success = "Event deleted." : $error = "Failed to delete event.";
        $stmt->close();
    }
}

$events = [];
if ($conn) {
    $res = $conn->query("SELECT * FROM events ORDER BY event_date DESC");
    while ($row = $res->fetch_assoc()) $events[] = $row;
    $conn->close();
}
?>

<section class="admin-table-page">
    <div class="container">
        <div class="admin-header">
            <h2><i class="fas fa-calendar-alt" style="color:var(--accent);"></i> Manage Events</h2>
            <a href="admin_dashboard.php" class="btn btn-outline" style="padding:0.6rem 1.5rem; font-size:0.9rem;"><i class="fas fa-arrow-left"></i> Dashboard</a>
        </div>

        <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

        <!-- Add Event Form -->
        <div class="dash-card" style="margin-bottom:2rem; background:white;">
            <h3><i class="fas fa-plus-circle" style="color:var(--accent);"></i> Add New Event</h3>
            <form method="POST" style="display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:1rem;">
                <input type="hidden" name="action" value="add">
                <div class="form-group"><label>Title *</label><input type="text" name="title" placeholder="Event title" required></div>
                <div class="form-group"><label>Date *</label><input type="date" name="event_date" required></div>
                <div class="form-group"><label>Time</label><input type="time" name="event_time"></div>
                <div class="form-group"><label>Location</label><input type="text" name="location" placeholder="Venue or Online"></div>
                <div class="form-group"><label>Type</label>
                    <select name="event_type"><option value="seminar">Seminar</option><option value="webinar">Webinar</option><option value="conference">Conference</option><option value="workshop">Workshop</option></select>
                </div>
                <div class="form-group" style="grid-column:1/-1;"><label>Description</label><textarea name="description" rows="3" placeholder="Event description..."></textarea></div>
                <div style="grid-column:1/-1;"><button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add Event</button></div>
            </form>
        </div>

        <!-- Events Table -->
        <div class="dash-card" style="background:white; padding:0; overflow:hidden;">
            <table class="admin-table">
                <thead>
                    <tr><th>Title</th><th>Date</th><th>Location</th><th>Type</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($events)): ?>
                    <tr><td colspan="5" style="text-align:center; padding:2rem; color:var(--text-secondary);">No events found.</td></tr>
                    <?php else: foreach ($events as $e): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($e['title']); ?></strong></td>
                        <td><?php echo date('d M Y', strtotime($e['event_date'])); ?></td>
                        <td><?php echo htmlspecialchars($e['location']); ?></td>
                        <td><span style="background:var(--bg-accent); padding:0.2rem 0.6rem; border-radius:50px; font-size:0.78rem; font-weight:600; text-transform:uppercase;"><?php echo htmlspecialchars($e['event_type']); ?></span></td>
                        <td>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this event?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="event_id" value="<?php echo $e['id']; ?>">
                                <button type="submit" style="background:none; border:none; color:#e53e3e; cursor:pointer; font-size:0.88rem; font-weight:600; padding:0.3rem 0.6rem;"><i class="fas fa-trash-alt"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
