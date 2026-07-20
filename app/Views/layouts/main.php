<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?> - Mobile Money</title>
    <link href="<?= base_url('css/bootstrap.min.css') ?>" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        main {
            flex: 1;
        }
    </style>
</head>
<body>

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm py-3">
            <div class="container">
                <a class="navbar-brand fw-bold font-monospace text-warning" href="#">
                    Operator
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav gap-2">
                        <li class="nav-item">
                            <a class="nav-link btn btn-sm btn-outline-light px-3 text-white" href="<?= base_url('operator-controller') ?>">
                                 Espace Opérateur  
                            </a>
                        </li>
                        <li class="nav-item pl-3 border-start border-secondary">
                            <a class="nav-link btn btn-sm btn-outline-warning px-3 text-dark fw-bold bg-warning" href="<?= base_url('client-controller') ?>">
                                 Espace Client 
                            </a>
                        </li>
                        <?php if (session()->get('client_user')): ?>
                        <li class="nav-item ms-2 pl-3 pt-1 border-start border-secondary">
                            <a class="btn btn-sm btn-danger px-3 font-monospace" href="<?= base_url('client-controller/logout') ?>">
                                Déconnexion Client
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="py-5">
        <div class="container">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <footer class="bg-dark text-white-50 py-4 mt-auto border-top border-secondary">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-md-6 text-center text-md-start small">
                    <span class="fw-bold text-white">&copy; Juillet 2026</span> &bull; Projet Final Design
                </div>
                <div class="col-md-6 text-center text-md-end font-monospace extra-small">
                    4078-4317
                </div>
            </div>
        </div>
    </footer>

    <script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
