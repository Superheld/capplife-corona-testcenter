<?= $this->extend('dashboard/baseLayout') ?>

<?= $this->section('content') ?>

<div class="row mb-4">


    <div class="d-flex justify-content-between">
        <div class="d-inline-block">
            <h1><?= $employee['data']->username; ?></h1>
            <small><a href="/dashboard/partner/<?= $employee['partnerId']; ?>">Partner</a></small>
        </div>

    </div>
</div>
<div class="row">
    <div class="col-12 col-md-6 mb-3">
        <div class="card">
            <div class="card-body">

                <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Persönliche Daten</h4>
                <hr />
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><?= $employee['data']->username; ?></li>
                    <li class="list-group-item"><?= $employee['data']->email; ?></li>
                    <li class="list-group-item"><?php if ($employee['data']->active == '1') : ?>Aktiv<?php else : ?>Deaktiviert<?php endif; ?></li>
                </ul>
                <hr />
                <button class="btn btn-outline-warning" data-bs-toggle="collapse" data-bs-target="#employeeForm">Bearbeiten</button>
                <?php if (session('errors')) : ?>
                    <div class="row">
                        <div class="col">
                            <div class="alert alert-info text-white" role="alert">
                                <?php foreach (session('errors') AS $item) : ?>
                                    <?= $item; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="collapse" id="employeeForm">
                    <?= $this->include('dashboard/employee/employeeForm'); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card">
            <div class="card-body">

                <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Zugriffsrechte</h4>
                <hr />
                <ul class="list-group list-group-flush">
                    <?php foreach ($employee['data']->roles AS $item) : ?>
                    <li class="list-group-item d-flex">
                        <div class="flex-fill">
                            <?= $item; ?>
                        </div>
                        <?= form_open(); ?>
                            <input type="hidden" name="identifier" value="employeeGroupDelete">
                            <input type="hidden" name="group" value="<?= $item; ?>">
                            <input type="submit" value="Del" class="btn btn-danger btn-sm">
                        <?= form_close() ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <hr />
                <?= form_open(); ?>

                    <div class="input-group input-group-outline">
                        <select class="form-control" name="group" id="exampleFormControlSelect1">
                            <?php foreach ($groups['list'] AS $item) : ?>
                                <option value="<?= $item->id; ?>"><?= $item->name; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="identifier" value="employeeGroupAdd">
                        <input type="submit" value="Add" class="btn btn-info">
                    </div>
                <?= form_close(); ?>

            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>