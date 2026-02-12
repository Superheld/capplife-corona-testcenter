
<p>Hallo!</p>
<p>
    Für den Zugang zu Ihrer Corona-App wurde ein neues Passwort beantragt. Wenn Sie kein
    neues Passwort beantragt haben, müssen Sie nichts tun. Möchten Sie aber ein
    neues Passwort festlegen, dann geben Sie den hier angegebenen Code auf der Webseite ein.
    Sollten Sie die Seite geschlossen haben, können Sie auch dem Link folgen.
</p>

<p>
    Code: <?= $hash ?><br />
    Link: <a href="<?= site_url('dashboard/reset-password') . '?token=' . $hash ?>">Zum Formular</a>.
</p>
