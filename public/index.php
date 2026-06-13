<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Data arrays and configuration layer inclusion
$absoluteDataPath = $_SERVER['DOCUMENT_ROOT'] . '/internship2026/Practice_Assignment3_UpdatedMarvel/includes/data.php';
require_once file_exists($absoluteDataPath) ? $absoluteDataPath : __DIR__ . '/../includes/data.php';

// 2. BACKEND TRANSACTION SYNC ENGINE (Intercepts dynamic click transactions)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_buy_hero_key'])) {
    header('Content-Type: application/json');
    $buyKey = trim($_POST['ajax_buy_hero_key']);

    if (array_key_exists($buyKey, $_SESSION['roster'])) {
        $heroCost = $_SESSION['roster'][$buyKey]['cost'];

        if (!$_SESSION['roster'][$buyKey]['unlocked'] && $_SESSION['playerCoins'] >= $heroCost) {
            $_SESSION['playerCoins'] -= $heroCost;
            $_SESSION['roster'][$buyKey]['unlocked'] = true;

            echo json_encode([
                'success' => true,
                'msg' => 'Operational asset successfully unlocked and registered to core database logs!',
                'new_credits' => number_format($_SESSION['playerCoins'])
            ]);
            exit;
        } else {
            echo json_encode(['success' => false, 'msg' => 'Insufficient coin balance margins or asset already live.']);
            exit;
        }
    }
    echo json_encode(['success' => false, 'msg' => 'Fatal Token Registry Error: Unmapped entity parameter.']);
    exit;
}

// Ensure roster state mirrors runtime session data accurately
$roster = isset($_SESSION['roster']) ? $_SESSION['roster'] : (isset($roster) ? $roster : []);

// 3. Mount Modular UI Standard Header Top Panel Framework
$absoluteHeaderPath = $_SERVER['DOCUMENT_ROOT'] . '/internship2026/Practice_Assignment3_UpdatedMarvel/includes/header.php';
require_once file_exists($absoluteHeaderPath) ? $absoluteHeaderPath : __DIR__ . '/../includes/header.php';

// 4. BACKEND HERO UPGRADE ENGINE (Cores Injection Handler)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_upgrade_hero_id'])) {
    header('Content-Type: application/json');
    $heroId = trim($_POST['ajax_upgrade_hero_id']);
    $upgradeType = trim($_POST['ajax_upgrade_type']);

    // Find hero by ID in roster
    $targetHeroKey = null;
    foreach ($_SESSION['roster'] as $key => $hero) {
        if ($hero['id'] === $heroId) {
            $targetHeroKey = $key;
            break;
        }
    }

    if ($targetHeroKey && array_key_exists($targetHeroKey, $_SESSION['roster'])) {
        $hero = $_SESSION['roster'][$targetHeroKey];

        if ($hero['unlocked'] && $_SESSION['playerGems'] >= 1) {
            $_SESSION['playerGems'] -= 1;

            // Apply upgrade based on type
            $upgradeMap = [
                'power' => 2,
                'ability' => 5,
                'immunity' => 4
            ];

            if (isset($upgradeMap[$upgradeType])) {
                $increaseAmount = $upgradeMap[$upgradeType];

                if ($upgradeType === 'power') {
                    $_SESSION['roster'][$targetHeroKey]['power'] = min(100, $_SESSION['roster'][$targetHeroKey]['power'] + $increaseAmount);
                } elseif ($upgradeType === 'ability') {
                    $_SESSION['roster'][$targetHeroKey]['ability_val'] = min(100, $_SESSION['roster'][$targetHeroKey]['ability_val'] + $increaseAmount);
                } elseif ($upgradeType === 'immunity') {
                    $_SESSION['roster'][$targetHeroKey]['immunity_val'] = min(100, $_SESSION['roster'][$targetHeroKey]['immunity_val'] + $increaseAmount);
                }

                echo json_encode([
                    'success' => true,
                    'msg' => htmlspecialchars($hero['name']) . ' upgraded successfully (+' . $increaseAmount . '% ' . $upgradeType . ')!',
                    'new_gems' => $_SESSION['playerGems']
                ]);
                exit;
            }
        } else {
            echo json_encode(['success' => false, 'msg' => 'Insufficient cores or hero is locked.']);
            exit;
        }
    }
    echo json_encode(['success' => false, 'msg' => 'Hero not found in roster.']);
    exit;
}
?>

<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-3 row-cols-xl-4 g-4 card-render-grid font-jakarta">
    <?php foreach ($roster as $key => $hero):
        $isUnlocked = $hero['unlocked'];
        $cardClass = $isUnlocked ? "card-state-active" : "card-state-locked";
    ?>
        <div class="col hero-card-column"
            data-hero-key="<?php echo htmlspecialchars($key); ?>"
            data-hero-db-id="<?php echo $hero['id']; ?>"
            data-ability-val="<?php echo $hero['ability_val']; ?>%"
            data-immunity-val="<?php echo $hero['immunity_val']; ?>%"
            data-abilities="<?php echo htmlspecialchars($hero['abilities']); ?>"
            data-immunity="<?php echo htmlspecialchars($hero['immunity']); ?>"
            data-about="<?php echo htmlspecialchars($hero['about']); ?>">

            <div class="premium-minimal-card <?php echo $cardClass; ?> h-100 position-relative p-3 shadow-sm bg-white rounded-4 border">
                <div class="card-base-content-layout d-flex flex-column h-100 justify-content-between">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="hero-class-badge badge-<?php echo strtolower($hero['type']); ?> font-space text-uppercase fw-bold small px-2 py-0.5 rounded">
                            <?php echo htmlspecialchars($hero['type']); ?>
                        </span>
                        <div class="dynamic-badge-wrapper">
                            <?php if ($isUnlocked): ?>

                                <a class="font-space small text-decoration-none gold-hover-link"
                                    href="/internship2026/Practice_Assignment3_UpdatedMarvel/pages/dossier.php?id=<?php echo htmlspecialchars($key); ?>"
                                    style="font-size: 0.75rem; font-weight: 700; display: inline-block;">
                                    STATS <span class="render-btn-power-lbl"><?php echo $hero['power']; ?>%</span>
                                </a>
                            <?php else: ?>

                                <span class="pill-badge badge-locked font-space small text-secondary bg-light border px-2 py-1 rounded" style="font-size: 0.75rem; font-weight: 700;">
                                    <i class="bi bi-lock-fill text-warning"></i> STATS <?php echo $hero['power']; ?>%
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card-image-wrapper text-center my-auto py-2">
                        <?php
                        $imgSrc = (strpos($hero['img'], 'http://') === 0 || strpos($hero['img'], 'https://') === 0)
                            ? htmlspecialchars($hero['img'])   // external URL → seedha use karo
                            : '/internship2026/Practice_Assignment3_UpdatedMarvel' . (strpos($hero['img'], '/') === 0 ? '' : '/') . htmlspecialchars($hero['img']); // local path → prefix lagao
                        ?>
                        <img src="<?php echo $imgSrc; ?>"
                            class="img-fluid premium-hero-img"
                            style="max-height: 90px; object-fit: contain;"
                            alt="<?php echo htmlspecialchars($hero['name']); ?>">
                    </div>

                    <div class="hero-text-block text-center mt-auto w-100">
                        <h5 class="hero-name-heading font-space mb-2 text-dark fw-bold text-uppercase"><?php echo htmlspecialchars($hero['name']); ?></h5>
                        <div class="JSON-action-target w-100">
                            <?php if ($isUnlocked): ?>
                                <div class="active-roster-msg font-space text-muted small py-2 border-top text-uppercase" style="font-size:0.7rem; letter-spacing:0.5px;">YOUR HERO IS UNLOCKED</div>
                            <?php else: ?>
                                <button class="btn btn-premium-light-action w-100 font-space btn-buy-hero btn-dark text-white py-2" data-hero-key="<?php echo htmlspecialchars($key); ?>" data-cost="<?php echo htmlspecialchars($hero['cost']); ?>">
                                    <span class="small">UNLOCK ASSET</span>
                                    <span class="btn-txt-val ms-2 badge bg-warning text-dark"><i class="bi bi-coin"></i> <?php echo number_format($hero['cost']); ?></span>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="card-stats-overlay-layer d-none p-2 font-jakarta h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                            <span class="font-space small text-primary fw-bold text-uppercase" style="font-size:0.7rem;"><?php echo htmlspecialchars($hero['name']); ?> METRICS</span>
                            <button class="btn-close btn-sm btn-close-overlay-view" style="font-size:0.65rem;"></button>
                        </div>

                        <div class="metric-line-container mb-2" data-metric-type="power">
                            <div class="d-flex justify-content-between small mb-1 font-space" style="font-size:0.7rem;">
                                <span class="text-secondary">POWER EFFICIENCY</span>
                                <span class="text-primary fw-bold render-overlay-pow-lbl"><?php echo $hero['power']; ?>%</span>
                            </div>
                            <div class="progress generic-track" style="height:5px;">
                                <div class="progress-bar bg-primary render-overlay-pow-bar" style="width: <?php echo $hero['power']; ?>%"></div>
                            </div>
                        </div>

                        <div class="metric-line-container mb-2" data-metric-type="ability">
                            <div class="d-flex justify-content-between small mb-1 font-space" style="font-size:0.7rem;">
                                <span class="text-secondary">ABILITY CAPACITY</span>
                                <span class="text-purple fw-bold render-overlay-abl-lbl"><?php echo $hero['ability_val']; ?>%</span>
                            </div>
                            <div class="progress generic-track" style="height:5px;">
                                <div class="progress-bar bg-info render-overlay-abl-bar" style="width: <?php echo $hero['ability_val']; ?>%"></div>
                            </div>
                        </div>

                        <div class="metric-line-container mb-3" data-metric-type="immunity">
                            <div class="d-flex justify-content-between small mb-1 font-space" style="font-size:0.7rem;">
                                <span class="text-secondary">IMMUNITY CORE</span>
                                <span class="text-orange fw-bold render-overlay-imm-lbl"><?php echo $hero['immunity_val']; ?>%</span>
                            </div>
                            <div class="progress generic-track" style="height:5px;">
                                <div class="progress-bar bg-warning render-overlay-imm-bar" style="width: <?php echo $hero['immunity_val']; ?>%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 border-top bg-light p-2 rounded architecture-desc-box mt-auto" style="font-size:0.7rem;">
                        <div class="text-muted font-space mb-1 fw-bold">ABILITIES:</div>
                        <div class="text-dark mb-2"><?php echo htmlspecialchars($hero['abilities']); ?></div>
                        <div class="text-muted font-space mb-1 fw-bold">IMMUNITY MATRIX:</div>
                        <div class="text-dark"><?php echo htmlspecialchars($hero['immunity']); ?></div>
                    </div>
                </div>

            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Dossier/inspector moved to separate page: pages/dossier.php -->

<div class="modal fade" id="upgradeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow rounded-4 border-0">
            <div class="modal-header px-4 py-3 d-flex justify-content-between align-items-center border-bottom">
                <h5 class="modal-title font-space text-dark fw-bold"><i class="bi bi-arrow-up-circle-fill text-primary me-2"></i> Core Upgrade Module</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 py-4">
                <div class="text-center mb-4 p-3 bg-light rounded-3 border">
                    <span class="font-space text-dark small fw-bold">AVAILABLE BALANCE: <span id="modal-live-gems-display" class="text-primary"><?php echo $_SESSION['playerGems']; ?></span> CORES</span>
                </div>
                <div class="mb-3">
                    <label class="font-space mb-2 text-secondary small fw-bold">1. SELECT TARGET HERO</label>
                    <select class="form-select" id="upgrade-hero-selector">
                        <option value="" selected disabled>Select from active roster...</option>
                        <?php foreach ($roster as $key => $hero): ?>
                            <option value="<?php echo $hero['id']; ?>" data-is-unlocked="<?php echo $hero['unlocked'] ? '1' : '0'; ?>"><?php echo htmlspecialchars($hero['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="font-space mb-2 text-secondary small fw-bold">2. SELECT CORE MODULE</label>
                    <select class="form-select" id="upgrade-type-selector">
                        <option value="power" selected>System Efficiency / Power (+2% Increase) [1 Core]</option>
                        <option value="ability">Abilities Matrix Expansion (+5% Increase) [1 Core]</option>
                        <option value="immunity">Immunity Optimization Layer (+4% Increase) [1 Core]</option>
                    </select>
                </div>
                <button type="button" class="btn btn-primary w-100 font-space text-uppercase py-2.5 fw-bold" id="btn-trigger-gem-injection"><i class="bi bi-gem me-2 text-info"></i> INJECT CORE & UPGRADE</button>
            </div>
        </div>
    </div>
</div>

<?php
$absoluteFooterPath = $_SERVER['DOCUMENT_ROOT'] . '/internship2026/Practice_Assignment3_UpdatedMarvel/includes/footer.php';
require_once file_exists($absoluteFooterPath) ? $absoluteFooterPath : __DIR__ . '/../includes/footer.php';
?>