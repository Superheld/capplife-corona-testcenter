<?php

use CodeIgniter\Router\Exceptions\RedirectException;

/**
 * @throws RedirectException
 */
function checkProbandIsLoggedIn($kick = FALSE)
{
    helper('cookie');
    $cnt = NULL;

    // Wenn die IDs erst gar nicht da sind, kann er gleich raus.
    // Wenn doch, muss erst geprüft werden.
    if (get_cookie('app_id') OR get_cookie('device_id'))
    {
        $devices = new \App\Models\DeviceModel();

        // Schauen, registriert und aktiv
        $cnt = $devices->where([
            'app_id'    => get_cookie('app_id'),
            'device_id' => get_cookie('device_id'),
            'status'    => 'TRUE',
        ])->countAllResults();
    }
    //echo 'C:'.$cnt.':A:'.get_cookie('app_id').':D:'.get_cookie('device_id');
    //exit;
    if ($cnt != 1 OR !get_cookie('app_id') OR !get_cookie('device_id') OR $kick == TRUE)
    {
        // sicherheitshalber alles löschen, falls vorhanden
        set_cookie('app_id', '', time()-1000);
        set_cookie('device_id', '', time()-1000);

        // ab zur habptseite
        throw new RedirectException(route_to('/'));
    }
};

function generateID()
{
    return sha1(time().rand(100000, 999999));
}

function arr2list($arr)
{
    $return = '';

    foreach ($arr AS $item)
    {
        $return .= $item.',';
    }

    return substr($return, 0, -1);

}

function list2array($list, $asKey = FALSE)
{
    $return = [];

    $return = explode(',', $list);


    // but if is the wish of the controller as an array with the list as the key

    if ($asKey == TRUE)
    {
        $old = $return;

        $return = [];

        foreach ($old AS $item)
        {
            $return[$item] = '';
        }
    }

    return $return;

}

function dateTimeDiff($older, $newer, $return = 'SEC')
{
    $date = new DateTime($older);
    $now  = new DateTime($newer);

    $diff = 0;

    switch ($return)
    {
        case ('SEC'):
        {
            $hourMulti = 60;
            $dayMulti  = 1440;

            // Minutes
            $diff = $diff + $date->diff($now)->s;

            // Hours
            $diff = $diff + $date->diff($now)->i * $hourMulti;

            // Days
            $diff = $diff + $date->diff($now)->days * $dayMulti;

            break;
        }

        case ('YEAR'):
        {
            $diff = $date->diff($now)->y;

            break;
        }
    }

    return $diff;
}

/**
 * @throws Exception
 */
function readableKeys($data)
{
    foreach ($data AS $item)
    {
        // STINGS

        if (isset($item->answer))
        {
            $item->answer_raw = $item->answer;

            if ($item->answer == 'PAPER')
                $item->answer = 'Schriftlich';

            if ($item->answer == 'DIGITAL')
                $item->answer = 'PDF per E-Mail & App';

            if ($item->answer == 'EMAIL')
                $item->answer = 'E-Mail';

            if ($item->answer == 'CWA')
                $item->answer = 'Corona Warn App';

        }

        if (isset($item->cwa))
        {
            $item->cwa_raw = $item->cwa;

            if ($item->cwa == 'PSEUDO')
                $item->cwa = 'Pseudoanonym';

            if ($item->cwa == 'TRUE')
                $item->cwa = 'Personalisiert';

            if ($item->cwa == 'FALSE')
                $item->cwa = 'Keine Datenübermittlung';
        }

        if (isset($item->result_answer))
        {
            $item->result_answer_raw = $item->result_answer;

            if ($item->result_answer == 'PAPER')
                $item->result_answer = 'Schriftlich';

            if ($item->result_answer == 'DIGITAL')
                $item->result_answer = 'PDF per E-Mail & App';

            if ($item->result_answer == 'EMAIL')
                $item->result_answer = 'E-Mail';

            if ($item->result_answer == 'CWA')
                $item->result_answer = 'Corona Warn App';

        }

        if (isset($item->result_cwa))
        {
            $item->result_cwa_raw = $item->result_cwa;

            if ($item->result_cwa == 'PSEUDO')
                $item->result_cwa = 'Pseudoanonym';

            if ($item->result_cwa == 'TRUE')
                $item->result_cwa = 'Personalisiert';

            if ($item->result_cwa == 'FALSE')
                $item->result_cwa = 'Keine Datenübermittlung';
        }

        if (isset($item->result))
        {
            $item->result_raw = $item->result;

            if ($item->result == 'NEGATIVE')
                $item->result = 'Negativ';

            if ($item->result == 'POSITIVE')
                $item->result = 'Positiv';

            if ($item->result == 'BROKEN')
                $item->result = 'Fehlerhaft';
        }

        if (isset($item->proband_has_symptoms))
        {
            $item->proband_has_symptoms_raw = $item->proband_has_symptoms;

            if ($item->result == '')
                $item->result = 'Nein';

            if ($item->result == 'TRUE')
                $item->result = 'Ja';

        }

        if (isset($item->testung_approved))
        {
            $item->testung_approved_raw = $item->testung_approved;

            if ($item->testung_approved == 'OPEN')
                $item->testung_approved = 'Nein';

            if ($item->testung_approved == 'DIGITAL')
                $item->testung_approved = 'Per App';

            if ($item->testung_approved == 'PAPER')
                $item->testung_approved = 'Per Unterschrift';

        }

        // DATES

        if (isset($item->probanden_birthday))
        {
            $item->probanden_birthday = date_format(
                new DateTime($item->probanden_birthday),
                'd.m.Y'
            );

            $item->age = dateTimeDiff($item->probanden_birthday, 'today', 'YEAR');
        }

        if (isset($item->birthday))
        {
            $item->birthday = date_format(
                new DateTime($item->birthday),
                'd.m.Y'
            );

            $item->age = dateTimeDiff($item->birthday, 'today', 'YEAR');
        }

        if (isset($item->proband_birthday))
        {
            $item->proband_birthday = date_format(
                new DateTime($item->proband_birthday),
                'd.m.Y'
            );

            $item->age = dateTimeDiff($item->proband_birthday, 'today', 'YEAR');
        }

        if (isset($item->proben_time))
        {
            $item->proben_time = date_format(
                new DateTime($item->proben_time),
                'd.m.Y H:i'
            );
        }

        if (isset($item->result_time))
        {
            $item->result_time_raw = $item->result_time;

            $item->result_time = date_format(
                new DateTime($item->result_time),
                'd.m.Y H:i'
            );
        }

        if (isset($item->order_time))
        {
            $item->order_time = date_format(
                new DateTime($item->order_time),
                'd.m.Y H:i'
            );
        }

        if (isset($item->testcenter_time))
        {
            $item->testcenter_time = date_format(
                new DateTime($item->testcenter_time),
                'd.m.Y H:i'
            );
        }

        if (isset($item->testung_time))
        {
            $item->testung_time = date_format(
                new DateTime($item->testung_time),
                'd.m.Y H:i'
            );
        }

        // ARRAYS
        $partners = new \App\Models\PartnerModel();
        $offers = $partners->getOfferTypes();
        $tests = $partners->getTestTypes();

        if (isset($item->offer_key) AND array_key_exists($item->offer_key, $offers))
        {
            $item->offer_key_raw = $item->offer_key;
            $item->offer_key     = $offers[$item->offer_key];
        }

        if (isset($item->test_offer_key) AND array_key_exists($item->test_offer_key, $offers))
        {
            $item->test_offer_key_raw = $item->test_offer_key;
            $item->test_offer_key     = $offers[$item->test_offer_key];
        }

        if (isset($item->test_type_key) AND array_key_exists($item->test_type_key, $tests))
        {
            $item->test_type_key_raw = $item->test_type_key;
            $item->test_type_key     = $tests[$item->test_type_key];
        }

    }

    return $data;
}