<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Tableau de Bord Opérateur<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mb-5">
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card text-white bg-success h-100">
                <div class="card-body">
                    <h6 class="card-title text-uppercase text-white-50">Gains sur Retraits</h6>
                    <h2 class="card-text"><?= number_format($total_withdrawal_fees, 2, ',', ' ') ?> Ar</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-info h-100">
                <div class="card-body">
                    <h6 class="card-title text-uppercase text-white-50">Gains sur Transferts</h6>
                    <h2 class="card-text"><?= number_format($total_transfer_fees, 2, ',', ' ') ?> Ar</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-primary h-100">
                <div class="card-body">
                    <h6 class="card-title text-uppercase text-white-50">Chiffre d'Affaire Total</h6>
                    <h2 class="card-text"><?= number_format($total_revenue, 2, ',', ' ') ?> Ar</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4 pt-4">
            <div class="card text-white bg-warning h-100">
                <div class="card-body">
                    <h6 class="card-title text-uppercase text-dark-50 text-dark">Commissions Redistribuées</h6>
                    <h2 class="card-text text-dark"><?= number_format($total_paid_out_commissions, 2, ',', ' ') ?> Ar</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card mb-4 shadow-sm">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-dark text-white fw-bold">Taxe de Routage Inter-Opérateur</div>
                    <div class="card-body">
                        <form action="<?= base_url('operator-controller/update-settings') ?>" method="POST">
                            <label class="form-label small text-muted">Surplus en commission (%) pour transferts externes</label>
                            <div class="input-group">
                                <input type="number" name="external_transfer_commission_pct" step="0.1" class="form-control font-monospace" value="<?= esc($external_commission_pct) ?>" required>
                                <span class="input-group-text">%</span>
                                <button class="btn btn-primary" type="submit">Mettre à jour</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card-header bg-secondary text-white fw-bold">Configuration des Réseaux Opérateurs</div>
                <div class="card-body">

                    <form action="<?= base_url('operator-controller/add-prefix') ?>" method="POST" class="mb-4">
                        <div class="row g-2">
                            <div class="col-md-5">
                                <input type="text" name="prefix" class="form-control" placeholder="Ex: 032" maxlength="3" required>
                            </div>
                            <div class="col-md-5">
                                <select name="is_own" class="form-select" required>
                                    <option value="1">Interne</option>
                                    <option value="0">Autre</option>
                                </select>
                            </div>
                            <div class="col-md-3 p-3">
                                <button class="btn btn-dark w-100" type="submit">Add</button>
                            </div>
                        </div>
                    </form>

                    <h6 class="fw-bold text-success mb-2">Nos Préfixes :</h6>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <?php
                        $ownFound = false;
                        if (!empty($prefixes)): foreach ($prefixes as $p):
                                if ($p['is_own'] == 1): $ownFound = true;
                        ?>
                                    <span class="badge bg-success p-2 fs-6 font-monospace"><?= esc($p['prefix']) ?></span>
                        <?php
                                endif;
                            endforeach;
                        endif;
                        if (!$ownFound): echo '<p class="text-muted small m-0">Aucun préfixe interne configuré.</p>';
                        endif;
                        ?>
                    </div>

                    <h6 class="fw-bold text-danger mb-2">Autres :</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <?php
                        $extFound = false;
                        if (!empty($prefixes)): foreach ($prefixes as $p):
                                if ($p['is_own'] == 0): $extFound = true;
                        ?>
                                    <span class="badge bg-danger p-2 fs-6 font-monospace"><?= esc($p['prefix']) ?></span>
                        <?php
                                endif;
                            endforeach;
                        endif;
                        if (!$extFound): echo '<p class="text-muted small m-0">Aucun préfixe externe configuré.</p>';
                        endif;
                        ?>
                    </div>

                </div>
            </div>


            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white fw-bold">Baremes de Frais Operateur</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Type</th>
                                    <th>Tranche (Ar)</th>
                                    <th>Frais</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($fees)): foreach ($fees as $f): ?>
                                        <tr>
                                            <td class="text-capitalize fw-semibold"><?= esc($f['type']) ?></td>
                                            <td class="small"><?= number_format($f['min_amount']) ?> - <?= number_format($f['max_amount']) ?></td>
                                            <td>
                                                <form action="<?= base_url('operator-controller/update-fee') ?>" method="POST" class="d-flex">
                                                    <input type="hidden" name="id" value="<?= $f['id'] ?>">
                                                    <input type="number" name="fee" class="form-control form-control-sm me-1" value="<?= esc($f['fee']) ?>" style="width: 80px;" required>
                                                    <button type="submit" class="btn btn-sm btn-success">save</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach;
                                else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Aucun bareme defini.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-secondary text-white fw-bold">Situation Globale des Comptes Clients</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Numero de Telephone</th>
                                    <th class="text-end">Solde Disponible</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($clients)): foreach ($clients as $c): ?>
                                        <tr>
                                            <td>#<?= esc($c['id']) ?></td>
                                            <td class="font-monospace fw-bold"><?= esc($c['phone_number']) ?></td>
                                            <td class="text-end text-success fw-semibold"><?= number_format($c['balance'], 2, ',', ' ') ?> Ar</td>
                                        </tr>
                                    <?php endforeach;
                                else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Aucun compte actif trouve</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>

<?= $this->endSection() ?>