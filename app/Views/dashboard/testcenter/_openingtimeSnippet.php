<table class="table-sm text-sm text-muted">
<?php foreach ($openingtime AS $key => $value) : ?>
    <tr>
        <td>
            <?php if ($key == 1) echo 'Montag'; ?>
            <?php if ($key == 2) echo 'Dienstag'; ?>
            <?php if ($key == 3) echo 'Mittwoch'; ?>
            <?php if ($key == 4) echo 'Donnerstag'; ?>
            <?php if ($key == 5) echo 'Freitag'; ?>
            <?php if ($key == 6) echo 'Samstag'; ?>
            <?php if ($key == 0) echo 'Sonntag'; ?>
        </td>
        <td>
            <?php if (isset($value[0])) echo substr($value[0], 0, 5).' - '; if (isset($value[1])) echo substr($value[1], 0, 5).' Uhr'; ?>
        </td>
        <td>
            <?php if (isset($value[2])) echo substr($value[2], 0, 5).' - '; if (isset($value[3])) echo substr($value[3], 0, 5).' Uhr'; ?>
        </td>
    </tr>
<?php endforeach; ?>
</table>