<?= $this->extend('dashboard/baseLayout') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12 mb-3">
        <div class="card">
            <div class="card-header">
                <h2>Proband anlegen</h2>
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

                <div class="row">
                    <div class="col-md-6">
                        <div class="input-group input-group-outline my-3 <?php if(set_value('telefon')) : ?>is-filled<?php endif ?>">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="telefon" class="form-control" value="<?= set_value('telefon'); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group input-group-outline my-3 <?php if(set_value('email')) : ?>is-filled<?php endif ?>">
                            <label class="form-label">E-Mail</label>
                            <input type="email" name="email" class="form-control" id="email" value="<?= set_value('email'); ?>">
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
                        </div>
                        <div class="form-check ps-0 mb-3">
                            <input class="form-check-input" type="radio" name="cwa" value="TRUE" id="cwa3" required <?php if(set_value('cwa') == 'TRUE') : ?>checked<?php endif ?>>
                            <label class="custom-control-label w-85 mt-1 ms-2" for="cwa3">
                                Corona-Warn-App <strong>mit</strong> Personendaten
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6">

                        <h5 class="font-weight-lighter mt-3">Ergebnisform</h5>

                        <div class="form-check ps-0">
                            <input class="form-check-input" type="radio" name="answer" value="DIGITAL" id="mail" onclick="mailCheck()" required <?php if(set_value('answer') == 'DIGITAL') : ?>checked<?php endif ?>>
                            <label class="custom-control-label w-85 mt-1 ms-2" for="answer1">Per E-Mail</label>
                        </div>
                        <div class="form-check ps-0">
                            <input class="form-check-input" type="radio" name="answer" value="PAPER" id="paper" onclick="mailCheck()" required <?php if(set_value('answer') == 'PAPER') : ?>checked<?php endif ?>>
                            <label class="custom-control-label w-85 mt-1 ms-2" for="answer2">In Papierform</label>
                        </div>

                        <h5 class="font-weight-lighter mt-3">Einverständniserklärungen</h5>

                        <div class="form-check form-switch pe-3">
                            <input class="form-check-input mt-2" type="checkbox" name="datenschutz" id="datenschutz" required <?php if(set_value('datenschutz')) : ?>checked<?php endif ?>>
                            <label class="form-check-label" for="datenschutz">Datenschutzerklärung ausgehändigt/erläutert</label>
                        </div>

                        <div class="form-check form-switch pe-3">
                            <input class="form-check-input mt-2" type="checkbox" name="u18" id="u18" <?php if(set_value('u18')) : ?>checked<?php endif ?>>
                            <label class="form-check-label" for="u18">Einverständnis der Erziehungsberechtigten zum Test des Kindes unter 18</label>
                        </div>
                        <script>
                            var age = calcAge(document.getElementById("geburtstag").value);

                            function calcAge(dateString) {
                                var birthday = +new Date(dateString);
                                return ~~((Date.now() - birthday) / (31557600000));
                            }

                            if (age < 18) {
                                document.getElementById("u18").removeAttribute("required");
                            }


                            function mailCheck(){
                                var remember = document.getElementById('mail');
                                if (remember.checked){
                                    document.getElementById("email").setAttribute("required", "");
                                }else{
                                    document.getElementById("email").removeAttribute("required");
                                }
                            }
                        </script>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-6">
                        <a href="/dashboard/center/<?= session()->get('dash_testcenter_id'); ?>" class="btn btn-outline-warning w-100 my-2">Zurück</a>
                    </div>
                    <div class="col-md-6">
                        <input type="hidden" name="identifier" value="addProband">
                        <input type="submit" value="Speichern" class="btn bg-gradient-info w-100 my-2">
                    </div>
                </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>