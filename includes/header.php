<?php require_once __DIR__ . '/data.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marvel Arena Dashboard</title>
    <link class="fav-icon" rel="icon" type="image/png" href="/internship2026/Practice_Assignment3_UpdatedMarvel/assets/images/marvel.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/internship2026/Practice_Assignment3_UpdatedMarvel/assets/css/style.css">
</head>

<body>

    <div class="container my-5 layout-wrapper">
        <header class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 modern-navbar p-3 shadow">
            <div class="header-left-wrapper d-flex flex-wrap gap-2 align-items-center">

                <div class="brand-logo-frame">
                    <a href="/internship2026/Practice_Assignment3_UpdatedMarvel/public/index.php">
                        <img src="/internship2026/Practice_Assignment3_UpdatedMarvel/assets/images/marvelstudio.png" alt="Marvel Studios" class="header-brand-img">
                    </a>
                </div>

                <a href="/internship2026/Practice_Assignment3_UpdatedMarvel/public/index.php" class="nav-premium-link font-jakarta fw-bold text-uppercase px-2 ms-2">🏠 Arena</a>
                <a href="/internship2026/Practice_Assignment3_UpdatedMarvel/pages/recruit.php" class="nav-premium-link font-jakarta fw-bold text-uppercase px-2">⚒️ Recruit</a>
                <a href="/internship2026/Practice_Assignment3_UpdatedMarvel/pages/danger_room.php" class="nav-premium-link font-space text-uppercase fw-bold">
                    <i class="bi bi-lightning-fill text-warning"></i> Danger Room
                </a>

                <button class="btn btn-upgrade-action d-inline-flex align-items-center justify-content-center shadow-none py-2 px-4 ms-3" data-bs-toggle="modal" data-bs-target="#upgradeModal" style="height: 48px; font-size: 0.8rem; letter-spacing: 0.5px; gap: 8px;">
                    <i class="bi bi-arrow-up-circle-fill"></i> UPGRADE YOUR HEROES
                </button>
            </div>

            <div class="navbar-player-hud d-flex flex-wrap gap-2 gap-md-3 align-items-center mt-3 mt-md-0">
                <div class="hud-tag profile-tag">
                    <span class="tag-lbl"><i class="bi bi-person-badge-fill me-1"></i> AGENT</span>
                    <span class="tag-val"><?php echo $_SESSION['playerName']; ?></span>
                </div>
                <div class="hud-tag credits-tag">
                    <span class="tag-lbl"><i class="bi bi-coin gold-icon me-1"></i> CREDITS</span>
                    <span class="tag-val font-space" id="hud-user-credits"><?php echo number_format($_SESSION['playerCoins']); ?></span>
                </div>
                <div class="hud-tag cores-tag">
                    <span class="tag-lbl"><i class="bi bi-gem cyan-icon me-1"></i> CORES</span>
                    <span class="tag-val font-space" id="hud-user-gems"><?php echo $_SESSION['playerGems']; ?></span>
                </div>

            </div>
        </header>
        <main>