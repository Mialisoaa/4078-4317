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
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Type d'opération</label>
                        <select name="type" id="typeEngine" class="form-select" onchange="checkType()" required>
                            <option value="depot">Dépôt (Simulé Automatique)</option>
                            <option value="retrait">Retrait (Simulé Automatique)</option>
                            <option value="transfert">Transfert vers un tiers</option>
                        </select>
                    </div>

                    <!-- ① Toggle : inclure les frais dans le montant (retrait) -->
                    <div class="mb-3 d-none" id="retraitBlock">
                        <div class="form-check form-switch border rounded p-3 bg-light">
                            <input class="form-check-input" type="checkbox" role="switch"
                                   name="include_fee" id="includeFeeSwitch" value="1">
                            <label class="form-check-label small" for="includeFeeSwitch">
                                <span class="fw-bold">Inclure les frais dans le montant</span><br>
                                <span class="text-muted" style="font-size:.78rem">Le montant saisi inclut déjà les frais — vous recevez <em>montant − frais</em></span>
                            </label>
                        </div>
                    </div>

                    <!-- ② Destinataire(s) — envoi simple ou multiple (transfert) -->
                    <div class="d-none" id="destBlock">
                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <label class="form-label small fw-bold text-secondary mb-0">Numéros destinataires</label>
                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick="addReceiver()">+ Ajouter</button>
                        </div>

                        <div id="receiversContainer">
                            <div class="input-group mb-2 receiver-row">
                                <span class="input-group-text bg-light text-muted small">#1</span>
                                <input type="text" name="receiver_phones[]" class="form-control font-monospace"
                                       placeholder="Ex: 0371234567" maxlength="10" oninput="updateSplitPreview()">
                            </div>
                        </div>

                        <div class="alert alert-info p-2 small mb-3 d-none" id="multiInfo">
                            <strong>Envoi multiple :</strong> Le montant sera divisé <strong>équitablement</strong>.
                            <span id="splitPreview" class="d-block mt-1 font-monospace text-primary fw-bold"></span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Montant de la transaction (Ar)</label>
                        <input type="number" name="amount" id="amountInput"
                               class="form-control font-monospace form-control-lg"
                               min="1" placeholder="Montant Ar" required oninput="updateSplitPreview()">
                        <div class="form-text text-muted" id="feeHint"></div>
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
var receiverCount = 1;

function checkType() {
    var mode        = document.getElementById('typeEngine').value;
    var destBlock   = document.getElementById('destBlock');
    var retraitBlock = document.getElementById('retraitBlock');
    var feeHint     = document.getElementById('feeHint');

    destBlock.classList.add('d-none');
    retraitBlock.classList.add('d-none');
    feeHint.textContent = '';

    // Retirer required de tous les champs destinataires
    document.querySelectorAll('#receiversContainer input').forEach(function(el) {
        el.removeAttribute('required');
    });

    if (mode === 'transfert') {
        destBlock.classList.remove('d-none');
        var first = document.querySelector('#receiversContainer input');
        if (first) first.setAttribute('required', 'required');
        updateSplitPreview();
    } else if (mode === 'retrait') {
        retraitBlock.classList.remove('d-none');
        feeHint.textContent = 'Des frais s\'appliquent selon le barème en vigueur.';
    }
}

function addReceiver() {
    receiverCount++;
    var container = document.getElementById('receiversContainer');
    var row = document.createElement('div');
    row.className = 'input-group mb-2 receiver-row';
    row.innerHTML =
        '<span class="input-group-text bg-light text-muted small">#' + receiverCount + '</span>' +
        '<input type="text" name="receiver_phones[]" class="form-control font-monospace"' +
        '       placeholder="Ex: 0381234567" maxlength="10" oninput="updateSplitPreview()">' +
        '<button type="button" class="btn btn-outline-danger btn-sm px-2" onclick="removeReceiver(this)">✕</button>';
    container.appendChild(row);
    updateSplitPreview();
    updateReceiverLabels();
}

function removeReceiver(btn) {
    if (document.querySelectorAll('.receiver-row').length > 1) {
        btn.closest('.receiver-row').remove();
        receiverCount--;
        updateReceiverLabels();
        updateSplitPreview();
    }
}

function updateReceiverLabels() {
    document.querySelectorAll('.receiver-row').forEach(function(row, i) {
        var lbl = row.querySelector('.input-group-text');
        if (lbl) lbl.textContent = '#' + (i + 1);
    });
}

function updateSplitPreview() {
    var amount  = parseFloat(document.getElementById('amountInput').value) || 0;
    var count   = document.querySelectorAll('.receiver-row').length;
    var info    = document.getElementById('multiInfo');
    var preview = document.getElementById('splitPreview');
    if (count > 1 && amount > 0) {
        info.classList.remove('d-none');
        preview.textContent = '→ ' + amount.toLocaleString('fr') + ' Ar ÷ ' + count +
            ' = ' + Math.floor(amount / count).toLocaleString('fr') + ' Ar / destinataire';
    } else {
        info.classList.add('d-none');
        if (preview) preview.textContent = '';
    }
}
</script>
<?= $this->endSection() ?>
