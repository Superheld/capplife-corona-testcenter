<?= $this->extend('baseLayout') ?>

<?= $this->section('content') ?>


        <div class="page-header align-items-start min-vh-95">

            <div class="container my-auto">

                <div class="card z-index-0 fadeIn3 fadeInBottom">

                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                            <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Reset</h4>
                        </div>
                    </div>

                    <div class="card-body">
                    <?php foreach ($list AS $item) : ?>
                        <div class="col-md-6">

                        <a href="/verification/reset/<?= $item->email ?>/<?= $item->id ?>" class="btn btn-outline-secondary w-100">
                        <?= $item->fname ?> <?= $item->lname ?> <?= $item->street_no ?> <?= $item->city ?> (<?= $item->cnt ?> Mitglieder)
                        </a>

                        </div>
                    <?php endforeach; ?>

                        <a href="/verification/reset/<?= $item->email ?>/0" class="btn btn-outline-danger w-100">
                            Das aktuelle App-Cookie löschen.
                        </a>

                    </div>
                </div>
                <a href="/proband" class="btn btn-outline-secondary mt-4 w-md-50 w-100">Hauptmenü</a>
            </div>

        </div>

<?= $this->endSection() ?>0