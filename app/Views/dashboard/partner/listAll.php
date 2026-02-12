<?= $this->extend('dashboard/baseLayout') ?>

<?= $this->section('content') ?>

<div class="row">
    <h1>Partnermanagement</h1>

    <div class="table-responsive">
        <table class="table align-items-center mb-0">
            <thead>
                <tr>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Partner</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Anschrift</th>
                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kontakt</th>
                    <th class="text-secondary opacity-7"></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($partner['list'] AS $item) : ?>
                <tr>
                    <td>
                        <h6><?= $item->name; ?></h6>
                    </td>
                    <td>
                        <p class="text-xs"><?= $item->address_1; ?></p>
                        <p class="text-xs text-secondary mb-0"><?= $item->address_2; ?></p>
                        <p class="text-xs text-secondary mb-0"><?= $item->zip; ?> <?= $item->city; ?></p>
                    </td>
                    <td>
                        <p class="text-xs"><?= $item->email; ?></p>
                        <p class="text-xs text-secondary mb-0"><?= $item->phone; ?></p>
                    </td>
                    <td>
                        <a href="/dashboard/partner/<?= $item->id; ?>" class="material-icons btn btn-outline-info btn-sm h-100 m-0">search</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <hr />

        <?php if ($user['superadmin'] == 1) : ?>
        <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#partnerAdd">Partner hinzufügen</button>
        <?= $this->include('dashboard/partner/_partnerAdd'); ?>
        <?php endif; ?>

    </div>


</div>

<?= $this->endSection() ?>