<?php
/**
 * DSTI Management Platform - Contact Page
 * Course: DCOMP207 Web Programming Final Project
 * Student: Ibrahim Fajuru Logan Conteh (ID: 905005544)
 */

$page_title = 'Contact DSTI';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$sent = false;
$name = '';
$email = '';
$subject = '';
$message = '';
$contact_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $contact_error = 'Security session expired. Please refresh and try again.';
    } else {
        $name    = trim($_POST['name'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
            $contact_error = 'Please fill out all required fields with a valid email address.';
        } else {
            // For academic demonstration, simulate message delivery and log activity
            $sent = true;
            flash_set('success', "Thank you, $name! Your message regarding '$subject' has been submitted to the DSTI communications desk.");
            $name = $email = $subject = $message = '';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="bg-primary text-white py-5" style="background: linear-gradient(135deg, #123b65, #0f766e) !important;">
    <div class="container py-3">
        <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill mb-2">Connect With Us</span>
        <h1 class="display-5 fw-bold">Contact DSTI Sierra Leone</h1>
        <p class="lead opacity-90 mb-0">Reach out to our engineering, research, and community partnerships team.</p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-5">
        <!-- Contact Information -->
        <div class="col-lg-5">
            <h4 class="fw-bold text-primary mb-3">Headquarters &amp; Innovation Lab</h4>
            <p class="text-secondary mb-4">
                Have inquiries about government tech initiatives, upcoming hackathons, or university research partnerships? Connect with our team.
            </p>

            <div class="d-flex flex-column gap-3 mb-4">
                <div class="d-flex align-items-start gap-3 p-3 bg-light rounded-3 border">
                    <i class="bi bi-geo-alt-fill text-danger fs-4"></i>
                    <div>
                        <div class="fw-bold">Physical Address</div>
                        <div class="text-muted small">Directorate of Science, Technology and Innovation<br>State House, Freetown, Sierra Leone</div>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 p-3 bg-light rounded-3 border">
                    <i class="bi bi-envelope-fill text-primary fs-4"></i>
                    <div>
                        <div class="fw-bold">Email Contacts</div>
                        <div class="text-muted small">info@dsti.gov.sl<br>innovations@dsti.gov.sl</div>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 p-3 bg-light rounded-3 border">
                    <i class="bi bi-telephone-fill text-success fs-4"></i>
                    <div>
                        <div class="fw-bold">Office Hours</div>
                        <div class="text-muted small">Monday – Friday: 8:30 AM – 5:00 PM (GMT)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="card card-dsti p-4 shadow-sm border-top-primary">
                <h4 class="fw-bold text-dark mb-2">Send Us an Inquiry</h4>
                <p class="text-muted small mb-4">We welcome inquiries from students, developers, and civic partners.</p>

                <?php if (!empty($contact_error)): ?>
                    <div class="alert alert-danger"><?= e($contact_error) ?></div>
                <?php endif; ?>

                <form method="POST" action="<?= base_url('contact.php') ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Your Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= e($name) ?>" required placeholder="Full Name">
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required placeholder="email@example.com">
                        </div>
                        <div class="col-12">
                            <label for="subject" class="form-label fw-semibold">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" value="<?= e($subject) ?>" placeholder="e.g. Hackathon Inquiry / Student Partnership">
                        </div>
                        <div class="col-12">
                            <label for="message" class="form-label fw-semibold">Message <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="message" name="message" rows="5" required placeholder="Type your message here..."><?= e($message) ?></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-dsti-primary px-4 py-2">
                                <i class="bi bi-send-fill me-2"></i>Send Message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
