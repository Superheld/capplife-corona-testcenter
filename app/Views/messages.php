<?php if (session()->has('error')) : ?>
<div class="position-fixed bottom-0 start-50 translate-middle-x p-3 my-3" style="z-index: 11">
    <div id="liveToast" class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-primary">
            <strong class="me-auto">Info!</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body bg-secondary">
            <?= session('error') ?>
        </div>
    </div>
</div>
<?php endif ?>

<?php if (session()->has('errors')) : ?>
<div class="position-fixed bottom-0 start-50 translate-middle-x p-3 my-3" style="z-index: 11">
    <div id="liveToast" class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-primary">
            <strong class="me-auto">Info!</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body bg-secondary">
            <ul>
            <?php foreach (session('errors') as $error) : ?>
                <li><?= $error ?></li>
            <?php endforeach ?>
            </ul>
        </div>
    </div>
</div>
<?php endif ?>


<?php if (isset($messages)) : ?>
<div class="position-fixed bottom-0 start-50 translate-middle-x p-3 my-3" style="z-index: 11">
    <div id="liveToast" class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-primary">
            <strong class="me-auto">Info!</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body bg-secondary">
        <?php if (is_string($messages)) : ?>
            <?= $messages; ?>
        <?php else : ?>
            <ul class="list-inline">
            <?php foreach ($messages['validation'] as $error) : ?>
                <li class="list-inline-item"><?= $error ?></li>
            <?php endforeach ?>
            </ul>
        <?php endif ?>
        </div>
    </div>
</div>
<?php endif ?>
