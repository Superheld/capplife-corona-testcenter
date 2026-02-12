<?php

namespace App\Controllers;

use App\Models\OrderModel;
use CodeIgniter\I18n\Time;
use DateTime;

class Verification extends BaseController
{

    /**** Bereitstellen der Daten um ein Zertifikat zu verifizieren ****/
    public function result($qr)
    {
        $results = new OrderModel();

        $result = $results->where('order_qr', $qr)->find();

        if (count($result) != 0)
        {
            $result[0]->proband_birthday = new Time($result[0]->proband_birthday);
            $result[0]->result_time      = new Time($result[0]->result_time);
        }

        echo view('verification/result', ['result' => $result]);

    }

    /**** Seite um eine Testung zu bestätigen ****/
    // Seite muss für alle erreichbar sein,
    // auf für CWA only und so. Somit kann auch
    // /proband weiter abgeschottet werden
    // Der Kunde soll im Anschluss, wenn angemeldet
    // Weitergeleitet werden. Wenn nicht, dann
    // umwerben wir ihn eben
    public function testung($qr)
    {
        $results = new OrderModel();

        /*** Eingaben verarbeiten ***/

        if ($this->request->getVar('identifier') == 'testApprove')
        {
            $results->setApprove(
                $this->request->getVar('testQr'),
                'DIGITAL'
            );

            // PDF erstellen
            $order = $results->where('order_qr', $qr)->find();
            helper('nm_pdf');
            createCertificatePdf($order, FALSE);

            // Weiterleiten
            return redirect()->to('/verification/result/'.$qr);
        }

        /*** Daten auslesen und aufbereiten ***/

        $result = $results->where(['order_qr' => $qr, 'testung_approved' => 'OPEN'])->find();

        if (count($result) != 0)
        {
            $result[0]->proband_birthday = new DateTime($result[0]->proband_birthday);
            $result[0]->testung_time     = new DateTime($result[0]->testung_time);
        }

        /** ... **/
        echo view('verification/testung', ['result' => $result]);
    }
}
