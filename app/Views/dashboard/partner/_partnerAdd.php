<div class="modal fade" id="partnerAdd" tabindex="-1" role="dialog" aria-labelledby="Partner hinzufügen" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">

        <div class="modal-content bg-dark">
            <?= form_open_multipart(); ?>

                <div class="modal-header">
                    <h5 class="modal-title font-weight-normal" id="partnerAdd">Partner hinzufügen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>

                <div class="modal-body">

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="input-group input-group-outline my-3 <?php if (isset($modal['partnerForm']['name']['value']) AND !empty($modal['partnerForm']['name']['value'])): ?>is-filled<?php endif ?>">
                                <label class="form-label">Name</label>
                                <?= form_input($modal['partnerForm']['name']); ?>
                            </div>

                            <div class="input-group input-group-outline my-3 <?php if (isset($modal['partnerForm']['address1']['value']) AND !empty($modal['partnerForm']['address1']['value'])): ?>is-filled<?php endif ?>">
                                <label class="form-label">Adresse 1</label>
                                <?= form_input($modal['partnerForm']['address1']); ?>
                            </div>

                            <div class="input-group input-group-outline my-3 <?php if (isset($modal['partnerForm']['address2']['value']) AND !empty($modal['partnerForm']['address2']['value'])): ?>is-filled<?php endif ?>">
                                <label class="form-label">Adresse 2</label>
                                <?= form_input($modal['partnerForm']['address2']); ?>
                            </div>

                            <div class="input-group input-group-outline my-3 <?php if (isset($modal['partnerForm']['zip']['value']) AND !empty($modal['partnerForm']['zip']['value'])): ?>is-filled<?php endif ?>">
                                <label class="form-label">PLZ</label>
                                <?= form_input($modal['partnerForm']['zip']); ?>
                            </div>

                            <div class="input-group input-group-outline my-3 <?php if (isset($modal['partnerForm']['city']['value']) AND !empty($modal['partnerForm']['city']['value'])): ?>is-filled<?php endif ?>">
                                <label class="form-label">Ort</label>
                                <?= form_input($modal['partnerForm']['city']); ?>
                            </div>

                            <div class="input-group input-group-outline my-3 <?php if (isset($modal['partnerForm']['email']['value']) AND !empty($modal['partnerForm']['email']['value'])): ?>is-filled<?php endif ?>">
                                <label class="form-label">E-Mail</label>
                                <?= form_input($modal['partnerForm']['email']); ?>
                            </div>

                            <div class="input-group input-group-outline my-3 <?php if (isset($modal['partnerForm']['phone']['value']) AND !empty($modal['partnerForm']['phone']['value'])): ?>is-filled<?php endif ?>">
                                <label class="form-label">Telefon</label>
                                <?= form_input($modal['partnerForm']['phone']); ?>
                            </div>

                            <div class="input-group input-group-outline my-3 <?php if (isset($modal['partnerForm']['zulassung']['value']) AND !empty($modal['partnerForm']['zulassung']['value'])): ?>is-filled<?php endif ?>">
                                <label class="form-label">Zulassung</label>
                                <?= form_input($modal['partnerForm']['zulassung']); ?>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="inputFile"><p class="p">Logo</p></label>
                                <input type="file" name="partner_logo" class="form-control-file w-100" id="inputFile" aria-describedby="fileHelp">
                                <small id="fileHelp" class="form-text text-muted mt-2">Das Logo wird auf das Zertifikat gedruckt.</small>
                            </div>

                        </div>
                        <div class="col-lg-6">

                            <div class="input-group input-group-outline mb-3">
                                <?= form_multiselect(
                                    $modal['partnerForm']['tests']['name'],
                                    $modal['partnerForm']['tests']['options'],
                                    $modal['partnerForm']['tests']['selected'],
                                    $modal['partnerForm']['tests']['extra'],
                                ); ?>
                            </div>

                            <div class="input-group input-group-outline mb-3">
                                <?= form_multiselect(
                                    $modal['partnerForm']['offers']['name'],
                                    $modal['partnerForm']['offers']['options'],
                                    $modal['partnerForm']['offers']['selected'],
                                    $modal['partnerForm']['offers']['extra'],
                                ); ?>
                            </div>

                            <small class="text-muted">Im ersten Feld die Daten wählen, die sie abrechnen dürfen, im zweiten die, welche die Kunden ordern können.</small>

                            <p class="p mt-2">Benachrichtigungen</p>

                            <div class="form-check">
                                <?= form_checkbox($modal['partnerForm']['getBookingMail']); ?>
                                <label class="custom-control-label" for="orderMail">Benachrichtigung bei neuer Buchung erhalten?</label>
                            </div>

                            <div class="form-check">
                                <?= form_checkbox($modal['partnerForm']['getCertificateMail']); ?>
                                <label class="custom-control-label" for="certificateMail">Erstellte Zertifikate per E-Mail erhalten?</label>
                            </div>
                            <small class="text-muted">Die E-Mails werden an links hier hinterlegte Adresse geschickt. Diese vorab bitte prüfen!</small>

                            <div class="input-group input-group-outline my-3 <?php if (isset($modal['partnerForm']['sendPositiveMail']['value']) AND !empty($modal['partnerForm']['sendPositiveMail']['value'])): ?>is-filled<?php endif ?>">
                                <label class="form-label">Positivmeldungen versenden?</label>
                                <?= form_input($modal['partnerForm']['sendPositiveMail']); ?>
                            </div>

                            <small class="text-muted">Sie können hier die E-Mail-Adresse des zuständigen Gesundheitsamts hinterlegen. Es werden dann alle positiven Fälle automatisch gemeldet. </small>

                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <?= form_hidden($modal['partnerForm']['hidden']); ?>
                    <?= form_submit($modal['partnerForm']['buttonTodo']); ?>
                </div>

            <?= form_close(); ?>
        </div>
    </div>
</div>