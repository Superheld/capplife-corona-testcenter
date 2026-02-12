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
        <meta name="description" content="CAPPLIFE ist eine App mit der Du in jeden teilnehmenden Testcenter einchecken und die Testergebnise der Bürgertests verwalten kannst.">

        <link href="/bootstrap/assets/fonts/roboto.css" rel="stylesheet" type="text/css">
        <link href="/bootstrap/assets/icons/materialdesign.css" rel="stylesheet">
        <link href="/bootstrap/assets/css/material-dashboard.css" rel="stylesheet" id="pagestyle"  />

    </head>

    <body class="g-sidenav-show dark-version">

    <main class="main-content mt-0 ">

        <?= $this->renderSection('content') ?>

        <?= view('_footer'); ?>

    </main>

    <?= view('messages') ?>

    <!--   Core JS Files   -->
    <script src="/bootstrap/assets/js/core/popper.min.js"></script>
    <script src="/bootstrap/assets/js/core/bootstrap.min.js"></script>

    <script src="/bootstrap/assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="/bootstrap/assets/js/plugins/smooth-scrollbar.min.js"></script>

    <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
    <script src="/bootstrap/assets/js/material-dashboard.min.js"></script>
    </body>

</html>

