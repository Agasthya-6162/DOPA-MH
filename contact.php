<?php
session_start();
$page_title = "Contact Us - Doctor of Pharmacy Association Maharashtra";
include 'includes/header.php';
require_once 'includes/config.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize_input($_POST['name'] ?? '');
    $email   = sanitize_input($_POST['email'] ?? '');
    $subject = sanitize_input($_POST['subject'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');
    $type    = sanitize_input($_POST['form_type'] ?? 'contact');

    if ($name && $email && $subject && $message) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } else {
            $conn = getDbConnection();
            if ($conn) {
                $final_message = $message;
                if ($type === 'grievance' && isset($_FILES['document']) && $_FILES['document']['error'] == 0) {
                    $doc_name = sanitize_input($_FILES['document']['name']);
                    $final_message .= "\n\n[Document Attached: $doc_name]";
                }
                $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $name, $email, $subject, $final_message);
                if ($stmt->execute()) {
                    $success = $type === 'grievance'
                        ? "Your grievance has been securely submitted. Our team will contact you confidentially."
                        : "Thank you! Your message has been sent successfully. We'll get back to you soon.";
                } else {
                    $error = "Sorry, there was an error saving your message. Please try again.";
                }
                $stmt->close();
                $conn->close();
            } else {
                $error = "Database connection error. Please contact us directly at dopamh@gmail.com";
            }
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}
?>

<section class="page-hero">
    <div class="container">
        <h1>Contact &amp; Support</h1>
        <p>Get in touch with our team or submit a confidential grievance. We're here to help.</p>
    </div>
</section>

<section class="contact-section">
    <div class="container">

        <?php if ($success): ?>
        <div class="alert alert-success" style="max-width:1100px; margin:0 auto 2rem;">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
        </div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert alert-error" style="max-width:1100px; margin:0 auto 2rem;">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <!-- General Contact -->
        <div class="contact-grid" style="margin-bottom:5rem;">
            <div class="contact-info-block">
                <h2>General Inquiry</h2>
                <div class="info-item">
                    <strong><i class="fas fa-envelope"></i> Official Email</strong>
                    <p>dopamh@gmail.com</p>
                </div>
                <div class="info-item">
                    <strong><i class="fas fa-phone"></i> State-level Contact</strong>
                    <p>7276363685 / 8087151672</p>
                </div>
                <div class="info-item">
                    <strong><i class="fas fa-map-marker-alt"></i> Location</strong>
                    <p>Mumbai, Maharashtra, India</p>
                </div>
                <div class="info-item" style="margin-top:2rem;">
                    <strong>Follow Us</strong>
                    <div class="social-links">
                        <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>

            <div class="contact-form-block">
                <h3>Send Us a Message</h3>
                <form method="POST" class="contact-form">
                    <input type="hidden" name="form_type" value="contact">
                    <div class="form-group">
                        <label>Your Name *</label>
                        <input type="text" name="name" placeholder="Full name" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" placeholder="your@email.com" required>
                    </div>
                    <div class="form-group">
                        <label>Subject *</label>
                        <input type="text" name="subject" placeholder="Subject of your message" required>
                    </div>
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" rows="5" placeholder="Your message..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send Message</button>
                </form>
            </div>
        </div>

        <div class="section-divider" style="margin:3rem auto;"></div>

        <!-- Grievance Section -->
        <div id="grievance" class="contact-grid" style="margin-top:5rem;">
            <div class="contact-info-block" style="border-left:4px solid var(--accent);">
                <h2 style="display:flex; align-items:center; gap:0.75rem;"><i class="fas fa-shield-alt" style="color:var(--accent);"></i> Grievance Support</h2>
                <p style="color:var(--text-secondary); margin-bottom:1.5rem;">A confidential platform for members regarding workplace and professional concerns.</p>
                <ul class="feature-list">
                    <li><i class="fas fa-exclamation-circle text-accent"></i> Salary irregularities</li>
                    <li><i class="fas fa-exclamation-circle text-accent"></i> Academic issues &amp; unfair treatment</li>
                    <li><i class="fas fa-exclamation-circle text-accent"></i> Professional rights concerns</li>
                    <li><i class="fas fa-exclamation-circle text-accent"></i> Workplace-related matters</li>
                </ul>
                <div class="info-item" style="margin-top:2rem;">
                    <strong>Confidential Email</strong>
                    <p style="color:var(--primary); font-weight:600;">dopamh@gmail.com</p>
                </div>
            </div>

            <div class="contact-form-block" style="border-top:4px solid var(--accent);">
                <h3>Submit a Confidential Grievance</h3>
                <form method="POST" class="contact-form" enctype="multipart/form-data">
                    <input type="hidden" name="form_type" value="grievance">
                    <div class="form-group">
                        <label>Full Name (Confidential) *</label>
                        <input type="text" name="name" placeholder="Your name" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" placeholder="your@email.com" required>
                    </div>
                    <div class="form-group">
                        <label>Nature of Grievance *</label>
                        <input type="text" name="subject" placeholder="Brief title of your issue" required>
                    </div>
                    <div class="form-group">
                        <label>Details *</label>
                        <textarea name="message" rows="5" placeholder="Please describe your issue in detail..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Attach Document (Optional)</label>
                        <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                    </div>
                    <button type="submit" class="btn btn-dark"><i class="fas fa-lock"></i> Submit Securely</button>
                </form>
            </div>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
