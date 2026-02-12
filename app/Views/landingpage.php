<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">

    <title>CAPPLIFE Testcenter Checkin</title>
    <meta name="keywords" content="Corona, Testcenter, Bürgertest, PCR-Test">
    <meta name="description" content="CAPPLIFE ist eine App mit der Du in jeden teilnehmenden Testcenter einchecken und Deine Testergebnisse der Bürgertests verwalten kannst.">

    <link href="/bootstrap/assets/fonts/roboto.css" rel="stylesheet" type="text/css">
    <link href="/bootstrap/assets/icons/materialdesign.css" rel="stylesheet">
    <link href="/bootstrap/assets/css/material-dashboard.css" rel="stylesheet" id="pagestyle"  />

</head>

<body class="g-sidenav-show dark-version">

<main class="main-content mt-0 " style="background-image: url('/bootstrap/assets/img/pawel-nolbert-sky-unsplash.jpg');">

    <div class="page-header align-items-start min-vh-95" >
        <span class="mask bg-gradient-dark opacity-6"></span>
        <div class="container my-auto">
            <div class="row mb-6 mb-md-8 mt-md-3">
                <div class="col-12">
                    <div class="d-flex justify-content-center">
                        <img src="/bootstrap/assets/img/logo_name_claim_w-96.png" class="w-85 w-md-65">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-8 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h3>Für Kunden</h3>
                            <p class="p text-9xl">
                                <ul class="list-group">
                                    <li class="list-group-item border-0">Einfache Verwaltung der Testergebnisse</li>
                                    <li class="list-group-item border-0">Schnelle Anmeldung am Testcenter</li>
                                    <li class="list-group-item border-0">Terminbuchungen, wenn Angeboten</li>
                                    <li class="list-group-item border-0">Eigener Zugang für Jugendliche</li>
                                </ul>
                            </p>
                            <div class="row">
                                <?php if ($hasAppId == FALSE) : ?>
                                    <div class="col-12 col-sm-6">
                                        <a href="/proband/add" class="btn btn-primary w-100">Jetzt starten</a>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <a href="/proband/device" class="btn btn-primary w-100">Bereits Kunde</a>
                                    </div>
                                <?php else : ?>
                                    <div class="col-12">
                                        <a href="/proband" class="btn btn-primary w-100">Zum Hauptmenü</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h3>Für Testcenter</h3>
                            <p class="p text-9xl">
                            <ul class="list-group">
                                <li class="list-group-item border-0">Schnelles Handling auch in Stoßzeiten</li>
                                <li class="list-group-item border-0">Übersichtliche Verwaltung der Testcenter</li>
                                <li class="list-group-item border-0">Praktischer Export</li>
                                <li class="list-group-item border-0">Automatisierte Positivmeldungen</li>
                            </ul>
                            </p>
                            <a href="mailto:partner@capplife.de" class="btn btn-primary w-100">Schreiben Sie uns</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?= view('_footer'); ?>

</main>
<?= view('messages') ?>
<script src="/bootstrap/assets/js/core/popper.min.js"></script>
<script src="/bootstrap/assets/js/core/bootstrap.min.js"></script>
<script src="/bootstrap/assets/js/plugins/perfect-scrollbar.min.js"></script>
<script src="/bootstrap/assets/js/plugins/smooth-scrollbar.min.js"></script>
<script src="/bootstrap/assets/js/material-dashboard.min.js"></script>
</body>

</html>

