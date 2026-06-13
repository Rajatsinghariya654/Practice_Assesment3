<?php
// Upgrade Modal and notification toasts
// Ensure $roster is available (passed from page context)
if (!isset($roster)) {
    $roster = isset($_SESSION['roster']) ? $_SESSION['roster'] : [];
}
?>

<!-- Modal: Core Upgrade Injection -->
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
                <form id="upgrade-form" class="needs-validation">
                    <div class="mb-3">
                        <label class="font-space mb-2 text-secondary small fw-bold">1. SELECT TARGET HERO</label>
                        <select class="form-select" id="upgrade-hero-selector" required>
                            <option value="" selected disabled>Select from active roster...</option>
                            <?php foreach ($roster as $key => $hero): ?>
                                <option value="<?php echo $hero['id']; ?>" data-key="<?php echo htmlspecialchars($key); ?>" data-is-unlocked="<?php echo $hero['unlocked'] ? '1' : '0'; ?>"><?php echo htmlspecialchars($hero['name']); ?> (Unlocked: <?php echo $hero['unlocked'] ? 'Yes' : 'No'; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="font-space mb-2 text-secondary small fw-bold">2. SELECT CORE MODULE</label>
                        <select class="form-select" id="upgrade-type-selector" required>
                            <option value="power" selected>System Efficiency / Power (+2% Increase) [1 Core]</option>
                            <option value="ability">Abilities Matrix Expansion (+5% Increase) [1 Core]</option>
                            <option value="immunity">Immunity Optimization Layer (+4% Increase) [1 Core]</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 font-space text-uppercase py-2.5 fw-bold" id="btn-trigger-gem-injection"><i class="bi bi-gem me-2 text-info"></i> INJECT CORE & UPGRADE</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Toast: Action Notification -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
    <div id="actionToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" style="display: none;">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage">
                Action completed successfully!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
</div>