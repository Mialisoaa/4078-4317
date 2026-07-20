<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Connexion Portefeuille Client<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row justify-content-center py-5">
    <div class="col-md-5">
        <div class="card shadow border-0 p-4">
            <div class="card-body text-center">
                <h3 class="fw-bold mb-2">📱 Espace Client</h3>
                <p class="text-muted small mb-4">Entrez votre numéro pour une connexion ou inscription instantanée.</p>

                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger p-2 small"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>

                <form action="<?= base_url('client-controller/auth') ?>" method="POST">
                    <div class="mb-4">
                        <input type="text" name="phone_number" class="form-control form-control-lg text-center font-monospace fs-4" placeholder="Ex: 0331234567" minlength="10" maxlength="10" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 btn-lg py-2 fw-bold">Accéder au Compte</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
