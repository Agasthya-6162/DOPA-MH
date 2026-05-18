<?php
session_start();
$page_title = "Events - Doctor of Pharmacy Association Maharashtra";
require_once 'includes/config.php';
include 'includes/header.php';

$events = [];
$conn = getDbConnection();
if ($conn) {
    $sql = "SELECT id, title, description, event_date, event_time, location, event_type FROM events ORDER BY event_date ASC";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) $events[] = $row;
    }
    $conn->close();
}
?>

<section class="page-hero">
    <div class="container">
        <h1>Events &amp; Programs</h1>
        <p>Join our professional development programs, webinars, conferences, and networking opportunities across Maharashtra.</p>
    </div>
</section>

<section class="events-listing">
    <div class="container">

        <?php if (empty($events)): ?>
        <div style="text-align:center; padding:5rem 2rem; background:white; border-radius:var(--radius); border:1px solid var(--border-color); box-shadow:var(--shadow-sm);">
            <i class="fas fa-calendar-times" style="font-size:3rem; color:var(--text-light); margin-bottom:1.5rem; display:block;"></i>
            <h3 style="color:var(--primary-dark); margin-bottom:0.75rem; font-family:var(--font-display);">No Upcoming Events</h3>
            <p style="color:var(--text-secondary);">Please check back later for new events, webinars, and conferences.</p>
        </div>
        <?php else: ?>
        <div class="events-grid">
            <?php foreach ($events as $event):
                $isPast = strtotime($event['event_date']) < strtotime('today');
            ?>
            <div class="event-card" style="<?php echo $isPast ? 'opacity:0.7;' : ''; ?>">
                <div class="event-date" style="<?php echo $isPast ? 'background: linear-gradient(160deg, var(--text-secondary), #2d3748);' : ''; ?>">
                    <span class="date-day"><?php echo date('d', strtotime($event['event_date'])); ?></span>
                    <span class="date-month"><?php echo date('M', strtotime($event['event_date'])); ?></span>
                </div>
                <div class="event-details">
                    <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                    <p class="event-location">
                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?>
                        <?php if ($event['event_time']): ?>
                        &nbsp;·&nbsp; <i class="fas fa-clock"></i> <?php echo date('h:i A', strtotime($event['event_time'])); ?>
                        <?php endif; ?>
                    </p>
                    <p style="font-size:0.78rem; text-transform:uppercase; color:var(--accent); font-weight:700; letter-spacing:0.5px; margin-bottom:0.75rem;">
                        <i class="fas fa-tag"></i> <?php echo htmlspecialchars(ucfirst($event['event_type'])); ?>
                        <?php if ($isPast): ?> &nbsp;·&nbsp; <span style="color:var(--text-light);">Completed</span><?php endif; ?>
                    </p>
                    <p class="event-description"><?php echo htmlspecialchars($event['description']); ?></p>
                    <?php if (!$isPast): ?>
                        <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="register_event.php?id=<?php echo $event['id']; ?>" class="btn btn-primary" style="padding:0.6rem 1.4rem; font-size:0.9rem;">Register Now</a>
                        <?php else: ?>
                        <a href="login.php" class="btn btn-outline" style="padding:0.6rem 1.4rem; font-size:0.9rem;">Login to Register</a>
                        <?php endif; ?>
                    <?php else: ?>
                    <span style="font-size:0.85rem; color:var(--text-light); font-weight:500;">Event has ended</span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Stay Connected</h2>
            <p>Follow DOPA-MH on social media to get instant updates on upcoming events, campaigns, and announcements.</p>
            <a href="contact.php" class="btn btn-secondary" style="margin-top:1rem;"><i class="fas fa-envelope"></i> Get In Touch</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
