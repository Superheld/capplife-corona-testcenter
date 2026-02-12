<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">

    <title>
        CAPPLIFE - Testcenter Checkin
    </title>

    <link href="/bootstrap/assets/fonts/roboto.css" rel="stylesheet" type="text/css">
    <link href="/bootstrap/assets/icons/materialdesign.css" rel="stylesheet">
    <link href="/bootstrap/assets/css/material-dashboard.css" rel="stylesheet" id="pagestyle"  />

    <?php if (isset($meta)) : echo $meta; endif; ?>

</head>

<body class="g-sidenav-show dark-version">

<?= $this->include('dashboard/baseNavigationSide'); ?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">

    <?= $this->include('dashboard/baseNavigationTop'); ?>

    <div class="container-fluid py-4">

        <?= $this->renderSection('content') ?>

    </div>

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


