<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$absoluteDataPath = $_SERVER['DOCUMENT_ROOT'] . '/internship2026/Practice_Assignment3_UpdatedMarvel/includes/data.php';
require_once file_exists($absoluteDataPath) ? $absoluteDataPath : __DIR__ . '/../includes/data.php';

// 1. Verify GET route variables parameters
if (!isset($_GET['id']) || !array_key_exists($_GET['id'], $_SESSION['roster'])) {
    header("Location: /internship2026/Practice_Assignment3_UpdatedMarvel/public/index.php");
    exit;
}

$heroKey = $_GET['id'];
$hero = $_SESSION['roster'][$heroKey];

// 2. Redirect back if item is locked state
if (!$hero['unlocked']) {
    header("Location: /internship2026/Practice_Assignment3_UpdatedMarvel/public/index.php");
    exit;
}

$absoluteHeaderPath = $_SERVER['DOCUMENT_ROOT'] . '/internship2026/Practice_Assignment3_UpdatedMarvel/includes/header.php';
require_once file_exists($absoluteHeaderPath) ? $absoluteHeaderPath : __DIR__ . '/../includes/header.php';
?>

<div class="container font-jakarta py-3">
    <div class="mb-4">
        <a href="/internship2026/Practice_Assignment3_UpdatedMarvel/public/index.php" class="nav-premium-link font-space text-uppercase fw-bold p-0">
            <i class="bi bi-arrow-left-circle-fill me-1"></i> Return to Champions Grid
        </a>
    </div>

    <div class="premium-minimal-card p-5 border rounded-4 bg-white shadow-sm">
        <div class="row g-5 align-items-center">

            <div class="col-lg-4 text-center border-end" style="border-color: var(--border-clean) !important;">
                <div class="p-4 rounded-4 mb-3" style="background: var(--bg-light-pure); border: 1px solid var(--border-clean);">
                    <?php
                    $imgSrc = (strpos($hero['img'], 'http://') === 0 || strpos($hero['img'], 'https://') === 0)
                        ? htmlspecialchars($hero['img'])
                        : '/internship2026/Practice_Assignment3_UpdatedMarvel/' . ltrim(htmlspecialchars($hero['img']), '/');
                    ?>
                    <img src="<?php echo $imgSrc; ?>"
                        style="width: 200px; height: 200px; object-fit: contain;"
                        alt="Profile Avatar Graphic">
                </div>
                <h3 class="font-space text-uppercase fw-bold text-dark mb-1"><?php echo htmlspecialchars($hero['name']); ?></h3>
                <span class="hero-class-badge badge-<?php echo strtolower(htmlspecialchars($hero['type'])); ?> text-uppercase px-3 py-1.5 rounded fw-bold d-inline-block mt-1">
                    <?php echo htmlspecialchars($hero['type']); ?>
                </span>
                <p class="text-muted font-space small mt-3 mb-0">ASSET SERIAL NUM: #<?php echo htmlspecialchars($hero['id']); ?></p>
            </div>

            <div class="col-lg-8">
                <h4 class="font-space text-uppercase text-dark mb-4 pb-2 border-bottom" style="border-color: var(--border-clean) !important;">
                    S.H.I.E.L.D. Tactical Dossier Log Metrics
                </h4>

                <div class="mb-4">
                    <div class="d-flex justify-content-between small mb-1 font-space fw-bold text-secondary">
                        <span>BASE COMBAT POTENCY:</span>
                        <span class="text-primary"><?php echo htmlspecialchars($hero['power']); ?>%</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 10px; background-color: var(--bg-light-pure);">
                        <div class="progress-bar bg-primary rounded-pill" style="width: <?php echo htmlspecialchars($hero['power']); ?>%"></div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between small mb-1 font-space fw-bold text-secondary">
                        <span>SPECIAL SKILL MULTIPLIER:</span>
                        <span style="color: var(--color-accent-purple);"><?php echo htmlspecialchars($hero['ability_val']); ?>%</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 10px; background-color: var(--bg-light-pure);">
                        <div class="progress-bar" style="width: <?php echo htmlspecialchars($hero['ability_val']); ?>%; background-color: var(--color-accent-purple);"></div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between small mb-1 font-space fw-bold text-secondary">
                        <span>SYSTEM IMMUNITY MODIFIER:</span>
                        <span style="color: var(--color-accent-orange);"><?php echo htmlspecialchars($hero['immunity_val']); ?>%</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 10px; background-color: var(--bg-light-pure);">
                        <div class="progress-bar" style="width: <?php echo htmlspecialchars($hero['immunity_val']); ?>%; background-color: var(--color-accent-orange);"></div>
                    </div>
                </div>

                <div class="row g-3 my-2 text-center">
                    <div class="col-6">
                        <div class="p-3 rounded-3" style="background-color: var(--bg-light-pure); border: 1px solid var(--border-clean);">
                            <span class="text-muted d-block small mb-1 font-space fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">TACTICAL ABILITIES</span>
                            <span class="fw-bold text-dark d-block text-truncate" style="font-size: 0.85rem;"><?php echo htmlspecialchars($hero['abilities']); ?></span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3" style="background-color: var(--bg-light-pure); border: 1px solid var(--border-clean);">
                            <span class="text-muted d-block small mb-1 font-space fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">IMMUNITY SHIELDS</span>
                            <span class="fw-bold text-dark d-block text-truncate" style="font-size: 0.85rem;"><?php echo htmlspecialchars($hero['immunity']); ?></span>
                        </div>
                    </div>
                </div>

                <div class="p-3 rounded-3 mt-4" style="background-color: var(--bg-light-pure); border: 1px solid var(--border-clean);">
                    <h6 class="font-space fw-bold mb-1 small text-dark text-uppercase"><i class="bi bi-terminal-box-fill me-1 text-danger"></i> Tactical Intelligence Summary:</h6>
                    <p class="font-jakarta text-secondary mb-0" style="line-height: 1.6; font-style: italic; font-size: 0.85rem;">
                        <?php echo htmlspecialchars($hero['about']); ?>
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
$absoluteFooterPath = $_SERVER['DOCUMENT_ROOT'] . '/internship2026/Practice_Assignment3_UpdatedMarvel/includes/footer.php';
require_once file_exists($absoluteFooterPath) ? $absoluteFooterPath : __DIR__ . '/../includes/footer.php';
?>