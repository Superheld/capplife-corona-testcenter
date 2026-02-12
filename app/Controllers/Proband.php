<?php

namespace App\Controllers;

use App\Models\{OpeningtimeModel, PartnerModel, DeviceModel, OrderModel, ProbandModel};
use CodeIgniter\{Router\Exceptions\RedirectException, I18n\Time};
use Config\Services;
use chillerlan\{QRCode\QRCode, QRCode\QROptions};
use DateTime;
use ReflectionException;

class Proband extends BaseController
{

    protected $qr;
    protected $probands;
    protected $orders;
    protected $devices;
    protected $haushalt;
    protected $userBinding;

    protected $debugApp = 'niemand';

    public function __construct()
    {
        $options = new QROptions([
            'version'    => 5,
            'outputType' => QRCode::OUTPUT_MARKUP_SVG,
            'svgOpacity' => '1',
        ]);

        $this->qr = new QRCode($options);

        $this->probands = new ProbandModel();
        $this->orders   = new OrderModel();
        $this->devices  = new DeviceModel();

        $this->data['userBinding'] = $this->devices->getBinding();
    }

    public function index()
    {
        // INDEX FÜR DIE GESAMTE SEITE!

        // Prüfen, ob die AppID vorhanden ist und dementsprechend die Buttons generieren
        if (get_cookie('app_id'))
            $hasAppId = TRUE;
        else
            $hasAppId = FALSE;

        echo view('landingpage', ['hasAppId' => $hasAppId]);
    }

    /**
     * @throws ReflectionException
     * @throws RedirectException
     */
    public function home()
    {
        checkProbandIsLoggedIn();

        /**** AppID prüfen und zurücksetzen oder erneuern ***/
        // Muss noch vor der Prüfung zwecks View gemacht werden!

        // Update device usage
        $this->devices->updateDevice();

        /**** Hauptmenü anzeigen ****/

        // Alle User auslesen
        if (is_null($this->data['userBinding']))
        {
            $this->data['proband']['list'] = $this->probands->getById(get_cookie('app_id'));
        }
        // Nur einen User auslesen
        else
        {
            $this->data['proband']['list'] = readableKeys($this->probands->getById(get_cookie('app_id'), $this->data['userBinding']));
            $this->data['proband']['age']  = dateTimeDiff($this->data['proband']['list'][0]->birthday, 'today', 'YEAR');
        }

        $probands_ids = $this->probands->extract($this->data['proband']['list'], 'id');

        // Nach Ergebnissen sehen
        $results = $this->orders->resultsOfProband($probands_ids)->findAll();

        if (count($results) >= 1)
            $this->data['hasResults'] = TRUE;
        else
            $this->data['hasResults'] = FALSE;

        echo view('proband/welcome', $this->data);
    }

    /**
     * @throws ReflectionException
     * @throws RedirectException
     */
    public function device($step = NULL, $code = NULL)
    {
        /*** *** Neues Device registrieren *** ***/
        // Aber nur, wenn keine app-id vorhanden ist
        // wenn doch, dann direkt in den Account leiten.

        if (!get_cookie('app_id') OR !get_cookie('device_id'))
        {
            // Falls ein Fragment vorhanden, nochmal schnell löschen.
            set_cookie('app_id', '', time()-1000);
            set_cookie('device_id', '', time()-1000);

            $data['step'] = $step;
            $data['code'] = $code;

            switch ($this->request->getVar('identifier'))
            {
                case ('sendCode'):
                {
                    // AppID zur Mailadresse finden
                    $proband = $this->probands->select('id, app_id, email, is_first')
                        ->where([
                            'email' => $this->request->getVar('email'),
                            'app_id !=' => 'CENTER'
                        ])
                        ->orderBy('is_first', 'ASC')
                        ->findAll();

                    // Weiter nur, wenn eine gefunden wurde
                    if (count($proband) != 0)
                    {
                        // Wenn die Mailadresse mit einem is_first markiert ist, dann vollen zugang erstellen,
                        // Ansonsten nur einen Teilzugang wie bei Kindern.
                        if ($proband[0]->is_first == '0')
                            $child = $proband[0]->id;
                        else
                            $child = NULL;

                        $this->devices->where('device_id IS NULL')->where('app_id', $proband[0]->app_id)->delete();
                        $data['messages'] = $this->devices->sendRegistration($proband[0]->app_id, $proband[0]->email, $child);

                        if ($data['messages'] == TRUE)
                        {
                            $data['messages'] = 'Die E-Mail mit dem Anmeldecode wurde verschickt. ';
                            $data['step']     = 'check';
                        }
                    }
                    else
                        $data['messages'] = 'Die E-Mail-Adresse existiert nicht in unserer Datenbank. ';

                    break;
                }

                case ('checkCode') :
                {
                    // AppId zur Mailadresse finden (doppelte Sicherheit)
                    $proband = $this->probands->select('app_id, birthday')
                        ->where('email', $this->request->getVar('email'))
                        ->groupBy('app_id')
                        ->find();

                    $cnt = $this->devices->select('app_id')
                        ->where([
                            'app_id'            => $proband[0]->app_id,
                            'verification_code' => $this->request->getVar('code')
                        ])->countAllResults();

                    // Wenn alles passt
                    // dann app_id und device_id im browser speichern >>> Kunde ist online
                    if ($cnt == 1)
                    {
                        // Device-ID erstellen
                        $deviceId = generateID();

                        // Alter prüfen

                        // Device registrieren
                        if ($this->devices->setDevice($proband[0]->app_id, $this->request->getVar('code'), $deviceId))
                        {
                            set_cookie('app_id', $proband[0]->app_id, 31536000);
                            set_cookie('device_id', $deviceId, 31536000);

                            return redirect()->to('/proband')->withCookies();
                        }
                        else
                            $data['messages'] = 'Beim registrieren des Geräts ist ein Fehler aufgetreten. Bitte versuchen Sie es noch einmal. ';
                    }
                    else
                        $data['messages'] = 'Code oder E-Mail sind nicht in der Datenbank. Oder der Code ist abgelaufen. ';

                    break;
                }
            }

            echo view('proband/formRegisterDevice', $data);
        }
        // Wenn AppID und DeviceId vorhanden, dann ...
        else
        {
            switch ($step)
            {
                // Auf die Startseite, wenn nichts unternommen werden soll
                default:
                {
                    return redirect()->to('/proband');
                    break;
                }

                /*** *** Deviceverwaltung *** ***/

                case ('manage') :
                {
                    checkProbandIsLoggedIn();

                    // Als erstes, wie immer, Formularkram
                    if ($this->request->getVar('identifier') == 'deleteDevice')
                    {
                        // Schon mal vorab bestätigen. Super Strategie ;-)
                        session()->setFlashdata('messages', 'Benutzer erfolgreich abgemeldet.');

                        // Gewähltes Gerät entfernen
                        $this->devices->where([
                            'device_id' => $this->request->getVar('id'),
                            'app_id'    => get_cookie('app_id'),
                        ])->delete();

                        // Wenn es dieses war, dann auch gleich kicken.
                        if ($this->request->getVar('id') == get_cookie('device_id'))
                            checkProbandIsLoggedIn(TRUE);
                    }

                    // Update device
                    $this->devices->updateDevice();

                    // Alle Devices auslesen, abhängig vom binding
                    if (is_null($this->data['userBinding']))
                        $data['devices'] = $this->devices->getAll()->findAll();
                    else
                        $data['devices'] = $this->devices->getAll($this->data['userBinding'])->findAll();

                    echo view('proband/devices', $data);
                    break;
                }
            }
        }

    }

    public function add()
    {

        /**** Doing formularzeug ****/
        // ...if something happens with forms
        switch ($this->request->getVar('identifier')) {

            // Subject Forms
            case ('addProband') :
            {

                // check date
                $dataArray = explode('.', $this->request->getVar('geburtstag'));

                if (count($dataArray) == '3' AND checkdate($dataArray[1], $dataArray[0], $dataArray[2]) == TRUE)
                {
                    $cnt = 0;

                    // Check for mail wenn neu, also ohne app-id
                    if (!get_cookie('app_id')) {

                        // Auf U18 prüfen.
                        // U18 geht nur über die Eltern

                        $bt2 = Time::parse($this->request->getVar('geburtstag'));

                        if ($bt2->getAge() < 18) {
                            return redirect()->back()->with('messages', 'Einen Account für Minderjährige können nur 
                                die Erziehungsberechtigten anlegen. Im Anschluss kannst Du mit Deiner E-Mailadresse 
                                dich anmelden. 
                            ');
                        }

                        // Prüfen, ob ein Account bereits als Hauptaccount besteht.
                        // Mailadressen dürfen nur ein mal Hauptaccount sein.
                        $cnt = $this->probands->where([
                            'email' => $this->request->getVar('email'),
                            'is_first' => '1',
                            'app_id !=' => 'CENTER'
                        ])->countAllResults();


                    }

                    // Registrierung nur, wenn Mail nicht in der DB
                    if ($cnt == 0) {
                        // Auf U18 prüfen.
                        // wenn U18, dann nur mit Dingensbestätigungerklärung

                        if (dateTimeDiff($this->request->getVar('geburtstag'), 'today', 'YEAR') < 18) {
                            if ($this->request->getVar('u18') != 'on') {
                                return redirect()->back()->withInput()->with('messages', 'Bei Kindern und Jugendlichen 
                                    benötigen wir eine Einverständniserklärung zur Testung. Danke. 
                                ');
                            }
                        }

                        $return = $this->probands->add(
                            $this->request->getVar(),
                            get_cookie('app_id')
                        );

                        // Speichern
                        // Und Device-ID sichern
                        if ($return !== FALSE) {
                            // Wenn es noch kein cookie gab, es also der erste war, der eingerichtet wurde,
                            // Dann muss auch eine DeviceID erstellt und gespeichert werden
                            if (!get_cookie('app_id')) {
                                $deviceId = generateID();

                                $this->devices->builder()
                                    ->set([
                                        'app_id' => $return,
                                        'device_id' => $deviceId,
                                        'status' => 'TRUE',
                                    ])->insert();

                                set_cookie('device_id', $deviceId, 31536000);
                            }

                            // Jetzt darf auch die appId gesetzt werden
                            set_cookie('app_id', $return, 31536000);

                            return redirect()->to('/proband')->withCookies();
                        } // Oder Fehler aus der Validierung im Model ausgeben
                        else {
                            $this->data['messages']['validation'] = $this->probands->errors();
                        }
                    } else {
                        $this->data['messages'] = 'Die E-Mail-Adresse ist bereits in Verwendung. 
                            <a href="/proband/register">Sende mir einen neuen Anmeldecode zu</a>. 
                        ';
                    }
                }
                else
                {
                    return redirect()->back()->with('messages', 'Das Datum entspricht nicht dem benötigten Format. ')->withInput();
                }
            }
        }


        // Check AppId if we have to add the first or another customer
        if (get_cookie('app_id'))
            $this->data['form']['type'] = 'more';
        else
            $this->data['form']['type'] = 'first';

        echo view('proband/formAdd', $this->data);
    }

    /**
     * @throws RedirectException
     * @throws \Exception
     */
    public function edit($id = NULL)
    {
        checkProbandIsLoggedIn();

        /**** Doing formularzeug ****/
        // ...if something happens with forms
        switch ($this->request->getVar('identifier')) {

            case ('editProband') :
            {
                $this->data['messages'] = '';

                $chkData = $this->probands->select('is_first, app_id')->find($this->request->getVar('id'));

                if ($chkData->app_id == get_cookie('app_id'))
                {
                    // Wenn ja, dann Adressdaten ändern zulassen
                    if ($chkData->is_first == '1')
                    {
                        $editFirst = $this->probands->editFirst($this->request->getVar());

                        if ($editFirst === FALSE)
                            $this->data['messages']['validation'] = $this->probands->errors();

                        else
                            $this->data['messages'] .= 'Allgemeine Daten wurden erfolgreich abgelegt. ';
                    }

                    // Rest ändern
                    $editPrivate = $this->probands->editPrivate($this->request->getVar());

                    if ($editPrivate === FALSE)
                        $this->data['messages']['validation'] = $this->probands->errors();

                    else
                        $this->data['messages'] .= 'Deine persönlichen Daten wurden erfolgreich gespeichert. ';

                    $this->data['messages'] .= '<a href="/proband" class="btn btn-primary">Hauptmenü</a>';

                    break;
                }
                else
                {
                    $this->data['messages'] .= 'Die Änderung konnte nicht durchgeführt werden. Bitte melde Dich 
                        neu an. Wenn der Fehler weiterhin auftritt, melde Dich bei Deinem Testcenter. ';

                    checkProbandIsLoggedIn(TRUE);
                }

            }

            case ('deleteProband') :
            {
                // Hauptbenutzer gelöscht? Dann alles weg.
                if ($this->request->getVar('first') == '1')
                {
                    $done = $this->probands->remove(get_cookie('app_id'));
                }
                // Ansonsten nur das Haushaltsmitglied
                else
                    $done = $this->probands->remove(
                        get_cookie('app_id'),
                        $this->request->getVar('id')
                    );

                // Wenn das entfernen aus der DB erfolgreich war, den Rest erledigen
                if ($done)
                {
                    session()->setFlashdata('messages', 'Benutzer erfolgreich gelöscht.');

                    if ($this->request->getVar('first') == '1')
                    {
                        // Devices alle löschen
                        $this->devices->where('app_id', get_cookie('app_id'))->delete();

                        // Kicken
                        checkProbandIsLoggedIn(TRUE);
                    }

                    return redirect()->to('/proband')->withCookies();
                }
                else
                    $this->data['messages'] = 'Unbekannter Fehler beim löschen.';

                break;
            }

            case ('freeChild') :
            {
                // Mail mit Link senden
                // Mailadresse muss natürlich eine andere sein als XY
                // Ziel ist auch /devices
                $child = $this->probands->find($this->request->getVar(['id']));

                if (count($child) != 0)
                {
                    $this->data['messages'] = $this->devices->sendRegistration(get_cookie('app_id'), $child[0]->email, $this->request->getVar(['id']));

                    // If true fix
                    if ($this->data['messages'] == TRUE)
                        $this->data['messages'] = 'Die E-Mail mit dem Anmeldecode wurde verschickt. ';

                }
                else
                {
                    $this->data['messages'] = 'E-Mail-Adresse nicht gefunden, Einladung wurde nicht verschickt. ';
                }
            }
        }

        if (get_cookie('app_id'))
        {
            $this->data['proband'] = $this->probands->getById(
                get_cookie('app_id'),
                $id,
            );

            // Datenaufbereitung
            $this->data['proband'][0]->birthform = new Time($this->data['proband'][0]->birthday);
            $this->data['proband'][0]->age       = dateTimeDiff($this->data['proband'][0]->birthday, 'today', 'YEAR');

            echo view('proband/formEdit', $this->data);
        }
        else
        {
            echo view('proband/welcomeNew');
        }
    }

    /**
     * @throws ReflectionException
     * @throws RedirectException
     * @throws \Exception
     */
    public function booking($step = NULL)
    {
        checkProbandIsLoggedIn();

        $openingtimes = new OpeningtimeModel();

        switch ($step)
        {
            /**** **** Startseite einer Buchung **** ****/
            // Ausgabe aller Termine plus der Einstieg
            // in eine neue Buchungen.
            default:
            {
                // Beim Einstieg ggf. Session-Order-Data resetten
                $this->session->set('prop_order', []);

                /**** **** Formulare bearbeiten **** ****/
                // Entfernen einer Buchung ... bisher
                switch ($this->request->getVar('identifier'))
                {
                    // um z.B. eine Buchung zu entfernen
                    case ('delBooking') :
                    {
                        $this->orders->delete($this->request->getVar('id'));

                        break;
                    }
                }

                /*** Prüfung, ob es um ein gebundenes Device sich handelt ***/
                // NULL = Standard-Account, ID = Kinder-Gerät. Nur Parents können einblick nehmen.
                if (is_null($this->data['userBinding']))
                {
                    /**** **** Alle aus dem eigenen Haushalt **** ****/
                    // Alle Haushaltsmitglieder abfragen
                    // Oder eben
                    $this->data['haushalt'] = $this->probands->where('app_id', get_cookie('app_id'))->findAll();
                    $ids = $this->probands->extract($this->data['haushalt'], 'id');

                    /**** **** Alle Termine **** ****/
                    // Wenn ein Termin existiert, diesen anzeigen.
                    $this->data['orders'] = $this->orders->ordersOfProband($ids)->findAll();
                }

                if (count($this->data['orders']) != 0)
                {
                    // TODO: Ältere ungenutzte Termine automatisch löschen

                    // Testangebote auslesen
                    $this->data['offers'] =  $this->centers->getOfferFriendlyNames();

                    // Datumsangaben anpassen
                    foreach ($this->data['orders'] AS $key => $value)
                    {
                        $this->data['orders'][$key]->testcenter_time = new DateTime($this->data['orders'][$key]->testcenter_time);
                    }
                }

                $this->data['offer']['list']     = ['0' => 'Wähle einen Test'];
                $this->data['offer']['list']    += $this->probands->getOfferFriendlyNames();
                $this->data['offer']['selected'] = ['0'];

                echo view('proband/1_startBooking', $this->data);

                break;
            }

            /*** **** Auswahl des Testzentrums **** ***/
            // Es wird im zweiten Schritt ausgewählt, welches
            // Testzentrum den Test und Termine anbietet
            case ('center') :
            {
                $order = [];
                $offer = [];

                /**** **** Formulare bearbeiten **** ****/
                // Durchgehen, wer überhaupt einen Test will
                // Diese Daten werden erstmal in der Session gespeichert
                // Ohne Test muss es wieder zurückgehen
                if (is_array($this->request->getVar('offerType')))
                {
                    foreach ($this->request->getVar('offerType') AS $key => $value)
                    {
                        // Aktionen for die mit eingegebenen Test
                        if ($this->request->getVar('offerType')[$key] != '0')
                        {
                            // Build order-array pro proband
                            $order[] = [
                                'proband_id' => $key,
                                'offer_key' => $this->request->getVar('offerType')[$key],
                                'cwa' => $this->request->getVar('cwa')[$key],
                                'answer' => $this->request->getVar('answer')[$key],
                            ];

                            // Collect offer-keys for center query
                            $offer += [$this->request->getVar('offerType')[$key]];
                        }

                    }
                    // Wenn doch eine Bestellung vorliegt, Session mit Bestelldaten sichern
                    $this->session->set('prop_order', $order);
                }

                // Oder eben mit Fehlermeldung zurück
                if (count($order) == 0 AND count(session('prop_order')) == 0)
                    return redirect()->to('/proband/booking')->with('error', 'Es wurde kein Test ausgewählt.');

                // Alle Center ausgeben, die die gewählten Tests anbietet
                // (und mit Terminbuchung arbeitet)
                $this->data['center']['list'] = $this->centers->getCenterWithOffer($offer);

                echo view('proband/2_selectCenter', $this->data);

                break;
            }

            /*** **** BESTÄTIGUNG **** ***/
            // Als Letztes werden alle Daten nochmal angezeigt
            // Es kann dann auch die Uhrzeit gewählt werden
            // Erst im zweiten Schritt wird gespeichert.
            case ('confirm') :
            {
                /*** Schritt zwei ***/
                // Wird erkannt, wenn das Forumlar mit dem Datum eingetroffen ist.
                if ($this->request->getVar('identifier') == 'dateForm')
                {
                    /*** *** BUCHUNG FESTSCHREIBEN *** ***/
                    // ALle Probanden durchgehen und für jeden die
                    // gewählten Termine speichern

                    // Mail vorbereiten
                    $mailOrder['Testcenter'] = '';

                    foreach ($this->session->get('prop_order') AS $arr)
                    {
                        // Daten des Probanden auslesen
                        $proband = $this->probands->find($arr['proband_id']);

                        // Array anlegen
                        $mailOrder[$proband->fname.' '.$proband->lname] = [];

                        // Durch die gewählten Termine gehen und
                        // für jeden Termin einen Eintrag hinterlegen

                        foreach ($this->request->getVar('date') AS $key => $value)
                        {
                            // TODO: PRÜFEN OB TIMESOLT VERFÜGBAR IST. WENN NEIN, DANN DEN NÄCHSTEN BELEGEN

                            if ($value != 0)
                            {
                                if ($this->orders->save([
                                    'proband_id'        => $proband->id,
                                    'proband_name'      => $proband->fname.' '.$proband->lname,
                                    'proband_anschrift' => $proband->street_no.', '.$proband->zip.' '.$proband->city,
                                    'proband_birthday'  => $proband->birthday,
                                    'offer_key'         => $arr['offer_key'],
                                    'testcenter_id'     => $this->session->get('prop_center_id'),
                                    'testcenter_time'   => $key.' '.$value,
                                    'result_cwa'        => $arr['cwa'],
                                    'result_answer'     => $arr['answer'],
                                ]))
                                    $mailOrder[$proband->fname . ' ' . $proband->lname][] = [
                                        'Datum' => $key,
                                        'Uhrzeit' => $value,
                                    ];
                            }
                        }
                    }

                    $email = service('email');
                    $partners = new PartnerModel();

                    $center = $this->centers->select('partner_id, name')->find($this->session->get('prop_center_id'));
                    $partner = $partners->select('get_booking_mail, email')->find($center->partner_id);

                    if ($partner->get_booking_mail == 'TRUE' AND !empty($partner->email))
                    {
                        $mailOrder['Testcenter'] = $center->name;

                        $email->setTo($partner->email);
                        $email->setSubject('Neue Buchung eingegangen');
                        $email->setMessage(view('dashboard/partner/email/newBooking', ['mail' => $mailOrder]));
                        $email->send();
                    }

                    session()->remove('prop_order');
                    session()->remove('prop_center_id');

                    session()->setFlashdata('messages', 'Neue Buchung hinzugefügt.<a href="/proband" class="btn btn-primary w-100 mt-2 mb-0">Zur Hauptseite</a> ');

                    return redirect()->to('/proband/booking')->withCookies();
                    break;
                }
                /*** Schritt eins ***/
                else
                {
                    // write center to session if was selected
                    if ($this->request->getVar('identifier') == 'centerForm')
                    {
                        $this->session->set('prop_center_id', $this->request->getVar('center'));

                        // Auslesen der Centerdaten
                        $this->data['center']      = $this->centers->find(session('prop_center_id'));
                        $this->data['openingtime'] = $openingtimes->getOpeningtimes(session('prop_center_id'));

                        // Auslesen der Probandendaten // Offers
                        $probanden = [];
                        foreach ($this->session->get('prop_order') AS $item)
                            foreach ($item AS $key => $value)
                                if ($key == 'proband_id')
                                    $probanden[] = $value;

                        $this->data['probanden'] = $this->probands->whereIn('id', $probanden)->findAll();

                        $openingtimes->createSlots(
                            session('prop_center_id'),
                            $this->data['center']->booking_block,
                            $this->data['center']->booking_blocks,
                        );

                        // gebuchte slots
                        $openingtimes->blockSlots(
                            $this->orders->ordersOfCenter($this->request->getVar('center'))->findAll(),
                        );

                        /***********************************/
                        /**** **** **** DEBUG **** **** ****/
                        //if ($this->debugApp == get_cookie('app_id'))
                        //{
                        // echo print_r($this->orders->ordersOfCenter(session('prop_center_id'))->findAll()).print_r($openingtimes);
                        //}
                        /**** **** **** EN DE **** **** ****/
                        /***********************************/

                        $this->data['slots'] = $openingtimes->weekArray;

                        echo view('proband/3_orderConfirm', $this->data);

                        break;
                    }
                    else
                    {
                        // Direktaufruf ohne Daten
                        return redirect()->to('/proband')->with('messages', 'Seitenaufruf ohne Daten. Bitte Buchung nochmal beginnen. ');
                    }


                }
            }
        }
    }

    public function checkin($focus = NULL)
    {
        checkProbandIsLoggedIn();
        helper('nm_pdf');

        if (is_null($this->data['userBinding']))
            $this->data['checkins'] = $this->probands->getById(get_cookie('app_id'));
        else
            $this->data['checkins'] = $this->probands->getById(get_cookie('app_id'), $this->data['userBinding']);

        // Slider Aktivieren
        if ($focus == NULL)
            $this->data['checkins'][0]->slideStatus = 'active';

        foreach ($this->data['checkins'] AS $key1 => $value1)
        {
            foreach ($value1 AS $key2 => $value2)
            {
                if ($key2 == 'user_qr')
                    $this->data['checkins'][$key1]->qr = createQrImg($value2);
            }

            // Ggf. Sliderstatus überschreiben
            if ($this->data['checkins'][$key1]->user_qr == $focus)
                $this->data['checkins'][$key1]->slideStatus = 'active';
        }

        echo view('proband/checkin', $this->data);
    }

    public function results($focus = NULL, $doing = FALSE)
    {
        checkProbandIsLoggedIn();
        helper('nm_allgemeiner');

        /*** *** Testbestätigung *** ***/
        if ($this->request->getVar('identifier') == 'testApprove')
        {
            $this->orders->setApprove(
                $this->request->getVar('testQr'),
                'DIGITAL'
            );

            // Neuen Fokus setzen
            $focus = $this->request->getVar('testQr');
        }

        /*** *** Buttons geklickt *** ***/
        switch ($doing)
        {

            // Versende eine E-Mail mit Anhang
            case ('email') :
            {
                $order = $this->orders->where('order_qr', $focus)->find();

                $email = Services::email();

                $partner = $this->partners->join('testcenter', 'testcenter.partner_id = partner.id')
                    ->where('testcenter.id', $order[0]->testcenter_id)
                    ->select('partner.email')
                    ->find();

                $proband = $this->probands->select('email')->find($order[0]->proband_id);

                // E-Mail generieren und versenden
                $email->clear(TRUE);

                $email->setTo($proband->email);
                $email->setCC($partner[0]->email);

                $email->setSubject('Dein Testzertifikat');
                $email->setMessage(view('proband/email/result'));
                $email->attach('zertifikat/'.$order[0]->order_qr.'/Zertifikat '.$order[0]->proband_name.'.pdf');

                if (!$email->send())
                    $this->data['messages'] = 'Fehler beim versenden der E-Mail. ';
                else
                    $this->data['messages'] = 'E-Mail erfolgreich verschickt. ';

            }
        }

        /*** *** Binding prüfen *** ***/
        // Gebundene Devices sind auf die eigenen Daten beschränkt

        if (is_null($this->data['userBinding']))
        {
            $this->data['proband']['list'] = $this->probands->getById(get_cookie('app_id'));
            $probands_ids = $this->probands->extract($this->data['proband']['list'], 'id');

            // Nach Ergebnissen sehen, CWA-Only ausblenden
            $this->data['results'] = $this->orders->resultsOfProband($probands_ids)->findAll();
        }
        else
        {
            $this->data['results'] = $this->orders->resultsOfProband([$this->data['userBinding']])->findAll();
        }

        // PDF vorhanden?
        foreach ($this->data['results'] AS $item)
        {
            $item->pdfIsFile = is_file('zertifikat/'.$item->order_qr.'/Zertifikat '.$item->proband_name.'.pdf');
        }


        /** DEBUG DEBUG DEBUG */
        if (!key_exists('0', $this->data['results']))
            log_message('info', 'userBinding: '.$this->data['userBinding'].' | $probands_ids: '.print_r($probands_ids).' | $focus: '.$focus.' | $doing: '.$doing);
        /** DEBUG DEBUG DEBUG */


        // Wenn kein Fokus gesetzt ist, dann Seite 1 aktiv
        if ($focus == NULL)
            $focus = $this->data['results'][0]->order_qr;

        $this->data['focus'] = $focus;

        echo view('proband/results', $this->data);
    }
}
