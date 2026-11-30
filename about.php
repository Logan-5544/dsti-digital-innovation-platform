<?php
/**
 * DSTI Management Platform - About Page
 *
 */

$page_title = 'About the Directorate';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="bg-primary text-white py-5" style="background: linear-gradient(135deg, #123b65, #0f766e) !important;">
    <div class="container py-3">
        <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill mb-2">National Mandate</span>
        <h1 class="display-5 fw-bold">About DSTI Sierra Leone</h1>
        <p class="lead opacity-90 mb-0">Harnessing data, science, and digital technology for national transformation.</p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-5 align-items-center mb-5">
        <div class="col-lg-6">
            <h3 class="fw-bold text-primary mb-3">Our Background &amp; Mission</h3>
            <p class="text-secondary">
                The Directorate of Science, Technology and Innovation (DSTI) was officially launched in 2018 in the Office of the President of Sierra Leone. Its founding mandate is to transform Sierra Leone into an innovation and knowledge hub, providing thought leadership, technological research, and strategic digital applications across government.
            </p>
            <p class="text-secondary">
                Under the National Innovation and Digital Strategy (NIDS), DSTI leads the design of citizen-centric digital public infrastructure, empowers students and academic institutions, and develops digital public goods that improve service delivery in health, education, economic management, and civic administration.
            </p>
            <div class="row g-3 mt-2">
                <div class="col-sm-6">
                    <div class="p-3 border rounded-3 bg-light">
                        <h6 class="fw-bold text-primary mb-1"><i class="bi bi-eye-fill me-2"></i>Our Vision</h6>
                        <p class="small text-muted mb-0">An inclusive, technology-driven Sierra Leone where every citizen benefits from digital transformation.</p>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 border rounded-3 bg-light">
                        <h6 class="fw-bold text-teal mb-1"><i class="bi bi-bullseye me-2"></i>Our Mission</h6>
                        <p class="small text-muted mb-0">To use science, technology, and data to deliver measurable socio-economic progress.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card-dsti p-4 border-top-primary shadow">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="<?= base_url('assets/images/dsti_logo.png') ?>" alt="DSTI Emblem" height="55">
                </div>
                <h5 class="fw-bold text-dark">Institutional Governance</h5>
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span class="text-muted"><i class="bi bi-bank me-2 text-primary"></i>Jurisdiction:</span>
                        <span class="fw-semibold">Office of the President, Republic of Sierra Leone</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span class="text-muted"><i class="bi bi-geo-alt me-2 text-danger"></i>Location:</span>
                        <span class="fw-semibold">State House, Freetown, Sierra Leone</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span class="text-muted"><i class="bi bi-cpu me-2 text-info"></i>Core Technologies:</span>
                        <span class="fw-semibold">Open Data, Machine Learning, GIS, Web Engineering</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span class="text-muted"><i class="bi bi-mortarboard me-2 text-success"></i>Academic Partner:</span>
                        <span class="fw-semibold">Limkokwing University of Creative Technology</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
