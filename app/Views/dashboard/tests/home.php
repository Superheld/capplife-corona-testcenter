<?= $this->extend('dashboard/baseLayout') ?>

<?= $this->section('content') ?>

    <?= view('dashboard/tests/_headerSnippet'); ?>

    <div class="row mb-3">
        <div class="card">
            <div class="card-body">
                <table class="table align-items-center mb-0">
                    <thead>
                        <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Hersteller</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Zulassungsnummer</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Eingegangen</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Verwendet</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($tests AS $item) : ?>
                        <tr>
                            <td><?= $item->hersteller; ?></td>
                            <td><?= $item->testname; ?></td>
                            <td><?= $item->zulassung; ?></td>
                            <td>-</td>
                            <td>
                                <a href="/dashboard/tests/print/<?= $item->id ?>/" class="material-icons btn btn-outline-info btn-sm h-100 m-0">picture_as_pdf</a>
                                <a href="/dashboard/tests/remove/<?= $item->id ?>/" class="material-icons btn btn-outline-info btn-sm h-100 m-0" onclick="">remove_circle_outline</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?= $this->endSection() ?>