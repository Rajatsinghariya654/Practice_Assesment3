<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Core connection routes loading
$absoluteDataPath = $_SERVER['DOCUMENT_ROOT'] . '/internship2026/Practice_Assignment3_UpdatedMarvel/includes/data.php';
require_once file_exists($absoluteDataPath) ? $absoluteDataPath : __DIR__ . '/../includes/data.php';

$roster = isset($_SESSION['roster']) ? $_SESSION['roster'] : (isset($roster) ? $roster : []);

$battleLog = [];
$simulationActive = false;
$selectedHeroKey = "";

// 2. Battle Simulation Matrix Engine
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['start_simulation'])) {
    $selectedHeroKey = $_POST['simulation_hero'];
    
    if (array_key_exists($selectedHeroKey, $roster) && $roster[$selectedHeroKey]['unlocked']) {
        $hero = $roster[$selectedHeroKey];
        $simulationActive = true;
        
        // Calculate dynamic threat levels scores algorithms
        $combatScore = ($hero['power'] * 0.5) + ($hero['ability_val'] * 0.3) + ($hero['immunity_val'] * 0.2);
        
        $battleLog[] = "Initializing Danger Room holographic grid sequences...";
        $battleLog[] = "Loading Sentinel threat combat drones protocols (Level Matrix: Standard).";
        $battleLog[] = "Deploying active tactical champion profile asset: " . strtoupper($hero['name']) . ".";
        
        if ($combatScore >= 75) {
            $battleLog[] = "SUCCESS: " . $hero['name'] . " absolutely dominated the wave pattern grids using '" . $hero['abilities'] . "'.";
            $battleLog[] = "System Status: Threat neutralized perfectly. Overall Performance score calculated at: " . round($combatScore) . " PTS.";
        } else {
            $battleLog[] = "WARNING: Shield systems ruptured. " . $hero['name'] . " encountered heavy system structural block strains.";
            $battleLog[] = "Simulation Terminated: Critical tactical backup protocols suggested. Score metrics: " . round($combatScore) . " PTS.";
        }
    }
}

$absoluteHeaderPath = $_SERVER['DOCUMENT_ROOT'] . '/internship2026/Practice_Assignment3_UpdatedMarvel/includes/header.php';
require_once file_exists($absoluteHeaderPath) ? $absoluteHeaderPath : __DIR__ . '/../includes/header.php';
?>

<div class="container font-jakarta py-3">
    <div class="row g-4">
        
        <div class="col-md-5">
            <div class="premium-minimal-card p-4 border rounded-4 bg-white shadow-sm">
                <div class="border-bottom pb-3 mb-4">
                    <h4 class="font-space text-dark mb-1 text-uppercase">⚡ DANGER ROOM SIMULATOR</h4>
                    <p class="text-muted small mb-0">Launch high-intensity combat field scenarios to check asset performance records.</p>
                </div>

                <form action="danger_room.php" method="POST">
                    <div class="mb-4">
                        <label class="form-label font-space small text-secondary">SELECT TARGET OPERATIONAL ASSET</label>
                        <select name="simulation_hero" class="form-select rounded-3 p-2.5" style="background: var(--bg-light-pure);" required>
                            <option value="" disabled selected>-- Select an Unlocked Hero --</option>
                            <?php foreach ($roster as $key => $hero): ?>
                                <?php if ($hero['unlocked']): ?>
                                    <option value="<?php echo htmlspecialchars($key); ?>" <?php echo ($key === $selectedHeroKey) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($hero['name']); ?> (Power: <?php echo $hero['power']; ?>%)
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" name="start_simulation" class="btn btn-upgrade-action w-100 py-3 text-uppercase font-space bg-dark">
                        <i class="bi bi-cpu-fill me-2 text-warning"></i> INITIATE COMBAT CYCLE
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-7">
            <div class="premium-minimal-card p-4 border rounded-4 bg-dark text-white h-100 d-flex flex-column" style="min-height: 350px;">
                <div class="border-bottom border-secondary pb-2 mb-3">
                    <h5 class="font-space text-warning mb-0 text-uppercase small"><i class="bi bi-terminal me-2"></i> SYSTEM TERMINAL FEED OUT</h5>
                </div>

                <div class="flex-grow-1 font-monospace small lh-lg" style="color: #38bdf8; overflow-y: auto;">
                    <?php if ($simulationActive): ?>
                        <?php foreach ($battleLog as $log): ?>
                            <div class="mb-2">
                                <span class="text-secondary">>>></span> <?php echo htmlspecialchars($log); ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-muted text-center py-5">
                            <i class="bi bi-activity d-block display-6 mb-3 text-secondary"></i>
                            Danger Room diagnostic grids idle. Standing by for champion deployment sequence metrics...
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<?php 
$absoluteFooterPath = $_SERVER['DOCUMENT_ROOT'] . '/internship2026/Practice_Assignment3_UpdatedMarvel/includes/footer.php';
require_once file_exists($absoluteFooterPath) ? $absoluteFooterPath : __DIR__ . '/../includes/footer.php';
?>