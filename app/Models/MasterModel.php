<?php

namespace App\Models;

use CodeIgniter\Model;
use Psr\Log\NullLogger;

class MasterModel extends Model
{
    // if something should extract from an object-array
    function extract($arr, $item)
    {
        $return = [];

        foreach ($arr AS $object)
            foreach ($object AS $key => $value)
                if ($key == $item)
                    $return[] = $value;

        return $return;
    }

    function getTestTypes($key = NULL)
    {
        $types = [
            'a' => '$ 9, 10 - Veranlassung Labor',
            'b' => '§ 9 - Nukleinsäurenachweis',
            'c' => '§ 10 - Labor-Antigen-Test',
            'd' => '§ 11 - PoC-Antigentest',
            'e' => '$ 11 - Antigentest Eigenanwendung',
            'f' => '§ 12 Abs. 1',
            'g' => '§ 12 Abs. 2',
            'h' => '§ 12 Abs. 4',
            'i' => '§ 12 Abs. 5',
            'j' => '§ 12 Abs. 6',
        ];

        if ($key != NULL)
            $types = $types[$key];

        return $types;
    }

    function getOfferTypes($key = NULL)
    {
        $types = [
            'a' => '§ 2 - Kontaktperson / Freitestung',
            'b' => '§ 3 - Ausbruch',
            'c' => '§ 4 - Verhütung der Verbreitung',
            'd' => '§ 4a - Bürgertestung',
            'e' => '§ 4b - Bestätigung, Virusvariantenspezifische-PCR',
        ];

        if ($key != NULL)
            $types = $types[$key];

        return $types;
    }

    function getReasonTypes($key = NULL)
    {
        $types = [
            '1' => 'Nr. 1 - Person unter 5 Jahre',
            '2' => 'Nr. 2 - medizinische Kontraindikation / Person die nicht geimpft werden kann',
            '3' => 'Nr. 3 - Teilnahme klinische Studie',
            '4' => 'Nr. 4 - Beendigung Absonderung / Freitestung',
            '5' => 'Nr. 5 - Besuch Pflegeheim, Krankenhaus, etc.',
            '6a' => 'Nr. 6a - Veranstaltung - Eigenbeteiligung 3,- Euro',
            '6b.aa' => 'Nr. 6b.aa - Personenkontakt 60 Jahre - Eigenbeteiligung 3,- Euro',
            '6b.bb' => 'Nr. 6b.bb - Personenkontakt Vorerkrankung - Eigenbeteiligung 3,- Euro',
            '7' => 'Nr. 7 - Corona-Warn-App - Eigenbeteiligung 3,- Euro',
            '8' => 'Nr. 8 - Leistungsberechtige u. Beschäftigte - Persönliches Budget',
            '9' => 'Nr. 9 - Pflegeperson',
            '10' => 'Nr. 10 – Haushaltsangehöriger einer infizierten Person',
        ];

        if ($key != NULL)
            $types = $types[$key];

        return $types;
    }

    function getOfferFriendlyNames($key = NULL)
    {
        $types = [
            'a' => 'Freitestung / Kontaktperson',
            //'b' => '§ 3 - Ausbruch',
            //'c' => '§ 4 - Verhütung der Verbreitung',
            'd' => 'Kostenloser Schnelltest (Bürgertest)',
            //'e' => 'Bestätigende Diagnostik-Testung nach einem positiven Schnelltest (PCR-/NAT-Test)',
        ];

        if ($key != NULL)
            $types = $types[$key];

        return $types;
    }

    function getPartnerTypes($key = NULL)
    {
        $types = [
            'a' => 'Testung durch Leistungserbringer i.S.d. §6 Abs. 1 TestV (Test by service provider)',
            'b' => 'Vor-Ort Testung durch Betreiber (On-site-test by operator)',
            'c' => 'Betriebliche Testung (Employees test)',
            'd' => 'Selbstzahler',
        ];

        if ($key != NULL)
            $types = $types[$key];

        return $types;
    }

    /**** ****  Change some formats **** ****/
    public function format($data, $offer)
    {
        // Array checking and make things
        foreach ($data AS $key1 => $value1)
        {
            foreach ($value1 AS $key2 => $value2)
            {
                if ($key2 == 'offer_key' OR $key2 == 'test_offer_key') {
                    $data[$key1]->$key2 = $offer[$value2];
                }

            }
        }
        return $data;
    }

}