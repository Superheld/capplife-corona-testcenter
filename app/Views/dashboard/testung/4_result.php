<?= $this->extend('dashboard/baseLayout') ?>

<?= $this->section('content') ?>

    <div class="row">
        <div class="card">
            <div class="card-header">
                <h2>Testergebnis</h2>
            </div>
            <div class="card-body">

                <?= form_open(); ?>

                <div class="row">
                    <div class="col-sm-6">
                        <h3>Proband und Bestellung</h3>
                        <p>
                            <?= $testung[0]->probanden_fname ?> <?= $testung[0]->probanden_lname ?><br />
                            <strong class="text-sm">
                                Antwort: <?= $testung[0]->result_answer ?> /
                                CWA: <?= $testung[0]->result_cwa ?> /
                                Zahlung: <?= $testung[0]->proband_payment_type ?> /
                                Grund: <?= $testung[0]->proband_test_reason ?>
                            </strong>
                        </p>

                        <h3>Probe</h3>

                        <ul class="list-group list-inline">
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill">QR-Code</div>
                                <div class="d-flex"><?= $probe['qr']; ?></div>
                            </li>
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill">Probennahme</div>
                                <div class="d-flex"><?= $testung[0]->proben_time; ?></div>
                            </li>
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill">Bestellter Test</div>
                                <div class="d-flex"><?= $testung[0]->test_offer_key; ?></div>
                            </li>
                        </ul>

                    </div>
                    <div class="col-sm-6">

                        <h3>Test</h3>

                        <div class="input-group input-group-outline mb-3">
                            <?= form_dropdown(
                                'test_producer_id',
                                $tests['list'],
                                $tests['used'],
                                'class="form-control" required',
                            ); ?>
                        </div>

                        <div class="input-group input-group-outline mb-3">
                            <?= form_dropdown(
                                             'test_type_key',
                                $test_type['list'],
                                ['f'],
                                'class="form-control" id="setTest" required',
                            ); ?>
                        </div>

                        <h3>Ergebnis</h3>

                        <input type="hidden" name="identifier" value="resultCheck">

                        <div class="row">
                            <div class="col-4">
                                <input type="submit" name="result" value="Positiv" class="btn btn-danger w-100">
                            </div>
                            <div class="col-4">
                                <input type="submit" name="result" value="Fehler" class="btn btn-secondary w-100">
                            </div>
                            <div class="col-4">
                                <input type="submit" name="result" value="Negativ" class="btn btn-success w-100">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <a href="/dashboard/center/<?= session('dash_testcenter_id'); ?>" class="btn btn-outline-warning mt-3 w-100">Abbrechen</a>
                            </div>
                        </div>
                    </div>
                </div>

                <?= form_close(); ?>
            </div>
        </div>
    </div>

<?= $this->endSection() ?>