<?= $this->extend('layout/client') ?>
<?= $this->section('content') ?>

<div class="card p-4">
    <h4 class="mb-3">🔁 Transfert</h4>
    <form action="/client/transfert" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label">Numéro du destinataire</label>
            <input type="text" name="telephone_destinataire" class="form-control form-control-lg"
                   value="<?= old('telephone_destinataire') ?>" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Montant à transférer (Ar)</label>
            <input type="number" step="1" min="1" name="montant" class="form-control form-control-lg"
                   value="<?= old('montant') ?>" required>
            <div class="form-text">Des frais s'appliquent selon le barème en vigueur (à votre charge).</div>
        </div>
        <button type="submit" class="btn btn-primary btn-lg w-100">Confirmer le transfert</button>
        <a href="/client/dashboard" class="btn btn-link w-100 mt-2">Annuler</a>
    </form>
</div>

<?= $this->endSection() ?>
