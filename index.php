<?php
/**
 * DSTI Management Platform - Public Portal Landing Page
 
 */

$page_title = 'Directorate of Science, Technology & Innovation';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Fetch live database statistics
$stats = [
    'members'   => 0,
    'events'    => 0,
    'resources' => 0,
    'posts'     => 0
];

try {
    $stats['members']   = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn();
    $stats['events']    = (int)$pdo->query("SELECT COUNT(*) FROM events WHERE status != 'cancelled'")->fetchColumn();
    $stats['resources'] = (int)$pdo->query("SELECT COUNT(*) FROM learning_resources")->fetchColumn();
    $stats['posts']     = (int)$pdo->query("SELECT COUNT(*) FROM community_posts WHERE status = 'active'")->fetchColumn();

    // Fetch latest 3 upcoming events
    $upcomingEvents = $pdo->query(
        "SELECT id, title, slug, category, event_date, location, capacity
         FROM events
         WHERE status = 'upcoming' AND event_date >= NOW()
         ORDER BY event_date ASC
         LIMIT 3"
    )->fetchAll();

    // Fetch latest 3 learning resources
    $featuredResources = $pdo->query(
        "SELECT r.id, r.title, r.resource_type, r.downloads_count, c.name AS category_name, c.icon AS category_icon
         FROM learning_resources r
         JOIN resource_categories c ON r.category_id = c.id
         ORDER BY r.downloads_count DESC
         LIMIT 3"
    )->fetchAll();

    // Fetch active announcement if any
    $announcement = $pdo->query(
        "SELECT title, content, priority
         FROM announcements
         WHERE is_active = 1
         ORDER BY id DESC
         LIMIT 1"
    )->fetch();

} catch (PDOException $e) {
    error_log('Homepage DB Query Error: ' . $e->getMessage());
    $upcomingEvents = [];
    $featuredResources = [];
    $announcement = null;
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Platform Announcement Banner if active -->
<?php if ($announcement): ?>
    <div class="container my-3">
        <div class="announcement-banner d-flex align-items-center justify-content-between p-3 rounded shadow-sm border-start border-4 <?= $announcement['priority'] === 'urgent' ? 'border-danger bg-danger-subtle' : 'border-primary bg-primary-subtle' ?>">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-megaphone-fill fs-5 <?= $announcement['priority'] === 'urgent' ? 'text-danger' : 'text-primary' ?>"></i>
                <div>
                    <span class="badge <?= $announcement['priority'] === 'urgent' ? 'bg-danger' : 'bg-primary' ?> text-uppercase me-2"><?= e($announcement['priority']) ?></span>
                    <strong><?= e($announcement['title']) ?>:</strong> <?= e($announcement['content']) ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Hero Section -->
<section class="dsti-hero py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <span class="badge bg-light text-primary fw-bold px-3 py-2 rounded-pill mb-3">
                    <i class="bi bi-cpu-fill me-1"></i> Sierra Leone National Digital Ecosystem
                </span>
                <h1 class="display-4 fw-bold lh-sm mb-3">
                    Transforming Sierra Leone Through Data, Science &amp; Innovation
                </h1>
                <p class="lead text-light mb-4 opacity-90">
                    The official digital community platform of the Directorate of Science, Technology and Innovation (DSTI). Empowering citizens, researchers, software engineers, and innovators to build national digital public infrastructure.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <?php if (is_logged_in()): ?>
                        <a href="<?= base_url('member/dashboard.php') ?>" class="btn btn-warning btn-lg fw-bold px-4 shadow">
                            <i class="bi bi-grid-fill me-2"></i>Go to My Dashboard
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('auth/register.php') ?>" class="btn btn-warning btn-lg fw-bold px-4 shadow">
                            <i class="bi bi-person-plus-fill me-2"></i>Join Innovation Network
                        </a>
                        <a href="<?= base_url('auth/login.php') ?>" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Member Sign In
                        </a>
                    <?php endif; ?>
                    <a href="<?= base_url('member/events.php') ?>" class="btn btn-dsti-teal btn-lg px-4 shadow">
                        <i class="bi bi-calendar-event me-2"></i>Browse Events
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <div class="bg-white p-4 rounded-4 shadow-lg text-dark border">
                    <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                        <img src="<?= base_url('assets/images/dsti_logo.png') ?>" alt="DSTI" height="60">
                    </div>
                    <h5 class="fw-bold text-primary mb-1">DSTI Portal Ecosystem</h5>
                    <p class="text-muted small mb-3">Empowering emerging developers &amp; national technologists</p>
                    <hr>
                    <div class="row g-2 text-start small">
                        <div class="col-6">
                            <div class="p-2 border rounded bg-light">
                                <i class="bi bi-mortarboard-fill text-primary me-1"></i>
                                <strong>Course:</strong> Introduction to Programming
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 border rounded bg-light">
                                <i class="bi bi-code-slash text-teal me-1"></i>
                                <strong>Stack:</strong> PHP 8 + MySQL
                            </div>
                        </div>
                        <div class="col-12 mt-2">
                            <div class="p-2 border rounded bg-light">
                                <i class="bi bi-person-badge-fill text-success me-1"></i>
                                <strong>Author:</strong> Ibrahim Fajuru Logan Conteh (905005544)
                            </div>
                        </div>
                        <div class="col-12 mt-2 text-center">
                            <button type="button" class="btn btn-outline-primary btn-sm w-100 fw-semibold" data-bs-toggle="modal" data-bs-target="#dstiQrModal">
                                <i class="bi bi-qr-code-scan me-1"></i>Scan / Share Portal QR Code
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Live Platform Statistics -->
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-lg-3">
                <div class="p-3 border rounded-3 bg-light stat-card h-100 justify-content-center flex-column">
                    <div class="display-5 fw-bold text-primary mb-1"><?= $stats['members'] ?></div>
                    <div class="text-muted fw-semibold small text-uppercase">Registered Members</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="p-3 border rounded-3 bg-light stat-card h-100 justify-content-center flex-column">
                    <div class="display-5 fw-bold text-teal mb-1"><?= $stats['events'] ?></div>
                    <div class="text-muted fw-semibold small text-uppercase">Tech Workshops &amp; Events</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="p-3 border rounded-3 bg-light stat-card h-100 justify-content-center flex-column">
                    <div class="display-5 fw-bold text-info mb-1"><?= $stats['resources'] ?></div>
                    <div class="text-muted fw-semibold small text-uppercase">Learning Materials</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="p-3 border rounded-3 bg-light stat-card h-100 justify-content-center flex-column">
                    <div class="display-5 fw-bold text-warning mb-1"><?= $stats['posts'] ?></div>
                    <div class="text-muted fw-semibold small text-uppercase">Community Discussions</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Innovation Pillars -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill mb-2">Our Mandate</span>
            <h2 class="fw-bold">Sierra Leone Digital Innovation Pillars</h2>
            <p class="text-muted mx-auto" style="max-width: 650px;">
                DSTI was established by His Excellency the President of Sierra Leone to provide policy leadership, data science research, and digital public products.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-dsti h-100 p-4 border-top-primary">
                    <div class="stat-icon primary mb-3">
                        <i class="bi bi-hdd-network-fill"></i>
                    </div>
                    <h5 class="fw-bold text-primary">Digital Public Goods (DPGs)</h5>
                    <p class="text-muted small">
                        Building open-source, interoperable digital public infrastructure including education GIS, national digital identity, and citizen engagement tools.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-dsti h-100 p-4 border-top-teal">
                    <div class="stat-icon teal mb-3">
                        <i class="bi bi-cpu-fill"></i>
                    </div>
                    <h5 class="fw-bold text-teal">National AI &amp; Data Science</h5>
                    <p class="text-muted small">
                        Applying machine learning models and predictive analytics to solve critical national problems in public healthcare, schooling, and disaster response.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-dsti h-100 p-4 border-top-accent">
                    <div class="stat-icon amber mb-3">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Youth Empowerment &amp; STEM</h5>
                    <p class="text-muted small">
                        Fostering digital literacy, programming bootcamps, university hackathons, and technical mentorship for Sierra Leone's next-generation technologists.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Events Preview -->
<section class="py-5 bg-light border-top border-bottom">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="badge bg-teal-subtle text-teal fw-bold px-3 py-1 rounded-pill mb-1">Participate</span>
                <h3 class="fw-bold mb-0">Upcoming Events &amp; Workshops</h3>
            </div>
            <a href="<?= base_url('member/events.php') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                View All Events <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php if (empty($upcomingEvents)): ?>
                <div class="col-12">
                    <div class="alert alert-info">No upcoming events scheduled right now. Check back soon!</div>
                </div>
            <?php else: ?>
                <?php foreach ($upcomingEvents as $event): ?>
                    <div class="col-md-4">
                        <div class="card card-dsti h-100">
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary text-uppercase"><?= e($event['category']) ?></span>
                                    <span class="text-muted small"><i class="bi bi-people me-1"></i>Cap: <?= e($event['capacity']) ?></span>
                                </div>
                                <h5 class="card-title fw-bold text-primary mb-2"><?= e($event['title']) ?></h5>
                                <div class="text-muted small mb-2">
                                    <i class="bi bi-calendar-event me-2 text-danger"></i><?= format_date($event['event_date'], 'M d, Y - h:i A') ?>
                                </div>
                                <div class="text-muted small mb-3">
                                    <i class="bi bi-geo-alt me-2 text-success"></i><?= e($event['location']) ?>
                                </div>
                                <div class="mt-auto pt-3 border-top">
                                    <a href="<?= base_url('member/events.php') ?>" class="btn btn-dsti-teal w-100 btn-sm">
                                        <i class="bi bi-ticket-perforated me-1"></i>Register / Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Featured Resources Preview -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-1 rounded-pill mb-1">Knowledge Hub</span>
                <h3 class="fw-bold mb-0">Featured Learning Materials</h3>
            </div>
            <a href="<?= base_url('member/resources.php') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                Explore Library <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php if (empty($featuredResources)): ?>
                <div class="col-12">
                    <div class="alert alert-info">Resources are currently being updated.</div>
                </div>
            <?php else: ?>
                <?php foreach ($featuredResources as $res): ?>
                    <div class="col-md-4">
                        <div class="card card-dsti h-100 p-4">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi <?= e($res['category_icon']) ?> text-primary fs-4"></i>
                                <span class="badge bg-light text-dark border"><?= e($res['category_name']) ?></span>
                            </div>
                            <h5 class="fw-bold text-dark mt-2 mb-2"><?= e($res['title']) ?></h5>
                            <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                                <span class="badge bg-secondary text-uppercase"><?= e($res['resource_type']) ?></span>
                                <span class="text-muted small"><i class="bi bi-download me-1"></i><?= e($res['downloads_count']) ?> downloads</span>
                                <a href="<?= base_url('member/resources.php') ?>" class="btn btn-outline-primary btn-sm">
                                    Access
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 text-white text-center" style="background: linear-gradient(135deg, #0f766e, #123b65);">
    <div class="container py-3">
        <h2 class="fw-bold mb-3">Ready to Join Sierra Leone's Technology Leaders?</h2>
        <p class="lead opacity-90 mb-4 mx-auto" style="max-width: 600px;">
            Create your account today to participate in hands-on hackathons, download policy guides, and collaborate with peer innovators.
        </p>
        <?php if (!is_logged_in()): ?>
            <a href="<?= base_url('auth/register.php') ?>" class="btn btn-warning btn-lg fw-bold px-4 shadow">
                <i class="bi bi-person-plus-fill me-2"></i>Create Free Member Account
            </a>
        <?php else: ?>
            <a href="<?= base_url('member/dashboard.php') ?>" class="btn btn-warning btn-lg fw-bold px-4 shadow">
                <i class="bi bi-speedometer2 me-2"></i>Access Your Dashboard
            </a>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
