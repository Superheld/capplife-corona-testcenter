<div class="modal fade" id="printCodes" tabindex="-1" role="dialog" aria-labelledby="QR-Codes drucken" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="editTestcenter">QR-Codes drucken</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <?= form_open('', '', ['identifier' => 'printCodes']); ?>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">

                        <div class="input-group input-group-outline my-3 <?php if (old('anzahl')) : ?>is-filled<?php endif ?>">
                            <label class="form-label">Anzahl der Tests</label>
                            <input type="number" name="anzahl" value="<?= old('anzahl'); ?>" class="form-control">
                        </div>

                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <?= form_submit('', 'Codes drucken', ['class' => 'btn btn-success w-100']); ?>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>
