<?php

namespace App\Models;

class TestungenModel extends MasterModel
{
    protected $table         = 'testungen';
    protected $primaryKey    = 'id';
    protected $returnType    = \App\Entities\Testungen::class;

    protected $useTimestamps = TRUE;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'proben_time';
    protected $updatedField  = 'last_update';

    protected $allowedFields = [
        'test_type_key', 'test_offer_key',

        'proben_qr', 'proben_user_id',

        'probanden_id', 'probanden_fname', 'probanden_lname', 'probanden_street_no',
        'probanden_zip', 'probanden_city', 'probanden_birthday', 'probanden_passport',
        'probanden_email', 'probanden_phone', 'probanden_has_symptoms',
        'proband_payment_type', 'proband_test_reason',

        'result', 'result_time', 'result_answer',
        'result_user_id', 'testcenter_id', 'partner_id',

        'test_id', 'test_name', 'test_producer', 'tests_list_id',

        'exports_id',
    ];

    protected $validationRules = [
        'proben_qr' => 'alpha_numeric|min_length[6]|trim',
    ];

    protected $validationMessages = [
        'proben_qr' => [
            'min_length'  => 'Der Proben-Code muss mindestens sechs Zeichen lang sein. ',
            'regex_match' => 'Der Proben-Code darf nur aus den Zeichen A/a bis Z/z sowie den Ziffern 0-9 bestehen. ',
        ],
    ];

    ////////////////////////////////////////////////////////////

    /**** TEST HINZUFÜGEN ****/


    /**** ERGEBNIS EINTRAGEN ****/

    public function setResult($proben_qr, $formular, $userId, $testProducer)
    {
        // Eingabewerte müssen noch an die DB-Felder angepasst werden.
        if ($formular['result'] == 'Positiv')
            $result = 'POSITIVE';
        elseif ($formular['result'] == 'Negativ')
            $result = 'NEGATIVE';
        else
            $result = 'BROKEN';

        $this->builder->set('result_time', 'NOW()', FALSE);
        $this->builder->set('result', $result);
        $this->builder->set('result_user_id', $userId);
        $this->builder->set('test_type_key', $formular['test_type_key']);
        $this->builder->set('tests_list_id', $formular['test_producer_id']);
        $this->builder->set('test_id', $testProducer->zulassung);
        $this->builder->set('test_name', $testProducer->testname);
        $this->builder->set('test_producer', $testProducer->hersteller);

        $this->builder->where('proben_qr', $proben_qr);

        return $this->builder->update();
    }

    /**** GET OPEN PROBES ****/

    public function getProbe($pqr, $cid)
    {
        $this->where([
            'proben_qr' => $pqr,
            'testcenter_id' => $cid,
        ]);

        return $this->find();
    }

    public function probesOfCenter($id)
    {
        // GET
        $this->where(
            'testcenter_id = '.$id.'
            AND result_time IS NULL',
        );

        return $this;
    }

    public function getResultsOfCenter($id)
    {
        $this->select('testungen.*, orders.testung_approved');

        $this->where('testungen.testcenter_id', $id);
        $this->where('testungen.result IS NOT NULL');

        $this->join('orders', 'ON testungen.id = orders.testungen_id');

        $this->orderBy('result_time DESC');

        return $this;
    }

    /**** CSV-EXPORT ***
     * @throws \Exception
     */

    public function getExport($date, $id)
    {
        /*** What we need ***/

        $offers = $this->getOfferTypes();
        $tests  = $this->getTestTypes();

        $dateArr = explode('-', $date);

        /*** SQL ***/

        $this->select('test_type_key, test_offer_key, proben_time, proben_qr, proben_user_id, 
            probanden_fname, probanden_lname, probanden_street_no, probanden_zip, probanden_city, 
            probanden_birthday, probanden_passport, probanden_phone, probanden_email, 
            probanden_has_symptoms, proband_payment_type, proband_test_reason,
            result, result_answer, 
            test_id, test_name, test_producer');

        $this->where([
            'partner_id'     => $id,
            'result_time <=' => $date,
        ]);

        $this->where('exports_id IS NULL');

        $result = $this->findAll();

        /*** CSV ***/
        if (count($result) != 0)
        {
            $partners = new PartnerModel();
            $partner  = $partners->find($id);

            // Create Directory
            $path = 'partner/' . $partner->secret . '/';

            if (!is_dir($path)) {
                mkdir($path, 0777, TRUE);
            }

            $fp = fopen($path . 'Testungen_'.$date.'.csv', 'w');

            fputcsv($fp, [
                'Testdatum', 'Uhrzeit', 'Name', 'Vorname', 'Geb.Dat.', 'Plz', 'Ort', 'Str., Hs.nr.',
                'Tel.', 'Ausweis', 'Email', 'Proben-Id.', 'Test-Id.', 'Art der Leistung', 'Testgrund 1', 'Testgrund 2', 'Symptome',
                'Testung nach Herstellervorgabe', 'Grund', 'Testmitteilung', 'Testergebnis', 'Testperson', 'Zahlung'
            ]);

            $doneIds = [];

            foreach ($result as $item) {
                $time = new \DateTime($item->proben_time);
                $birt = new \DateTime($item->probanden_birthday);

                // Changes
                if ($item->probanden_has_symptoms === TRUE)
                    $symptome = 'J';
                else
                    $symptome = 'N';

                fputcsv($fp, [
                    $time->format('d.m.Y'), $time->format('H:i'), $item->probanden_lname, $item->probanden_fname,
                    $birt->format('d.m.Y'), $item->probanden_zip, $item->probanden_city, $item->probanden_street_no,

                    '\''.$item->probanden_phone, $item->probanden_passport, $item->probanden_email, $item->proben_qr, $item->test_id,
                    $tests[$item->test_type_key], $offers[$item->test_offer_key], $item->proband_test_reason, $symptome,

                    'J', '', $item->result_answer, $item->result, $item->proben_user_id,

                    $item->proband_payment_type
                ]);

                $doneIds[] = $item->proben_qr;
            }

            fclose($fp);

            /*** EXPORT SPEICHERN ***/

            $exports = new ExportsModel();
            helper('filesystem');

            // Export als solchen in die DB schreiben
            if ($exports->addExport($id, $date))
            {
                if ($this->whereIn('proben_qr', $doneIds)->set('exports_id', $exports->getInsertID())->update())
                {
                    // Mit den doinIds noch eine ZIP-Datei mit den PDFs erstellen.

                    // Ende
                    return 'Die Abrechnung wurde erstellt und liegt zum Download bereit. ';
                }
                else
                    return 'FEHLER! Der Export wurde angelegt aber nicht gespeichert! Bitte Administrator anrufen! ';
            }
            else
                return 'Fehler beim Schreiben der Abrechnung. ';

        }
        else
            return 'Es wurden keine Exportdaten für den Zeitraum gefunden. ';


    }
}
