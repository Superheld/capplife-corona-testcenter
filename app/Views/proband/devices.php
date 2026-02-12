<?= $this->extend('baseLayout') ?>

<?= $this->section('content') ?>

    <main class="main-content mt-0 ">
        <div class="page-header align-items-start min-vh-95">

            <div class="container my-auto">

                <div class="card z-index-0 fadeIn3 fadeInBottom">
                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                            <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Geräte</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <h3>Alle angemeldeten Geräte</h3>
                                <small>
                                    Hier sind alle Geräte, die mit diesem Account verbunden sind. Du hast die
                                    Möglichkeit, einzelne Geräte, auch dieses hier, abzumelden und so einen
                                    weiteren Zugriff zu unterbinden.
                                </small>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-group">
                                <?php foreach($devices AS $item) : ?>
                                    <li class="list-group-item d-flex border-0 px-0 py-1 m-0">
                                        <p class="flex-fill mb-1 me-2">
                                            <strong><?= $item->identification; ?></strong><br />
                                            <?php if ($item->device_id == get_cookie('device_id')) : ?>(Dieses Gerät hier!) <?php endif; ?>
                                            <?php if ($item->device_id != get_cookie('device_id') AND !is_null($item->bind_to)) : // Nur wenn es nicht das Kids-Device ist?>(Kids Device)<?php endif; ?>
                                        </p>
                                        <?=
                                        form_open('', ['onSubmit' => 'return confirm("Das gewählte Gerät abmelden?");']).
                                        form_hidden([
                                            'identifier' => 'deleteDevice',
                                            'id'         => $item->device_id,
                                        ]).
                                        form_submit([
                                            'value'  => 'X',
                                            'class' => 'form-control btn btn-sm btn-danger mt-2'
                                        ]).
                                        form_close();
                                        ?>
                                    </li>
                                <?php endforeach; ?>
                                </ul>
                                <small class="text-muted">Info: Gerät, Betriebssystem, Browser, (weitere Infos)</small>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="/proband" class="btn btn-outline-secondary mt-4 w-md-50 w-100">Hauptmenü</a>
            </div>

        </div>
    </main>

<?= $this->endSection() ?>