<html lang="de">

<head>
    <meta charset="utf-8">
    <meta name="description" content="Zertifikat">

    <style>

        @page {
            margin: 75px;
        }

        footer {
            position: fixed;
            bottom: -50px;
            left: 0px;
            right: 0px;
            height: 60px;
            padding: 20px;

            /** Extra personal styles **/
            background-color: grey;
        }

        body {
            font-family: Helvetica, Arial, sans-serif;
        }

        h1 {
            font-size: 18px;
        }

        h2 {
            font-size: 14px;
            margin-bottom: 0px;
        }

        h3 {
            font-size: 12px;
            margin: 5px 3px;
            font-weight: lighter;
        }

        p {
            font-size: 10px;
            margin: 5px 3px;
        }

        small {
            font-size: 8px;
            font-weight: lighter;
        }

        table {
            width: 100%;
        }

        .table-top {
            border: 0px;
        }

        .table-content tr td {
            border-style: solid;
            border-color: #1e1e1e;
            border-width: 1px;
        }

        .td-20 { width: 20%; }
        .td-30 { width: 30%; }
        .td-40 { width: 40%; }
        .td-50 { width: 50%; }
        .td-60 { width: 60%; }

        .align-right { text-align: right; }
        .align-center { text-align: center; }

    </style>

    <title>Testzertifikat</title>

</head>

<body>
<table class="table-top">

    <tr>
        <td class="td-20">
            <img src="<?= $logo['capplife'] ?>" width="100px"/>
        </td>
        <td class="td-60">
            <h1>
                <strong>
                    Bescheinigung über das Vorliegen eines positiven oder negativen
                    Antigentests zum Nachweis des SARS-CoV-2 Virus <small>Test result certification</small>
                </strong>
            </h1>
        </td>
        <td class="td-20 align-right">
            <?php if ($logo['partner'] != '') : ?>
            <img src="<?= $logo['partner'] ?>" width="100px"/>
            <?php endif ?>
        </td>
    </tr>
</table>


<br >
<hr />
<br />

<h2>Testzentrum/Teststelle <small>Testing centre</small></h2>

<table class="table-content">
    <tr>
        <td class="td-40">
            <h3>Anschrift, Teststellen-Nr. <small>Name, address, testing centre number</small></h3>
        </td>
        <td>
            <p>
                <?= $result[0]->partner_name ?><br />
                <?= $result[0]->partner_anschrift ?><br />
                <?= $result[0]->partner_zulassung ?>
            </p>
        </td>
    </tr>
</table>

<h2>Getestete Person <small>Tested person</small></h2>


<table class="table-content">
    <tr>
        <td class="td-40">
            <h3>Name <small>Forename Surname</small></h3>
        </td>
        <td><p><?= $result[0]->proband_name ?></p></td>
    </tr>
    <tr>
        <td><h3>Anschrift <small>Address</small></h3></td>
        <td><p><?= $result[0]->proband_anschrift ?></p></td>
    </tr>
    <tr>
        <td><h3>Geburtsdatum <small>Date of birth</small></h3></td>
        <td><p><?= $result[0]->proband_birthday ?></p></td>
    </tr>
    <?php if (!empty($result[0]->passport)) : ?>
    <tr>
        <td><h3>Ausweisnummer <small>Passport</small></h3></td>
        <td><p><?= $result[0]->passport ?></p></td>
    </tr>
    <?php endif ?>
</table>

<h2>Test zum direkten Erregernachweis des Coronavirus SARS-CoV-2 <small>Covid-19 test</small></h2>

<table class="table-content">
    <tr>
        <td class="td-40"><h3>Name des Tests <small>Test name</small></h3></td>
        <td><p><?= $result[0]->test_name ?></p></td>
    </tr>
    <tr>
        <td><h3>Hersteller <small>Manufacturer</small></h3></td>
        <td><p><?= $result[0]->test_producer ?></p></td>
    </tr>
    <tr>
        <td><h3>Test-Art <small>Test type</small></h3></td>
        <td><p>Antigen-Schnelltest (Rapid antigen test)</p></td>
    </tr>
    <tr>
        <td><h3>Testung <small>Testing</small></h3></td>
        <td><p>Testung durch Leistungserbringer i.S.d. §6 Abs. 1 TestV (Test by service provider)</p></td>
    </tr>
    <tr>
        <td><h3>Durchgeführt durch <small>Test conducted / supervised by</small></h3></td>
        <td><p>Mitarbeiter des Testzentrums</p></td>
    </tr>
    <tr>
        <td><h3>Testdatum und Uhrzeit <small>Date and time of the test</small></h3></td>
        <td bgcolor="#d3d3d3"><p><?= $result[0]->testung_time ?></p></td>
    </tr>
    <tr>
        <td><h3>Ergebnis <small>Result of the test</small></h3></td>
        <td bgcolor="#d3d3d3"><p><?= $result[0]->result ?></p></td>
    </tr>
</table>

<br >
<hr />
<br />

<table  class="table-content">
    <tr>
        <td class="td-50">
            <p>
                Dieses Zertifikat wurde digital erstellt.<br />
                Überprüfen Sie die Echtheit mit CAPPLIFE.
            </p>
        </td>
        <td class="align-center">
            <img src="<?= $result[0]->order_qr_img ?>" width="200px">
        </td>
    </tr>
</table>


    <footer>
        <p>
            <strong>Hinweis:</strong>
            Wer dieses Dokument fälscht oder nachträglich verändert oder das unechte oder verfälschte Dokument gebraucht, handelt
            strafbar. Strafbar ist es auch, ein objektiv unrichtiges Gesundheitszeugnis gegenüber Behörden oder Versicherungen zu
            gebrauchen.
        </p>
        <p>
            <strong>Note:</strong>
            Anybody forging or subsequently altering this document or using the forged or falsified document may be prosecuted. It is
            also a criminal offence to present an objectively incorrect health certificate to the authorities or insurance companies.
        </p>
    </footer>

</body>
</html>

