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
                        <?= form_open() ?>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-group input-group-outline my-3 <?php if(set_value('vorname')) : ?>is-filled<?php endif ?>">
                                        <label class="form-label">Vorname</label>
                                        <input type="text" name="vorname" class="form-control" value="<?= set_value('vorname'); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group input-group-outline my-3 <?php if(set_value('nachname')) : ?>is-filled<?php endif ?>">
                                        <label class="form-label">Nachname</label>
                                        <input type="text" name="nachname" class="form-control" value="<?= set_value('nachname'); ?>" required>
                                    </div>
                                </div>
                            </div>

                            <?php if ($form['type'] == 'first') : ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="input-group input-group-outline my-3 <?php if(set_value('strasse_nr')) : ?>is-filled<?php endif ?>">
                                            <label class="form-label">Straße & Nr.</label>
                                            <input type="text" name="strasse_nr" class="form-control" value="<?= set_value('strasse_nr'); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group input-group-outline my-3 <?php if(set_value('plz')) : ?>is-filled<?php endif ?>">
                                            <label class="form-label">PLZ</label>
                                            <input type="text" name="plz" class="form-control" value="<?= set_value('plz'); ?>" required>
                                        </div>
                                        <div class="input-group input-group-outline my-3 <?php if(set_value('ort')) : ?>is-filled<?php endif ?> ">
                                            <label class="form-label">Ort</label>
                                            <input type="text" name="ort" class="form-control" value="<?= set_value('ort'); ?>" required>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-group input-group-outline my-3 <?php if(set_value('telefon')) : ?>is-filled<?php endif ?>">
                                        <label class="form-label">Phone</label>
                                        <input type="tel" name="telefon" class="form-control" value="<?= set_value('telefon'); ?>" <?php if ($form['type'] == 'first') : ?>required<?php endif; ?>>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group input-group-outline my-3 <?php if(set_value('email')) : ?>is-filled<?php endif ?>">
                                        <label class="form-label">E-Mail</label>
                                        <input type="email" name="email" class="form-control" value="<?= set_value('email'); ?>" <?php if ($form['type'] == 'first') : ?>required<?php endif; ?>>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-group input-group-outline my-3 <?php if(set_value('geburtstag')) : ?>is-filled<?php endif ?>">
                                        <label class="form-label">Geburtsdatum (im Format TT.MM.YYYY)</label>
                                        <input type="text" name="geburtstag" id="geburtstag" class="form-control" value="<?= set_value('geburtstag'); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group input-group-outline my-3 <?php if(set_value('ausweis')) : ?>is-filled<?php endif ?>">
                                        <label class="form-label">Ausweisnummer</label>
                                        <input type="text" name="ausweis" class="form-control" value="<?= set_value('ausweis'); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-md-6">

                                    <h5 class="font-weight-lighter mt-3">Corona Warn App</h5>
                                    <p class="p">

                                    </p>
                                    <div class="form-check ps-0">
                                        <input class="form-check-input" type="radio" name="cwa" value="FALSE" id="cwa1" required <?php if(set_value('cwa') == 'FALSE') : ?>checked<?php endif ?>>
                                        <label class="custom-control-label w-85 mt-1 ms-2" for="cwa1">Keine Datenübermittlung</label>
                                    </div>
                                    <div class="form-check ps-0">
                                        <input class="form-check-input" type="radio" name="cwa" value="PSEUDO" id="cwa2" required <?php if(set_value('cwa') == 'PSEUDO') : ?>checked<?php endif ?>>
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
                                        <input class="form-check-input" type="radio" name="cwa" value="TRUE" id="cwa3" required <?php if(set_value('cwa') == 'TRUE') : ?>checked<?php endif ?>>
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
                                        <input class="form-check-input" type="radio" name="answer" value="DIGITAL" id="answer1" required <?php if(set_value('answer') == 'DIGITAL') : ?>checked<?php endif ?>>
                                        <label class="custom-control-label w-85 mt-1 ms-2" for="answer1">In dieser App (inkl. E-Mail und PDF)</label>
                                    </div>
                                    <div class="form-check ps-0">
                                        <input class="form-check-input" type="radio" name="answer" value="PAPER" id="answer2" required <?php if(set_value('answer') == 'PAPER') : ?>checked<?php endif ?>>
                                        <label class="custom-control-label w-85 mt-1 ms-2" for="answer2">In Papierform</label>
                                    </div>

                                    <h5 class="font-weight-lighter mt-3">Datenschutzerklärung</h5>

                                    <div class="form-check form-switch pe-3">
                                        <input class="form-check-input mt-2" type="checkbox" name="datenschutz" id="datenschutz" required <?php if(set_value('datenschutz')) : ?>checked<?php endif ?>>
                                        <label class="form-check-label" for="datenschutz">Hiermit erklären Sie sich mit unseren <a href="/seite/datenschutz" target="_blank" class="link-primary">Datenschutzerklärung</a> einverstanden.</label>
                                    </div>

                                    <?php if ($form['type'] != 'first') : ?>
                                        <h5 class="font-weight-lighter mt-3">Einverständniserklärung bei Kindern</h5>

                                        <div class="form-check form-switch pe-3">
                                            <input class="form-check-input mt-2" type="checkbox" name="u18" id="u18" <?php if(set_value('u18')) : ?>checked<?php endif ?>>
                                            <label class="form-check-label" for="u18">
                                                Hiermit erklären wir, alle Erziehungsberechtigen, uns mit COVID-19-Testungen einverstanden. Die <a href="/seite/u18-einverstaendnis" target="_blank" class="link-primary">detaillierte Informationen</a>
                                                habe ich zur Kenntnis genommen.
                                            </label>
                                        </div>
                                        <script>
                                            var age = calcAge(document.getElementById("geburtstag").value);

                                            function calcAge(dateString) {
                                                var birthday = +new Date(dateString);
                                                return ~~((Date.now() - birthday) / (31557600000));
                                            }

                                            // TODO Extra is:
                                            if (age < 18)
                                            {
                                                document.getElementById("u18").removeAttribute("required");
                                            }

                                        </script>

                                        <h5 class="font-weight-lighter mt-3">Sonstiges</h5>

                                        <small>
                                            E-Mail-Adresse und Telefonnummer sind für alle weiteren Haushaltsmitglieder freiwillig. Kinder zwischen 14 und 18 Jahren
                                            können, wenn hier ihre Mailadresse hinterlegt ist, einen eigenen Zugang auf ihrem Mobiltelefon aktivieren und ihre Daten einsehen.
                                            Erwachsene über 18 sollten sich einen eigenen und unabhängigen Account anlegen.
                                        </small>

                                    <?php endif; ?>

                                    <hr />
                                    <input type="hidden" name="identifier" value="addProband">
                                    <input type="submit" value="Speichern" class="btn bg-gradient-info w-100 mt-2 mb-2">

                                </div>

                            </div>
                        <?= form_close() ?>
                    </div>
                </div>
                <a href="/proband" class="btn btn-outline-secondary mt-4 w-md-50 w-100">Hauptmenü</a>
            </div>
        </div>

<?= $this->endSection() ?>