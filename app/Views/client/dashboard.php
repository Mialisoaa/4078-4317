<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Mon Portefeuille<?= $this->endSection() ?>

<?= $this->section('content') ?>


<div class="row g-4">


    <!-- LEFT -->

    <div class="col-lg-5">


        <!-- Balance -->

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body p-4">


                <div class="text-muted small text-uppercase">
                    Solde disponible
                </div>


                <div class="display-5 fw-bold text-success mt-2 font-monospace">

                    <?= number_format($client['balance'], 2, ',', ' ') ?> Ar

                </div>


            </div>

        </div>




        <!-- Transaction -->

        <div class="card shadow-sm border-0">


            <div class="card-header bg-white fw-bold">

                Nouvelle opération

            </div>


            <div class="card-body">


                <?php if (session()->getFlashdata('success')): ?>

                    <div class="alert alert-success small">
                        <?= session()->getFlashdata('success') ?>
                    </div>

                <?php endif; ?>


                <?php if (session()->getFlashdata('error')): ?>

                    <div class="alert alert-danger small">
                        <?= session()->getFlashdata('error') ?>
                    </div>

                <?php endif; ?>



                <form action="<?= base_url('client-controller/transaction') ?>" method="POST">

                    <?= csrf_field() ?>


                    <label class="small text-muted fw-bold">
                        Type
                    </label>


                    <select
                        name="type"
                        id="typeEngine"
                        class="form-select mb-3"
                        onchange="checkType()">


                        <option value="depot">
                            Dépôt
                        </option>


                        <option value="retrait">
                            Retrait
                        </option>


                        <option value="transfert">
                            Transfert
                        </option>


                    </select>





                    <!-- Transfer -->

                    <div id="destBlock" class="d-none mb-3">


                        <label class="small text-muted fw-bold">
                            Destinataire
                        </label>


                        <div id="receiversContainer">


                            <div class="input-group mb-2 receiver-row">

                                <span class="input-group-text">
                                    #1
                                </span>

                                <input
                                    name="receiver_phones[]"
                                    class="form-control font-monospace"
                                    placeholder="03xxxxxxxx">


                            </div>


                        </div>


                        <button
                            type="button"
                            onclick="addReceiver()"
                            class="btn btn-sm btn-outline-primary">

                            + Ajouter

                        </button>


                    </div>





                    <!-- Amount -->

                    <label class="small text-muted fw-bold">

                        Montant

                    </label>


                    <div class="input-group mb-3">


                        <input
                            type="number"
                            name="amount"
                            id="amountInput"
                            class="form-control form-control-lg font-monospace"
                            placeholder="0"
                            required>


                        <span class="input-group-text">
                            Ar
                        </span>


                    </div>


                    <div id="feeHint"
                        class="small text-muted mb-3">
                    </div>



                    <button class="btn btn-success w-100 py-2 fw-bold">

                        Confirmer

                    </button>



                </form>


            </div>

        </div>


    </div>






    <!-- RIGHT -->


    <div class="col-lg-7">


        <div class="card shadow-sm border-0">


            <div class="card-header bg-white fw-bold">

                Historique

            </div>



            <div class="table-responsive">


                <table class="table table-hover align-middle mb-0">


                    <thead class="table-light">


                        <tr>

                            <th>Date</th>

                            <th>Type</th>

                            <th>Montant</th>

                            <th class="text-end">
                                Solde
                            </th>


                        </tr>


                    </thead>


                    <tbody>


                        <?php foreach ($history as $log): ?>


                            <tr>


                                <td class="small text-muted">

                                    <?= esc($log['created_at']) ?>

                                </td>


                                <td>

                                    <span class="badge rounded-pill 
<?= $log['type'] == 'depot'
                                ? 'bg-success-subtle text-success'
                                : ($log['type'] == 'retrait'
                                    ? 'bg-danger-subtle text-danger'
                                    : 'bg-primary-subtle text-primary') ?>">

                                        <?= $log['type'] ?>

                                    </span>


                                </td>



                                <td class="fw-bold font-monospace">

                                    <?= number_format($log['amount'], 0, ',', ' ') ?> Ar

                                </td>


                                <td class="text-end">

                                    <?= $log['related_phone']
                                        ? esc($log['related_phone'])
                                        : '-' ?>


                                </td>


                            </tr>


                        <?php endforeach; ?>


                    </tbody>


                </table>


            </div>


        </div>


    </div>


</div>


<?= $this->endSection() ?>