<?= $this->extend('layout/client') ?>
<?= $this->section('content') ?>

<div class="card p-4">
    <h4 class="mb-3">⬆️ Retrait</h4>
    <form action="/client/retrait" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label">Montant à retirer (Ar)</label>
            <input type="number" step="1" min="1" name="montant" class="form-control form-control-lg"
                   value="<?= old('montant') ?>" required autofocus>
            <div class="form-text">Des frais s'appliquent selon le barème en vigueur.</div>
        </div>
        <button type="submit" class="btn btn-warning btn-lg w-100">Confirmer le retrait</button>
        <a href="/client/dashboard" class="btn btn-link w-100 mt-2">Annuler</a>
    </form>
</div>

<?= $this->endSection() ?>
