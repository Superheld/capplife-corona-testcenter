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

        .text {
            position: absolute;
            left: 100px;
        }

        .img {
            position: absolute;
            left: 0px;
        }

    </style>
</head>

<body>
<img src="<?= $proband->qrCodeImage; ?>" width="100" class="img">
<div class="text">
    <p>
        <?= $proband->fname; ?> <?= $proband->lname; ?>,
        <?= $proband->street_no; ?>,
        <?= $proband->zip; ?> <?= $proband->city; ?>
    </p>
    <p>
        Ausweis: <?= $proband->passport; ?><br />
        Geb.: <?= $proband->birthday; ?><br />
        <strong>
            Antwort: <?= $proband->answer; ?><br />
            CWA: <?= $proband->cwa; ?>
        </strong>
    </p>
</div>
</body>
</html>

