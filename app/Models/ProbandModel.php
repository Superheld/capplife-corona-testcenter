<?php

namespace App\Models;

use DateTime;

class ProbandModel extends MasterModel
{
    protected $table      = 'probanden';
    protected $primaryKey = 'id';
    protected $returnType = 'object';

    protected $dateFormat    = 'int';
    protected $useTimestamps = TRUE;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Workaround
    public $user;
    // END

    protected $allowedFields = [
        'id', 'user_qr', 'app_id', 'fname', 'lname', 'street_no', 'zip', 'city',
        'email', 'phone', 'cwa', 'answer', 'passport', 'birthday', 'is_first'
    ];

    protected $validationRules = [
        'fname'     => 'required|regex_match[/[a-zA-Z ÄäÖöÜüß]/]|min_length[2]|trim',
        'lname'     => 'required|regex_match[/[a-zA-Z ÄäÖöÜüß]/]|min_length[2]|trim',
        'street_no' => 'required|regex_match[/[a-zA-Z0-9 ÄäÖöÜüß]/]|min_length[3]|trim',
        'zip'       => 'required|alpha_numeric|min_length[3]|trim',
        'city'      => 'required|regex_match[/[a-zA-Z ÄäÖöÜüß]/]|min_length[3]|trim',
        'email'     => 'required|trim|valid_email',
        'phone'     => 'required|trim|numeric|min_length[7]',
        'birthday'  => 'required|valid_date[Y-m-d]',
        // 'passport'  => 'alpha_numeric',
    ];

    protected $validationMessages = [
        'fname' => [
            'min_length'  => 'Der Vorname ist zu kurz. ',
            'regex_match' => 'Der Vorname darf nur aus Buchstaben bestehen. ',
            'required'    => 'Ein Vorname wird benötigt. ',
        ],
        'lname' => [
            'min_length'  => 'Der Nachname ist zu kurz. ',
            'regex_match' => 'Der Nachname darf nur Buchstaben und Zahlen beinhalten. ',
            'required'    => 'Ein Nachname wird benötigt. ',
        ],
        'street_no' => [
            'min_length'  => 'Straße und Hausnummer ist zu kurz. ',
            'regex_match' => 'Straße und Hausnummer darf nur Buchstaben und Zahlen beinhalten. ',
            'required'    => 'Eine Straße wird benötigt. ',
        ],
        'zip' => [
            'min_length' => 'Die Postleitzahl ist zu kurz. ',
            'numeric'    => 'Die Postleitzahl darf nur aus Zahlen bestehen. ',
            'required'   => 'Die Postleitzahl wird benötigt. ',
        ],
        'city' => [
            'min_length'  => 'Der Ortsname ist zu kurz. ',
            'regex_match' => 'Der Ortsname darf nur aus Buchstaben und Zahlen bestehen. ',
            'required'    => 'Ein Ortsname wird benötigt. ',
        ],
        'email' => [
            'valid_email' => 'Im Feld E-Mail ist keine gültige E-Mailadresse. ',
            'required'    => 'Eine E-Mail-Adresse wird benötigt. ',
        ],
        'phone' => [
            'min_length' => 'Die Telefonnummer ist zu kurz. ',
            'numeric'    => 'Die Telefonnummer darf nur aus Zahlen bestehen. ',
            'required'   => 'Eine Telefonnummer wird benötigt. ',
        ],
        'birthday' => [
            'required'   => 'Der Geburtstag wird benötigt. ',
            'valid_date' => 'Der Geburtstag ist kein gültiges Datum. '
        ],
        'passport' => [
            'min_length'    => 'Die Ausweisnummer ist zu kurz. ',
            'alpha_numeric' => 'Die Ausweisnummer besteht nur aus Zahlen und Buchstaben. ',
        ],

    ];

    // *******************************************************************************

    public function add($data, $appId = NULL)
    {
        $query = $this->builder();

        // Daten, die immer eingetragen werden

        $user_qr = sha1(rand().$data['vorname'].time());

        $array = ([
            'user_qr'  => $user_qr,
            'fname'    => $data['vorname'],
            'lname'    => $data['nachname'],
            'passport' => $data['ausweis'],
            'cwa'      => $data['cwa'],
            'answer'   => $data['answer'],
            'phone'    => $data['telefon'],
            'email'    => $data['email'],
        ]);

        // set date
        $query->set('birthday', 'STR_TO_DATE("'.$data['geburtstag'].'","%d.%m.%Y")', FALSE);

        // Ohne AppId ist es die erste Person, die eingetragen wird
        // Dementsprechend kommen weitere Daten aus dem Form hinzu
        if ($appId == NULL)
        {
            // AppId erzeugen und zwecks return/session sichern
            $returnAppId = sha1(rand().$data['strasse_nr'].time());

            $array += [
                'app_id'    => $returnAppId,
                'street_no' => $data['strasse_nr'],
                'zip'       => $data['plz'],
                'city'      => $data['ort'],

                'is_first'  => '1',
            ];
        }
        // Wenn er direkt eingegeben worden ist, werden die Daten aus dem Form übernommen
        elseif ($appId == 'CENTER')
        {
            $returnAppId = 'CENTER';
            $this->user = $user_qr;

            // create query
            $array += [
                'app_id'    => $returnAppId,
                'street_no' => $data['strasse_nr'],
                'zip'       => $data['plz'],
                'city'      => $data['ort'],
            ];
        }
        // Ansonsten ist es der zweite User.
        // Dem entsprechend kommen Daten aus dem ersten User
        // Aber eben nur, wenn er nicht FALSE ist, also ein User der direkt im Testcenter eingegeben worden ist.
        else
        {
            // read original data
            $original    = $this->getById($appId);
            $returnAppId = $original[0]->app_id;

            // create query
            $array += [
                'app_id'    => $returnAppId,

                'street_no' => $original[0]->street_no,
                'zip'       => $original[0]->zip,
                'city'      => $original[0]->city,

                'is_first'  => '0',
            ];

            // Wenn keine Daten zu Telefon oder Email
            // übermittelt wird, auch neu setzen

            if (empty($data['telefon']))
                $array['phone'] = $original[0]->phone;

            if (empty($data['email']))
                $array['email'] = $original[0]->email;

        }

        // Wenn erfolgreich die AppId zwecks Session zurückgeben. Wenn nicht, dann eben nicht.
        if ($query->set($array)->insert())
        {
            return $returnAppId;
        }
        else
           return FALSE;

    }

    // *******************************************************************************

    public function editFirst($data)
    {
        $query = [
            'street_no' => $data['strasse_nr'],
            'zip'       => $data['plz'],
            'city'      => $data['ort'],
        ];

        return $this->set($query)->where('app_id', get_cookie('app_id'))->update();
    }

    public function editPrivate($data)
    {
        $query = ([
            'id'       => $data['id'],
            'cwa'      => $data['cwa'],
            'answer'   => $data['answer'],
            'phone'    => $data['telefon'],
            'email'    => $data['email'],
            'passport' => $data['ausweis'],
        ]);

        return $this->save($query);

    }

    // *******************************************************************************



    public function getById($appId, $id = NULL)
    {
        $query = $this->builder();

        if (is_null($id))
        {
            $query->where('app_id', $appId);
        }
        elseif (!is_null($id))
        {
            $query->where(['id' => $id, 'app_id' => $appId]);
        }

        return $query->get()->getResult();
    }

    public function remove($appId, $id = NULL)
    {
        $query = $this->builder();

        if (is_null($id))
        {
            $query->where('app_id', $appId);
        }
        elseif (!is_null($id))
        {
            $query->where(['id' => $id, 'app_id' => $appId]);
        }

        return $this->delete();

    }
}