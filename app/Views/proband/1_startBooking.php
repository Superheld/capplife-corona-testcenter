<?= $this->extend('baseLayout') ?>

<?= $this->section('content') ?>

    <div class="page-header align-items-start min-vh-95">
        <div class="container my-auto">
            <div class="card z-index-0 fadeIn3 fadeInBottom">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                        <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">
                            Terminbuchungen
                        </h4>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <h3>Gebuchte Termine</h3>
                            <ul class="list-group">
                            <?php $i=0; foreach($orders AS $item) : $i++ ?>
                                <li class="list-group-item d-flex border-0 px-0 py-1 m-0">
                                    <p class="flex-fill mb-1">
                                        <strong><?= date_format($item->testcenter_time, 'd.m.Y G:i'); ?> - <?= $item->fname; ?> <?= $item->lname; ?></strong><br />
                                        <span class="text-sm"><?= $offers[$item->offer_key]; ?>, <?= $item->name; ?>, <?= $item->address_1; ?>, <?= $item->city; ?></span>
                                    </p>
                                    <?=
                                    form_open('/proband/booking').
                                    form_hidden([
                                        'identifier' => 'delBooking',
                                        'id'         => $item->id,
                                    ]).
                                    form_submit([
                                        'value'  => 'X',
                                        'class' => 'form-control btn btn-sm btn-secondary mt-2'
                                    ]).
                                    form_close();
                                    ?>
                                </li>
                            <?php endforeach; ?>
                            </ul>

                            <?php if ($i == 0) : ?>
                                <small>
                                    Es liegen derzeit keine Termine für die kommenden sieben Tage vor. Wähle die zu
                                    testende Person und die gewünschte Testart. Im Anschluss kann in einer
                                    Liste mit Testzentren, die Terminbuchungen anbieten, ein nahegelegenes Zentrum gewählt
                                    werden. Im letzten Schritt werden die offenen Termine des gewählten Testcenters angezeigt.
                                </small>
                            <?php endif; ?>

                        </div>
                        <div class="col-md-6 mb-3">
                            <h3>Neue Termine</h3>

                            <?= form_open('/proband/booking/center', ['class' => 'mt-3']) ?>

                            <?php $i=0; foreach ($haushalt AS $item) : $i++; ?>

                                <h5 class="bg-secondary p-2 rounded-3 mb-3" data-bs-toggle="collapse" href="#collapse-<?= $item->id ?>" role="button" aria-expanded="false" aria-controls="collapse-<?= $item->id ?>">
                                    <?= $item->fname ?> <?= $item->lname ?>
                                </h5>

                                <div class="collapse <?php if ($i == 1) : ?>show<?php endif ?>" id="collapse-<?= $item->id ?>">

                                    <div class="input-group input-group-outline mb-3">
                                        <?= form_dropdown(
                                            'offerType['.$item->id.']',
                                            $offer['list'],
                                            $offer['selected'],
                                            'class="form-control  input-group-outline" required',
                                        ); ?>
                                        <span class="input-group-text material-icons me-2" id="basic-addon1">
                                            search
                                        </span>
                                    </div>

                                    <small>Ergebnisform</small>

                                    <div class="form-check ps-0">
                                        <input class="form-check-input" type="radio" name="answer[<?= $item->id ?>]" value="PAPER" id="answer2-<?= $item->id ?>" <?php if ($item->answer == 'PAPER') : ?>checked<?php endif ?>>
                                        <label class="custom-control-label mt-1 ms-2" for="answer2-<?= $item->id ?>">In Papierform</label>
                                    </div>
                                    <div class="form-check ps-0">
                                        <input class="form-check-input" type="radio" name="answer[<?= $item->id ?>]" value="DIGITAL" id="answer1-<?= $item->id ?>" <?php if ($item->answer == 'DIGITAL') : ?>checked<?php endif ?>>
                                        <label class="custom-control-label mt-1 ms-2" for="answer1-<?= $item->id ?>">Elektronisch (E-Mail mit PDF und unsere App)</label>
                                    </div>

                                    <small>Datenübermittlung an die Corona Warn App?</small>

                                    <div class="form-check ps-0">
                                        <input class="form-check-input" type="radio" name="cwa[<?= $item->id ?>]" value="FALSE" id="cwa1-<?= $item->id ?>" <?php if ($item->cwa == 'FALSE') : ?>checked<?php endif ?>>
                                        <label class="custom-control-label mt-1 ms-2" for="cwa1-<?= $item->id ?>">Keine Datenübermittlung</label>
                                    </div>
                                    <div class="form-check ps-0">
                                        <input class="form-check-input" type="radio" name="cwa[<?= $item->id ?>]" value="PSEUDO" id="cwa2-<?= $item->id ?>" <?php if ($item->cwa == 'PSEUDO') : ?>checked<?php endif ?>>
                                        <label class="custom-control-label mt-1 ms-2" for="cwa2-<?= $item->id ?>">
                                            Corona-Warn-App <strong>ohne</strong> Personendaten
                                        </label>
                                        <p>
                                        <small>
                                            Hiermit erkläre ich mein Einverständnis zum Übermitteln meines Testergebnisses und meines pseudonymen
                                            Codes an das Serversystem des RKI, damit ich mein Testergebnis mit der Corona-Warn-App abrufen kann.
                                            <strong>Das Testergebnis in der App kann hierbei nicht als namentlicher Testnachweis verwendet werden.</strong>
                                            Mir wurden Hinweise zum Datenschutz ausgehändigt.
                                        </small>
                                        </p>
                                    </div>
                                    <div class="form-check mb-3 ps-0">
                                        <input class="form-check-input" type="radio" name="cwa[<?= $item->id ?>]" value="TRUE" id="cwa3-<?= $item->id ?>" <?php if ($item->cwa == 'TRUE') : ?>checked<?php endif ?>>
                                        <label class="custom-control-label mt-1 ms-2" for="cwa3-<?= $item->id ?>">
                                            Corona-Warn-App <strong>mit</strong> Personendaten
                                        </label>
                                        <p>
                                            <small>
                                                Hiermit erkläre ich mein Einverständnis zum Übermitteln des Testergebnisses und meines pseudonymen Codes
                                                an das Serversystem des RKI, damit ich mein Testergebnis mit der Corona-Warn-App abrufen kann. Ich willige
                                                außerdem in die Übermittlung meines Namens und Geburtsdatums an die App ein, <strong>damit mein Testergebnis in
                                                    der App als namentlicher Testnachweis angezeigt werden kann</strong>. Mir wurden Hinweise zum Datenschutz
                                                ausgehändigt.
                                            </small>
                                        </p>
                                    </div>

                                </div>

                            <?php endforeach; ?>

                            <hr class="mt-4" />
                            <input type="submit" class="btn btn-info w-100 mb-0" value="Weiter">

                            <?= form_close(); ?>
                        </div>
                    </div>
                </div>
            </div>
            <a href="/proband" class="btn btn-outline-secondary mt-4 w-md-50 w-100">Hauptmenü</a>
        </div>
    </div>

<?= $this->endSection() ?>