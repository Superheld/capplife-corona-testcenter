# CoronaApp

Eine Testcenter-Management-App, die ich während Corona in ca. 6-8 Wochen gebaut habe. Dabei habe ich gleichzeitig CodeIgniter 4 gelernt - LLMs gab es damals noch nicht, also wurde alles ergoogelt und aus der CI4-Doku zusammengesucht.

Die App war produktiv im Einsatz und hat echte Testzentren unterstützt.

**Der Code enthält bekannte Sicherheitslücken und sollte nicht produktiv genutzt werden.** Es gibt weder eine Installationsanleitung noch ein Datenbankschema im Repo. Dieses Repository dient als Portfolio-Showcase.

---

## Was die App kann

### Probanden-Bereich

Der Bereich für Testpersonen (Probanden), ohne klassisches Passwort-Login - stattdessen Gerätebindung per Cookie und Verifizierungscode per Mail.

- **Haushaltsverwaltung** - Ein Hauptaccount kann Familienmitglieder anlegen, inklusive Kinder (mit Einverständniserklärung). Kinder bekommen ein eigenes Geräte-Binding mit eingeschränktem Zugriff auf nur ihre eigenen Daten
- **Geräteverwaltung** - Mehrere Geräte pro Account möglich, einzeln abmeldbar. Bei jedem Aufruf wird Browser, OS und Gerätename in der DB gespeichert
- **QR-Code Checkin** - Jeder Proband bekommt einen eigenen QR-Code (als SVG gerendert), den er im Testzentrum vorzeigt. Slider-View wenn mehrere Haushaltsmitglieder existieren
- **Testergebnisse** - Übersicht aller Tests mit Status (offen, negativ, positiv), digitale Bestätigung per Klick, PDF-Zertifikat ansehen und per Mail nochmal zuschicken lassen

### Terminbuchung

Der aufwändigste Teil der App. Der Buchungsflow läuft über drei Schritte:

1. **Testart wählen** - Für jedes Haushaltsmitglied einzeln eine Testart auswählen (Bürgertest, Freitestung, etc.), plus Angaben zu CWA-Anbindung und gewünschter Ergebnisübermittlung
2. **Testcenter wählen** - Es werden nur Testcenter angezeigt, die die gewählte Testart auch anbieten und Terminbuchung aktiviert haben
3. **Zeitslot wählen** - Hier steckt die eigentliche Logik:

Die Slot-Berechnung im `OpeningtimeModel`:
- Nimmt die Öffnungszeiten des Centers (mit Unterstützung für geteilte Zeiten, z.B. vormittags + nachmittags)
- Generiert daraus Zeitslots anhand der konfigurierbaren Blockgröße (2, 5, 7, 10 oder 15 Minuten)
- Pro Zeitslot gibt es eine konfigurierbare Anzahl paralleler Plätze (z.B. 3 Tester gleichzeitig)
- Bereits gebuchte Slots werden automatisch abgeglichen - komplett belegte Zeiten verschwinden aus der Auswahl
- Vergangene Uhrzeiten des aktuellen Tages werden ausgeblendet
- Das Ergebnis wird nach Datum sortiert für die nächsten 7 Tage angezeigt

Nach der Buchung erhält der Partner eine Mail mit allen Details. Nicht wahrgenommene Termine werden nach 6 Stunden automatisch aufgeräumt.

### Dashboard für Testcenter

Login mit drei Rollen: Superadmin (sieht alles), Partner (eigene Testcenter), Tester (nur testen).

- **Partner-Verwaltung** - Superadmin kann Partner anlegen/bearbeiten, mit Logo-Upload, Positiv-Meldungs-Mail ans Gesundheitsamt konfigurieren
- **Testcenter-Verwaltung** - Öffnungszeiten pflegen (zwei Schichten pro Tag möglich), angebotene Testarten festlegen, Slot-Konfiguration (Blockgröße und parallele Plätze)
- **Mitarbeiter-Verwaltung** - Anlegen mit automatischer Aktivierungsmail, Rollen zuweisen/entfernen, Aktiv/Inaktiv-Status
- **Testungsworkflow** - Der Kern der App, läuft in Schritten:
  1. *Scan* - Kunden-QR und Proben-QR scannen, Symptome erfassen
  2. *Abstrich* - Testart auswählen, vorhandene Buchung zuordnen oder Walk-In, verwendeten Test (Hersteller/Charge) eintragen
  3. *Ergebnis* - Positiv/Negativ/Fehlerhaft eintragen
  4. *Abschluss* - PDF-Zertifikat wird automatisch generiert (mit DomPDF, QR-Code zur Verifikation, Partner-Logo), per Mail an den Probanden geschickt. Bei positiven Tests geht automatisch eine Meldung an die hinterlegte Adresse (Gesundheitsamt)
- **Proben-Labels** - Testcenter können QR-Code-Labels für Proben generieren und als PDF drucken (eigenes Papierformat für Labeldrucker)
- **Abrechnungs-Export** - Partner können Abrechnungen nach Zeitraum exportieren

### Verifikation

Öffentliche Seite, auf der jeder ein Testzertifikat per QR-Code prüfen kann. Zeigt Name, Geburtsdatum, Ergebnis und Testdatum an. Außerdem die Bestätigungsseite, auf der Probanden ihre Testung digital bestätigen (als Alternative zur Unterschrift vor Ort).

## Tech-Stack

- PHP 7.4+ / CodeIgniter 4
- Myth/Auth (Login, Rollen, Berechtigungen)
- Bootstrap Material Dashboard
- FullCalendar (Terminkalender)
- chillerlan/QRCode
- MySQL / MariaDB

## Projektstruktur

```
app/
  Controllers/
    Proband.php          # Probanden-Frontend
    Dashboard.php        # Backend für Testcenter-Betreiber
    Verification.php     # Zertifikats-Prüfung
    AuthController.php   # Login, Registrierung, Passwort-Reset
  Models/
    ProbandModel.php     # Probanden-Daten
    OrderModel.php       # Buchungen und Bestellungen
    TestungenModel.php   # Testdurchführungen und Ergebnisse
    CenterModel.php      # Testzentren
    PartnerModel.php     # Partner/Betreiber
    DeviceModel.php      # Geräteverwaltung fürs Probanden-Login
  Views/
    proband/             # Probanden-Views
    dashboard/           # Dashboard-Views
    verification/        # Verifikations-Views
  Helpers/
    nm_allgemeiner_helper.php
    nm_pdf_helper.php
    nm_mail_helper.php
public/
  bootstrap/             # Material Dashboard Assets
```

## Bekannte Sicherheitslücken

Den Code habe ich nachträglich mit AI-Unterstützung analysiert. Dabei ist einiges aufgefallen, was ich damals nicht bedacht hatte.

### SQL Injection

An einigen Stellen wird User-Input direkt in SQL-Strings eingebaut:

- `OrderModel.php` - `'testcenter_id = '.$id` direkt im WHERE
- `ProbandModel.php` - `->set('birthday', '...', FALSE)` - das `FALSE` schaltet CI4s Escaping ab

CI4 hätte mich eigentlich geschützt, aber ich habe den Schutz unwissentlich umgangen. `->where('testcenter_id', $id)` mit zwei Parametern wäre sicher gewesen.

### Schwache ID-Generierung

```php
sha1(rand() . $data['vorname'] . time())  // user_qr
sha1(time() . rand(100000, 999999))       // device_id
rand('123456', '987654')                   // verification code
```

`rand()` ist nicht kryptographisch sicher, `time()` ist vorhersagbar, und `sha1()` macht aus schwachen Daten nur längere Strings, keine besseren. `bin2hex(random_bytes(32))` wäre richtig gewesen.

### Cookie-Auth für Probanden

Das Probanden-Login basiert auf zwei Cookies (`app_id`, `device_id`) ohne Signing oder Verschlüsselung, 1 Jahr gültig. Cookies sind clientseitig manipulierbar. Serverseitige Sessions wären die bessere Wahl gewesen.

### AutoRoute

`setAutoRoute(true)` macht jede public-Methode in jedem Controller per URL erreichbar. Explizite Routen wären sicherer.

### IDOR

An einigen Stellen werden IDs aus Formularen direkt für Datenbankoperationen verwendet, ohne zu prüfen ob der User auf diese Daten zugreifen darf.

### Fehlende break-Statements

In den Controllern fehlen an mehreren Stellen `break`s in Switch-Cases. Dadurch fällt z.B. `employeeEdit` in `employeeGroupAdd` durch und `editProband` in `deleteProband`. Das sind echte Bugs.

### Regex-Validierung

`regex_match[/[a-zA-Z ÄäÖöÜüß]/]` prüft nur ob mindestens ein Buchstabe vorkommt - nicht ob der ganze String sauber ist. Ohne `^` und `$` Anker bringt das wenig.

## Was ich daraus gelernt habe

- Frameworks schützen, solange man auf ihrem vorgesehenen Weg bleibt. Sobald man raw SQL schreibt oder Escape-Parameter abschaltet, ist man auf sich allein gestellt
- `sha1(rand().time())` sieht zufällig aus, ist es aber nicht
- 1300 Zeilen in einem Controller mit verschachtelten Switch-Cases - da übersieht man fehlende `break`s fast zwangsläufig
- "User ist eingeloggt" reicht nicht - es muss auch geprüft werden, ob er auf genau diese Daten zugreifen darf
- Unter Zeitdruck entstehen technische Schulden. Die App hat funktioniert, aber ein Security-Review hätte nicht geschadet

## Was ich heute anders machen würde

- Konsequent den Query Builder nutzen, nie `FALSE` als Escape-Parameter
- `random_bytes()` für IDs und Tokens
- Serverseitige Sessions statt Cookie-Auth
- Explizite Routen statt AutoRoute
- Dünnere Controller, Business-Logik in Services auslagern
- Ownership-Checks bei jeder Datenoperation
- Rate-Limiting für Login und Verifikation

---

*Nachträgliche Analyse mit Claude (Anthropic), Februar 2025.*
