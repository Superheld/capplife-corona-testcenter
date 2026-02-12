<?= $this->extend('baseLayout') ?>

<?= $this->section('content') ?>

    <div class="page-header align-items-start min-vh-95">
        <div class="container my-auto">
            <div class="card z-index-0 fadeIn3 fadeInBottom">

                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">

                    <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                        <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Willkommen!</h4>
                    </div>

                </div>

                <div class="card-body">

                    <div class="row mb-3">
                        <?php foreach ($proband['list'] AS $item) : ?>
                        <div class="col-md-6">
                            <a class="h6 btn btn-outline-secondary btn-sm w-100" href="/proband/edit/<?= $item->id ?>"><?= $item->fname; ?> <?= $item->lname; ?></a>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="row mb-3">
                        <hr />
                        <?php if (is_null($userBinding)) : ?>
                            <h3>Checkin und Ergebnis</h3>
                            <small>Melde Dich spontan beim Testcenter oder hinterlege einen fixen Termin. </small>
                        <?php else : ?>
                            <h3>Ergebnis</h3>
                            <small>Hier kannst Du das letzte Ergebnis einsehen und das Zertifikat öffnen. </small>
                        <?php endif; ?>
                    </div>

                    <div class="row mb-3">

                        <div class="col-md-6">
                            <?php if ($hasResults === TRUE) : ?>
                                <a href="/proband/results" class="btn bg-gradient-info w-100 my-2">
                                    Aktuelle Testergebnisse
                                </a>
                            <?php else : ?>
                                <button class="btn btn-outline-info w-100 my-2" onclick="window.location.reload(true)">
                                    Keine aktuellen Ergebnisse oder Tests vorhanden.<br />Jetzt aktualisieren.
                                </button>
                            <?php endif ?>
                        </div>

                        <?php if (is_null($userBinding) OR $proband['age'] >= 14) :  ?>
                        <div class="col-md-6">
                            <a href="/proband/checkin" class="btn bg-gradient-info w-100 my-2">
                                Check In
                            </a>
                        </div>
                        <?php endif ?>

                        <?php if (is_null($userBinding)) : ?>
                        <div class="col-md-6">
                            <a href="/proband/booking" class="btn bg-gradient-info w-100 my-2">
                                Termine verwalten
                            </a>
                        </div>
                        <?php endif; ?>

                    </div>

                    <div class="row mb-3">
                        <hr />
                        <h3>Persönliche Daten</h3>
                        <?php if (is_null($userBinding)) : ?>
                            <small>Bearbeite Deine Daten.</small>
                        <?php endif; ?>
                    </div>

                    <div class="row mb-3">

                        <?php if (is_null($userBinding)) : ?>
                            <div class="col-md-6">
                                <a href="/proband/add" class="btn bg-gradient-info w-100 my-2">
                                    Haushaltsmitglied hinzufügen
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="col-md-6">
                            <a href="/proband/device/manage" class="btn bg-gradient-info w-100 my-2">
                                Geräte verwalten
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

<?= $this->endSection() ?>