<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
$page_title = "Register - Doctor of Pharmacy Association Maharashtra";
require_once 'includes/config.php';
include 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = getDbConnection();
    if ($conn) {
        $full_name        = sanitize_input($_POST['full_name'] ?? '');
        $email            = sanitize_input($_POST['email'] ?? '');
        $phone            = sanitize_input($_POST['phone'] ?? '');
        $password         = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $membership_type  = sanitize_input($_POST['membership_type'] ?? 'student');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } elseif (strlen($password) < 6) {
            $error = "Password must be at least 6 characters long.";
        } elseif ($password !== $confirm_password) {
            $error = "Passwords do not match.";
        } else {
            $chk = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $chk->bind_param("s", $email);
            $chk->execute();
            $chk->store_result();
            if ($chk->num_rows > 0) {
                $error = "An account with this email already exists.";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $ins = $conn->prepare("INSERT INTO users (full_name, email, phone, password, membership_type) VALUES (?, ?, ?, ?, ?)");
                $ins->bind_param("sssss", $full_name, $email, $phone, $hashed, $membership_type);
                if ($ins->execute()) {
                    $success = "Registration successful! You can now log in.";
                } else {
                    $error = "Registration failed. Please try again.";
                }
                $ins->close();
            }
            $chk->close();
        }
        $conn->close();
    } else {
        $error = "Database connection error.";
    }
}
?>

<section class="form-section">
    <div class="form-card form-card-wide">
        <div class="section-header">
            <h2 style="font-size:2rem; color:var(--primary-dark);">Member Registration</h2>
            <div class="section-divider" style="margin-left:0;"></div>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
            <a href="login.php" style="font-weight:700; color:#155724; margin-left:0.5rem;">Login here &rarr;</a>
        </div>
        <?php else: ?>
        <form action="register.php" method="POST" style="display:flex; flex-direction:column; gap:0;">
            <div class="form-field">
                <label for="full_name">Full Name *</label>
                <input type="text" id="full_name" name="full_name" placeholder="Dr. / Mr. / Ms. Your Full Name" required>
            </div>
            <div class="form-field">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" placeholder="your@email.com" required autocomplete="email">
            </div>
            <div class="form-field">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="+91 XXXXX XXXXX">
            </div>
            <div class="form-field">
                <label for="membership_type">Membership Type *</label>
                <select id="membership_type" name="membership_type" required>
                    <option value="student">Pharm.D Student</option>
                    <option value="professional">Pharm.D Professional / Graduate</option>
                    <option value="institution">Institution / Organization</option>
                </select>
            </div>
            <div class="form-field">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" placeholder="Min. 6 characters" required autocomplete="new-password">
            </div>
            <div class="form-field">
                <label for="confirm_password">Confirm Password *</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Repeat your password" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; margin-top:1.5rem;"><i class="fas fa-user-plus"></i> Create Account</button>
        </form>
        <p style="text-align:center; margin-top:1.5rem; color:var(--text-secondary); font-size:0.95rem;">
            Already have an account? <a href="login.php" style="color:var(--primary); font-weight:600;">Log in</a>
        </p>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
