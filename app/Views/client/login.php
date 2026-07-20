<?= $this->extend('layout/client') ?>
<?= $this->section('content') ?>

<div class="card p-4 mt-5">
    <div class="text-center mb-4">
        <h2>💸 Mobile Money</h2>
        <p class="text-muted">Connectez-vous avec votre numéro de téléphone</p>
    </div>

    <form action="/client/login" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label">Numéro de téléphone</label>
            <input type="text" name="telephone" class="form-control form-control-lg"
                   placeholder="Ex: 0331234567" value="<?= old('telephone') ?>" required autofocus>
        </div>
        <button type="submit" class="btn btn-primary btn-lg w-100">Se connecter</button>
    </form>

    <p class="text-center text-muted mt-4 mb-0" style="font-size: 0.85rem;">
        Vous n'avez pas de compte ? Contactez un agent pour l'ouverture de votre compte.
    </p>
</div>

<?= $this->endSection() ?>
