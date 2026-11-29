<!-- ================================================================
     MODAL COMMANDER — inclus une seule fois par page
================================================================ -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-bold" id="orderModalLabel">
                        <i class="fas fa-shopping-cart me-2 text-danger"></i>Commander ce véhicule
                    </h5>
                    <p class="text-muted small mb-0" id="orderModalVehicleName"></p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <div class="modal-body">
                <div id="orderModalAlert" class="alert d-none mb-3"></div>

                <form id="orderForm" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? ($_SESSION['csrf_token'] ?? '')) ?>">
                    <input type="hidden" name="vehicle_slug" id="orderVehicleSlug">

                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Prénom <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Téléphone <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message (optionnel)</label>
                            <textarea name="message" class="form-control" rows="3"
                                      placeholder="Précisez vos questions, disponibilités..."></textarea>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary-custom" id="orderSubmitBtn">
                    <i class="fas fa-paper-plane me-2"></i>Envoyer ma demande
                </button>
            </div>

        </div>
    </div>
</div>

<script>
(function () {
    // Remplissage du modal depuis le bouton Commander
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-order');
        if (!btn) return;
        document.getElementById('orderVehicleSlug').value = btn.dataset.slug;
        document.getElementById('orderModalVehicleName').textContent = btn.dataset.name + ' — ' + btn.dataset.price;
        // Reset form + alert
        document.getElementById('orderForm').reset();
        document.getElementById('orderVehicleSlug').value = btn.dataset.slug;
        const alert = document.getElementById('orderModalAlert');
        alert.className = 'alert d-none';
        alert.textContent = '';
        const submitBtn = document.getElementById('orderSubmitBtn');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Envoyer ma demande';
    });

    // Soumission AJAX
    document.getElementById('orderSubmitBtn')?.addEventListener('click', function () {
        const form   = document.getElementById('orderForm');
        const alert  = document.getElementById('orderModalAlert');
        const btn    = this;
        const slug   = document.getElementById('orderVehicleSlug').value;

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Envoi…';

        const data = new FormData(form);

        fetch('<?= BASE_URL ?>/commander/' + slug, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: data,
        })
        .then(r => r.json())
        .then(res => {
            alert.className = 'alert ' + (res.success ? 'alert-success' : 'alert-danger');
            alert.textContent = res.message;
            alert.classList.remove('d-none');
            if (res.success) {
                btn.style.display = 'none';
                // Fermer automatiquement après 3s
                setTimeout(() => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('orderModal'));
                    if (modal) modal.hide();
                }, 3000);
            } else {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Envoyer ma demande';
            }
        })
        .catch(() => {
            alert.className = 'alert alert-danger';
            alert.textContent = 'Une erreur est survenue. Veuillez réessayer.';
            alert.classList.remove('d-none');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Envoyer ma demande';
        });
    });
})();
</script>
