<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
$page_title = "Login - Doctor of Pharmacy Association Maharashtra";
require_once 'includes/config.php';
include 'includes/header.php';

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = getDbConnection();
    if ($conn) {
        $email    = sanitize_input($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $stmt = $conn->prepare("SELECT id, password, full_name, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $hashed, $full_name, $role);
            $stmt->fetch();
            if (password_verify($password, $hashed)) {
                session_regenerate_id(true);
                $_SESSION['user_id']   = $id;
                $_SESSION['user_name'] = $full_name;
                $_SESSION['user_role'] = $role;
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid email or password. Please try again.";
            }
        } else {
            $error = "Invalid email or password. Please try again.";
        }
        $stmt->close();
        $conn->close();
    } else {
        $error = "Database connection error.";
    }
}
?>

<section class="form-section">
    <div class="form-card">
        <div class="section-header">
            <h2 style="font-size:2rem; color:var(--primary-dark);">Member Login</h2>
            <div class="section-divider" style="margin-left:0;"></div>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST" style="display:flex; flex-direction:column; gap:0;">
            <div class="form-field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="your@email.com" required autocomplete="email">
            </div>
            <div class="form-field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Your password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; margin-top:1.5rem;"><i class="fas fa-sign-in-alt"></i> Log In</button>
        </form>

        <p style="text-align:center; margin-top:1.5rem; color:var(--text-secondary); font-size:0.95rem;">
            Don't have an account? <a href="register.php" style="color:var(--primary); font-weight:600;">Register here</a>
        </p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
