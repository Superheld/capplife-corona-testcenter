<?php

namespace App\Controllers;

use App\Entities\Testungen;
use App\Models\{CenterModel,
    ExportsModel,
    OrderModel,
    PartnerModel,
    ProbandModel,
    TestListModel,
    TestungenModel,
    OpeningtimeModel,
    UserModel};
use App\Entities\User;
use Myth\Auth\AuthTrait;

class Dashboard extends BaseController
{
    use AuthTrait;

    protected $users;
    protected $centers;
    protected $partners;

    public function __construct()
    {
        $this->centers  = new CenterModel();
        $this->users    = new UserModel();
        $this->partners = new PartnerModel();

        $this->authorization  = service('authorization');
        $this->authentication = service('authentication');

        $this->data['user'] = [
            'superadmin' => $this->authorization->inGroup('4', $this->authentication->id()),
            'partner'    => $this->authorization->inGroup('5', $this->authentication->id()),
            'tester'     => $this->authorization->inGroup('6', $this->authentication->id()),
            'partnerId'  => $this->authentication->user()->partner_id,
        ];

    }

    public function index()
    {
        echo view('dashboard/home', $this->data);
    }

    public function partner($id = NULL, $page = NULL, $pid = NULL)
    {
        $this->restrictToGroups(['superadmin', 'partner'], site_url('dashboard') );

        if (($this->authentication->user()->partner_id == $id OR $id == NULL) OR $this->data['user']['superadmin'] == 1)
        {
            $tests   = new TestungenModel();
            $exports = new ExportsModel();

            switch ($page)
            {
                /***** ***** ***** Show partner ***** ***** *****/
                default:
                {
                    /***** DOING FORM STUFF *****/
                    switch ($this->request->getVar('identifier')) {

                        case ('partnerAdd') :
                        {
                            // Wenn eine E-Mail hier übermittelt wurde, dann on the fly validieren
                            if (!empty($this->request->getVar('send_positive_mail')))
                            {
                                $fielName  = 'send_positive_mail';
                                $filedRule = 'trim|valid_email';
                                $fieldMsg  = ['valid_email' => 'Die E-Mail-Adresse für die Positivmeldungen ist keine gültige Mailadresse. '];

                                $this->partners->setValidationRule($fielName, $filedRule);
                                $this->partners->setValidationMessage($fielName, $fieldMsg);
                            }

                            $this->restrictToGroups(['superadmin'], site_url('dashboard') );

                            // Write data
                            $this->partners->addPartner($this->request->getVar(), $this->request->getFile('partner_logo'));

                            break;
                        }

                        case ('partnerEdit') :
                        {
                            // Wenn eine E-Mail hier übermittelt wurde, dann on the fly validieren
                            if (!empty($this->request->getVar('send_positive_mail')))
                            {
                                $fielName  = 'send_positive_mail';
                                $filedRule = 'trim|valid_email';
                                $fieldMsg  = ['valid_email' => 'Die E-Mail-Adresse für die Positivmeldungen ist keine gültige Mailadresse. '];

                                $this->partners->setValidationRule($fielName, $filedRule);
                                $this->partners->setValidationMessage($fielName, $fieldMsg);
                            }

                            $this->restrictToGroups(['superadmin', 'partner'], site_url('dashboard') );

                            if ($this->partners->editPartner($this->request->getVar(), $id, $this->request->getFile('partner_logo')))
                            {
                                $this->data['messages'] = 'Die Partner-Daten wurden geändert. ';
                            }
                            else
                                $this->data['messages'] = 'Fehler beim Ändern der Daten. ';

                            break;
                        }

                        case ('centerAdd') :
                        {
                            $this->restrictToGroups(['superadmin', 'partner'], site_url('dashboard') );

                            $this->centers->addCenter(
                                $this->request->getVar(),
                                $id
                            );

                            break;
                        }

                        case ('employeeAdd') :
                        {
                            $this->restrictToGroups(['superadmin', 'partner'], site_url('dashboard') );

                            // Validate basics first since some password rules rely on these fields
                            $rules = [
                                'username'   => 'required|alpha_numeric_space|min_length[3]|max_length[30]',
                                'email'      => 'required|valid_email|is_unique[users.email]',
                                'partner_id' => 'required|numeric'
                            ];

                            if (!$this->validate($rules)) {
                                $this->data['messages']['auth'] = $this->validator->getErrors();
                            }

                            $user = new User($this->request->getVar());
                            $user->generateActivateHash();

                            if (!$this->users->save($user)) {
                                $this->data['messages']['auth'] = $this->users->errors();
                            } else {
                                $activator = service('activator');
                                $activator->send($user);
                            }

                            break;
                        }

                        case ('abrechnungAdd') :
                        {
                            $this->data['messages'] = $tests->getExport($this->request->getVar('date'), $id);

                            break;
                        }
                    }

                    /**** SHOW ALL IF SUPERADMIN ****/
                    if ($id == NULL)
                    {
                        $this-> restrictToGroups(['superadmin', 'partner'], site_url('dashboard') );

                        if ($this->data['user']['superadmin'] == 1)
                        {
                            // Create content
                            $this->data['partner']['list'] = $this->partners->getAllPartner();
                            $this->data['modal']['partnerForm'] = $this->partners->crtFormPartner();
                        }
                        else
                        {
                            $this->data['partner']['list'] = $this->partners->getAllPartner($this->data['user']['partnerId']);
                        }

                        // Template
                        echo view('dashboard/partner/listAll', $this->data);
                    }
                    /**** SHOW ONE IF SELECTED ****/
                    else
                    {
                        $users = new UserModel();

                        /***** READ FOR PARTNER *****/
                        // Adresse auslesen, Bearbeitenformular erstellen
                        $this->data['partner']['data'] = $this->partners->getOnePartner($id);

                        // Exports heraussuchen
                        $this->data['exports'] = $exports->where('partner_id', $id)->orderBy('to_date', 'DESC')->findAll();

                        // Letztes Abrechnungsdatum extrahieren
                        if (count($this->data['exports']) != 0)
                            $this->data['lastExportDate'] = $this->data['exports'][0]->to_date;
                        else
                            $this->data['lastExportDate'] = '1970-01-01';

                        // Testzentren auslesen, Hinzufügenformular erstellen
                        $this->data['center']['list'] = $this->centers->getAllCenter($id);
                        $this->data['modal']['centerForm'] = $this->centers->crtFormCenter($id);

                        // Mitarbeiter auslesen
                        $this->data['employee']['list'] = $users->where('partner_id', $id)->findAll();

                        /***** READ FOR SUPERADMIN *****/
                        if ($this->data['user']['superadmin'] OR $this->data['user']['partner'] == 1)
                        {
                            $this->data['modal']['partnerForm'] = $this->partners->crtFormPartner($this->data['partner']['data']);
                        }

                        // Template
                        echo view('dashboard/partner/detailsOne', $this->data);
                    }
                    break;
                }

                /***** ***** ***** Show employee pages ***** ***** *****/
                case ('employee'):
                {
                    // $users = model(UserModel::class);
                    $user  = $this->users->find($pid);

                    /**** DOING FORM STUFF ****/

                    switch ($this->request->getVar('identifier')) {

                        case ('employeeEdit') :
                        {
                            // Daten ändern?
                            if ($user->username !== $this->request->getVar('username') OR $user->email !== $this->request->getVar('email'))
                            {
                                $user->username = $this->request->getVar('username');
                                $user->email    = $this->request->getVar('email');
                            }

                            // Aktivstatus
                            if ($this->request->getVar('active') == 'on')
                                $user->active = 1;
                            else
                                $user->active = 0;

                            // Passwort zusenden? Nur wenn aktiv.
                            if ($this->request->getVar('pwreset') == '1' AND $this->request->getVar('active') == 'on')
                            {
                                $user->username->forcePasswordReset();
                            }

                            // User Abspeichern
                            if (! $this->users->save($user))
                            {
                                $this->data['messages']['user'] = $this->users->errors();
                            }
                        }

                        case ('employeeGroupAdd') :
                        {
                            $this->authorization->addUserToGroup($pid, $this->request->getVar('group'));

                            break;
                        }

                        case ('employeeGroupDelete') :
                        {
                            $this->authorization->removeUserFromGroup($pid, $this->request->getVar('group'));

                            break;
                        }

                    }

                    /**** DOING CONTENT STUFF ****/

                    // Allgemeine Daten und Formular
                    $this->data['employee']['data']      = $user;
                    $this->data['employee']['partnerId'] = $id;

                    $this->data['groups']['list'] = $this->authorization->groups();

                    // Template
                    echo view('dashboard/employee/detailsOne', $this->data);
                }
            }
        }
        else
            return redirect()->to('/dashboard')->with('messages', 'Ihre ID und die des aufgerufenen Partners stimmen nicht überein. ');

    }

    /**
     * @throws \ReflectionException
     * @throws \CodeIgniter\Router\Exceptions\RedirectException
     * @throws \Exception
     */
    public function center($id = NULL, $page = NULL)
    {
        $this->restrictToGroups(['superadmin', 'partner', 'tester'], site_url('dashboard') );

        switch ($id)
        {
            /***** Wenn keine ID vorhanden *****/
            // Dann werden alle angezeigt
            case (NULL) :
            {
                if ($this->data['user']['superadmin'] == 1)
                    $this->data['centerList'] = $this->centers->findAll();
                else
                    $this->data['centerList'] = $this->centers->getAllCenter($this->data['user']['partnerId']);

                echo view('dashboard/testcenter/all', $this->data);

                break;
            }

            /***** Ansonsten eben dieser eine *****/

            default:
            {
                $openingtime = new OpeningtimeModel();

                /*** Testcenterdata (für header eg.) ***/

                // Für Admins
                if ($this->data['user']['superadmin'] == 1)
                    $this->data['center']['data'] = $this->centers->where([
                        'id' => $id,
                    ])->find();
                // Tester und Partner nur dann, wenn die partner_id passt
                else
                    $this->data['center']['data'] = $this->centers->where([
                        'id' => $id,
                        'partner_id' => $this->authentication->user()->partner_id
                    ])->find();

                if (count($this->data['center']['data']) != 0)
                {
                    // Öffnungszeiten
                    $this->data['openingtime'] = $openingtime->getOpeningtimes($id);

                    /*** Rollenspezifisches ***/
                    // Formulare für Admins
                    if ($this->data['user']['superadmin'] == 1 OR $this->data['user']['partner'] == 1)
                    {
                        $this->data['modal']['centerForm'] = $this->centers->crtFormCenter($id, $this->data['center']['data']);
                    }
                }

                /** Seite? */
                switch ($page)
                {
                    /***** Startseite, also der Center selbst *****/
                    // Beim Betreten werden alle fragemnte alter
                    // tests entfernt.
                    default:
                    {
                        // Alte Sessiondaten löschen
                        session()->remove('dash_customer_qr');
                        session()->remove('dash_proben_qr');
                        session()->remove('dash_has_symptoms');

                        $orders  = new OrderModel();
                        $tests   = new TestungenModel();
                        service('pager');

                        /***** DOING FORM STUFF *****/
                        switch ($this->request->getVar('identifier')) {

                            case ('centerEdit') :
                            {
                                $this->centers->editCenter($this->request->getVar(), $id);

                                break;
                            }

                            case ('formOpeningtime') :
                            {
                                if ($openingtime->saveBatch($this->request->getVar(), $id))
                                    $this->data['messages'] = 'Die Öffnungszeiten wurden geändert. Bitte kontrollieren Sie alle Daten! ';
                                else
                                    $this->data['messages'] = 'Fehler beim Ändern der Öffnungszeiten. ';

                                // Öffnungszeiten neu laden
                                $this->data['openingtime'] = $openingtime->getOpeningtimes($id);

                                break;
                            }

                            case ('printCodes') :
                            {
                                $codes = [];
                                helper('nm_pdf');

                                // Generate Codes
                                for ($i=1; $i <= $this->request->getVar('anzahl'); $i++)
                                {
                                    $codes[] = sha1(microtime().rand(123456, 987654));
                                }

                                // Create PDF
                                createProbenPdf($codes);

                                break;
                            }

                        }

                        if (count($this->data['center']['data']) != 0)
                        {
                            /*** Daten ***/

                            // Anmeldung im Testcenter sichern
                            session()->set('dash_testcenter_id', $id);
                            session()->set('dash_partner_id', $this->data['user']['partnerId']);

                            // Aktuelle Anmeldungen
                            $this->data['orders'] = readableKeys($orders->ordersOfCenter($id)->paginate(5, 'orders'));
                            $this->data['ordersPager']   = $orders->pager;

                            // Und alle offene Proben
                            $this->data['proben'] = readableKeys($tests->probesOfCenter($id)->paginate(5, 'proben'));
                            $this->data['probenPager']   = $tests->pager;

                            // Und eine Liste mit allen bisherigen Tests
                            $this->data['results'] = readableKeys($tests->getResultsOfCenter($id)->orderBy('proben_time', 'DESC')->paginate(10, 'results'));
                            $this->data['resultsPager']   = $tests->pager;
                        }

                        // Template
                        echo view('dashboard/testcenter/detailsOne', $this->data);
                        break;
                    }

                    /***** Terminkalender *****/
                    case ('timetable') :
                    {
                        $this->data['meta'] = '
                            <link href="/bootstrap/assets/nm/fullcalendar/main.css" rel="stylesheet" />
                            <script src="/bootstrap/assets/nm/fullcalendar/main.js"></script>
                        ';

                        echo view('dashboard/testcenter/timetable', $this->data);
                        break;
                    }
                }

                break;
            }
        }
    }

    /**
     * @throws \ReflectionException
     * @throws \CodeIgniter\Router\Exceptions\RedirectException
     * @throws \Exception
     */
    public function testung($step = NULL, $id = NULL, $job = NULL)
    {
        $this->restrictToGroups(['partner', 'tester'], site_url('dashboard') );

        $this->data['user']['testcenterIds'] = $this->centers
                                                    ->where('partner_id', $this->authentication->user()->partner_id)
                                                    ->select('id')->asArray()->findAll();

        $ordersMod  = new OrderModel();
        $probandMod = new ProbandModel();
        $testMod    = new TestungenModel();
        $testsMod   = new TestListModel();

        // TODO: NUR EIGENE TESTCENTER SOLLEN ÜBERHAUPT AUFGERUFEN WERDEN KÖNNEN

        switch ($step)
        {
            /***** ***** Starting Page (Alle Center) ***** *****/
            // Alle Testcenter werden ausgegeben wenn "test"
            // ohne alles aufgerufen wird
            default :
            {
                // Alle testcenter (des partners) aufrufen, je nach rolle
                $this->data['centerList'] = $this->centers
                    ->where(['partner_id' => $this->authentication->user()->partner_id])
                    ->findAll();

                // TODO: Status der Testcenter abrufen (angekündigte tests, offene tests, ...)

                // Template
                echo view('dashboard/testung/home', $this->data);

                break;
            }

            /***** ***** ACTIONPAGE ***** *****/
            case ('print') :
            {
                // ID Muss kunden auslesen können, ansonsten fehlermeldung
                $proband = $probandMod->where('user_qr', $id)->findAll();

                if (count($proband) == 1)
                {
                    helper('nm_pdf');

                    return createProbandPdf($proband[0]);

                    break;
                }
                break;
            }

            /***** ***** Step 0: Anlegen ***** *****/
            // Formular anzeigen, um einen Kunden anzulegen, wenn dieser kein Handy etc hat.
            // Der Kunde muss manuel bestätigt werden! E-Mail muss manuel ausgelöst werden!
            // Der Partner hat die Verantwortung über die eingegebenen Daten, also Bestätigungen etc.
            case ('init') :
            {
                $proband = new ProbandModel();

                if ($this->request->getVar('identifier') == 'addProband')
                {

                    // check date
                    $dataArray = explode('.', $this->request->getVar('geburtstag'));

                    if (count($dataArray) == '3' AND checkdate($dataArray[1], $dataArray[0], $dataArray[2]) == TRUE)
                    {
                        // Speichern
                        $return = $proband->add($this->request->getVar(), 'CENTER');

                        // Wenn IO weiter
                        if ($return !== FALSE)
                        {

                            // TODO: Workaround weil insertId nicht ausgegeben wird...
                            $data = $proband->where('user_qr', $proband->user)->find();

                            return redirect()->to('/dashboard/testung/scan/'.$data[0]->id)->withCookies();
                        }

                        // Oder Fehler aus der Validierung im Model ausgeben
                        else
                        {
                            $this->data['messages']['validation'] = $proband->errors();
                        }
                    }
                    else
                    {
                        $this->data['messages'] = 'Das Datum entspricht nicht dem benötigten Format. ';
                    }

                }

                echo view('dashboard/testung/0_anlegen', $this->data);

                break;
            }

            /***** ***** Step 1: Scans ***** *****/
            // Formular anzeigen, prüfen und weiterleiten
            // CID ist dann proband-id
            case ('scan') :
            {
                // Wenn das Formular übermittelt wurde, dann...
                // Muss geprüft werden, ob es fehler gab oder nicht.
                // Wenn keine Fehler vorhanden, dann darf der Abstrich genommen werden

                if ($this->request->getVar('identifier') == 'testConfirmScan')
                {
                    // Check, ob eine Test-ID vorhanden ist
                    if ($this->request->getVar('proben_qr') == '' OR !preg_match('#^[a-zA-Z0-9]+$#', $this->request->getVar('proben_qr')) OR strlen($this->request->getVar('proben_qr')) < 6)
                    {
                        $this->data['messages'] = 'Die Proben-ID darf nur aus den Buchstaben A-Z und den Zahlen 0-9 bestehen. 
                        Sonder- oder Leerzeichen sind nicht erlaubt. Mindestlänge sind sechs Zeichen. ';
                    }
                    else
                    {
                        // Prüfen ob alpha numerisch
                        $query = [
                            'testcenter_id' => session('dash_testcenter_id'),
                            'proben_qr'     => $this->request->getVar('proben_qr'),
                        ];

                        // Prüfen, ob die ID noch verfügbar ist.
                        // Muss in der Proben-DB noch verfügbar sein
                        $num = $testMod->where($query)->countAllResults();

                        if ($num != 0)
                        {
                            $this->data['messages'] = 'Die Proben-ID wurde bereits verwendet. ';
                        }
                        else
                        {
                            // Erstmal speichern :)
                            $this->session->set('dash_proben_qr', $this->request->getVar('proben_qr'));
                        }
                    }

                    // Check, ob ein Proband-QR vorhanden ist
                    if ($this->request->getVar('customer_qr') == '')
                    {
                        $this->data['messages'] = 'Der Kunden-Code fehlt. ';
                    }
                    else
                    {
                        // Probanden auslesen
                        $pnum = $probandMod->where(
                            'user_qr', $this->request->getVar('customer_qr')
                        )->countAllResults();

                        if ($pnum != 1)
                        {
                            $this->data['messages'] = 'Der Kunden-Code ist ungültig. ';
                        }
                        else
                        {
                            $this->session->set('dash_customer_qr', $this->request->getVar('customer_qr'));
                        }
                    }

                    // Hier gibt es nix zu prüfen, einfach rein in die Session.
                    $this->session->set('dash_has_symptoms', $this->request->getVar('has_symptoms'));

                    // auf Fehler prüfen und ggf. weiterleiten
                    if (empty($this->data['messages']))
                    {
                        $this->session->set('dash_testung_id', $id);

                        return redirect()->to('/dashboard/testung/probe')->withCookies();

                        break;
                    }
                    else
                    {
                        // Bei fehlern wird das formular wieder angezeigt und das wiederum
                        // brauch die info, ob der Kunde ein App-Kunde ist. Also auslesen
                        $erg = $probandMod->where('user_qr', session('dash_customer_qr'))->findAll();

                        if (count($erg) == 1)
                            $this->data['proband'] = $erg[0];
                    }
                }

                // Wenn ID gesetzt war, dann ist das der
                // user_qr, der dann vorausgefüllt wird
                if ($id != NULL)
                {
                    $this->data['proband'] = $probandMod->find($id);

                    // prüfen ob ID vorhanden, könnte gelöschter account sein
                    if (!is_null($this->data['proband']))
                        $this->session->set('dash_customer_qr', $this->data['proband']->user_qr);
                    else
                        return redirect()->back()->with('messages', 'Die Kunden-ID wurde nicht gefunden. Der Account ist offenbar gelöscht. ');
                }

                // Wenn kein Button geklickt war
                echo view('dashboard/testung/1_scan', $this->data);

                break;
            }

            /***** ***** Step 2: Die Testung ***** *****/
            // Bestellung prüfen, ggf. Testart auswählen,
            // zu verwendenden Test eintragen. Testung bestätigen

            case ('probe') :
            {
                // Auch nur dann, wenn eine Center-ID da ist.
                // Sonst gefakte Session?!
                // TODO: Und wenn nicht? ELSE bauen!

                if (session('dash_testcenter_id') != NULL)
                {
                    // Wenn der Abstrich bestätigt ist...
                    // Dann sowohl in testungen, als auch in orders speichern
                    // Session leeren, damit nix durcheinander kommt

                    switch ($this->request->getVar('identifier'))
                    {
                        /*** Prüfung der Eingaben ***/
                        // 2_abstrich prüfen
                        case ('testConfirmProbe'):
                        {
                            // Prüfungen und Datensammlung
                            $error = '';

                            // Alle Sessiondaten noch vorhanden?
                            if ($this->session->get('dash_customer_qr') == '' OR $this->session->get('dash_proben_qr') == '' OR $this->session->get('dash_has_symptoms') != '')
                            {
                                $error .= 'Der Prozess wurde unterbrochen, bitte nochmal starten.
                                <a href="/dashboard/testung/scan/'.session('dash_testung_id').'" class="btn btn-info w-100 mt-2 mb-1">Zurück</a>
                                ';
                            }

                            // Proband auslesen
                            $proband = $probandMod->where('user_qr', $this->session->get('dash_customer_qr'))->find();
                            if (count($proband) != 1)
                            {
                                $error .= 'Der Proband konnte nicht aus der Datenbank gelesen werden. ';
                            }

                            if ($error == '')
                            {
                                // Wenn die Bestellung aus mehreren ausgewählt wurde, kommen die daten als
                                // ORDERKEY.ORDERID rein.
                                $values = explode('.', $this->request->getVar('test_offer_key'));

                                // Wenn ein Termin gewählt wurde, dann liegt dieser im array als key 1 vor.
                                if (array_key_exists('1', $values))
                                {
                                    $this->data['booking'] = $ordersMod->ordersOfProband([$proband[0]->id], 1)
                                        ->find($values[1]);

                                    // Bestellung, also den Key auslesen
                                    $testOfferKey = $values[0];
                                }
                                // gibt es den array-key nicht, ist der bestell-key pur,
                                // es handelt sich um eine walk-in-testung
                                else
                                {
                                    /*** Zunächst prüfen, ob Daten vorhanden. ***/
                                    // hier kann man nur landen, wenn es kein array ist.
                                    // Wenn es keines ist und auch kein string, dann fehlt hier was.
                                    if ($this->request->getVar('test_offer_key') == '')
                                    {
                                        session()->setFlashdata('messages', 'Keine Testart gewählt. ');

                                        return redirect()->back()->withCookies();
                                    }

                                    /*** Weiter im Text ***/

                                    // Bestellung, also den Key auslesen
                                    $testOfferKey = $this->request->getVar('test_offer_key');
                                }

                                // Logik um nur ein Feld zwecks Behördenexport zu füllen

                                $cwa    = $this->request->getVar('cwa');
                                $answer    = $this->request->getVar('answer');

                                if ($cwa !== 'FALSE')
                                {
                                    $answer = 'CWA';
                                }
                                elseif ($answer == 'DIGITAL')
                                {
                                    $answer = 'EMAIL';
                                }

                                // Symptomdaten in DB-Format bringen
                                if ($this->session->get('dash_has_symptoms') == 'on')
                                    $symptoms = 'TRUE';
                                else
                                    $symptoms = 'FALSE';

                                ///// Daten in die testungen-db schreiben /////

                                $test = new Testungen();

                                $test->test_offer_key      = $testOfferKey;
                                $test->proben_qr           = $this->session->get('dash_proben_qr');
                                $test->proben_user_id      = $this->authentication->id();
                                $test->probanden_id        = $proband[0]->id;
                                $test->probanden_fname     = $proband[0]->fname;
                                $test->probanden_lname     = $proband[0]->lname;
                                $test->probanden_street_no = $proband[0]->street_no;
                                $test->probanden_zip       = $proband[0]->zip;
                                $test->probanden_city      = $proband[0]->city;
                                $test->probanden_birthday  = $proband[0]->birthday;
                                $test->probanden_passport  = $proband[0]->passport;
                                $test->probanden_email     = $proband[0]->email;
                                $test->probanden_phone     = $proband[0]->phone;
                                $test->probanden_has_symptoms = $symptoms;
                                $test->proband_payment_type   = $this->request->getVar('proband_payment_type');
                                $test->proband_test_reason    = $this->request->getVar('proband_test_reason');
                                $test->tests_list_id       = $this->request->getVar('test_tests_id');
                                $test->result_answer       = $answer;
                                $test->testcenter_id       = session('dash_testcenter_id');
                                $test->partner_id          = $this->data['user']['partnerId'];

                                // Noch die Angaben zur Zahlung speichern
                                if ($testMod->save($test))
                                {
                                    ///// Daten in die order-db schreiben /////
                                    // Fehlende Daten sammeln
                                    $partner = $this->partners->find($this->authentication->user()->partner_id);

                                    // Wenn schon eine Order vorlag, dann update, ansonsten eben insert.
                                    if (!isset($this->data['booking']))
                                    {
                                        if ($ordersMod->save([
                                                'proband_id'         => $proband[0]->id,
                                                'proband_name'       => $proband[0]->fname.' '.$proband[0]->lname,
                                                'proband_anschrift'  => $proband[0]->street_no.', '.$proband[0]->zip.' '.$proband[0]->city,
                                                'proband_birthday'   => $proband[0]->birthday,
                                                'offer_key'          => $testOfferKey,
                                                'testcenter_id'      => session('dash_testcenter_id'),
                                                'partner_id'         => $this->data['user']['partnerId'],
                                                'testung_id'         => $testMod->getInsertID(),
                                                'result_cwa'         => $this->request->getVar('cwa'),
                                                'result_answer'      => $this->request->getVar('answer'),
                                            ]))
                                        {
                                            $orderId = $ordersMod->getInsertID();
                                        }
                                        else
                                        {
                                            $this->data['messages'] = 'Fehler beim Schreiben in die Probanden-DB. ';
                                        }
                                    }
                                    else
                                    {
                                        $orderId = $this->data['booking']->id;
                                    }

                                    // Testung speichern.
                                    if ($ordersMod->setTestung(
                                            $orderId,
                                            session('dash_testcenter_id'),
                                            $partner,
                                            $testMod->getInsertID(),
                                            $this->request->getVar('test_tests_id'),
                                        ))
                                    {
                                        // delete session-data
                                        $this->session->remove('dash_proben_qr');
                                        $this->session->remove('dash_customer_qr');
                                        $this->session->remove('dash_has_symptoms');

                                        return redirect()->to('/dashboard/center/'.session('dash_testcenter_id'))->with('messages', 'Die Testung wurde gespeichert. ');

                                        break;
                                    }
                                    else
                                        $this->data['messages'] = 'Fehler beim setzen des Test-Status. ';

                                }
                                else
                                    $this->data['messages']['validation'] = $testMod->errors();

                            }
                            else
                                $this->data['messages'] = $error;

                        }

                        /*** Startseite ***/
                        // Wenn neu angekommen
                        // Oder wenn data[messages]-Fehler aufgetreten sind
                        default:
                        {
                            helper('nm_pdf');
                            // Zunächst alle vorhandenen Daten auslesen.

                            // Probe
                            $this->data['proben_qr'] = $this->session->get('dash_proben_qr');

                            // Probanden finden und formatieren

                            $this->data['proband']        = readableKeys($probandMod->where('user_qr', $this->session->get('dash_customer_qr'))->find());
                            $this->data['proband'][0]->qr = createQrImg($this->session->get('dash_customer_qr'));

                            // $this->data['proband'][0]->birthday_format = new Time($this->data['proband'][0]->birthday);

                            // Symptome
                            $this->data['has_symptoms'] = $this->session->get('dash_has_symptoms');

                            // Termin finden.
                            $this->data['booking'] = readableKeys($ordersMod->ordersOfProband([$this->data['proband'][0]->id], 1)->findAll());

                            // Testangebot
                            $allOffers = $this->partners->getOfferTypes();
                            $offerOfCenter = $this->centers->select('offers')->find(session('dash_testcenter_id'));
                            $offerOfCenter = list2array($offerOfCenter->offers, TRUE);

                            $this->data['offer'] = array_intersect_key($allOffers, $offerOfCenter);

                            // Vorliegende Testpackungen
                            $this->data['tests'] = $testsMod->where('partner_id', $this->data['user']['partnerId'])->findAll();

                            // Template
                            echo view('dashboard/testung/2_abstrich', $this->data);

                            break;
                        }
                    }
                }
                break; // Stehen lassen, ist offenbar doch irgendwie reachable. Probiers aus :)
            }

            /***** ***** Testung suchen ***** *****/
            // Probe scannen und prüfen
            case ('find') :
            {
                // Wenn das Formular angekommen it
                // Prüfen...
                if ($this->request->getVar('identifier') == 'probeQr')
                {
                    $testung = $testMod
                        ->where([
                            'proben_qr'     => $this->request->getVar('proben_qr'),
                            'testcenter_id' => session('dash_testcenter_id'),
                        ])->find();

                    // Prüfung
                    if (count($testung) != '1')
                        $this->data['messages'] = 'Es wurde keine passende Probe gefunden. ';
                    else
                    {
                        // Sollte nur in die session, wenn sie auch gültig ist.
                        $this->session->set('dash_proben_qr', $this->request->getVar('proben_qr'));

                        // Wenn 1 gefunden, dann kann es auch weitergehen.
                        return redirect()->to('/dashboard/testung/result/'.$this->request->getVar('proben_qr'))->withCookies();
                        break;
                    }
                }

                echo view('dashboard/testung/3_proben', $this->data);
                break;
            }

            /**** **** Ergebnis Eintragen **** ****/
            // Ergebnis eintragen
            // Abschluss (PDF, E-Mail, CWA, Druck, ...)
            case ('result') :
            {
                // Ausgabe notwendiger bisheriger Daten
                // Zum Beispiel die des Tests
                $testung = $testMod->where('proben_qr', $id)
                    ->where('testungen.testcenter_id', session('dash_testcenter_id'))
                    ->join('orders', 'ON (testungen.id = orders.testungen_id)')
                    ->select('testungen.*, orders.result_cwa, orders.result_answer')
                    ->find();
                $this->data['testung'] = readableKeys($testung);

                // Probendaten
                $this->data['probe']['qr']    = $id;

                // Quick check...
                // Wenn der Test ein Ergebnis hat und das Ergebnis älter als 10 Minuten ist,
                // wird weitergeleitet zu show
                if (dateTimeDiff($testung[0]->result_time, 'now') >= '600')
                {
                    return redirect()->to('/dashboard/testung/show/'.$id);
                    break;
                };

                // Verwendeter Test zwecks kontrolle auslesen
                $this->data['tests']['used'] = $testung[0]->tests_list_id;

                // Alle verfügbaren Tests
                $testProducerListObject = $testsMod->where(['partner_id' => $this->data['user']['partnerId']])->findAll();
                $this->data['tests']['list'] = [];
                foreach ($testProducerListObject AS $item)
                {
                    $this->data['tests']['list'] += [
                        $item->id => $item->hersteller.', '.$item->testname.' ('.$item->zulassung.')'
                    ];
                };

                $this->data['test_type']['list'] = $this->partners->getTestTypes();

                // Actions
                if ($this->request->getVar('identifier') == 'resultCheck')
                {
                    $error = '';

                    // Testherstellerdaten auslesen
                    $testProducer = $testsMod->find($this->request->getVar('test_producer_id'));

                    // Testergebnis in DB schreiben

                    // sowohl Testungen,
                    $testCheck = $testMod->setResult(
                        $id,
                        $this->request->getVar(),
                        $this->authentication->id(),
                        $testProducer,
                    );

                    // als auch orders
                    $orderCheck = $ordersMod->setResult(
                        $testung[0]->id,
                        $this->request->getVar(),
                        $testProducer
                    );

                    // Fehler
                    if ($testCheck === FALSE)
                    {
                        $error .= 'Fehler beim schreiben des Ergebnisses (TESTUNG). ';
                    }

                    if ($orderCheck === FALSE)
                    {
                        $error .= 'Fehler beim schreiben des Ergebnisses (ORDER). ';
                    }

                    // Bei Fehlern nochmal zurück
                    if (!empty($error))
                    {
                        $this->data['messages'] = $error;
                        echo view('dashboard/testung/3_proben', $this->data);
                    }
                    // PDF und MAIL
                    else
                    {
                        // Order nochmal auspacken
                        $order = $ordersMod->where('testungen_id', $testung[0]->id)->find();

                        // Partnerdaten
                        $partner = $this->partners->find($this->authentication->user()->partner_id);

                        // Proband nochmal
                        $proband = $probandMod->find($order[0]->proband_id);

                        // Ausweisnummer...
                        $order[0]->passport = $proband->passport;

                        $error = '';

                        // Mails vorbereiten
                        $email = service('email');

                        // TODO: Remove workaround
                        $result = $order[0]->result;

                        /*** PDF erstellen ***/
                        // PDF wird immer erstellt, ob approved oder nicht
                        helper('nm_pdf');

                        if (createCertificatePdf($order, FALSE))
                        {
                            $error .= 'Zertifikat erstellt. ';
                            $pdfDone = TRUE;

                            // an den partner schicken wenn gewünscht
                            if ($partner->get_certificate_mail == 'TRUE')
                            {
                                $email->clear(TRUE);

                                $email->setTo($partner->email);
                                $email->setReplyTo(config('email.fromEmail'));

                                $email->setSubject('Kopie des Testzertifikats');
                                $email->setMessage(view('dashboard/testung/email/copy'));
                                $email->attach('zertifikat/' . $order[0]->order_qr . '/Zertifikat ' . $order[0]->proband_name . '.pdf');
                            }

                            /**** Mails versenden versenden wenn digitale abwicklung gewünscht ****/
                            if ($order[0]->result_answer_raw == 'DIGITAL' AND !empty($proband->email))
                            {
                                // Zertifikat wenn bestätigt und digital erwartet
                                if ($order[0]->testung_approved_raw != 'OPEN')
                                {
                                    // wenn die bestätigung da ist, dann kann das zertifikat verschickt werden
                                    $email->clear(TRUE);

                                    $email->setTo($proband->email);
                                    $email->setReplyTo($partner->email);

                                    $email->setSubject('Dein Testzertifikat');
                                    $email->setMessage(view('proband/email/result'));
                                    $email->attach('zertifikat/' . $order[0]->order_qr . '/Zertifikat ' . $order[0]->proband_name . '.pdf');

                                    if ($email->send())
                                        $error .= 'Das Zertifikat wurde verschickt.
                                        <a href="/dashboard/center/'.session('dash_testcenter_id').'" class="btn btn-info w-100 mt-2 mb-1">Zurück</a>
                                        ';
                                    else
                                        $error .= '<strong>Fehler beim Senden des Zertifikats. </strong>';
                                }
                                // Ansonsten die Bestätigungsnachricht
                                else {
                                    // wenn der test nicht bestätigt ist, dann bestätigungsmail versenden
                                    if ($order[0]->testung_approved_raw == 'OPEN' and $proband->app_id != 'CENTER') {
                                        $email->clear(TRUE);

                                        $email->setTo($proband->email);
                                        $email->setReplyTo($partner->email);

                                        if ($partner->get_certificate_mail == 'TRUE') $email->setBCC($partner->email);

                                        $email->setSubject('Dein Testergebnis');
                                        $email->setMessage(view('proband/email/approve'));

                                        if ($email->send())
                                            $error .= 'Die Bestätigungsabfrage wurde verschickt. 
                                            <a href="/dashboard/center/'.session('dash_testcenter_id').'" class="btn btn-info w-100 mt-2 mb-1">Zurück</a>
                                            ';

                                        else
                                            $error .= '<strong>Fehler beim Senden der Bestätigungsabfrage. </strong>';

                                    }
                                    else
                                        $error .= 'Der Test muss manuell bestätigt werden.
                                        <a href="/dashboard/testung/show/'.$testung[0]->proben_qr.'/approve" class="btn btn-primary w-100 mt-2 mb-1">Unterschrift bestätigen</a>
                                        ';

                                }
                            }
                            // Wenn keine Digitale Abwicklung erwünscht oder es nicht abgewickelt werden kann
                            else
                                $error .= '<strong>Eine digitale Abwicklung ist nicht gewünscht oder möglich!</strong> Bitte manuell den Test bestätigen und persönlich übergeben.
                                    <a href="/dashboard/testung/show/'.$testung[0]->proben_qr.'/approve" class="btn btn-primary w-100 mt-2 mb-1">Unterschrift bestätigen</a>
                                ';

                        }
                        // Fehler beim erstellen?
                        else
                            $error .= '<strong>Zertifikat nicht erstellt! Es wurde keine E-Mails an den Probanden verschickt.</strong> Bitte manuell erstellen und versenden. ';

                        /*** POSITIV-MAIL AN HINTERLEGTE ADRESSE/GESUNDHEITSAMT ***/
                        if ($result == 'POSITIVE' AND !empty($partner->send_positive_mail))
                        {
                            $email->clear(TRUE);

                            $email->setTo($partner->send_positive_mail);
                            $email->setBCC($partner->email);
                            $email->setReplyTo($partner->email);

                            $email->setSubject('Corona-Positiv-Meldung');
                            $email->setMessage(view('dashboard/partner/email/positiveMail', ['proband' => readableKeys($proband), 'partner' => readableKeys($partner), 'order' => $order[0]->offer_key]));
                            $email->attach('zertifikat/' . $order[0]->order_qr . '/Zertifikat '.$order[0]->proband_name.'.pdf');

                            if ($email->send())
                                $error .= 'Positiv-E-Mail verschickt. Empfänger: '.$partner->send_positive_mail.'. ';
                            else
                                $error .= '<strong>Fehler beim Versenden der Positiv-E-Mail! </strong>';
                        }

                        if (!empty($error))
                            session()->setFlashdata('messages', $error);

                        return redirect()->to('/dashboard/testung/show/'.$testung[0]->proben_qr)->withCookies();
                    }

                    break;
                }

                echo view('dashboard/testung/4_result', $this->data);
                break;
            }

            /**** **** Einzelnen Test anzeigen **** ****/
            // CID IST HIER NICHT CENTER ID SONDERN TEST-QR
            case ('show'):
            {
                $email = service('email');

                // Auslesen, was der Kunde noch wünscht...
                $this->data['test'] = readableKeys($testMod->where(['proben_qr' => $id])->find());

                // Minuten seit Testung
                $this->data['diff'] = dateTimeDiff($this->data['test'][0]->result_time_raw, 'now');

                // Und die Bestelldaten
                $this->data['order'] = readableKeys($ordersMod->where('testungen_id', $this->data['test'][0]->id)->find());

                // Kunden auslesen
                $this->data['proband'] = $probandMod->find($this->data['order'][0]->proband_id);;

                // GGf. Buttonaktionen
                switch ($job)
                {
                    // Send Reminder zur Bestätigung.
                    case ('reminder') :
                    {
                        $email->clear(TRUE);

                        $email->setTo($this->data['test'][0]->probanden_email);
                        $email->setSubject('Bitte bestätige Deine Testung');
                        $email->setMessage(view('proband/email/approve', ['result' => $this->data['order'][0]]));

                        if (!$email->send())
                            $this->data['messages'] = 'Erinnerungs-E-Mail wurde nicht verschickt. ';
                        else
                            $this->data['messages'] = 'Erinnerungs-E-Mail wurde verschickt.
                            <a href="/dashboard/center/'.session('dash_testcenter_id').'" class="btn btn-info w-100 mt-2 mb-1">Zurück</a>
                            ';

                        break;
                    }

                    // Bestätigung der Testung (wenn z.B. schriftlich abgegeben)
                    case ('approve') :
                    {
                        if ($ordersMod->setApprove($this->data['order'][0]->order_qr, 'PAPER') === TRUE)
                        {
                            $this->data['messages'] = 'Die Unterschrift wurde bestätigt.<br />
                                <a href="/zertifikat/'.$this->data['order'][0]->order_qr.'/Zertifikat '.$this->data['order'][0]->proband_name.'.pdf" target="_blank" class="btn btn-primary w-100 mt-2 mb-1">Zertifikat drucken</a>
                            ';

                            if (!empty($this->data['proband']->email))
                                $this->data['messages'] .= '<a href="/dashboard/testung/show/'.$this->data['test'][0]->proben_qr.'/email" class="btn btn-primary w-100 mt-1 mb-1">Zertifikat versenden</a>';

                            else
                                $this->data['messages'] .= '<button class="btn btn-outline btn-dark w-100 mt-1 mb-1">Zertifikat versenden</button>';

                        }

                        // Daten neu auslesen, um den aktuellen Stand anzuzeigen
                        $this->data['order'] = readableKeys($ordersMod->where('testungen_id', $this->data['test'][0]->id)->find());

                        break;
                    }

                    case ('pdf') :
                    {
                        helper('nm_pdf');

                        // Ausweis inject
                        $this->data['order'][0]->passport = $this->data['proband']->passport;

                        if (createCertificatePdf($this->data['order'], FALSE))
                        {
                            $this->data['messages'] = 'Das PDF wurde erstellt, wird aber nicht automatisch neu verschickt!<br />
                                <a href="/zertifikat/'.$this->data['order'][0]->order_qr.'/Zertifikat '.$this->data['order'][0]->proband_name.'.pdf" target="_blank" class="btn btn-primary w-100 mt-2 mb-1">Zertifikat drucken</a>
                            ';

                            if (!empty($this->data['proband']->email))
                                $this->data['messages'] .= '<a href="/dashboard/testung/show/'.$this->data['test'][0]->proben_qr.'/email" class="btn btn-primary w-100 mt-1 mb-1">Zertifikat versenden</a>';

                            else
                                $this->data['messages'] .= '<button class="btn btn-outline btn-dark w-100 mt-1 mb-1">Zertifikat versenden</button>';

                        }
                        else
                            $this->data['messages'] = 'Das PDF wurde <strong>nicht</strong> erstellt. ';

                        break;
                    }

                    case ('email') :
                    {
                        $email->clear(TRUE);

                        $email->setTo($this->data['test'][0]->probanden_email);
                        $email->setSubject('Dein Testzertifikat');
                        $email->setMessage(view('proband/email/result'));
                        $email->attach('zertifikat/'.$this->data['order'][0]->order_qr.'/Zertifikat '.$this->data['order'][0]->proband_name.'.pdf');

                        if (!$email->send())
                            $this->data['messages'] = 'Das Zertifikat konnte <strong>nicht</strong> verschickt werden! ';
                        else
                            $this->data['messages'] = 'Das Zertifikat wurde per E-Mail verschickt. ';


                        break;
                    }
                }

                // Ist das PDF vorhanden?
                $this->data['pdf'] = is_file('zertifikat/'.$this->data['order'][0]->order_qr.'/Zertifikat '.$this->data['order'][0]->proband_name.'.pdf');

                echo view('dashboard/testung/show', $this->data);

                break;
            }
        }
    }

    public function tests($doing = NULL, $id = NULL)
    {
        $tests = new TestListModel();

        $this->restrictToGroups(['partner'], site_url('dashboard') );

        /*** *** Erstmal Formularkram *** ***/

        switch ($this->request->getVar('identifier'))
        {
            case ('testsAddForm'):
            {
                if ($tests->addTest($this->request->getVar(), $this->data['user']['partnerId']))
                    $this->data['messages'] = 'Der Test wurde eingebucht. ';
                else
                    $this->data['messages']['validation'] = $tests->errors();

                break;
            }
        }

        switch ($doing)
        {
            case ('remove') :
            {
                if ($tests->where(['id' => $id, 'partner_id' => $this->data['user']['partnerId']])->delete())
                {
                    $this->data['messages'] = 'Test erfolgreich gelöscht. Er kann jetzt nicht mehr verwendet werden. ';
                }
                else
                {
                    $this->data['messages'] = 'Der Test konnte nicht entfernt werden. Bitte noch einmal versuchen. ';
                }
            }

            case ('print') :
            {
                $test = $tests->where(['partner_id' => $this->data['user']['partnerId'], 'id' => $id])->find();

                if (count($test) != 0)
                {
                    helper('nm_pdf');

                    // Create PDF
                    createTestPdf($test);
                }
            }
        }

        /*** *** Testliste *** ***/

        $this->data['tests'] = $tests->getTests($this->data['user']['partnerId'])->findAll();

        echo view('dashboard/tests/home', $this->data);
    }
}
