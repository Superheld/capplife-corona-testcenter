<p>
    Sehr geehrte Damen und Herren,
</p>
<p>Anbei erhalten Sie eine Benachrichtigung über ein positives Testergebnis:</p>
<p>
    Name: <?= $proband->fname.' '.$proband->lname ?><br />
    Geburtstag: <?= $proband->birthday ?><br />
    Anschrift: <?= $proband->street_no.', '.$proband->zip.' '.$proband->city; ?><br />
    Telefon: <?= $proband->phone ?><br />
    E-Mail: <?= $proband->email ?><br />
    Ausweis: <?= $proband->passport ?><br />
    Testart: <?= $order; ?>
</p>
<small>(Fehlende Daten wurden vom Probanden nicht angegeben.)</small>
<p>
    Kontakt zum Testpartner:
</p>
<p>
    Name: <?= $partner->name ?><br />
    Telefon: <?= $partner->phone ?><br />
    E-Mail: <?= $partner->email ?><br />
    Zulassung: <?= $partner->zulassung ?>
</p>
<small>
    Powered by CAPPLIFE - Testcenter-Checkin<br />
    https://capplife.de
</small>