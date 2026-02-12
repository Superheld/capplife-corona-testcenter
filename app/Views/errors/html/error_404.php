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
        CAP - Corona Testing Application
    </title>

    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700">
    <!-- Nucleo Icons -->
    <link href="/bootstrap/assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="/bootstrap/assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="/bootstrap/assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Material Design Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <!-- CSS Files -->
    <link id="pagestyle" href="/bootstrap/assets/css/material-dashboard.css" rel="stylesheet" />
</head>

<body class="g-sidenav-show dark-version">

<main class="main-content mt-0 ">
    <div class="page-header align-items-start min-vh-100">

        <div class="container my-auto">

            <div class="card z-index-0 fadeIn3 fadeInBottom">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                        <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">404</h4>
                    </div>
                </div>

                <div class="card-body">
                    <div id="checkins" class="carousel slide" data-bs-ride="carousel" data-bs-interval="false">
                        <div class="carousel-inner">

                            <div class="row">
                                <div class="col-md-12 w-100 text-center">
                                    <h4 class="font-weight-light m-4">
                                        <?php if (! empty($message) && $message !== '(null)') : ?>
                                            <?= nl2br(esc($message)) ?>
                                        <?php else : ?>
                                            Sorry! Cannot seem to find the page you were looking for.
                                        <?php endif ?>
                                    </h4>
                                    <a href="/" class="btn btn-outline-warning mt-4 w-75">Zur Startseite</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>

<!--   Core JS Files   -->
<script src="/bootstrap/assets/js/core/popper.min.js"></script>
<script src="/bootstrap/assets/js/core/bootstrap.min.js"></script>

<!-- Plugin for the charts, full documentation here: https://www.chartjs.org/ -->
<script src="/bootstrap/assets/js/plugins/chartjs.min.js"></script>
<script src="/bootstrap/assets/js/plugins/Chart.extension.js"></script>

<!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
<script src="/bootstrap/assets/js/material-dashboard.min.js"></script>
</body>

</html>
