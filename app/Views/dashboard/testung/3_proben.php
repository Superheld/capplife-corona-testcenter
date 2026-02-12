<?= $this->extend('dashboard/baseLayout') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-6 col-12">
        <div class="card">
            <div class="card-header">
                <h2>Proben identifizieren</h2>
            </div>
            <div class="card-body">

                <?= view('dashboard/_snippets/qrCodeReader'); ?>

                <?= form_open(); ?>

                <div id="proben_qr_grp" class="input-group input-group-outline my-3 <?php if(session('dash_proben_qr')) : ?>is-filled<?php endif ?>">
                    <label class="form-label">Proben-QR</label>
                    <input type="text" id="proben_qr" name="proben_qr" class="form-control" value="<?= session('dash_proben_qr'); ?>" required autocomplete="off" autofocus>
                </div>

                <input type="hidden" name="identifier" value="probeQr">
                <input type="submit" value="Ergebnis eingeben" class="btn btn-info w-100 mt-4">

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