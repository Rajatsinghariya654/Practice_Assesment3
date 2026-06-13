<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$absoluteDataPath = $_SERVER['DOCUMENT_ROOT'] . '/internship2026/Practice_Assignment3_UpdatedMarvel/includes/data.php';
require_once file_exists($absoluteDataPath) ? $absoluteDataPath : __DIR__ . '/../includes/data.php';

$successMessage = "";

// Form Post Request Pipeline Controller Engine
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recruit_hero'])) {
    $heroName     = trim($_POST['hero_name']);
    $heroType     = $_POST['hero_type'];
    $heroPower    = intval($_POST['hero_power']);
    $heroAbility  = intval($_POST['hero_ability']);
    $heroImmunity = intval($_POST['hero_immunity']);
    $skills       = trim($_POST['hero_skills']);
    $immunities   = trim($_POST['hero_immunities']);
    $about        = trim($_POST['hero_about']);
    $heroImage    = trim($_POST['hero_image']);   // NEW: image URL
    $heroCost     = intval($_POST['hero_cost']);  // NEW: unlock cost

    // Unique Array key index allocation maps pointers rules
    $newKey   = strtolower(str_replace(' ', '', $heroName)) . '_' . time();
    $uniqueId = '0' . (count($_SESSION['roster']) + 1);

    $newHero = [
        'id'           => $uniqueId,
        'name'         => $heroName,
        'type'         => $heroType,
        'power'        => $heroPower,
        'ability_val'  => $heroAbility,
        'immunity_val' => $heroImmunity,
        'abilities'    => empty($skills)     ? 'Standard Attacks'                                        : $skills,
        'immunity'     => empty($immunities) ? 'Basic Shielding'                                         : $immunities,
        'about'        => empty($about)      ? 'S.H.I.E.L.D. classified hero operational asset profile.' : $about,
        'img'          => empty($heroImage)  ? 'assets/images/placeholder.png'                           : $heroImage,
        'unlocked'     => false,   // CHANGED: all recruited heroes start locked
        'cost'         => $heroCost,  // CHANGED: user-defined cost
    ];

    $_SESSION['roster'][$newKey] = $newHero;
    $successMessage = "Champion asset profile successfully saved and compiled to grid database registries!";
}

$absoluteHeaderPath = $_SERVER['DOCUMENT_ROOT'] . '/internship2026/Practice_Assignment3_UpdatedMarvel/includes/header.php';
require_once file_exists($absoluteHeaderPath) ? $absoluteHeaderPath : __DIR__ . '/../includes/header.php';
?>

<div class="container py-2 font-jakarta">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="premium-minimal-card p-4 border rounded-4 bg-white shadow-sm">
                <div class="border-bottom pb-3 mb-4">
                    <h4 class="font-space text-dark mb-1 text-uppercase">⚒️ RECRUIT NEW CHAMPION</h4>
                    <p class="text-muted small mb-0">Configure database records parameters to mount active network grids assets profiles.</p>
                </div>

                <?php if (!empty($successMessage)): ?>
                    <div class="alert alert-success border-0 shadow-sm font-space mb-4" style="font-size: 0.85rem;">
                        <i class="bi bi-check-circle-fill me-2"></i> <?php echo $successMessage; ?>
                    </div>
                <?php endif; ?>

                <form action="recruit.php" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label font-space small text-secondary">CHAMPION NAME IDENTITY</label>
                            <input type="text" name="hero_name" class="form-control rounded-3" style="background: var(--bg-light-pure);" required placeholder="e.g., Captain Jodhpur">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-space small text-secondary">CLASS TYPE CATEGORY</label>
                            <select name="hero_type" class="form-select rounded-3" style="background: var(--bg-light-pure);">
                                <option value="TECH">TECH</option>
                                <option value="SCIENCE">SCIENCE</option>
                                <option value="MYSTIC">MYSTIC</option>
                                <option value="COSMIC">COSMIC</option>
                                <option value="PHYSICAL">PHYSICAL</option>
                            </select>
                        </div>

                        <div class="col-4">
                            <label class="form-label font-space small text-secondary">POWER (%)</label>
                            <input type="number" name="hero_power" min="1" max="100" value="75" class="form-control rounded-3" style="background: var(--bg-light-pure);" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label font-space small text-secondary">ABILITY (%)</label>
                            <input type="number" name="hero_ability" min="1" max="100" value="80" class="form-control rounded-3" style="background: var(--bg-light-pure);" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label font-space small text-secondary">IMMUNITY (%)</label>
                            <input type="number" name="hero_immunity" min="1" max="100" value="50" class="form-control rounded-3" style="background: var(--bg-light-pure);" required>
                        </div>

                        <!-- NEW: Image URL + Cost side by side -->
                        <div class="col-md-8">
                            <label class="form-label font-space small text-secondary">CHAMPION IMAGE URL</label>
                            <input type="url" name="hero_image" class="form-control rounded-3" style="background: var(--bg-light-pure);" placeholder="https://example.com/hero.png">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label font-space small text-secondary">UNLOCK COST (UNITS)</label>
                            <input type="number" name="hero_cost" min="0" value="5000" class="form-control rounded-3" style="background: var(--bg-light-pure);" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label font-space small text-secondary">SPECIAL SKILL ATTACKS</label>
                            <input type="text" name="hero_skills" class="form-control rounded-3" style="background: var(--bg-light-pure);" placeholder="e.g., Laser Beam, Speed Spells">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-space small text-secondary">IMMUNITY SPECIFICATIONS</label>
                            <input type="text" name="hero_immunities" class="form-control rounded-3" style="background: var(--bg-light-pure);" placeholder="e.g., Poison Resistance">
                        </div>

                        <div class="col-12">
                            <label class="form-label font-space small text-secondary">TACTICAL PROFILE REVIEWS REPORT</label>
                            <textarea name="hero_about" rows="3" class="form-control rounded-3" style="background: var(--bg-light-pure);" placeholder="Add structural operational assessment profiles metrics..."></textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" name="recruit_hero" class="btn btn-upgrade-action w-100 py-3 text-uppercase font-space">
                                <i class="bi bi-plus-circle-fill me-2"></i> DEPLOY INITIALIZATION PROFILE SEQUENCE
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$absoluteFooterPath = $_SERVER['DOCUMENT_ROOT'] . '/internship2026/Practice_Assignment3_UpdatedMarvel/includes/footer.php';
require_once file_exists($absoluteFooterPath) ? $absoluteFooterPath : __DIR__ . '/../includes/footer.php';
?>