<?= $this->extend('baseLayout') ?>

<?= $this->section('content') ?>

    <main class="main-content mt-0 ">
        <div class="page-header align-items-start min-vh-95">

            <div class="container my-auto">

                <div class="card z-index-0 fadeIn3 fadeInBottom">
                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                            <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Ergebnisse</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div id="results" class="carousel slide" data-bs-ride="carousel" data-bs-interval="false">

                                <?php if (count($results) == 0) : ?>

                                    <h3>Derzeit Liegen keine aktuellen Testergebnisse vor.</h3>

                                <?php else : ?>

                                    <div class="carousel-inner">

                                    <?php $i = 0; foreach ($results AS $item): $i++ ?>

                                        <div class="carousel-item <?php if ($item->order_qr == $focus) : ?>active<?php endif ?>">

                                            <h3 class="mb-0"><?= $item->fname ?> <?= $item->lname ?></h3>
                                            <p><?= $item->proband_anschrift ?></p>

                                            <div class="flex-column flex-fill text-center">

                                                <?php if ($item->testung_approved == 'OPEN') : // KEINE ANZEIGE DES ERGEBNISSES WENN KEINE BESTÄTIGUNG VORLIEGT ?>

                                                    <?= form_open('/proband/results/'.$item->order_qr) ?>
                                                    <img src="/bootstrap/assets/img/dots-whg.svg" class="w-75">

                                                    <h4>Bitte bestätigen Sie den Test.</h4>
                                                    <h4>Getestet am <?= date_format(new DateTime($item->testung_time), 'd.m.Y G:i') ?></h4>

                                                    <input type="submit" name="agree" value="Ja, ich habe mich testen lassen" class="btn btn-success my-2 w-75  z-index-2">
                                                    <input type="submit" name="disagree" value="Nein, ich habe mich nicht testen lassen" class="btn btn-outline-danger my-2 w-75 z-index-2">

                                                    <?= form_hidden([
                                                            'identifier' => 'testApprove',
                                                            'testQr'     => $item->order_qr
                                                    ]) ?>

                                                    <?= form_close() ?>

                                                <?php else : // ERGEBNIS BEI BESTÄTIGUNG ?>

                                                    <?php if ($item->result == 'NEGATIVE') : ?>
                                                        <img src="/bootstrap/assets/img/check-whg.svg" class="w-75">
                                                        <h4 class="mt-3">Negativ</h4>
                                                    <?php elseif ($item->result == 'POSITIVE') : ?>
                                                        <img src="/bootstrap/assets/img/cancel-whg.svg" class="w-75">
                                                        <h4 class="mt-3">Positiv</h4>
                                                    <?php elseif ($item->result == 'BROKEN') : ?>
                                                        <img src="/bootstrap/assets/img/minus-whg.svg" class="w-75">
                                                        <h4 class="mt-3">Ungültig</h4>
                                                    <?php else : ?>
                                                        <img src="/bootstrap/assets/img/dots-whg.svg" class="w-75">
                                                        <h4 class="mt-3">Es liegt noch kein Ergebnis vor.</h4>
                                                    <?php endif; ?>

                                                    <h4>Test vom <?= date_format(new DateTime($item->testung_time), 'd.m.Y G:i') ?></h4>
                                                    <?php if ($item->result != '') : ?>
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <a href="/zertifikat/<?= $item->order_qr; ?>/Zertifikat <?= $item->proband_name; ?>.pdf" target="_blank" class="btn btn-info w-100 z-index-2">Zertifikat öffnen</a>
                                                            </div>
                                                            <div class="col-6">
                                                                <a href="/proband/results/<?= $item->order_qr; ?>/email" class="btn btn-info w-100  z-index-2">Zertifikat senden</a>
                                                            </div>
                                                        </div>
                                                    <?php else : ?>
                                                        <a href="/proband/results/<?= $item->order_qr; ?>" class="btn btn-info w-75  z-index-2">Aktualisieren</a>
                                                    <?php endif; ?>

                                                <?php endif; ?>

                                                <p>
                                                <small>
                                                    Hersteller und Name des Tests: <?= $item->test_producer ?> <?= $item->test_name ?><br />
                                                    Teststelle und -nummer: <?= $item->partner_name ?> - <?= $item->partner_zulassung ?>
                                                </small>
                                                </p>
                                            </div>

                                        </div>

                                    <?php endforeach; ?>

                                    </div>

                                <?php if ($i >= 2) : ?>
                                    <button class="carousel-control-prev" type="button" data-bs-target="#results" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#results" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                <?php endif ?>

                                <?php endif; ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="/proband" class="btn btn-outline-secondary mt-4 w-md-50 w-100">Hauptmenü</a>
            </div>

        </div>
    </main>

<?= $this->endSection() ?>