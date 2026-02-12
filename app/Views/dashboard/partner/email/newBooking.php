<p>
    Folgende Buchung wurde getätigt:
</p>
<?php foreach ($mail AS $key => $value) : ?>

    <?php if ($key == 'Testcenter') : ?>
        <p><?= $value; ?></p>
    <?php else : ?>
        <p>
            <strong><?= $key ?></strong><br />
            <?php foreach ($value AS $k => $v) : ?>
                Datum: <?= $v['Datum']; ?> - Uhrzeit: <?= $v['Uhrzeit']; ?><br />
            <?php endforeach; ?>
        </p>
    <?php endif ?>

<?php endforeach; ?>

<small>CAPPLIFE Testcenter Checkin</small>