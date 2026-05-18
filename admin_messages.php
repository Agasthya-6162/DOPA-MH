<?php
session_start();
require_once 'includes/config.php';
if (!isset($_SESSION['user_id']) || !is_admin()) { header("Location: login.php"); exit(); }
$page_title = "Messages - Admin";
include 'includes/header.php';

$success = '';
$conn = getDbConnection();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_read'])) {
    $mid  = intval($_POST['message_id']);
    $stmt = $conn->prepare("UPDATE contact_messages SET status='read' WHERE id=?");
    $stmt->bind_param("i", $mid);
    $stmt->execute(); $stmt->close();
    $success = "Message marked as read.";
}
$messages = [];
if ($conn) {
    $res = $conn->query("SELECT * FROM contact_messages ORDER BY submitted_at DESC");
    while ($row = $res->fetch_assoc()) $messages[] = $row;
    $conn->close();
}
?>

<section class="admin-table-page">
    <div class="container">
        <div class="admin-header">
            <h2><i class="fas fa-envelope" style="color:var(--accent);"></i> Contact Messages <span style="font-size:1rem; color:var(--text-secondary); font-weight:400;">(<?php echo count($messages); ?> total)</span></h2>
            <a href="admin_dashboard.php" class="btn btn-outline" style="padding:0.6rem 1.5rem; font-size:0.9rem;"><i class="fas fa-arrow-left"></i> Dashboard</a>
        </div>

        <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?></div><?php endif; ?>

        <?php if (empty($messages)): ?>
        <div style="text-align:center; padding:4rem; background:white; border-radius:var(--radius); border:1px solid var(--border-color);">
            <i class="fas fa-inbox" style="font-size:3rem; color:var(--text-light); display:block; margin-bottom:1rem;"></i>
            <p style="color:var(--text-secondary);">No messages yet.</p>
        </div>
        <?php else: ?>
        <div style="display:flex; flex-direction:column; gap:1rem;">
            <?php foreach ($messages as $msg):
                $isNew = $msg['status'] === 'new';
            ?>
            <div style="background:white; border-radius:var(--radius); border:1px solid <?php echo $isNew ? 'var(--primary-light)' : 'var(--border-color)'; ?>; padding:1.75rem; box-shadow:<?php echo $isNew ? 'var(--shadow-md)' : 'var(--shadow-sm)'; ?>;">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:1rem; flex-wrap:wrap;">
                    <div>
                        <strong style="font-size:1.05rem; color:var(--primary-dark); font-family:var(--font-display);"><?php echo htmlspecialchars($msg['subject']); ?></strong>
                        <?php if ($isNew): ?><span class="status-badge status-pending" style="margin-left:0.75rem;">New</span><?php endif; ?>
                        <p style="color:var(--text-secondary); font-size:0.9rem; margin-top:0.35rem;">
                            From: <strong><?php echo htmlspecialchars($msg['name']); ?></strong>
                            &lt;<a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" style="color:var(--primary);"><?php echo htmlspecialchars($msg['email']); ?></a>&gt;
                            &nbsp;·&nbsp; <?php echo date('d M Y, h:i A', strtotime($msg['submitted_at'])); ?>
                        </p>
                    </div>
                    <?php if ($isNew): ?>
                    <form method="POST">
                        <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                        <button name="mark_read" type="submit" style="background:none; border:1px solid var(--border-color); padding:0.4rem 0.9rem; border-radius:var(--radius-sm); color:var(--text-secondary); font-size:0.85rem; cursor:pointer;">Mark Read</button>
                    </form>
                    <?php endif; ?>
                </div>
                <p style="color:var(--text-primary); margin-top:1.25rem; padding:1rem; background:var(--bg-accent); border-radius:var(--radius-sm); line-height:1.7; font-size:0.97rem; white-space:pre-wrap;"><?php echo htmlspecialchars($msg['message']); ?></p>
                <div style="margin-top:0.75rem;">
                    <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>?subject=Re: <?php echo htmlspecialchars($msg['subject']); ?>" class="btn btn-outline" style="padding:0.45rem 1.2rem; font-size:0.85rem; border-radius:var(--radius-sm);"><i class="fas fa-reply"></i> Reply</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
