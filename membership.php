<?php
session_start();
$page_title = "Membership - Doctor of Pharmacy Association Maharashtra";
include 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1>Become a Part of the Movement</h1>
        <p>DOPA-MH is a collective voice working towards the recognition, growth, and future of Pharm.D professionals in India. Your membership strengthens the profession.</p>
    </div>
</section>

<section class="about-content">
    <div class="container">
        <div class="section-header">
            <h2>Why Become a Member?</h2>
            <div class="section-divider"></div>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 2rem;">
            <div class="benefit-card">
                <h3><i class="fas fa-id-badge"></i> Professional Identity</h3>
                <p>Be part of a recognized professional body actively representing Pharm.D concerns at academic, healthcare, and policy levels.</p>
            </div>
            <div class="benefit-card">
                <h3><i class="fas fa-users"></i> Networking</h3>
                <p>Connect with Pharm.D students, clinicians, academicians, researchers, and healthcare professionals across Maharashtra and India.</p>
            </div>
            <div class="benefit-card">
                <h3><i class="fas fa-graduation-cap"></i> Career Support</h3>
                <p>Gain access to professional guidance, career opportunities, academic support, and healthcare-related awareness activities.</p>
            </div>
            <div class="benefit-card">
                <h3><i class="fas fa-hands-helping"></i> Leadership</h3>
                <p>Contribute to campaigns, conferences, policy advocacy, and organizational activities shaping the future of Pharm.D.</p>
            </div>
        </div>

        <div style="margin-top: 3rem; background: var(--bg-accent); padding: 2.5rem; border-radius: var(--radius); border: 1px solid var(--border-color); display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div>
                <h3 style="color: var(--primary-dark); margin-bottom: 1.25rem; font-family: var(--font-display);">Stay Updated On:</h3>
                <ul class="feature-list">
                    <li><i class="fas fa-chevron-right text-accent"></i> Government notifications & recruitments</li>
                    <li><i class="fas fa-chevron-right text-accent"></i> Professional opportunities</li>
                    <li><i class="fas fa-chevron-right text-accent"></i> Healthcare initiatives & campaigns</li>
                    <li><i class="fas fa-chevron-right text-accent"></i> Association activities & events</li>
                    <li><i class="fas fa-chevron-right text-accent"></i> Academic and policy developments</li>
                </ul>
            </div>
            <div>
                <h3 style="color: var(--primary-dark); margin-bottom: 1.25rem; font-family: var(--font-display);">Be a Voice for the Profession</h3>
                <p style="color: var(--text-secondary); line-height: 1.7;">DOPA-MH believes real change happens when professionals unite with purpose. Your membership strengthens the collective voice of the Pharm.D community and helps drive long-term impact.</p>
            </div>
        </div>
    </div>
</section>

<section class="about-content" style="background: var(--bg-accent);">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; max-width: 1000px; margin: 0 auto;">

            <div style="background: white; padding: 2.5rem; border-radius: var(--radius); box-shadow: var(--shadow-sm); border: 1px solid var(--border-color);">
                <h2 style="font-family: var(--font-display); color: var(--primary-dark); margin-bottom: 1.5rem; font-size: 1.5rem;">Who Can Apply?</h2>
                <p style="color: var(--text-secondary); margin-bottom: 1rem;">Membership is open to:</p>
                <ul class="feature-list">
                    <li><i class="fas fa-check text-primary-color"></i> Pharm.D Students (any year)</li>
                    <li><i class="fas fa-check text-primary-color"></i> Pharm.D Graduates</li>
                    <li><i class="fas fa-check text-primary-color"></i> Interns &amp; Researchers</li>
                    <li><i class="fas fa-check text-primary-color"></i> Clinical Pharmacists</li>
                    <li><i class="fas fa-check text-primary-color"></i> Academicians &amp; Healthcare Professionals</li>
                </ul>
            </div>

            <div style="background: white; padding: 2.5rem; border-radius: var(--radius); box-shadow: var(--shadow-sm); border: 1px solid var(--border-color);">
                <h2 style="font-family: var(--font-display); color: var(--primary-dark); margin-bottom: 1.5rem; font-size: 1.5rem;">How to Get Membership?</h2>
                <div class="steps-list">
                    <div class="step-item">
                        <div class="step-num">1</div>
                        <div class="step-content">
                            <strong>Fill Membership Form</strong>
                            <p>Complete the official online registration form available below.</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-num">2</div>
                        <div class="step-content">
                            <strong>Submit Required Details</strong>
                            <p>Full name, college/organization, contact details, and academic information.</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-num">3</div>
                        <div class="step-content">
                            <strong>Verification Process</strong>
                            <p>Your application will be reviewed and verified by the association team.</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-num">4</div>
                        <div class="step-content">
                            <strong>Membership Confirmation</strong>
                            <p>Receive your Official Membership ID and access to all association updates.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Join the Mission</h2>
            <p>The future of Pharm.D will not be built by a few individuals alone.<br>It will be built by professionals who choose to step forward, contribute, and lead together.</p>
            <p class="cta-accent">Become a member. Become a voice. Become part of the movement.</p>
            <a href="register.php" class="btn btn-secondary"><i class="fas fa-user-plus"></i> Fill Membership Form</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
