<?= $this->extend('baseLayout') ?>

<?= $this->section('content') // .print_r(session('errors')) ?>

    <main class="main-content mt-0 ">
        <div class="page-header align-items-start min-vh-100">

            <div class="container my-auto">
                <div class="row mb-3 mb-md-5 mt-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-start">
                            <a href="/">
                                <img src="/bootstrap/assets/img/logo_name_claim_w-48.png" class="w-40 w-md-30">
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card z-index-0 fadeIn3 fadeInBottom">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <?= $this->include('page/'.$page.'.php') ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if (cookie('app_id')) : ?>
                    <a href="/proband" class="btn btn-outline-secondary mt-4 w-md-50 w-100">Hauptmenü</a>
                <?php else : ?>
                    <a href="/" class="btn btn-outline-secondary mt-4 w-md-50 w-100">Hauptmenü</a>
                <?php endif ?>
            </div>
        </div>
    </main>

<?= $this->endSection() ?>