<?= $this->extend('dashboard/baseLayout') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="d-flex justify-content-between">
        <div class="d-inline-block">

            <h1><?= $partner['data']['0']->name; ?></h1>
            <small>
                <?= $partner['data']['0']->address_1; ?>,
                <?= $partner['data']['0']->address_2; ?>,
                <?= $partner['data']['0']->zip; ?> <?= $partner['data']['0']->city; ?>,
                <?= $partner['data']['0']->email; ?>,
                <?= $partner['data']['0']->phone; ?>
            </small>

        </div>
        <div>
        <?php if ($user['superadmin'] OR $user['partner'] == 1) : ?>
            <button class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#partnerAdd">Bearbeiten</button>
            <?= $this->include('dashboard/partner/_partnerAdd'); ?>
        <?php endif; ?>
        </div>
    </div>

</div>

<div class="row">
    <div class="col-12 mb-3">
        <div class="card">
            <div class="card-header">
                <div class="d-flex">
                    <h3 class="flex-fill">Abrechnungen</h3>
                    <?php if ($user['partner'] == 1) : ?>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#formAddAbrechnung">Abrechnung erstellen</button>
                        <?= $this->include('dashboard/partner/_abrechnungAdd'); ?>
                    <?php endif; ?>
                </div>
                <hr />
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <?php foreach ($exports AS $item) : ?>
                        <li class="list-group-item d-flex">
                            <div class="flex-fill">
                                <p class="p mb-1 font-weight-bolder"><?= $item->to_date; ?></p>
                            </div>
                            <a href="/partner/<?= $partner['data']['0']->secret ?>/Testungen_<?= $item->to_date; ?>.csv" class="material-icons btn btn-outline-info btn-sm h-100 m-0">
                                text_snippet
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <h3>Testzentren</h3>
                <hr />
            </div>
            <div class="card-body">

                <ul class="list-group list-group-flush">
                    <?php foreach ($center['list'] AS $item) : ?>
                        <li class="list-group-item d-flex">
                            <div class="flex-fill">
                                <p class="p mb-1 font-weight-bolder"><?= $item->name; ?></p>
                                <small>
                                    <?= $item->address_1; ?>, <?= $item->address_2; ?><br />
                                    <?= $item->zip; ?> <?= $item->city; ?>
                                </small>
                            </div>
                            <a href="/dashboard/center/<?= $item->id; ?>" class="material-icons btn btn-outline-info btn-sm h-100 m-0">
                                search
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <hr />

                <?php if ($user['partner'] == 1 OR $user['superadmin']) : ?>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#formEditTestcenter">Testcenter hinzufügen</button>
                <?= $this->include('dashboard/testcenter/_centerForm'); ?>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card">
            <div class="card-header">
                <h3>Mitarbeiter</h3>
                <hr />
            </div>
            <div class="card-body">

                <ul class="list-group list-group-flush">
                    <?php foreach ($employee['list'] AS $item) : ?>
                    <li class="list-group-item d-flex">
                        <div class="flex-fill">
                            <?= $item->username; ?>
                        </div>
                        <a href="<?= current_url(); ?>/employee/<?= $item->id; ?>" class="material-icons btn btn-outline-info btn-sm h-100 m-0">
                            search
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>

                <hr />

                <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#employeeAdd">Mitarbeiter hinzufügen</button>
                <?= $this->include('dashboard/partner/_employeeAdd'); ?>

            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>