<div class="collapse" id="employeeAdd">

    <?= form_open(); ?>

        <div class="modal-header">
            <h5 class="modal-title font-weight-normal" id="Partner hinzufügen">Mitarbeiter hinzufügen</h5>
        </div>

        <div class="modal-body">

            <div class="input-group input-group-outline my-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control <?php if(session('errors.username')) : ?>is-invalid<?php endif ?>" name="username"  value="<?= old('username') ?>">
            </div>
            <div class="invalid-feedback">
                <?= session('errors.username') ?>
            </div>

            <div class="input-group input-group-outline my-3">
                <label class="form-label" for="password"><?=lang('Auth.password')?></label>
                <input type="password" name="password" class="form-control <?php if(session('errors.password')) : ?>is-invalid<?php endif ?>" autocomplete="off">
            </div>
            <div class="invalid-feedback">
                <?= session('errors.password') ?>
            </div>

            <div class="input-group input-group-outline my-3">
                <label class="form-label" for="pass_confirm"><?=lang('Auth.repeatPassword')?></label>
                <input type="password" name="pass_confirm" class="form-control <?php if(session('errors.pass_confirm')) : ?>is-invalid<?php endif ?>" autocomplete="off">
            </div>
            <div class="invalid-feedback">
                <?= session('errors.pass_confirm') ?>
            </div>

            <div class="input-group input-group-outline my-3">
                <label class="form-label">E-Mail</label>
                <input type="email" class="form-control <?php if(session('errors.email')) : ?>is-invalid<?php endif ?>"
                       name="email" aria-describedby="emailHelp" value="<?= old('email') ?>">
            </div>
            <div class="invalid-feedback">
                <?= session('errors.email') ?>
            </div>

        </div>
        <div class="modal-footer">
            <?= form_hidden([
                'partner_id' => $partner['data']['0']->id,
                'identifier' => 'employeeAdd',
            ])?>
            <?= form_submit([
                'name'          => 'close',
                'value'         => 'Schließen',
                'class'         => 'btn btn-primary',
                'data-dismiss'  => 'modal',
            ]); ?>
            <?= form_submit([
                'name'          => 'todo',
                'value'         => 'Hinzufügen',
                'class'         => 'btn btn-success',
            ]); ?>
        </div>

    <?= form_close(); ?>

</div>
