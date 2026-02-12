<div class="modal fade" id="formEditTestcenter" tabindex="-1" role="dialog" aria-labelledby="Testcenter bearbeiten" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="editTestcenter">Testcenter bearbeiten</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <?= form_open(); ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <div class="input-group input-group-outline my-3 <?php if (isset($modal['centerForm']['name']['value'])) : ?>is-filled<?php endif ?>" >
                                <label class="form-label">Bezeichnung</label>
                                <?= form_input($modal['centerForm']['name']); ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= session('errors.name') ?>
                            </div>

                            <div class="input-group input-group-outline my-3 <?php if (isset($modal['centerForm']['address1']['value'])) : ?>is-filled<?php endif ?>">
                                <label class="form-label">Adresse 1</label>
                                <?= form_input($modal['centerForm']['address1']); ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= session('errors.address1') ?>
                            </div>

                            <div class="input-group input-group-outline my-3 <?php if (isset($modal['centerForm']['address2']['value'])) : ?>is-filled<?php endif ?>">
                                <label class="form-label">Adresse 2</label>
                                <?= form_input($modal['centerForm']['address2']); ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= session('errors.address2') ?>
                            </div>

                            <div class="input-group input-group-outline my-3 <?php if (isset($modal['centerForm']['zip']['value'])) : ?>is-filled<?php endif ?>">
                                <label class="form-label">Postleitzahl</label>
                                <?= form_input($modal['centerForm']['zip']); ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= session('errors.zip') ?>
                            </div>

                            <div class="input-group input-group-outline my-3 <?php if (isset($modal['centerForm']['city']['value'])) : ?>is-filled<?php endif ?>">
                                <label class="form-label">Ort</label>
                                <?= form_input($modal['centerForm']['city']); ?>
                            </div>
                            <div class="invalid-feedback">
                                <?= session('errors.city') ?>
                            </div>
                        </div>

                        <div class="col-12 col-lg-6">
                            <div class="input-group input-group-outline mb-3">
                                <?= form_multiselect(
                                    $modal['centerForm']['offers']['name'],
                                    $modal['centerForm']['offers']['options'],
                                    $modal['centerForm']['offers']['selected'],
                                    $modal['centerForm']['offers']['extra'],
                                ); ?>
                            </div>

                            <h5>Buchungen</h5>
                            <small class="text-sm">
                                Geben Sie an, wie viele Zeitfenster sie gleichzeitig bearbeiten
                                können und wie groß diese sind. Ist die Anzahl der Zeitfenster 0,
                                ist die Buchungsmöglichkeit deaktiviert
                            </small>

                            <div class="input-group input-group-outline mt-2">
                                <?= form_dropdown(
                                    $modal['centerForm']['bookingBlock']['name'],
                                    $modal['centerForm']['bookingBlock']['options'],
                                    $modal['centerForm']['bookingBlock']['selected'],
                                    $modal['centerForm']['bookingBlock']['extra'],
                                ); ?>
                            </div>

                            <div class="input-group input-group-outline my-3">
                                <?= form_input($modal['centerForm']['bookingBlocks']); ?>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <?= form_hidden($modal['centerForm']['hidden']); ?>
                    <?= form_submit($modal['centerForm']['buttonTodo']); ?>
                </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>
