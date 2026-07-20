<?= $this->extend('layout/client') ?>
<?= $this->section('content') ?>

<div class="card p-4">
    <h4 class="mb-3">⬇️ Dépôt</h4>
    <form action="/client/depot" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label">Montant à déposer (Ar)</label>
            <input type="number" step="1" min="1" name="montant" class="form-control form-control-lg"
                   value="<?= old('montant') ?>" required autofocus>
        </div>
        <button type="submit" class="btn btn-success btn-lg w-100">Confirmer le dépôt</button>
        <a href="/client/dashboard" class="btn btn-link w-100 mt-2">Annuler</a>
    </form>
</div>

<?= $this->endSection() ?>
