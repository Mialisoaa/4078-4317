<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Connexion Portefeuille Client<?= $this->endSection() ?>

<?= $this->section('content') ?>

<style>
    .login-wrapper {
        min-height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .login-card {
        animation: slideUp .6s ease forwards;
        border-radius: 20px;
        backdrop-filter: blur(10px);
    }

    .wallet-icon {
        width: 70px;
        height: 70px;
        margin: auto;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        background: #e8f5e9;
        animation: pulse 2s infinite;
    }

    .phone-input {
        border-radius: 14px;
        transition: .3s;
    }

    .phone-input:focus {
        transform: translateY(-2px);
        box-shadow: 0 0 0 .25rem rgba(25, 135, 84, .15);
    }

    .login-btn {
        border-radius: 14px;
        transition: .3s;
    }

    .login-btn:hover {
        transform: translateY(-3px);
    }


    .circle {
        position: absolute;
        border-radius: 50%;
        opacity: .15;
        z-index: -1;
    }

    .circle.one {
        width: 250px;
        height: 250px;
        background: #198754;
        top: 10%;
        left: 5%;
        animation: float 5s infinite;
    }

    .circle.two {
        width: 180px;
        height: 180px;
        background: #0d6efd;
        bottom: 10%;
        right: 5%;
        animation: float 6s infinite reverse;
    }


    @keyframes slideUp {

        from {
            opacity: 0;
            transform: translateY(40px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }

    }


    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.08);
        }

    }


    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-20px);
        }

    }
</style>


<div class="login-wrapper">


    <div class="circle one"></div>
    <div class="circle two"></div>



    <div class="col-md-5 col-lg-4">


        <div class="card login-card shadow-lg border-0">


            <div class="card-body p-5 text-center">


                <div class="wallet-icon mb-4">

                    💳

                </div>



                <h3 class="fw-bold mb-2">
                    Espace Client
                </h3>


                <p class="text-muted small mb-4">

                    Accédez à votre portefeuille mobile money avec votre numéro de téléphone.

                </p>




                <?php if (session()->getFlashdata('error')): ?>

                    <div class="alert alert-danger small rounded-3">

                        <?= session()->getFlashdata('error') ?>

                    </div>

                <?php endif; ?>





                <form action="<?= base_url('client-controller/auth') ?>" method="POST">


                    <?= csrf_field() ?>


                    <div class="mb-4">


                        <input
                            type="text"
                            name="phone_number"
                            class="form-control form-control-lg text-center font-monospace fs-5 phone-input"
                            placeholder="033 12 345 67"
                            maxlength="10"
                            minlength="10"
                            required>


                    </div>



                    <button
                        class="btn btn-success btn-lg w-100 py-3 fw-bold login-btn">

                        Se connecter

                    </button>


                </form>



            </div>


        </div>


    </div>


</div>


<?= $this->endSection() ?>