<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Mon Espace Portefeuille<?= $this->endSection() ?>

<?= $this->section('content') ?>

<style>
    .wallet-card {
        background: linear-gradient(135deg, #198754, #20c997);
        color: white;
        border-radius: 20px;
    }

    .operation-card,
    .history-card {
        border-radius: 18px;
    }

    .form-control,
    .form-select,
    .btn {
        border-radius: 12px;
    }

    .balance {
        letter-spacing: 1px;
    }
</style>


<div class="row g-4">


    <!-- LEFT SIDE -->

    <div class="col-lg-5">



        <!-- Balance -->

        <div class="card wallet-card shadow-sm border-0 mb-4">

            <div class="card-body p-4">


                <div class="small opacity-75 text-uppercase">
                    Solde disponible
                </div>


                <div class="display-5 fw-bold font-monospace balance">

                    <?= number_format($client['balance'], 2, ',', ' ') ?> Ar

                </div>


            </div>

        </div>





        <!-- Transaction Form -->

        <div class="card operation-card shadow-sm border-0">


            <div class="card-header bg-white fw-bold py-3">

                Effectuer une opération

            </div>



            <div class="card-body p-4">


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




                <form
                    action="<?= base_url('client-controller/transaction') ?>"
                    method="POST">


                    <?= csrf_field() ?>


                    <!-- TYPE -->


                    <label class="small fw-bold text-muted">
                        Type d'opération
                    </label>


                    <select
                        name="type"
                        id="typeEngine"
                        class="form-select mb-3"
                        onchange="checkType()"
                        required>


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





                    <!-- RETRAIT -->

                    <div id="retraitBlock" class="d-none mb-3">


                        <div class="form-check form-switch border rounded-3 p-3 bg-light">


                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="include_fee"
                                value="1"
                                id="includeFeeSwitch">


                            <label
                                class="form-check-label small"
                                for="includeFeeSwitch">


                                <strong>
                                    Inclure les frais dans le montant
                                </strong>


                                <br>


                                <span class="text-muted">

                                    Le montant saisi inclut déjà les frais.

                                </span>


                            </label>


                        </div>


                    </div>






                    <!-- TRANSFERT -->

                    <div id="destBlock" class="d-none mb-3">



                        <div class="d-flex justify-content-between align-items-center mb-2">


                            <label class="small fw-bold text-muted">

                                Destinataires

                            </label>



                            <button
                                type="button"
                                class="btn btn-sm btn-outline-primary"
                                onclick="addReceiver()">

                                + Ajouter

                            </button>


                        </div>




                        <div id="receiversContainer">


                            <div class="input-group mb-2 receiver-row">


                                <span class="input-group-text">
                                    #1
                                </span>


                                <input

                                    type="text"

                                    name="receiver_phones[]"

                                    class="form-control font-monospace"

                                    placeholder="03xxxxxxxx"

                                    maxlength="10"

                                    oninput="updateSplitPreview()">


                            </div>


                        </div>





                        <div
                            id="multiInfo"
                            class="alert alert-info small d-none">


                            <strong>
                                Transfert multiple
                            </strong>


                            <br>


                            Montant divisé équitablement.


                            <span
                                id="splitPreview"
                                class="d-block fw-bold text-primary mt-1">

                            </span>


                        </div>


                    </div>





                    <!-- AMOUNT -->


                    <label class="small fw-bold text-muted">

                        Montant

                    </label>


                    <div class="input-group mb-2">


                        <input

                            type="number"

                            name="amount"

                            id="amountInput"

                            class="form-control form-control-lg font-monospace"

                            placeholder="0"

                            min="1"

                            required

                            oninput="updateSplitPreview()">



                        <span class="input-group-text">
                            Ar
                        </span>


                    </div>



                    <div id="feeHint" class="small text-muted mb-3">

                    </div>




                    <a
                        href="<?= base_url('client-controller/transaction') ?>"class="btn btn-success w-100 py-3 fw-bold">

                        Confirmer

                </a>



                </form>


            </div>

            <div>
                <button
                    class="btn btn-success w-100 py-3 fw-bold">

                    Epargne

                </button>
            </div>


        </div>


    </div>





    <!-- RIGHT SIDE HISTORY -->


    <div class="col-lg-7">


        <div class="card history-card shadow-sm border-0 h-100">


            <div class="card-header bg-white fw-bold py-3">

                Historique des transactions

            </div>



            <div class="table-responsive">


                <table class="table table-hover align-middle mb-0">


                    <thead class="table-light">


                        <tr>

                            <th>Date</th>

                            <th>Type</th>

                            <th>Montant</th>

                            <th>Frais</th>

                            <th>Commission externe</th>

                            <th>Contact</th>

                        </tr>


                    </thead>



                    <tbody>



                        <?php if (!empty($history)): ?>


                            <?php foreach ($history as $log): ?>


                                <tr>


                                    <td class="small text-muted font-monospace">

                                        <?= esc($log['created_at']) ?>

                                    </td>



                                    <td>


                                        <span class="badge rounded-pill

<?=

                                $log['type'] == 'depot'

                                    ? 'bg-success-subtle text-success'

                                    : ($log['type'] == 'retrait'

                                        ? 'bg-danger-subtle text-danger'

                                        :

                                        'bg-primary-subtle text-primary')

?>">


                                            <?= esc($log['type']) ?>


                                        </span>


                                    </td>




                                    <td class="fw-bold font-monospace">


                                        <?= number_format($log['amount'], 0, ',', ' ') ?> Ar


                                    </td>




                                    <td class="font-monospace text-muted">

                                        <?= number_format((float)($log['fee'] ?? 0), 0, ',', ' ') ?> Ar

                                    </td>



                                    <td class="font-monospace text-muted">

                                        <?= number_format((float)($log['external_commission'] ?? 0), 0, ',', ' ') ?> Ar

                                    </td>



                                    <td class="font-monospace text-muted">


                                        <?= $log['related_phone']
                                            ?
                                            esc($log['related_phone'])
                                            :
                                            '-'
                                        ?>


                                    </td>



                                </tr>



                            <?php endforeach; ?>



                        <?php else: ?>


                            <tr>

                                <td colspan="6" class="text-center text-muted py-5">

                                    Aucune transaction enregistrée.

                                </td>

                            </tr>



                        <?php endif; ?>


                    </tbody>


                </table>


            </div>


        </div>


    </div>


</div>

<script>
    let receiverCount = 1;


    /*
        Change interface depending on operation type
    */
    function checkType() {

        const type = document.getElementById('typeEngine').value;

        const destBlock = document.getElementById('destBlock');
        const retraitBlock = document.getElementById('retraitBlock');
        const feeHint = document.getElementById('feeHint');


        // Hide everything first
        destBlock.classList.add('d-none');
        retraitBlock.classList.add('d-none');

        feeHint.textContent = "";


        // Remove required from receivers
        document.querySelectorAll('#receiversContainer input')
            .forEach(input => {
                input.removeAttribute('required');
            });



        /*
            TRANSFER
        */
        if (type === "transfert") {

            destBlock.classList.remove('d-none');


            let firstReceiver =
                document.querySelector('#receiversContainer input');


            if (firstReceiver) {
                firstReceiver.setAttribute('required', 'required');
            }


            updateSplitPreview();

        }



        /*
            WITHDRAWAL
        */
        else if (type === "retrait") {


            retraitBlock.classList.remove('d-none');


            feeHint.innerHTML =
                "Des frais seront appliqués selon le barème opérateur !!";

        }

    }





    /*
        Add another transfer receiver
    */

    function addReceiver() {


        receiverCount++;


        const container =
            document.getElementById('receiversContainer');


        const row =
            document.createElement('div');


        row.className =
            "input-group mb-2 receiver-row";



        row.innerHTML = `


        <span class="input-group-text">
            #${receiverCount}
        </span>


        <input

            type="text"

            name="receiver_phones[]"

            class="form-control font-monospace"

            placeholder="03xxxxxxxx"

            maxlength="10"

            oninput="updateSplitPreview()">


        <button

            type="button"

            class="btn btn-outline-danger"

            onclick="removeReceiver(this)">

            ✕

        </button>


    `;


        container.appendChild(row);


        updateSplitPreview();

    }





    /*
        Remove receiver
    */

    function removeReceiver(button) {


        const rows =
            document.querySelectorAll('.receiver-row');


        // Always keep one receiver
        if (rows.length > 1) {


            button
                .closest('.receiver-row')
                .remove();


            updateReceiverLabels();

            updateSplitPreview();

        }

    }





    /*
        Renumber receivers
    */

    function updateReceiverLabels() {


        document
            .querySelectorAll('.receiver-row')
            .forEach((row, index) => {


                const label =
                    row.querySelector('.input-group-text');


                if (label) {

                    label.textContent =
                        "#" + (index + 1);

                }


            });


    }





    /*
        Preview split amount
    */

    function updateSplitPreview() {


        const amount =
            parseFloat(
                document.getElementById('amountInput').value
            ) || 0;



        const receivers =
            document.querySelectorAll('.receiver-row').length;



        const info =
            document.getElementById('multiInfo');



        const preview =
            document.getElementById('splitPreview');




        if (receivers > 1 && amount > 0) {


            info.classList.remove('d-none');


            preview.textContent =

                amount.toLocaleString('fr-FR')

                +

                " Ar ÷ "

                +

                receivers

                +

                " = "

                +

                Math.floor(amount / receivers)
                .toLocaleString('fr-FR')

                +

                " Ar / destinataire";


        } else {


            info.classList.add('d-none');


            if (preview) {

                preview.textContent = "";

            }

        }

    }




    /*
        Initialize when page loads
    */

    document.addEventListener(
        'DOMContentLoaded',
        function() {

            checkType();

        });
</script>

<?= $this->endSection() ?>