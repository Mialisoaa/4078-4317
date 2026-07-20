<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Espace Operateur - Mobile Money</title>
    <link href="<?= base_url('css/bootstrap.min.css') ?>" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Portail Operateur</span>
        </div>
    </nav>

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
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-secondary text-white fw-bold">Configuration des Prefixes</div>
                    <div class="card-body">
                        <form action="<?= base_url('operator-controller/add-prefix') ?>" method="POST" class="input-group mb-3">
                            <input type="text" name="prefix" class="form-control" placeholder="Ex: 034" maxlength="3" required>
                            <button class="btn btn-dark" type="submit">Ajouter</button>
                        </form>
                        <div class="d-flex flex-wrap gap-2">
                            <?php if (!empty($prefixes)): foreach ($prefixes as $p): ?>
                                    <span class="badge bg-light text-dark border border-secondary p-2 fs-6">
                                        <?= esc($p['prefix']) ?>
                                    </span>
                                <?php endforeach;
                            else: ?>
                                <p class="text-muted small m-0">Aucun prefixe configure.</p>
                            <?php endif; ?>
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
                                                    <form action="<?= base_url('operator-controller/updateFee') ?>" method="POST" class="d-flex">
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
</body>

</html>