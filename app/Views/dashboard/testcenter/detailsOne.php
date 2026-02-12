<?= $this->extend('dashboard/baseLayout') ?>

<?= $this->section('content') ?>

<?= view('dashboard/testcenter/_headerSnippet') ?>

<div class="row mb-3">
    <div class="col-md-6 col-12 mb-3">
        <div class="card">
            <div class="card-header">
                <h3>Termine</h3>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush mb-3">
                <?php foreach ($orders AS $item) : ?>
                    <li class="list-group-item">
                        <a href="/dashboard/testung/scan/<?= $item->proband_id ?>">
                            <?= $item->testcenter_time  ?>
                        </a> -
                        <?= $item->proband_name ?>
                        <br />
                        <span class="text-xs">
                            <?= $item->offer_key; ?> - <?= $item->result_cwa; ?>
                        </span>
                    </li>
                <?php endforeach; ?>
                </ul>

                <?= $ordersPager->simpleLinks('orders') ?>

                <?php if ($user['partner'] OR $user['tester'] == 1) : ?>
                <div class="row">
                    <div class="col-6">
                        <a href="/dashboard/testung/scan" class="btn btn-primary w-100">Kunden scannen und testen</a>
                    </div>
                    <div class="col-6">
                        <a href="/dashboard/testung/init" class="btn btn-outline-primary w-100">Kunden anlegen und testen</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <!-- <a href="/dashboard/center/<?= $center['data']['0']->id; ?>/timetable" class="btn btn-outline-info w-100">Übersicht</a> -->
                    </div>
                    <div class="col-6">
                        <a class="btn btn-info w-100" data-bs-target="#printCodes" data-bs-toggle="modal">Testcodes drucken</a>
                        <?= view('dashboard/testcenter/_printProbenQR'); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-12">
        <div class="card">
            <div class="card-header">
                <h3>Tests</h3>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush mb-3">
                <?php foreach ($proben AS $item) : ?>
                    <li class="list-group-item">
                        <a href="/dashboard/testung/result/<?= $item->proben_qr ?>">
                            <?= $item->proben_time  ?>
                        </a> -
                        <?= $item->probanden_fname ?> <?= $item->probanden_lname; ?>
                        <br/>
                        <span class="text-xs">
                            <?= $item->test_offer_key ?> - <?= $item->result_answer; ?>
                        </span>
                    </li>
                <?php endforeach; ?>
                </ul>

                <?= $probenPager->simpleLinks('proben') ?>

                <?php if ($user['partner'] OR $user['tester'] == 1) : ?>
                    <a href="/dashboard/testung/find" class="btn btn-primary w-100">Ergebnis eintragen</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3>Ergebnisse</h3>
            </div>
            <div class="card-body">

                <div class="card mb-3">
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                            <tr>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Test-&<br>Ergebniszeit</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Proben-QR</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Ergebnis</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Bestätigung</th>
                                <th class="text-secondary opacity-7"></th>
                            </tr>
                            </thead>
                            <tbody>

                            <?php foreach ($results AS $item) : ?>
                                <tr>
                                <td>
                                    <div class="d-flex px-2 py-1">
                                        <p class="text-xs font-weight-bold mb-0">
                                            <?= $item->proben_time ?><br />
                                            <?= $item->result_time ?>
                                        </p>
                                    </div>
                                </td>
                                <td>
                                    <p class="text-xs font-weight-bold mb-0"><?= $item->probanden_fname.' '.$item->probanden_lname.', '.$item->probanden_birthday ?></p>
                                    <td class="align-middle text-center text-sm">
                                    <p class="text-xs font-weight-bold mb-0"><?= $item->proben_qr ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <span class="badge badge-sm badge-circle badge-danger border border-white border-1"><?= $item->result ?></span>
                                </td>
                                <td class="align-middle text-center">
                                    <?php if ($item->testung_approved_raw != 'OPEN') : ?>
                                    <span class="w-100 badge badge-sm badge-circle badge-danger border border-white border-1">
                                        <?= $item->testung_approved ?>
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td class="align-middle">
                                    <a href="/dashboard/testung/show/<?= $item->proben_qr ?>" class="material-icons btn btn-outline-info btn-sm h-100 m-0">
                                        search
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <?= $resultsPager->links('results') ?>

            </div>
        </div>
    </div>
</div>


<?= $this->endSection() ?>