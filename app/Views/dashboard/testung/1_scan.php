<?= $this->extend('dashboard/baseLayout') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-6 col-12 mb-3">
        <div class="card">
            <div class="card-header">
                <h2>Check In</h2>
            </div>
            <div class="card-body">

                <?= view('dashboard/_snippets/qrCodeReader'); ?>

                <?= form_open(); ?>

                <div class="d-flex">
                    <div id="customer_qr_grp" class="input-group input-group-outline mb-3 flex-fill <?php if(session('dash_customer_qr')) : ?>is-filled<?php endif ?>">
                        <label class="form-label">Kunden-Code scannen</label>
                        <input id="customer_qr" name="customer_qr" type="text" class="form-control" value="<?= session('dash_customer_qr') ?>" autocomplete="off"<?php if(!session('dash_proben_qr')) : ?>autofocus<?php endif ?>>
                    </div>
                    <?php if (isset($proband) AND $proband->app_id == 'CENTER') : ?>
                        <a href="/dashboard/testung/print/<?= session('dash_customer_qr') ?>" target="_blank" class="btn btn-primary mb-0 ms-3 mb-3 material-icons" type="button">print</a>
                    <?php endif; ?>
                </div>

                <div class="d-flex pb-3">
                    <div class="flex-fill">
                        <div id="proben_qr_grp" class="input-group input-group-outline mb-3 content-center <?php if(session('dash_proben_qr')) : ?>is-filled<?php endif ?>">
                            <label class="form-label">Proben-Code scannen</label>
                            <input id="proben_qr" name="proben_qr" type="text" class="form-control " value="<?= session('dash_proben_qr') ?>" autocomplete="off" <?php if(session('dash_proben_qr')) : ?>autofocus<?php endif ?>>
                        </div>
                    </div>
                    <button class="btn btn-primary mb-0 ms-3 mb-3 material-icons" type="button" onclick="randStr()">auto_awesome</button>
                </div>

                <script>
                    function randStr() {
                        document.getElementById('proben_qr').value = Math.random().toString(16).substr(2, 6).toUpperCase();
                        document.getElementById('proben_qr_grp').classList.add('is-filled')
                    }
                </script>


                <div class="form-check mb-3 ps-0 d-flex">
                    <input name="has_symptoms" class="form-check-input" type="checkbox" name="flexRadioDefault" id="customRadio1" <?php if (isset($form) AND $form['dash_has_symptoms'] == 'on') : ?>checked<?php endif ?> >
                    <label class="custom-control-label flex-fill" for="customRadio1">Symptome</label>
                </div>

                <input type="hidden" name="identifier" value="testConfirmScan">
                <input type="submit" value="Daten prüfen" class="btn btn-info w-100">
                <small class="">Achtung: Immer erst die Daten überprüfen und dann die Probe nehmen!</small>

                <?= form_close(); ?>

                <div class="row">
                    <div class="col-12">
                        <a href="/dashboard/center/<?= session('dash_testcenter_id'); ?>" class="btn btn-outline-warning mt-3 w-100">Abbrechen</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>