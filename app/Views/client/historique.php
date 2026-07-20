<?= $this->extend('layout/client') ?>
<?= $this->section('content') ?>

<div class="card p-4">
    <h4 class="mb-3">📜 Historique des opérations</h4>

    <?php if (empty($transactions)): ?>
        <p class="text-muted mb-0">Aucune opération pour le moment.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Sens</th>
                        <th>Montant</th>
                        <th>Frais</th>
                        <th>Solde après</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($transactions as $t): ?>
                    <tr>
                        <td><?= esc(date('d/m/Y H:i', strtotime($t['created_at']))) ?></td>
                        <td>
                            <?= esc($t['type_libelle']) ?>
                            <?php if (! empty($t['contrepartie_telephone'])): ?>
                                <br><small class="text-muted"><?= $t['sens'] === 'debit' ? 'vers' : 'de' ?> <?= esc($t['contrepartie_telephone']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($t['sens'] === 'credit'): ?>
                                <span class="badge bg-success">Crédit</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Débit</span>
                            <?php endif; ?>
                        </td>
                        <td><?= number_format($t['montant'], 0, ',', ' ') ?> Ar</td>
                        <td><?= number_format($t['frais'], 0, ',', ' ') ?> Ar</td>
                        <td><?= number_format($t['solde_apres'], 0, ',', ' ') ?> Ar</td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <a href="/client/dashboard" class="btn btn-link">← Retour au tableau de bord</a>
</div>

<?= $this->endSection() ?>
