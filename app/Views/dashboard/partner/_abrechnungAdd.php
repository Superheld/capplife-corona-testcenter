<div class="modal fade" id="formAddAbrechnung" tabindex="-1" role="dialog" aria-labelledby="Abrechnung erstellen" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">

        <div class="modal-content bg-dark">
            <?= form_open('', '', ['identifier' => 'abrechnungAdd']); ?>

            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="Partner hinzufügen">Abrechnung erstellen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>

            <div class="modal-body">

                <div class="input-group input-group-static my-3>
                    <label class="form-label ">Abrechnung, einschließlich</label>
                    <input type="date" name="date" class="form-control" min="<?= $lastExportDate ?>" max="<?= date('Y-m-d'); ?>" required>
                </div>

            </div>
            <div class="modal-footer">
                <input type="submit" value="Abrechnung erstellen" class="btn btn-success">
            </div>

            <?= form_close(); ?>
        </div>
    </div>
</div>