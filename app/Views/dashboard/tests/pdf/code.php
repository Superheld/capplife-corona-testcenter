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
        }

        img {
            margin: 0;
            padding: 0;
        }

    </style>
</head>

<body>
    <img src="<?= $code[0]->zulassungQr; ?>" width="100">
    <p style="float: right">
        <strong><?= $code[0]->hersteller; ?></strong><br />
        <?= $code[0]->testname; ?><br />
        <?= $code[0]->zulassung; ?><br />
    </p>
</body>
</html>

