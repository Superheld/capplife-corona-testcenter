<?= $this->extend('dashboard/baseLayout') ?>

<?= $this->section('content') ?>

    <div class="card">
        <div class="card-header">
            <h2>Datenabgleich</h2>
            <small>
                Bestätige die folgenden Eingaben und führe dann den Test durch.
            </small>
        </div>
        <div class="card-body">
            <?= form_open('','', ['identifier' => 'testConfirmProbe']); ?>

            <div class="row">
                <div class="col-sm-6">

                    <h3>Testperson</h3>

                    <p class="p">
                        <strong>
                            <?= $proband[0]->fname ?> <?= $proband[0]->lname ?>, <?= $proband[0]->birthday ?>

                            <?php if (!empty($proband[0]->passport)) : ?>
                                (<?= $proband[0]->passport ?>)
                            <?php endif; ?>
                        </strong>
                        <div class="input-group input-group-outline mb-1">
                            <?php
                            $disable = '';
                            if (empty($proband[0]->email)) :
                                $disable = 'disabled';
                                echo form_hidden('answer', $proband[0]->answer_raw);
                            endif;
                            echo form_dropdown('answer', ['PAPER' => 'Papierform', 'DIGITAL' => 'Als PDF'], [$proband[0]->answer_raw], 'class="form-control mb-2" '.$disable )
                            ?>
                        </div>

                        <div class="input-group input-group-outline mb-3">
                            <?= form_dropdown('cwa', ['FALSE' => 'Keine Übermittlung', 'PSEUDO' => 'Pseudoanonymisiert', 'TRUE' => 'Vollständige Übermittlung'], [$proband[0]->cwa_raw], ['class' => 'form-control'] ) ?>
                        </div>

                            Probe: <?= $proben_qr ?><br />

                            <?php if ($proband[0]->app_id == 'CENTER') : ?>
                                Kunde ohne App! <a href="/dashboard/testung/print/<?= session('dash_customer_qr') ?>" target="_blank" class="link-primary" type="button">QR-Code drucken</a>
                            <?php endif ?>

                            <?php if (isset($has_symptoms)) : ?>
                            <p class="font-weight-bold">Mit Symptomen</p>
                            <?php endif; ?>
                    </p>

                    <h3>Auftrag</h3>

                    <?php if (isset($booking[0])) :  ?>

                        <?php if (count($booking) > 1) : ?>
                            <div class=" alert alert-warning">
                                Achtung, der Kunde hat heute mehrere Termine, achte auf die richtige Testung!
                            </div>
                            <?php endif; ?>

                            <?php foreach ($booking AS $item) : ?>

                                <?php if (isset($booking[0])) :  ?>

                                    <p class="font-weight-lighter p-2">
                                        Termin: <?= $item->testcenter_time; ?>,
                                        Test: <?= $item->offer_key ?>
                                        <br />
                                        <strong class="text-sm">Antwort: <?= $item->result_answer ?> / CWA: <?= $item->result_cwa ?></strong>
                                    </p>

                                    <?php if (!array_key_exists($item->offer_key_raw, $offer)) : ?>
                                        <div class="alert alert-danger p-2 ">
                                            Dieses Produkt wird nicht (mehr) angeboten!
                                        </div>
                                    <?php endif; ?>

                                <?php else: ?>
                                    <p class="font-weight-lighter">Walk-In-Testung</p>
                                <?php endif; ?>

                                <?php foreach($offer AS $key => $value): ?>
                                     <div class="form-check ps-0 d-flex">
                                        <input class="form-check-input" type="radio" name="test_offer_key" value="<?= $key.'.'.$item->id ?>" id="test_offer_<?= $key.$item->id ?>" <?php if (count($booking) == 1 AND $key == $booking[0]->offer_key_raw) : ?>checked<?php endif; ?>>
                                        <label class="form-check-label flex-fill mt-1 ms-2" for="test_offer_<?= $key.$item->id ?>">
                                            <?= $value ?>
                                        </label>
                                    </div>
                                <?php endforeach ?>

                            <?php endforeach ?>

                        <?php else: ?>

                            <p class="font-weight-lighter">Walk-In-Testung</p>

                            <?php foreach($offer AS $key => $value): ?>
                            <div class="form-check ps-0 d-flex">
                                <input class="form-check-input" type="radio" name="test_offer_key" value="<?= $key ?>" id="test_offer_<?= $key ?>" required>
                                <label class="form-check-label flex-fill mt-1 ms-2" for="test_offer_<?= $key ?>">
                                    <?= $value ?>
                                </label>
                            </div>
                            <?php endforeach ?>

                        <?php endif; ?>



                </div>
                <div class="col-sm-6">

                    <h3 class="mt-3">Zahlungsvariante</h3>

                    <div class="input-group input-group-outline mb-1">
                        <?= form_dropdown('proband_payment_type', [
                                'FREE' => 'Kostenfrei',
                                '3EUR' => 'Zuzahlung 3 Euro',
                                'PAY' => 'Vollzahler'
                            ], [] , ['class' => 'form-control'] )
                        ?>
                    </div>

                    <h3 class="mt-3">Testgrund</h3>

                    <div class="input-group input-group-outline mb-1">
                        <?= form_dropdown('proband_test_reason', [
                            '1' => 'Nr. 1 - Person unter 5 Jahre',
                            '2' => 'Nr. 2 - medizinische Kontraindikation / Person die nicht geimpft werden kann',
                            '3' => 'Nr. 3 - Teilnahme klinische Studie',
                            '4' => 'Nr. 4 - Beendigung Absonderung / Freitestung',
                            '5' => 'Nr. 5 - Besuch Pflegeheim, Krankenhaus, etc.',
                            '6a' => 'Nr. 6a - Veranstaltung - Eigenbeteiligung 3,- Euro',
                            '6b.aa' => 'Nr. 6b.aa - Personenkontakt 60 Jahre - Eigenbeteiligung 3,- Euro',
                            '6b.bb' => 'Nr. 6b.bb - Personenkontakt Vorerkrankung - Eigenbeteiligung 3,- Euro',
                            '7' => 'Nr. 7 - Corona-Warn-App - Eigenbeteiligung 3,- Euro',
                            '8' => 'Nr. 8 - Leistungsberechtige u. Beschäftigte - Persönliches Budget',
                            '9' => 'Nr. 9 - Pflegeperson',
                            '10' => 'Nr. 10 – Haushaltsangehöriger einer infizierten Person',
                        ], [] , ['class' => 'form-control'] )
                        ?>
                    </div>

                    <h3>Verwendeter Test</h3>

                    <?php foreach ($tests AS $item) : ?>
                        <div class="form-check ps-0 d-flex">
                            <input class="form-check-input" type="radio" name="test_tests_id" value="<?= $item->id ?>" id="test_offer_<?= $item->id ?>" required>
                            <label class="form-check-label flex-fill mt-1 ms-2" for="test_offer_<?= $item->id ?>">
                                <?= $item->hersteller ?>, <?= $item->testname ?> (<?= $item->zulassung ?>)
                            </label>
                        </div>
                    <?php endforeach; ?>

                    <input type="submit" value="Testung bestätigen" class="btn btn-info w-100 mt-4">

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

<?= $this->endSection() ?>