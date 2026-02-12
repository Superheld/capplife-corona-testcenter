<html lang="de">

<head>
    <meta charset="utf-8">
    <meta name="description" content="Zertifikat">

    <style>

        @page {
            margin: 2mm;
        }

        body {
            font-family: Helvetica, Arial, sans-serif;
        }

        p {
            font-size: 2mm;
            margin-top: 2mm;
            margin-right: 5mm;
        }

        img {
            margin: 0;
            padding: 0;
        }

    </style>
</head>

<body>
<?php $i = FALSE; foreach ($code AS $item): ?>
<img src="<?= $item; ?>" width="100">
<p style="float: right">
    Hiermit bestätige ich<br />meine Testung
</p>
<?php endforeach; ?>
</body>
</html>

