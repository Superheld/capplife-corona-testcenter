<?= $this->extend('dashboard/baseLayout') ?>

<?= $this->section('content') ?>

    <div class="row">
        <div class="card">
            <div class="card-header">
                <h2>Testergebnis</h2>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-md-6">

                        <h3>Probe</h3>

                        <ul class="list-group list-inline">
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill">Probe</div>
                                <div class="d-flex"><?= $test[0]->proben_qr; ?></div>
                            </li>
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill">Testzeitpunkt</div>
                                <div class="d-flex"><?= $test[0]->proben_time ?></div>
                            </li>
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill">Bestellung</div>
                                <div class="d-flex"><?= $test[0]->test_offer_key; ?></div>
                            </li>
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill">Mitarbeiter</div>
                                <div class="d-flex"><?= $test[0]->proben_user_id; ?></div>
                            </li>
                        </ul>

                        <h3 class="mt-3">Test</h3>

                        <ul class="list-group list-inline">
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill">Art</div>
                                <div class="d-flex"><?= $test[0]->test_type_key; ?></div>
                            </li>
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill">Ergebnis</div>
                                <div class="d-flex"><?= $test[0]->result; ?></div>
                            </li>
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill">Ergebniszeit</div>
                                <div class="d-flex"><?= $test[0]->result_time ?></div>
                            </li>
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill">Mitarbeiter</div>
                                <div class="d-flex"><?= $test[0]->result_user_id; ?></div>
                            </li>
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill">Grund</div>
                                <div class="d-flex"><?= $test[0]->proband_test_reason; ?></div>
                            </li>
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill">Zahlung</div>
                                <div class="d-flex"><?= $test[0]->proband_payment_type; ?></div>
                            </li>
                        </ul>

                    </div>
                    <div class="col-12 col-md-6">

                        <?php if ($user['partner'] == 1 OR $user['superadmin'] == 1) : ?>

                            <h3>Proband</h3>
                            <p>
                                <?= $test[0]->probanden_fname; ?> <?= $test[0]->probanden_lname; ?>, <?= $test[0]->probanden_street_no; ?>,
                                <?= $test[0]->probanden_zip; ?> <?= $test[0]->probanden_city; ?>, <?= $test[0]->probanden_birthday; ?>,
                                <?= $test[0]->probanden_passport; ?>, <?= $test[0]->probanden_email; ?>, <?= $test[0]->probanden_phone; ?>
                            </p>

                            <?php if (empty($proband->app_id)) : ?>
                                <p><strong class="text-warning">Kunde hat seinen Account gelöscht.</strong></p>
                            <?php elseif ($proband->app_id == 'CENTER') : ?>
                                <p><strong class="text-warning">Kunde ohne App!</strong></p>
                            <?php endif; ?>

                        <?php endif; ?>

                        <h3>Übermittlung</h3>
                        <ul class="list-group list-inline">
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill align-items-center">
                                    Übermittlung des Ergebnisses
                                    <?php if ($order[0]->result_answer_raw == 'PAPER' OR $order[0]->result_answer_raw == 'CWA') : ?>
                                        <i class="material-icons ms-1 icon text-info">assignment_late</i>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex"><?= $order[0]->result_answer; ?></div>
                            </li>
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill align-items-center">
                                    CWA Übermittlung
                                    <?php if ($order[0]->result_cwa_raw != 'FALSE') : ?>
                                        <i class="material-icons ms-1 icon text-info">assignment_late</i>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex"><?= $order[0]->result_cwa; ?></div>
                            </li>
                            <li class="d-flex list-group-item border-0 p-0 mb-2">
                                <div class="d-flex flex-fill">Bestätigungsstatus</div>
                                <div class="d-flex"><?= $order[0]->testung_approved; ?></div>
                            </li>
                        </ul>

                        <hr />

                    <?php if ($order[0]->testung_approved_raw == 'OPEN') : ?>
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <a href="/dashboard/testung/show/<?= $test[0]->proben_qr; ?>/approve" class="btn btn-primary w-100">Unterschrift bestätigen</a>
                            </div>
                            <div class="col-12 col-md-6">
                            <?php if (!empty($proband->app_id) AND $proband->app_id != 'CENTER') : ?>
                                <a href="/dashboard/testung/show/<?= $test[0]->proben_qr; ?>/reminder" class="btn btn-primary w-100">An Bestätigung erinnern</a>
                            <?php else: ?>
                                <button class="btn btn-outline-secondary w-100">An Bestätigung erinnern</button>
                            <?php endif; ?>
                            </div>
                        </div>
                    <?php else : ?>
                        <div class="row">
                            <div class="col-12 col-sm-4">

                                <?php if ($pdf === TRUE) : ?>
                                    <a href="/zertifikat/<?= $order[0]->order_qr; ?>/Zertifikat <?= $order[0]->proband_name; ?>.pdf" target="_blank" class="btn btn-primary w-100" >Zertifikat drucken</a>
                                <?php else : ?>
                                    <button class="btn btn-outline-secondary w-100">Zertifikat drucken</button>
                                <?php endif; ?>

                            </div>
                            <div class="col-12 col-sm-4">

                                <?php if ($pdf === TRUE AND !empty($test[0]->probanden_email)) : ?>
                                    <a href="/dashboard/testung/show/<?= $test[0]->proben_qr; ?>/email" class="btn btn-primary w-100">Zertifikat zusenden</a>
                                <?php else : ?>
                                    <button class="btn btn-outline-secondary w-100">Zertifikat zusenden</button>
                                <?php endif; ?>

                            </div>
                            <div class="col-12 col-sm-4">

                            <?php if ($diff < 600 OR $pdf === FALSE):  ?>
                                <a href="/dashboard/testung/show/<?= $test[0]->proben_qr; ?>/pdf" class="btn btn-primary w-100">Zertifikat erstellen</a>
                            <?php else : ?>
                                <button class="btn btn-outline-secondary w-100">Zertifikat erstellen</button>
                            <?php endif ?>

                            </div>
                            <small class="text-muted">
                                Wenn die Testung hier im Dashboard bestätigt oder das Zertifikat manuell erstellt wurde,
                                werden keine E-Mails an den Kunden geschickt. Dies bitte manuell anstoßen.
                            </small>
                        </div>
                    <?php endif; ?>

                        <hr />

                        <a href="/dashboard/center/<?= $order[0]->testcenter_id; ?>" class="btn btn-info w-100">Zurück</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?= $this->endSection() ?>