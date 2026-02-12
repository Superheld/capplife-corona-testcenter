<div class="modal fade" id="formEditOpeningtime" tabindex="-1" role="dialog" aria-labelledby="Öffnungszeiten bearbeiten" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="editOpeningtime">Öffnungszeiten bearbeiten</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <?= form_open(); ?>
            <div class="modal-body">
                <div class="row">
                    <div class="col-4">
                    </div>
                    <div class="col-2">
                        <small>Von...</small>
                    </div>
                    <div class="col-2">
                        <small>...bis</small>
                    </div>
                    <div class="col-2">
                        <small>Von...</small>
                    </div>
                    <div class="col-2">
                        <small>...bis</small>
                    </div>
                </div>

                <div class="row border-bottom border-1 border-primary mb-3">
                    <div class="col-4">
                        <p class="mb-0">Montag</p>
                        <?php if (isset($openingtime[1]['id01'])) echo form_hidden('day[1][id01]', $openingtime[1]['id01']); ?>
                        <?php if (isset($openingtime[1]['id23'])) echo form_hidden('day[1][id32]', $openingtime[1]['id23']); ?>
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[1][0]" value="<?php if (isset($openingtime[1][0])) echo $openingtime[1][0]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[1][1]" value="<?php if (isset($openingtime[1][1])) echo $openingtime[1][1]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[1][2]" value="<?php if (isset($openingtime[1][2])) echo $openingtime[1][2]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[1][3]" value="<?php if (isset($openingtime[1][3])) echo $openingtime[1][3]; ?>">
                    </div>
                </div>
                <div class="row border-bottom border-1 border-primary mb-3">
                    <div class="col-4">
                        <p class="mb-0">Dienstag</p>
                        <?php if (isset($openingtime[2]['id01'])) echo form_hidden('day[2][id01]', $openingtime[2]['id01']); ?>
                        <?php if (isset($openingtime[2]['id23'])) echo form_hidden('day[2][id32]', $openingtime[2]['id23']); ?>
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[2][0]" value="<?php if (isset($openingtime[2][0])) echo $openingtime[2][0]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[2][1]" value="<?php if (isset($openingtime[2][1])) echo $openingtime[2][1]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[2][2]" value="<?php if (isset($openingtime[2][2])) echo $openingtime[2][2]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[2][3]" value="<?php if (isset($openingtime[2][3])) echo $openingtime[2][3]; ?>">
                    </div>
                </div>
                <div class="row border-bottom border-1 border-primary mb-3">
                    <div class="col-4">
                        <p class="mb-0">Mittwoch</p>
                        <?php if (isset($openingtime[3]['id01'])) echo form_hidden('day[3][id01]', $openingtime[3]['id01']); ?>
                        <?php if (isset($openingtime[3]['id23'])) echo form_hidden('day[3][id32]', $openingtime[3]['id23']); ?>
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[3][0]" value="<?php if (isset($openingtime[3][0])) echo $openingtime[3][0]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[3][1]" value="<?php if (isset($openingtime[3][1])) echo $openingtime[3][1]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[3][2]" value="<?php if (isset($openingtime[3][2])) echo $openingtime[3][2]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[3][3]" value="<?php if (isset($openingtime[3][3])) echo $openingtime[3][3]; ?>">
                    </div>
                </div>
                <div class="row border-bottom border-1 border-primary mb-3">
                    <div class="col-4">
                        <p class="mb-0">Donnerstag</p>
                        <?php if (isset($openingtime[4]['id01'])) echo form_hidden('day[4][id01]', $openingtime[4]['id01']); ?>
                        <?php if (isset($openingtime[4]['id23'])) echo form_hidden('day[4][id32]', $openingtime[4]['id23']); ?>
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[4][0]" value="<?php if (isset($openingtime[4][0])) echo $openingtime[4][0]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[4][1]" value="<?php if (isset($openingtime[4][1])) echo $openingtime[4][1]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[4][2]" value="<?php if (isset($openingtime[4][2])) echo $openingtime[4][2]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[4][3]" value="<?php if (isset($openingtime[4][3])) echo $openingtime[4][3]; ?>">
                    </div>
                </div>
                <div class="row border-bottom border-1 border-primary mb-3">
                    <div class="col-4">
                        <p class="mb-0">Freitag</p>
                        <?php if (isset($openingtime[5]['id01'])) echo form_hidden('day[5][id01]', $openingtime[5]['id01']); ?>
                        <?php if (isset($openingtime[5]['id23'])) echo form_hidden('day[5][id32]', $openingtime[5]['id23']); ?>
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[5][0]" value="<?php if (isset($openingtime[5][0])) echo $openingtime[5][0]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[5][1]" value="<?php if (isset($openingtime[5][1])) echo $openingtime[5][1]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[5][2]" value="<?php if (isset($openingtime[5][2])) echo $openingtime[5][2]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[5][3]" value="<?php if (isset($openingtime[5][3])) echo $openingtime[5][3]; ?>">
                    </div>
                </div>
                <div class="row border-bottom border-1 border-primary mb-3">
                    <div class="col-4">
                        <p class="mb-0">Samstag</p>
                        <?php if (isset($openingtime[6]['id01'])) echo form_hidden('day[6][id01]', $openingtime[6]['id01']); ?>
                        <?php if (isset($openingtime[6]['id23'])) echo form_hidden('day[6][id32]', $openingtime[6]['id23']); ?>
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[6][0]" value="<?php if (isset($openingtime[6][0])) echo $openingtime[6][0]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[6][1]" value="<?php if (isset($openingtime[6][1])) echo $openingtime[6][1]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[6][2]" value="<?php if (isset($openingtime[6][2])) echo $openingtime[6][2]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[6][3]" value="<?php if (isset($openingtime[6][3])) echo $openingtime[6][3]; ?>">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-4">
                        <p class="mb-0">Sonntag</p>
                        <?php if (isset($openingtime[0]['id01'])) echo form_hidden('day[0][id01]', $openingtime[0]['id01']); ?>
                        <?php if (isset($openingtime[0]['id23'])) echo form_hidden('day[0][id32]', $openingtime[0]['id23']); ?>
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[0][0]" value="<?php if (isset($openingtime[0][0])) echo $openingtime[0][0]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[0][1]" value="<?php if (isset($openingtime[0][1])) echo $openingtime[0][1]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[0][2]" value="<?php if (isset($openingtime[0][2])) echo $openingtime[0][2]; ?>">
                    </div>
                    <div class="col-2">
                        <input type="time" class="form-control" name="day[0][3]" value="<?php if (isset($openingtime[0][3])) echo $openingtime[0][3]; ?>">
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <input type="hidden" name="identifier" value="formOpeningtime">
                <input type="hidden" name="center_id" value="<?= $center['data']['0']->id ?>">
                <input type="submit" value="Ändern" class="form-control btn btn-warning">
            </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>
