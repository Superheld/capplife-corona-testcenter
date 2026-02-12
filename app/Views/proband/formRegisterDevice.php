<?= $this->extend('baseLayout') ?>

<?= $this->section('content') ?>

    <div class="page-header align-items-start min-vh-95">

        <div class="container my-auto">

            <div class="card z-index-0 fadeIn3 fadeInBottom">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg py-3 pe-1">
                        <h4 class="text-white font-weight-bolder text-center mt-2 mb-0">Gerät registrieren</h4>
                    </div>
                </div>

                <div class="card-body">
                    <?= form_open() ?>
                    <div class="row">
                        <div class="col-md-6">
                            <h3>So funktionierts</h3>
                            <p>
                            <?php if ($step == 'check') : ?>

                                Wenn Du uns die E-Mail-Adresse Deines Accounts mitteilst, senden wir
                                Dir einen Code, den Du auf dem Gerät und in der App eingibst, welches angemeldet werden
                                soll. Nach der erfolgreichen Überprüfung des Codes kannst Du Deine Daten
                                auch über das neue Gerät verwalten.

                            <?php else : ?>

                                Gib hier deine E-Mail-Adresse und den Code aus der E-Mail ein. Du wirst in dieser
                                App auf diesem Gerät angemeldet und kannst Deine Daten wie gewohnt verwalten.

                            <?php endif ?>

                            </p>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group input-group-outline my-3 <?php if(set_value('mail')) : ?>is-filled<?php endif ?>">
                                <label class="form-label">E-Mail-Adresse</label>
                                <input type="email" name="email" class="form-control" value="<?= old('mail'); ?>" required>
                            </div>
                            <?php if ($step == 'check') : ?>
                                <div class="input-group input-group-outline my-3 <?php if(set_value('code') OR $code) : ?>is-filled<?php endif ?>">
                                    <label class="form-label">Code</label>
                                    <input type="text" name="code" class="form-control" value="<?php if ($code) echo $code; else echo old('code'); ?>" required>
                                </div>
                            <?php endif ?>


                            <?php if ($step == 'check') : ?>
                                <input type="hidden" name="identifier" value="checkCode">
                                <input type="submit" value="Code bestätigen" class="btn bg-gradient-info w-100">
                                <a href="/proband/device"><small class="text-sm text-muted">Code zusenden?</small></a>
                            <?php else : ?>
                                <input type="hidden" name="identifier" value="sendCode">
                                <input type="submit" value="Code zusenden" class="btn bg-gradient-info w-100">
                                <a href="/proband/device/check"><small class="text-sm text-muted">Code eingeben?</small></a>
                            <?php endif ?>

                        </div>
                    </div>

                    <?= form_close() ?>
                </div>
            </div>
            <a href="/proband" class="btn btn-outline-secondary mt-4 w-md-50 w-100">Hauptmenü</a>
        </div>
    </div>

<?= $this->endSection() ?>