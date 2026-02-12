<?= $this->extend('baseLayout') ?>

<?= $this->section('content') ?>

        <div class="page-header align-items-start min-vh-95">

            <div class="container my-auto">

                <div class="card z-index-0 fadeIn3 fadeInBottom">

                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                            <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">
                                Datum und Uhrzeit wählen
                            </h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <h3>Folgende Personen werden angemeldet</h3>
                                <p>
                                <?php foreach ($probanden AS $item) : ?>
                                    <?= $item->fname ?> <?= $item->lname ?><br />
                                <?php endforeach; ?>
                                </p>
                                <h3>Adresse und Öffnungszeiten</h3>
                                <p>
                                    <?= $center->name ?><br />
                                    <?= $center->address_1 ?><br />
                                    <?= $center->address_2 ?><br />
                                    <?= $center->zip ?> <?= $center->city ?>
                                </p>
                                <?= view('dashboard/testcenter/_openingtimeSnippet'); ?>
                                <a href="/proband/booking/center" class="btn btn-secondary w-100 mt-3">Zurück</a>
                            </div>
                            <div class="col-md-6 mb-3">

                                <?= form_open('/proband/booking/confirm') ?>
                                <h3>Termin wählen</h3>

                                <?php $i=0; foreach ($slots AS $item) : $i++ ?>

                                    <div class="input-group input-group-static mb-3">
                                        <label for="<?= $item['id01'] ?>" class="ms-0"><?= $item['day']; ?>, <?= $item['datum'] ?></label>
                                        <select class="form-control" id="<?= $item['id01'] ?>" name="date[<?= $item['date'] ?>]">
                                            <option value="0">Wählen Sie einen Termin...</option>

                                            <?php foreach ($item['slots'] AS $key => $value) : ?>
                                            <option value="<?= $key ?>"><?= $key ?> Uhr</option>
                                            <?php endforeach; ?>

                                        </select>
                                    </div>

                                <?php endforeach; ?>

                                <?php if ($i != 0) : ?>
                                    <input type="hidden" name="identifier" value="dateForm">
                                    <input type="submit" value="Buchung bestätigen" class="btn btn-primary w-100 mb-2">
                                    <small>
                                        Wenn Ihr Wunschtermin nicht mehr frei ist, können Sie
                                        dieses Testcenter auch ohne Termin zu den angegebenen
                                        Öffnungszeiten besuchen und sich testen lassen. Bringen
                                        Sie bitte etwas Wartezeit und diese App mit QR-Code
                                        und ihren Ausweis zur Identifikation mit.
                                    </small>
                                <?php else: ?>
                                    <p>
                                        Dieses Testcenter können sie zu den angegebenen Öffnungszeiten
                                        spontan besuchen. Bringen Sie dazu diese App mit ihrem QR-Code
                                        und ihren Ausweis zur Identifikation mit.
                                    </p>
                                    <a href="/proband/booking/center" class="btn btn-primary w-100">Zurück</a>
                                <?php endif; ?>

                                <?= form_close() ?>

                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!isset($done)) : ?>
                    <a href="/proband" class="btn btn-outline-secondary mt-4 w-md-50 w-100">Abbrechen</a>
                <?php else : ?>
                    <a href="/proband" class="btn btn-outline-secondary mt-4 w-md-50 w-100">Hauptmenü</a>
                <?php endif ?>

            </div>
        </div>

<?= $this->endSection() ?>