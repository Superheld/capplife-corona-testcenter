<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 bg-gradient-dark bg-dark" id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-white opacity-5 position-absolute end-0 top-0 d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="/dashboard">
            <img src="/bootstrap/assets/img/logo_name_claim_w-24.png">
        </a>
    </div>

    <hr class="horizontal light mt-0 mb-3">

    <div class="collapse navbar-collapse  w-auto  max-height-vh-100" id="sidenav-collapse-main">
        <ul class="navbar-nav">

            <?php if ($user['superadmin'] == 1) : ?>
                <?= view('dashboard/_snippets/_naviSuperadmin'); ?>

            <?php elseif ($user['partner'] == 1) : ?>
                <?= view('dashboard/_snippets/_naviPartner'); ?>

            <?php elseif ($user['tester'] == 1) : ?>
                <?= view('dashboard/_snippets/_naviTester'); ?>

            <?php endif; ?>


            <li class="nav-item">
                <a class="nav-link" href="/dashboard/logout">
                    <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="material-icons opacity-10">logout</i>
                    </div>
                    <span class="nav-link-text ms-1">Logout</span>
                </a>
            </li>

        </ul>
    </div>
</aside>