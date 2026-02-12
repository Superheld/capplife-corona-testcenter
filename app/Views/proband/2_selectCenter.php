<?= $this->extend('baseLayout') ?>

<?= $this->section('content') ?>

        <div class="page-header align-items-start min-vh-95">

            <div class="container my-auto">

                <div class="card z-index-0 fadeIn3 fadeInBottom">

                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                            <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Check In</h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h3>Wähle ein Testzentrum</h3>
                            </div>
                            <div class="col-md-6">

                                <?php if (isset($center) AND !empty($center['list'])) : ?>

                                    <?= form_open('/proband/booking/confirm'); ?>

                                        <?php foreach ($center['list'] AS $item) : ?>
                                        <div class="form-check ps-0 d-flex">
                                            <input class="form-check-input" type="radio" name="center" value="<?= $item->id; ?>" id="c<?= $item->id; ?>" required>
                                            <label class="form-check-label flex-fill ms-2" for="c<?= $item->id; ?>">
                                                <h5 class="mb-0"><?= $item->name; ?></h5>
                                                <small><?= $item->address_1; ?>, <?= $item->zip; ?> <?= $item->city; ?></small>
                                            </label>
                                        </div>
                                        <?php endforeach; ?>

                                    <input type="hidden" name="identifier" value="centerForm">
                                    <input type="submit" class="btn btn-info w-100 mb-0" value="Weiter">

                                    <?= form_close() ?>

                                <?php else: ?>
                                    <p class="p">Derzeit bietet kein Testcenter den gewählten Test an. </p>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                </div>

                <a href="/proband" class="btn btn-outline-warning mt-4 w-md-50 w-100">Abbrechen</a>

            </div>
        </div>

<?= $this->endSection() ?>