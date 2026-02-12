<div class="row mb-3">
    <div class="d-flex justify-content-between">
        <div class="d-inline-block flex-fill">

            <h1><?= $center['data']['0']->name; ?></h1>
            <small>
                Standort:
                <?= $center['data']['0']->address_1; ?> <?= $center['data']['0']->address_2; ?>,
                <?= $center['data']['0']->zip; ?> <?= $center['data']['0']->city; ?>
            </small>
        </div>

        <div class="d-inline-block">
            <?php if ($user['partner'] == 1 OR $user['superadmin'] == 1) : ?>

                <button class="btn btn-outline-info w-100" data-bs-toggle="modal" data-bs-target="#formEditTestcenter">Center bearbeiten</button>
                <?= $this->include('dashboard/testcenter/_centerForm'); ?>
                <br />

                <button class="btn btn-outline-info w-100" data-bs-toggle="modal" data-bs-target="#formEditOpeningtime">Öffnungszeiten</button>
                <?= $this->include('dashboard/testcenter/_openingtimeForm'); ?>

            <?php endif; ?>
        </div>
    </div>
</div>