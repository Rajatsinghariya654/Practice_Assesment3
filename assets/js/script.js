document.addEventListener('DOMContentLoaded', () => {
    // ========== BUY HERO (UNLOCK WITH COINS) ==========
    const buyButtons = document.querySelectorAll('.btn-buy-hero');
    buyButtons.forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            const heroKey = btn.getAttribute('data-hero-key');
            const cost = parseInt(btn.getAttribute('data-cost'));
            
            try {
                const response = await fetch(window.location.pathname, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `ajax_buy_hero_key=${encodeURIComponent(heroKey)}`
                });
                
                const data = await response.json();
                if (data.success) {
                    showToast(data.msg, 'success');
                    document.getElementById('hud-user-credits').textContent = data.new_credits;
                    btn.closest('.JSON-action-target').innerHTML = '<div class="active-roster-msg font-space text-muted small py-2 border-top text-uppercase" style="font-size:0.7rem; letter-spacing:0.5px;">YOUR HERO IS UNLOCKED</div>';
                } else {
                    showToast(data.msg, 'danger');
                }
            } catch (error) {
                showToast('Network error occurred', 'danger');
            }
        });
    });

    // ========== UPGRADE HERO (CORES INJECTION) ==========
    const upgradeForm = document.getElementById('upgrade-form');
    if (upgradeForm) {
        upgradeForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const heroSelect = document.getElementById('upgrade-hero-selector');
            const upgradeTypeSelect = document.getElementById('upgrade-type-selector');
            const selectedOption = heroSelect.options[heroSelect.selectedIndex];
            const isUnlocked = selectedOption.getAttribute('data-is-unlocked') === '1';
            
            if (!isUnlocked) {
                showToast('Target hero is locked. Unlock first.', 'warning');
                return;
            }
            
            const heroId = heroSelect.value;
            const upgradeType = upgradeTypeSelect.value;
            
            try {
                const response = await fetch(window.location.pathname, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `ajax_upgrade_hero_id=${encodeURIComponent(heroId)}&ajax_upgrade_type=${encodeURIComponent(upgradeType)}`
                });
                
                const data = await response.json();
                if (data.success) {
                    showToast(data.msg, 'success');
                    document.getElementById('hud-user-gems').textContent = data.new_gems;
                    document.getElementById('modal-live-gems-display').textContent = data.new_gems;
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('upgradeModal'));
                    if (modal) modal.hide();
                } else {
                    showToast(data.msg, 'danger');
                }
            } catch (error) {
                showToast('Network error occurred', 'danger');
            }
        });
    }


    // ========== SHOW TOAST NOTIFICATION ==========
    function showToast(message, type = 'info') {
        const toast = document.getElementById('actionToast');
        const toastMessage = document.getElementById('toastMessage');
        
        if (!toast || !toastMessage) return;
        
        toastMessage.textContent = message;
        toast.className = `toast align-items-center text-white bg-${type} border-0`;
        toast.style.display = 'block';
        
        setTimeout(() => {
            toast.style.display = 'none';
        }, 4000);
    }
});