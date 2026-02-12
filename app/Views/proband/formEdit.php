<?= $this->extend('baseLayout') ?>

<?= $this->section('content') // .print_r(session('errors')) ?>

        <div class="page-header align-items-start min-vh-95">

            <div class="container my-auto">

                <div class="card z-index-0 fadeIn3 fadeInBottom">
                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                            <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Persönliche Daten</h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <?= form_open('','',['identifier' => 'editProband', 'id' => $proband[0]->id]) ?>

                        <div class="row">
                            <div class="col-md-6">
                                <h3 class="h3"><?= $proband[0]->fname ?> <?= $proband[0]->lname ?></h3>
                                <p>
                                    <?= $proband[0]->birthform->toLocalizedString('dd. MMMM yyyy') ?><br />
                                    <?php if(!empty($proband[0]->passport)) : ?><?= $proband[0]->passport ?><br /><?php endif; ?>
                                    <?php if($proband[0]->is_first == '1') : ?><small class="text-muted">Hauptbenutzer</small><?php endif; ?>
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="/proband/checkin/<?= $proband[0]->user_qr ?>" class="btn btn-info w-100">Check In</a>
                            </div>
                        </div>

                        <?php if ($proband[0]->is_first == '1') : ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group input-group-outline my-3 is-filled">
                                    <label class="form-label">Straße & Nr.</label>
                                    <input type="text" name="strasse_nr" class="form-control" value="<?= set_value('strasse_no', $proband[0]->street_no); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group input-group-outline my-3 is-filled">
                                    <label class="form-label">PLZ</label>
                                    <input type="text" name="plz" class="form-control" value="<?= set_value('plz', $proband[0]->zip); ?>" required>
                                </div>
                                <div class="input-group input-group-outline my-3 is-filled">
                                    <label class="form-label">Ort</label>
                                    <input type="text" name="ort" class="form-control" value="<?= set_value('ort', $proband[0]->city); ?>" required>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group input-group-outline my-3 <?php if($proband[0]->phone) : ?>is-filled<?php endif ?>">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" name="telefon" class="form-control" value="<?= set_value('telefon', $proband[0]->phone); ?>" <?php if ($proband[0]->is_first == '1') : ?>required<?php endif; ?>>
                                </div>
                                <div class="input-group input-group-outline my-3 <?php if($proband[0]->email) : ?>is-filled<?php endif ?>">
                                    <label class="form-label">E-Mail</label>
                                    <input type="email" name="email" class="form-control" value="<?= set_value('email', $proband[0]->email); ?>" <?php if ($proband[0]->is_first == '1') : ?>required<?php endif; ?>>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group input-group-outline my-3 <?php if($proband[0]->passport) : ?>is-filled<?php endif ?>">
                                    <label class="form-label">Ausweisnummer</label>
                                    <input type="text" name="ausweis" class="form-control" value="<?= set_value('ausweis', $proband[0]->passport); ?>">
                                </div>
                                <p>
                                    <small>
                                        Hinweis: Die Angabe der Ausweisnummer hat bei Grenzübertritten den Vorteil,
                                        dass der Vorgang schneller abgewickelt werden kann. In einem solchen Fall raten
                                        wir diese zu hinterlegen.
                                    </small>
                                </p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">

                                <h5 class="font-weight-lighter mt-3">Corona Warn App</h5>
                                <p class="p">

                                </p>
                                <div class="form-check ps-0">
                                    <input class="form-check-input" type="radio" name="cwa" value="FALSE" id="cwa1" required <?php if($proband[0]->cwa == 'FALSE') : ?>checked<?php endif ?>>
                                    <label class="custom-control-label w-85 mt-1 ms-2" for="cwa1">Keine Datenübermittlung</label>
                                </div>
                                <div class="form-check ps-0">
                                    <input class="form-check-input" type="radio" name="cwa" value="PSEUDO" id="cwa2" required <?php if($proband[0]->cwa == 'PSEUDO') : ?>checked<?php endif ?>>
                                    <label class="custom-control-label w-85 mt-1 ms-2" for="cwa2">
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
                                <div class="form-check ps-0 mb-3">
                                    <input class="form-check-input" type="radio" name="cwa" value="TRUE" id="cwa3" required <?php if($proband[0]->cwa == 'TRUE') : ?>checked<?php endif ?>>
                                    <label class="custom-control-label w-85 mt-1 ms-2" for="cwa3">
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
                            <div class="col-md-6">

                                <h5 class="font-weight-lighter mt-3">Ergebnisform</h5>

                                <div class="form-check ps-0">
                                    <input class="form-check-input" type="radio" name="answer" value="DIGITAL" id="answer1" required <?php if($proband[0]->answer == 'DIGITAL') : ?>checked<?php endif ?>>
                                    <label class="custom-control-label w-85 mt-1 ms-2" for="answer1">In dieser App (inkl. E-Mail und PDF)</label>
                                </div>
                                <div class="form-check ps-0">
                                    <input class="form-check-input" type="radio" name="answer" value="PAPER" id="answer2" required <?php if($proband[0]->answer == 'PAPER') : ?>checked<?php endif ?>>
                                    <label class="custom-control-label w-85 mt-1 ms-2" for="answer2">In Papierform</label>
                                </div>

                                <input type="submit" value="Speichern" class="btn bg-gradient-info w-100 mt-3 mb-2">

                            </div>
                        </div>

                        <?= form_close(); ?>

                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="font-weight-lighter mt-3">Sonstiges</h5>

                                <?php if (is_null($userBinding)) : ?>
                                    <?php if ($proband[0]->age < 14) : ?>
                                        <?= form_open() ?>
                                        <p>
                                            <small>
                                                Kinder unter 14 Jahre können sich nur über ihre Eltern im Testcenter ausweisen.
                                                Du hast hier die Möglichkeit, deinem Kind einen Zugang einzurichten, in dem es
                                                sein Zertifikat sehen und vorzeigen kann. Sende einen Einladungscode an die aufgeführte E-Mail-Adresse,
                                                mit dem Ihr Euch <strong>auf dem Gerät des Kindes oder Schülers</strong> anmelden könnt.
                                            </small>
                                        </p>
                                        <input type="hidden" name="identifier" value="freeChild">
                                        <input type="hidden" name="id" value="<?= $proband[0]->id ?>">
                                        <input type="submit" value="Zugang senden" class="btn btn-info w-100">
                                        <?= form_close(); ?>
                                    <?php endif; ?>

                                    <?php if ($proband[0]->age >= 14 AND $proband[0]->age < 18) : ?>
                                        <?= form_open() ?>
                                        <p>
                                            <small>
                                                Jugendliche zwischen 14 und 18 können sich ohne beisein eines Erwachsenen
                                                testen lassen. Sende hiermit einen Einladungscode an die aufgeführte E-Mail-Adresse,
                                                mit dem Ihr Euch <strong>auf dem Gerät des Kindes oder Schülers</strong> anmeldet.
                                                Jugendliche müssen sich mit Personal- oder Schülerausweis identifizieren, um
                                                sich testen zu lassen.
                                            </small>
                                        </p>
                                        <input type="hidden" name="identifier" value="freeChild">
                                        <input type="hidden" name="id" value="<?= $proband[0]->id ?>">
                                        <input type="submit" value="Zugang senden" class="btn btn-info w-100">
                                        <?= form_close(); ?>

                                    <?php endif; ?>

                                    <?= form_open('', ['onSubmit' => 'return confirm("Möchtest Du Diese persönlichen Daten wirklich löschen?");']); ?>
                                    <p>
                                        <small>
                                        <?php if($proband[0]->is_first == '1') : ?>
                                            <strong>Dies ist Dein Hauptbenutzer</strong>. Wenn Du Deinen Hauptbenutzer löschst,
                                            werden auch alle anderen Haushaltsmitglieder entfernt. Die Daten werden
                                            unmittelbar entfernt und können nicht wiederhergestellt werden!
                                            Solltest Du Dein Gerät wechseln wollen, gehe zu
                                            <a href="/proband/device/manage">Geräte verwalten</a> und melde dich ab.
                                        <?php else: ?>
                                            Du kannst einzelne Haushaltsmitglieder entfernen, ohne andere Daten zu berühren.
                                            Achtung, die Daten werden umgehend gelöscht und können nicht wiederhergestellt werden!
                                        <?php endif; ?>
                                        </small>
                                    </p>
                                    <input type="hidden" name="identifier" value="deleteProband">
                                    <input type="hidden" name="id" value="<?= $proband[0]->id ?>">
                                    <input type="hidden" name="first" value="<?= $proband[0]->is_first ?>">
                                    <input type="submit" value="Daten löschen" class="btn btn-danger w-100">
                                    <?= form_close(); ?>
                                <?php endif; ?>


                            </div>
                        </div>

                    </div>
                </div>
                <a href="/proband" class="btn btn-outline-secondary mt-4 w-md-50 w-100">Hauptmenü</a>
            </div>
        </div>

<?= $this->endSection() ?>