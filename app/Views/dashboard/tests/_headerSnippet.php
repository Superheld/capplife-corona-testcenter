<div class="d-flex justify-content-between mb-3">
    <div class="flex-fill">
        <h1>Tests</h1>
        <small>Übersicht über eingekaufte Tests und deren Verwendung. </small>
    </div>

    <div class="mt-3">
    <?php if (isset($user['partner']) AND $user['partner'] == 1) : ?>

        <button class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#testsAddForm">Test hinzufügen</button>
        <?= $this->include('dashboard/tests/_addForm'); ?>

    <?php endif; ?>
    </div>
</div>