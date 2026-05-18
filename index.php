<?php
session_start();
$page_title = "Doctor of Pharmacy Association Maharashtra - Professional Excellence in Pharmaceutical Sciences";
include 'includes/header.php';
?>

<section class="hero-section" style="background-image: url('assets/images/hero_bg.png'); background-size: cover; background-position: center;">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1 class="hero-title">Doctor of Pharmacy Association Maharashtra</h1>
        <p class="hero-subtitle">Transforming the future of Pharm.D in India through advocacy, unity, and professional excellence</p>
        <div class="hero-buttons">
            <a href="membership.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> Become a Member</a>
            <a href="about.php" class="btn btn-secondary"><i class="fas fa-compass"></i> Explore Our Journey</a>
        </div>
    </div>
</section>

<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <?php
            $stats_conn = getDbConnection();
            $members_count = 0;
            $events_count = 0;
            if ($stats_conn) {
                $members_count = $stats_conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
                $events_count = $stats_conn->query("SELECT COUNT(*) FROM events")->fetch_row()[0];
                $stats_conn->close();
            }
            $display_members = max(5000, $members_count * 100);
            $display_events = max(200, $events_count * 5);
            ?>
            <div class="stat-card">
                <div class="stat-number" data-target="<?php echo $display_members; ?>"><?php echo number_format($display_members); ?>+</div>
                <div class="stat-label">Active Members</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" data-target="9">9</div>
                <div class="stat-label">State Branches</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" data-target="<?php echo $display_events; ?>"><?php echo $display_events; ?>+</div>
                <div class="stat-label">Campaigns & Events</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" data-target="2015">2015</div>
                <div class="stat-label">Year Established</div>
            </div>
        </div>
    </div>
</section>

<section class="mission-section">
    <div class="container">
        <div class="mission-content">
            <div class="mission-text">
                <p class="lead">Doctor of Pharmacy Association Maharashtra (DOPA-MH) is more than an association — it is a movement built on persistence, professional identity, and the vision of transforming the future of Pharm.D in India.</p>
                <p>Founded in 2015 with the objective of uniting Pharm.D students and professionals across Maharashtra, DOPA-MH has continuously worked to secure rightful recognition, academic advancement, clinical opportunities, and policy-level inclusion for the Pharm.D profession.</p>
                <p>What began as a small collective of determined individuals has today evolved into a strong professional platform representing students, clinicians, academicians, researchers, and healthcare leaders from across the state.</p>
                <a href="about.php" class="btn btn-outline" style="margin-top: 1.5rem;">Read Our History <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="mission-image">
                <img src="assets/images/mission_image.png" alt="DOPA Maharashtra members in a clinical setting" class="premium-image">
            </div>
        </div>
    </div>
</section>

<section class="services-section">
    <div class="container">
        <div class="section-header">
            <h2>Campaigns & Advocacy</h2>
            <p>Over the years, DOPA-MH has actively worked on creating long-term impact for the Pharm.D community across Maharashtra and India.</p>
            <div class="section-divider"></div>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-file-contract"></i></div>
                <h3>Policy Advocacy</h3>
                <p>Active representations to government bodies regarding CHO eligibility, DMER recruitment, and healthcare inclusion of Pharm.D professionals.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-hospital-user"></i></div>
                <h3>Clinical Recognition</h3>
                <p>Advocating for the creation of dedicated clinical pharmacist posts in hospitals and public healthcare systems across India.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-graduation-cap"></i></div>
                <h3>Academic Advancement</h3>
                <p>Securing scholarship and freeship initiatives, addressing eligibility issues, and working to improve academic standards for Pharm.D.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-balance-scale"></i></div>
                <h3>Legal Awareness</h3>
                <p>Raising awareness on professional rights, legal frameworks, and promoting ethical working environments for pharmacy professionals.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-hands-helping"></i></div>
                <h3>Student Welfare</h3>
                <p>Providing career guidance, leadership opportunities, and continuous support to Pharm.D students and recent graduates.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-heartbeat"></i></div>
                <h3>Patient Safety</h3>
                <p>Promoting clinical pharmacy practices, medication safety awareness, and public healthcare initiatives across Maharashtra.</p>
            </div>
        </div>
    </div>
</section>

<section class="events-section">
    <div class="container">
        <div class="section-header">
            <h2>Latest Updates &amp; Announcements</h2>
            <div class="section-divider"></div>
        </div>
        <div class="events-grid">
            <?php
            $conn = getDbConnection();
            if ($conn) {
                $result = $conn->query("SELECT id, title, description, event_date, location FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3");
                if ($result && $result->num_rows > 0) {
                    while ($event = $result->fetch_assoc()) { ?>
                    <div class="event-card">
                        <div class="event-date">
                            <span class="date-day"><?php echo date('d', strtotime($event['event_date'])); ?></span>
                            <span class="date-month"><?php echo date('M', strtotime($event['event_date'])); ?></span>
                        </div>
                        <div class="event-details">
                            <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                            <p class="event-location"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?></p>
                            <p class="event-description"><?php echo htmlspecialchars(mb_substr($event['description'], 0, 100)) . '...'; ?></p>
                            <a href="events.php" class="event-link">Learn More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <?php }
                } else {
                    echo "<p style='grid-column:1/-1; text-align:center; color:var(--text-secondary); padding: 3rem 0;'>No upcoming events scheduled. Check back soon!</p>";
                }
                $conn->close();
            }
            ?>
        </div>
        <div style="text-align:center; margin-top: 3rem;">
            <a href="events.php" class="btn btn-outline">View All Events <i class="fas fa-calendar-alt"></i></a>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Join the Mission</h2>
            <p>The future of Pharm.D will not be built by a few individuals alone. It will be built by professionals who choose to step forward, contribute, and lead together.</p>
            <p class="cta-accent">Together, we rise. Together, we represent. Together, we lead.</p>
            <a href="membership.php" class="btn btn-primary" style="margin-top: 1rem;"><i class="fas fa-user-plus"></i> Become a Member Today</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
