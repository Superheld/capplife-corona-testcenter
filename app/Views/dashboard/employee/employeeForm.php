<?= form_open(); ?>
<div class="modal-body">

    <div class="input-group input-group-outline my-3">
        <label class="form-label">Name</label>
        <input type="text" class="form-control <?php if(session('errors.username')) : ?>is-invalid<?php endif ?>" name="username" value="<?= $employee['data']->username; ?>">
    </div>
    <div class="invalid-feedback">
        <?= session('errors.username') ?>
    </div>

    <div class="input-group input-group-outline my-3">
        <label class="form-label">E-Mail</label>
        <input type="email" class="form-control <?php if(session('errors.email')) : ?>is-invalid<?php endif ?>"
               name="email" aria-describedby="emailHelp" value="<?= $employee['data']->email; ?>">
    </div>
    <div class="invalid-feedback">
        <?= session('errors.email') ?>
    </div>

    <div class="form-check ps-0 d-flex">
        <input class="form-check-input" type="checkbox" name="pwreset" value="" id="pwreset">
        <label class="form-check-label flex-fill" for="flexCheckDefault">
            Passwortreset
        </label>
    </div>
    <div class="form-check form-switch d-flex">
        <input class="form-check-input" type="checkbox" name="active" role="switch" id="flexSwitchCheckDefault" <?php if($employee['data']->active == '1'): ?>checked<?php endif; ?>>
        <label class="form-check-label flex-fill" for="flexSwitchCheckDefault">Aktiv</label>
    </div>

</div>
<div class="modal-footer">
    <?= form_hidden([
        'identifier' => 'employeeEdit',
    ])?>

    <?= form_submit([
        'name'          => 'todo',
        'value'         => 'Speichern',
        'class'         => 'btn btn-warning',
    ]); ?>
</div>
<?= form_close(); ?>