<?php
session_start();
require_once 'includes/config.php';
if (!isset($_SESSION['user_id']) || !is_admin()) { header("Location: login.php"); exit(); }
$page_title = "Manage Members - Admin";
include 'includes/header.php';

$success = ''; $error = '';
$conn = getDbConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'update_status' && isset($_POST['user_id'])) {
        $uid    = intval($_POST['user_id']);
        $status = sanitize_input($_POST['status'] ?? 'pending');
        $stmt   = $conn->prepare("UPDATE users SET membership_status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $uid);
        $stmt->execute() ? $success = "Member status updated." : $error = "Failed to update status.";
        $stmt->close();
    }
}

$users = [];
if ($conn) {
    $res = $conn->query("SELECT id, full_name, email, phone, membership_type, membership_status, registration_date, role FROM users ORDER BY registration_date DESC");
    while ($row = $res->fetch_assoc()) $users[] = $row;
    $conn->close();
}
?>

<section class="admin-table-page">
    <div class="container">
        <div class="admin-header">
            <h2><i class="fas fa-users" style="color:var(--accent);"></i> Manage Members <span style="font-size:1rem; color:var(--text-secondary); font-weight:400;">(<?php echo count($users); ?> total)</span></h2>
            <a href="admin_dashboard.php" class="btn btn-outline" style="padding:0.6rem 1.5rem; font-size:0.9rem;"><i class="fas fa-arrow-left"></i> Dashboard</a>
        </div>

        <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div><?php endif; ?>

        <div class="dash-card" style="background:white; padding:0; overflow:hidden; overflow-x:auto;">
            <table class="admin-table">
                <thead>
                    <tr><th>Name</th><th>Email</th><th>Phone</th><th>Type</th><th>Status</th><th>Joined</th><th>Role</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                    <tr><td colspan="8" style="text-align:center; padding:2rem; color:var(--text-secondary);">No members found.</td></tr>
                    <?php else: foreach ($users as $u):
                        $sc = $u['membership_status'] === 'active' ? 'status-active' : ($u['membership_status'] === 'pending' ? 'status-pending' : 'status-expired');
                    ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($u['full_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                        <td><?php echo htmlspecialchars($u['phone'] ?: '—'); ?></td>
                        <td style="text-transform:capitalize;"><?php echo htmlspecialchars($u['membership_type']); ?></td>
                        <td><span class="status-badge <?php echo $sc; ?>"><?php echo htmlspecialchars($u['membership_status']); ?></span></td>
                        <td><?php echo date('d M Y', strtotime($u['registration_date'])); ?></td>
                        <td><?php echo $u['role'] === 'admin' ? '<span style="color:var(--accent); font-weight:700;">Admin</span>' : 'User'; ?></td>
                        <td>
                            <form method="POST" style="display:flex; gap:0.4rem; align-items:center;">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                <select name="status" style="padding:0.3rem 0.5rem; border:1px solid var(--border-color); border-radius:4px; font-size:0.82rem; background:white;">
                                    <option value="active" <?php echo $u['membership_status']==='active'?'selected':''; ?>>Active</option>
                                    <option value="pending" <?php echo $u['membership_status']==='pending'?'selected':''; ?>>Pending</option>
                                    <option value="expired" <?php echo $u['membership_status']==='expired'?'selected':''; ?>>Expired</option>
                                </select>
                                <button type="submit" style="background:var(--primary); color:white; border:none; padding:0.3rem 0.7rem; border-radius:4px; font-size:0.82rem; cursor:pointer;">Save</button>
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
