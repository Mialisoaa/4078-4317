<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $this->renderSection('title') ?> - Mobile Money</title>

    <link href="<?= base_url('css/bootstrap.min.css') ?>" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f5f6f8;
        }

        main {
            flex: 1;
        }

        .navbar-brand {
            letter-spacing: .5px;
        }

        .nav-link {
            transition: .2s;
        }

        .nav-link:hover {
            opacity: .8;
        }
    </style>

</head>


<body>


    <header>

        <nav class="navbar navbar-expand-lg bg-white shadow-sm">

            <div class="container">


                <a class="navbar-brand fw-bold text-primary font-monospace"
                    href="<?= base_url('operator-controller') ?>">

                    <i class="bi bi-phone"></i>
                    Money

                </a>



                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">

                    <span class="navbar-toggler-icon"></span>

                </button>



                <div class="collapse navbar-collapse justify-content-end"
                    id="navbarNav">


                    <ul class="navbar-nav align-items-center gap-2">


                        <li class="nav-item">

                            <a class="nav-link px-3 rounded bg-primary text-white"
                                href="<?= base_url('operator-controller') ?>">

                                Opérateur

                            </a>

                        </li>



                        <li class="nav-item">

                            <a class="nav-link px-3 rounded border"
                                href="<?= base_url('client-controller') ?>">

                                Client

                            </a>

                        </li>



                        <?php if (session()->get('client_user')): ?>

                            <li class="nav-item ms-lg-2">

                                <a class="btn btn-sm btn-outline-danger px-3"
                                    href="<?= base_url('client-controller/logout') ?>">

                                    Déconnexion

                                </a>

                            </li>

                        <?php endif; ?>


                    </ul>


                </div>


            </div>

        </nav>

    </header>





    <main class="py-4">


        <div class="container">

            <?= $this->renderSection('content') ?>

        </div>


    </main>






    <footer class="bg-white border-top py-3">


        <div class="container">


            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">


                <div class="small text-muted">

                    <span class="fw-semibold text-dark">
                        © Juillet 2026
                    </span>

                    &nbsp;•&nbsp;

                    Projet Final Design

                </div>



                <div class="small font-monospace text-muted">

                    4078-4317

                </div>


            </div>


        </div>


    </footer>





    <script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>


</body>

</html>