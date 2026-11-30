<?php
/**
 * DSTI Management Platform - Dedicated Splash Screen Page
 * Course: Introduction to Programming
 * Student: Ibrahim Fajuru Logan Conteh (ID: 905005544)
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Destination URL after splash (default to index.php or next query param)
$redirect_url = base_url($_GET['next'] ?? 'index.php');
// Autoplay countdown in seconds (default set to 15 seconds)
$countdown = isset($_GET['auto']) ? max(1, min(60, (int)$_GET['auto'])) : 15;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Directorate of Science, Technology &amp; Innovation | Republic of Sierra Leone</title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --dsti-navy-deep: #061526;
            --dsti-navy-mid: #0c2642;
            --dsti-accent: #0284c7;
            --dsti-teal: #0f766e;
            --dsti-emerald: #10b981;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: radial-gradient(circle at 50% 35%, #0f355c 0%, #081d33 45%, #040c17 100%);
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated background mesh & particles */
        .bg-mesh {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(rgba(2, 132, 199, 0.15) 1px, transparent 1px),
                radial-gradient(rgba(16, 185, 129, 0.10) 1px, transparent 1px);
            background-size: 36px 36px, 72px 72px;
            background-position: 0 0, 18px 18px;
            pointer-events: none;
            opacity: 0.6;
        }

        /* Top Government Bar */
        .top-national-bar {
            padding: 14px 20px;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            position: relative;
            z-index: 2;
        }

        /* Main Center Splash Card */
        .splash-main-container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            position: relative;
            z-index: 2;
            flex: 1 0 auto;
        }

        .splash-card {
            max-width: 560px;
            width: 100%;
            text-align: center;
            background: rgba(12, 38, 66, 0.72);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 24px;
            padding: 48px 36px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6), 0 0 40px rgba(2, 132, 199, 0.18);
            animation: cardAppear 0.9s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        /* Glowing Emblem */
        .emblem-wrapper {
            position: relative;
            display: inline-block;
            margin-bottom: 24px;
        }

        .emblem-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 160px;
            height: 160px;
            background: radial-gradient(circle, rgba(2, 132, 199, 0.45) 0%, rgba(2, 132, 199, 0) 70%);
            border-radius: 50%;
            animation: pulseGlow 2.4s infinite ease-in-out;
        }

        .emblem-img {
            position: relative;
            z-index: 2;
            height: 96px;
            width: auto;
            filter: drop-shadow(0 12px 24px rgba(0,0,0,0.5));
            animation: floatLogo 3s ease-in-out infinite;
        }

        .splash-org-title {
            font-size: 1.65rem;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.5px;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .splash-org-sub {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 2.2px;
            color: #38bdf8;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .splash-description {
            font-size: 0.92rem;
            color: #cbd5e1;
            line-height: 1.55;
            margin-bottom: 30px;
        }

        /* Progress track */
        .progress-track {
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 14px;
            position: relative;
        }

        .progress-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #0284c7 0%, #06b6d4 50%, #10b981 100%);
            border-radius: 12px;
            transition: width 0.1s linear;
        }

        .countdown-text {
            font-size: 0.8rem;
            color: #94a3b8;
            margin-bottom: 24px;
        }

        /* Action Buttons */
        .btn-enter-portal {
            background: linear-gradient(135deg, #0284c7 0%, #0f766e 100%);
            border: none;
            color: #ffffff;
            font-weight: 700;
            padding: 12px 32px;
            border-radius: 50px;
            font-size: 0.95rem;
            box-shadow: 0 10px 20px rgba(2, 132, 199, 0.35);
            transition: all 0.25s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-enter-portal:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(2, 132, 199, 0.5);
            background: linear-gradient(135deg, #0369a1 0%, #0d9488 100%);
        }

        /* Bottom credits bar */
        .splash-footer {
            padding: 16px 20px;
            text-align: center;
            font-size: 0.8rem;
            color: #64748b;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            position: relative;
            z-index: 2;
        }

        @keyframes cardAppear {
            0% { opacity: 0; transform: translateY(24px) scale(0.96); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes pulseGlow {
            0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.4; }
            50% { transform: translate(-50%, -50%) scale(1.28); opacity: 0.75; }
        }

        @keyframes floatLogo {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
    </style>
</head>
<body>

<div class="bg-mesh"></div>

<!-- Top Government Bar -->
<div class="top-national-bar">
    <div class="d-flex align-items-center gap-2">
        <i class="bi bi-shield-check text-success"></i>
        <span class="text-light">Republic of Sierra Leone &bull; State House, Freetown</span>
    </div>
    <div class="d-none d-sm-block text-secondary">
        <span>Directorate of Science, Technology &amp; Innovation (DSTI)</span>
    </div>
</div>

<!-- Main Center Splash Container -->
<div class="splash-main-container">
    <div class="splash-card">
        
        <div class="emblem-wrapper">
            <div class="emblem-glow"></div>
            <img src="<?= base_url('assets/images/dsti_logo.png') ?>" alt="DSTI Emblem" class="emblem-img">
        </div>

        <h1 class="splash-org-title">Directorate of Science, Technology &amp; Innovation</h1>
        <div class="splash-org-sub">National Digital Ecosystem &amp; Community Portal</div>

        <p class="splash-description">
            Harnessing data science, open-source technology, and digital innovation to empower Sierra Leone’s technologists, innovators, and leaders.
        </p>

        <!-- Progress Track -->
        <div class="progress-track">
            <div id="progress-bar" class="progress-fill"></div>
        </div>

        <div class="countdown-text" id="countdown-label">
            Redirecting to the portal in <strong id="seconds-left" class="text-info"><?= $countdown ?></strong> seconds...
        </div>

        <div>
            <a href="<?= $redirect_url ?>" class="btn-enter-portal" id="btn-enter">
                <span>Enter Portal Now</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

    </div>
</div>

<!-- Bottom Academic Credits -->
<div class="splash-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div>
            &copy; <?= date('Y') ?> Directorate of Science, Technology &amp; Innovation. All rights reserved.
        </div>
        <div>
            <span>Course: <strong>Introduction to Programming</strong></span> &bull;
            <span>Author: <strong>Ibrahim Fajuru Logan Conteh</strong> (905005544)</span>
        </div>
    </div>
</div>

<script>
    // Countdown and automatic redirection script
    const totalDuration = <?= $countdown ?> * 1000;
    const redirectUrl = <?= json_encode($redirect_url) ?>;
    const progressBar = document.getElementById('progress-bar');
    const secondsLeftEl = document.getElementById('seconds-left');
    const countdownLabel = document.getElementById('countdown-label');
    const startTime = Date.now();

    function updateProgress() {
        const elapsed = Date.now() - startTime;
        const progress = Math.min(100, (elapsed / totalDuration) * 100);
        progressBar.style.width = progress + '%';

        const remainingSeconds = Math.max(0, Math.ceil((totalDuration - elapsed) / 1000));
        if (secondsLeftEl) {
            secondsLeftEl.textContent = remainingSeconds;
        }

        if (elapsed < totalDuration) {
            requestAnimationFrame(updateProgress);
        } else {
            if (countdownLabel) {
                countdownLabel.innerHTML = '<span class="text-success"><i class="bi bi-check-circle me-1"></i>Launching DSTI Portal...</span>';
            }
            window.location.href = redirectUrl;
        }
    }

    if (totalDuration > 0) {
        requestAnimationFrame(updateProgress);
    }
</script>

</body>
</html>
