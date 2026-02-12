<?= $this->extend('baseLayout') ?>

<?= $this->section('content') ?>

        <div class="page-header align-items-start min-vh-95">

            <div class="container my-auto">

                <div class="card z-index-0 fadeIn3 fadeInBottom">
                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                            <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Check in</h4>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="row">
                            <div class="col-md-6">
                                <div id="checkins" class="carousel slide" data-bs-ride="carousel" data-bs-interval="false">
                                    <div class="carousel-inner">
                                    <?php $i = 0; foreach ($checkins AS $item) : $i++ ?>
                                        <div class="carousel-item <?php if (isset($item->slideStatus)) : ?>active<?php endif ?>">
                                            <h3 class="mb-0"><?= $item->fname ?> <?= $item->lname ?></h3>
                                            <small class="text-muted"><?= $item->street_no ?>, <?= $item->zip ?> <?= $item->city ?></small>
                                            <div class="text-center">
                                                <img src="<?= $item->qr ?>" class="rounded rounded-3 mt-3 mb-5 w-75">
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                    </div>
                                    <?php if ($i >= 2) : ?>
                                        <button class="carousel-control-prev" type="button" data-bs-target="#checkins" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon carousel-dark" aria-hidden="true"></span>
                                            <span class="visually-hidden">Previous</span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#checkins" data-bs-slide="next">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Next</span>
                                        </button>
                                    <?php endif ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="/proband" class="btn btn-outline-secondary mt-4 w-md-50 w-100">Hauptmenü</a>
            </div>

        </div>

<?= $this->endSection() ?>