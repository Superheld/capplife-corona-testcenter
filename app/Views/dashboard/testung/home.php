<?= $this->extend('dashboard/baseLayout') ?>

<?= $this->section('content') ?>

    <div class="d-flex justify-content-between">
        <div class="row">
            <div class="d-inline-block">
                <h1>Testungen</h1>
            </div>
        </div>
    </div>
    <div class="row mb-3">
        <?php foreach ($centerList AS $item) : ?>
        <div class="col-xxl-3 col-lg-4 col-md-6 col-sm-12 mb-3">

            <div class="card">
                <div class="card-header">
                    <h3><?= $item->name; ?></h3>
                </div>
                <div class="card-body">
                    <p>
                        Angemeldete Tests
                    </p>
                    <a href="/dashboard/center/<?= $item->id; ?>" class="btn btn-info w-100">Center betreten</a>
                </div>
            </div>

        </div>
        <?php endforeach; ?>
    </div>




<?= $this->endSection() ?>