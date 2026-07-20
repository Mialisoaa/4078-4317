<?= $this->extend('layout/client') ?>
<?= $this->section('content') ?>

<div class="card solde-card p-4 mb-4">
    <p class="mb-1" style="opacity:.85;">Solde disponible</p>
    <h1 class="mb-0"><?= number_format($client['solde'], 0, ',', ' ') ?> Ar</h1>
    <p class="mb-0 mt-2" style="opacity:.85;">N° <?= esc($client['telephone']) ?></p>
</div>

<div class="row g-3">
    <div class="col-6">
        <a href="/client/depot" class="btn btn-success btn-action w-100 h-100 d-flex flex-column align-items-center justify-content-center">
            ⬇️ Dépôt
        </a>
    </div>
    <div class="col-6">
        <a href="/client/retrait" class="btn btn-warning btn-action w-100 h-100 d-flex flex-column align-items-center justify-content-center">
            ⬆️ Retrait
        </a>
    </div>
    <div class="col-6">
        <a href="/client/transfert" class="btn btn-primary btn-action w-100 h-100 d-flex flex-column align-items-center justify-content-center">
            🔁 Transfert
        </a>
    </div>
    <div class="col-6">
        <a href="/client/historique" class="btn btn-secondary btn-action w-100 h-100 d-flex flex-column align-items-center justify-content-center">
            📜 Historique
        </a>
    </div>
</div>

<?= $this->endSection() ?>
