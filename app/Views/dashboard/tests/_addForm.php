<div class="modal fade" id="testsAddForm" tabindex="-1" role="dialog" aria-labelledby="Test hinzufügen" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="editTestcenter">Test hinzufügen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <?= form_open('', '', ['identifier' => 'testsAddForm']); ?>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <div class="input-group input-group-outline my-3 <?php if (old('hersteller')) : ?>is-filled<?php endif ?>" >
                            <label class="form-label">Hersteller</label>
                            <input type="text" name="hersteller" value="<?= old('hersteller'); ?>" class="form-control" required>
                        </div>
                        <div class="invalid-feedback">
                            <?= session('errors.hersteller') ?>
                        </div>

                        <div class="input-group input-group-outline my-3 <?php if (old('testname')) : ?>is-filled<?php endif ?>">
                            <label class="form-label">Testname</label>
                            <input type="text" name="testname" value="<?= old('testname'); ?>" class="form-control" required>
                        </div>
                        <div class="invalid-feedback">
                            <?= session('errors.testname') ?>
                        </div>

                        <div class="input-group input-group-outline my-3 <?php if (old('zulassungsnummer')) : ?>is-filled<?php endif ?>">
                            <label class="form-label">Zulassungsnummer</label>
                            <input type="text" name="zulassungsnummer" value="<?= old('zulassungsnummer'); ?>" class="form-control" required>
                        </div>
                        <div class="invalid-feedback">
                            <?= session('errors.zulassungsnummer') ?>
                        </div>

                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <?= form_submit('', 'Test speichern', ['class' => 'btn btn-success w-100']); ?>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>
