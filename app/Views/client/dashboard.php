<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Mon Espace Portefeuille<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <!-- Action Input forms container block -->
    <div class="col-lg-5">
        <div class="card bg-dark text-white shadow-sm border-0 mb-4">
            <div class="card-body p-4">
                <h6 class="text-uppercase text-white-50 small mb-2">Solde Actuel</h6>
                <h1 class="display-6 font-monospace fw-bold text-warning mb-0">
                    <?= number_format($client['balance'], 2, ',', ' ') ?> Ar
                </h1>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-secondary text-white fw-bold py-3"> Effectuer une Opération</div>
            <div class="card-body p-4">
                
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success p-2 small"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger p-2 small"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>

                <form action="<?= base_url('client-controller/transaction') ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Type d'opération</label>
                        <select name="type" id="typeEngine" class="form-select" onchange="checkType()" required>
                            <option value="depot">Dépôt (Simulé Automatique)</option>
                            <option value="retrait">Retrait (Simulé Automatique)</option>
                            <option value="transfert">Transfert vers un tiers</option>
                        </select>
                    </div>

                    <div class="mb-3 d-none" id="destBlock">
                        <label class="form-label small fw-bold text-secondary">Numéro du destinataire</label>
                        <input type="text" name="receiver_phone" class="form-control font-monospace" placeholder="Ex: 0371234567" maxlength="10">
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Montant de la transaction (Ar)</label>
                        <input type="number" name="amount" class="form-control font-monospace form-control-lg" min="1" placeholder="Montant Ar" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-2 fw-bold text-uppercase">Confirmer et Executer</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Side History Array Block Grid view -->
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-secondary text-white fw-bold py-3"> Historique des Mouvements de Compte</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0 small">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-3">Horodatage</th>
                                <th>Nature</th>
                                <th>Montant</th>
                                <th>Frais Opérateur</th>
                                <th class="pe-3">Bénéficiaire</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($history)): foreach($history as $log): ?>
                                <tr>
                                    <td class="ps-3 text-muted font-monospace"><?= esc($log['created_at']) ?></td>
                                    <td>
                                        <span class="badge <?= $log['type'] === 'depot' ? 'bg-success' : ($log['type'] === 'retrait' ? 'bg-danger' : 'bg-primary') ?> text-uppercase">
                                            <?= esc($log['type']) ?>
                                        </span>
                                    </td>
                                    <td class="fw-bold font-monospace"><?= number_format($log['amount'], 0, ',', ' ') ?> Ar</td>
                                    <td class="text-muted font-monospace"><?= number_format($log['fee'], 0, ',', ' ') ?> Ar</td>
                                    <td class="pe-3 font-monospace text-secondary"><?= $log['related_phone'] ? esc($log['related_phone']) : '-' ?></td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-5">Aucune transaction enregistrée pour le moment.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function checkType() {
    var mode = document.getElementById('typeEngine').value;
    var block = document.getElementById('destBlock');
    var input = block.querySelector('input');
    if (mode === 'transfert') {
        block.classList.remove('d-none');
        input.setAttribute('required', 'required');
    } else {
        block.classList.add('d-none');
        input.removeAttribute('required');
        input.value = '';
    }
}
</script>
<?= $this->endSection() ?>
