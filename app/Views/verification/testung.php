<?= $this->extend('baseLayout') ?>

<?= $this->section('content') ?>

    <main class="main-content mt-0 ">
        <div class="page-header align-items-start min-vh-95">
            <div class="container my-auto">
                <div class="card z-index-0 fadeIn3 fadeInBottom">
                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                            <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Testverifikation</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div id="results" class="carousel slide" data-bs-ride="carousel" data-bs-interval="false">

                                    <?php if (count($result) == 0) : ?>

                                        <h3>Es existiert kein Test mit dieser ID. </h3>

                                    <?php else : ?>

                                        <h3 class="mb-0"><?= $result[0]->proband_name ?></h3>
                                        <p>Geburtsdatum: <?= date_format($result[0]->proband_birthday, 'd.m.Y') ?></p>
                                        <small class="mb-2">
                                            Testhersteller: <?= $result[0]->test_producer ?> <br />
                                            Testname: <?= $result[0]->test_name ?><br />
                                            Teststelle und -nummer: <?= $result[0]->partner_name ?> - <?= $result[0]->partner_zulassung ?><br />
                                        </small>

                                        <div class="flex-column flex-fill text-center mt-3">

                                            <?= form_open() ?>

                                                <img src="/bootstrap/assets/img/dots-whg.svg" class="w-75">

                                                <h4>Bitte bestätigen Sie den Test.</h4>

                                                <input type="submit" name="agree" value="Ja, ich habe mich testen lassen" class="btn btn-success my-2 w-75">
                                                <input type="submit" name="disagree" value="Nein, ich habe mich nicht testen lassen" class="btn btn-outline-danger my-2 w-75">

                                                <h4>Testung vom <?= date_format($result[0]->testung_time, 'd.m.Y G:i') ?></h4>

                                                <?= form_hidden([
                                                    'identifier' => 'testApprove',
                                                    'testQr'     => $result[0]->order_qr,
                                                ]) ?>

                                            <?= form_close() ?>

                                        </div>

                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?= $this->endSection() ?>