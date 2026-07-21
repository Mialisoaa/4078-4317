<?php
/**
 * @var array $clients
 * @var array $fees
 * @var float $total_revenue
 */
?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Tableau de Bord Opérateur<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container py-4">

    <!-- ================= KPI ================= -->

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted text-uppercase">Chiffre d'affaire</small>
                    <h3 class="fw-bold text-primary mt-2">
                        <?= number_format($total_revenue, 2, ',', ' ') ?> Ar
                    </h3>
                </div>
            </div>
        </div>


        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted text-uppercase">Retraits</small>
                    <h3 class="fw-bold text-success mt-2">
                        <?= number_format($total_withdrawal_fees, 2, ',', ' ') ?> Ar
                    </h3>
                </div>
            </div>
        </div>


        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted text-uppercase">Transferts</small>
                    <h3 class="fw-bold text-info mt-2">
                        <?= number_format($total_transfer_fees, 2, ',', ' ') ?> Ar
                    </h3>
                </div>
            </div>
        </div>


        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted text-uppercase">Redistribué</small>
                    <h3 class="fw-bold text-warning mt-2">
                        <?= number_format($total_paid_out_commissions, 2, ',', ' ') ?> Ar
                    </h3>
                </div>
            </div>
        </div>

    </div>


    <div class="row g-4">


        <!-- ================= LEFT ================= -->

        <div class="col-lg-5">


            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-white fw-bold">
                    ⚙ Configuration opérateur
                </div>


                <div class="card-body">


                    <form action="<?= base_url('operator-controller/update-settings') ?>" method="POST">

                        <label class="small text-muted">
                            Taxe de routage externe
                        </label>

                        <div class="input-group mb-4">

                            <input
                                type="number"
                                step="0.1"
                                name="external_transfer_commission_pct"
                                class="form-control"
                                value="<?= esc($external_commission_pct) ?>">

                            <span class="input-group-text">%</span>

                            <button class="btn btn-primary">
                                Modifier
                            </button>

                        </div>

                    </form>



                    <hr>


                    <h6 class="fw-bold mb-3">
                        Gestion des préfixes
                    </h6>


                    <form action="<?= base_url('operator-controller/add-prefix') ?>" method="POST">

                        <div class="input-group mb-3">

                            <input
                                class="form-control"
                                name="prefix"
                                placeholder="032"
                                maxlength="3">


                            <select class="form-select" name="is_own">

                                <option value="1">
                                    Interne
                                </option>

                                <option value="0">
                                    Externe
                                </option>

                            </select>


                            <button class="btn btn-dark">
                                Ajouter
                            </button>

                        </div>

                    </form>


                    <div class="d-flex justify-content-between">

                        <div>
                            <div class="text-success fw-bold small mb-2">
                                Internes
                            </div>

                            <?php foreach ($prefixes as $p): ?>

                                <?php if ($p['is_own']): ?>

                                    <span class="badge rounded-pill bg-success-subtle text-success border">
                                        <?= $p['prefix'] ?>
                                    </span>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </div>



                        <div>

                            <div class="text-danger fw-bold small mb-2">
                                Externes
                            </div>

                            <?php foreach ($prefixes as $p): ?>

                                <?php if (!$p['is_own']): ?>

                                    <span class="badge rounded-pill bg-danger-subtle text-danger border">
                                        <?= $p['prefix'] ?>
                                    </span>

                                <?php endif; ?>

                            <?php endforeach; ?>


                        </div>

                    </div>


                </div>

            </div>





            <!-- FEES -->

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white fw-bold">
                    Barèmes de frais
                </div>


                <div class="card-body p-0">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th>Type</th>
                                <th>Tranche</th>
                                <th>Frais</th>
                                <th></th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php foreach ($fees as $f): ?>

                                <tr>

                                    <form action="<?= base_url('operator-controller/update-fee') ?>" method="POST">

                                        <input type="hidden" name="id" value="<?= $f['id'] ?>">


                                        <td class="fw-semibold">
                                            <?= $f['type'] ?>
                                        </td>


                                        <td>
                                            <?= number_format($f['min_amount']) ?>
                                            -
                                            <?= number_format($f['max_amount']) ?>
                                        </td>


                                        <td>

                                            <input
                                                name="fee"
                                                class="form-control form-control-sm"
                                                style="width:90px"
                                                value="<?= $f['fee'] ?>">

                                        </td>


                                        <td>

                                            <button class="btn btn-sm btn-success">
                                                ✓
                                            </button>

                                        </td>


                                    </form>

                                </tr>

                            <?php endforeach; ?>


                        </tbody>

                    </table>

                </div>

            </div>


        </div>





        <!-- ================= RIGHT ================= -->

        <div class="col-lg-7">


            <div class="card shadow-sm border-0">


                <div class="card-header bg-white fw-bold">

                    Comptes clients

                </div>


                <div class="card-body p-0">


                    <table class="table table-hover mb-0">


                        <thead class="table-light">

                            <tr>

                                <th>ID</th>

                                <th>Téléphone</th>

                                <th class="text-end">
                                    Solde
                                </th>

                            </tr>

                        </thead>



                        <tbody>


                            <?php foreach ($clients as $c): ?>


                                <tr>

                                    <td>
                                        #<?= $c['id'] ?>
                                    </td>


                                    <td class="font-monospace">
                                        <?= $c['phone_number'] ?>
                                    </td>


                                    <td class="text-end fw-bold text-success">

                                        <?= number_format($c['balance'], 2, ',', ' ') ?> Ar

                                    </td>


                                </tr>


                            <?php endforeach; ?>


                        </tbody>


                    </table>


                </div>


            </div>


        </div>


    </div>

</div>


<script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>


<?= $this->endSection() ?>