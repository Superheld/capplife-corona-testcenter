<?php

namespace App\Models;

class PartnerModel extends MasterModel
{
    protected $table      = 'partner';
    protected $primaryKey = 'id';
    protected $returnType = 'object';

    protected $allowedFields = [
        'id', 'secret', 'name', 'address_1', 'address_2', 'zip', 'city',
        'email', 'phone', 'tests', 'offers', 'zulassung',
        'get_booking_mail', 'get_certificate_mail', 'send_negative_mail',
    ];

    protected $validationRules = [
        'name'      => 'required|regex_match[/[a-zA-Z0-9 ÄäÖöÜüß]/]|trim',
        'address_1' => 'required|regex_match[/[a-zA-Z0-9 ÄäÖöÜüß]/]|trim',
        'address_2' => 'regex_match[/[a-zA-Z0-9 ÄäÖöÜüß]/]|trim',
        'zip'       => 'required|alpha_numeric|min_length[3]|trim',
        'city'      => 'required|regex_match[/[a-zA-Z0-9 ÄäÖöÜüß]/]|trim',
        'email'     => 'required|trim|valid_email',
        'phone'     => 'required|trim|numeric|min_length[7]',
        'zulassung' => 'required|trim|valid_date',
        'send_negative_mail => trim'
    ];

    protected $validationMessages = [
        'name' => [
            'regex_match' => 'Der Name darf nur aus Buchstaben und Zahlen bestehen. ',
        ],
        'address_1' => [
            'regex_match' => 'Die Anschrift darf nur Buchstaben und Zahlen beinhalten. ',
            'required'    => 'Eine Anschrift wird benötigt. ',
        ],
        'address_2' => [
            'regex_match' => 'Die Anschrift darf nur Buchstaben und Zahlen beinhalten. ',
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
        'zulassung' => [
            'required'   => 'Eine Zulassungsnummer wird benötigt. ',
        ],

    ];

    // *******************************************************************************

    function crtFormPartner($data = NULL)
    {
        $form['name'] = [
            'name'          => 'name',
            'type'          => 'text',
            'class'         => 'form-control',
            'required'      => '',
        ];

        $form['address1'] = [
            'name'          => 'address1',
            'type'          => 'text',
            'class'         => 'form-control',
            'required'      => '',
        ];

        $form['address2'] = [
            'name'          => 'address2',
            'type'          => 'text',
            'class'         => 'form-control',
        ];

        $form['zip'] = [
            'name'          => 'zip',
            'type'          => 'text',
            'class'         => 'form-control',
            'required'      => '',
        ];

        $form['city'] = [
            'name'          => 'city',
            'type'          => 'text',
            'class'         => 'form-control',
            'required'      => '',
        ];

        $form['email'] = [
            'name'          => 'email',
            'type'          => 'email',
            'class'         => 'form-control',
            'required'      => '',
        ];

        $form['phone'] = [
            'name'          => 'phone',
            'type'          => 'tel',
            'class'         => 'form-control',
            'required'      => '',
        ];

        $form['zulassung'] = [
            'name'          => 'zulassung',
            'type'          => 'text',
            'class'         => 'form-control',
            'required'      => '',
        ];

        $form['tests'] = [
            'name'     => 'tests[]',
            'options'  => $this->getTestTypes(),
            'selected' => [],
            'extra'    => 'class="form-control" required',
        ];

        $form['offers'] = [
            'name'     => 'offers[]',
            'options'  => $this->getOfferTypes(),
            'selected' => [],
            'extra'    => 'class="form-control" required',
        ];

        $form['getBookingMail'] = [
            'name'     => 'get_booking_mail',
            'id'       => 'orderMail',
            'checked'  => FALSE,
            'class'    => 'form-check-input',
        ];

        $form['getCertificateMail'] = [
            'name'     => 'get_certificate_mail',
            'id'       => 'certificateMail',
            'checked'  => FALSE,
            'class'    => 'form-check-input',
        ];

        $form['sendPositiveMail'] = [
            'name'     => 'send_positive_mail',
            'type'     => 'text',
            'class'    => 'form-control',
        ];

        // Create Update or Insert form
        if ($data == NULL)
        {
            $form['buttonTodo'] = [
                'name'          => 'todo',
                'value'         => 'Hinzufügen',
                'class'         => 'btn btn-success',
            ];

            $form['hidden'] = ['identifier' => 'partnerAdd'];
        }
        else
        {
            /* build the details for an update-form */
            $form['name']['value']      = set_value('name', $data['0']->name);
            $form['address1']['value']  = set_value('address1', $data['0']->address_1);
            $form['address2']['value']  = set_value('address2', $data['0']->address_2);
            $form['zip']['value']       = set_value('zip', $data['0']->zip);
            $form['city']['value']      = set_value('city', $data['0']->city);
            $form['email']['value']     = set_value('email', $data['0']->email);
            $form['phone']['value']     = set_value('phone', $data['0']->phone);
            $form['zulassung']['value']        = set_value('zulassung', $data['0']->zulassung);
            $form['sendPositiveMail']['value'] = set_value('send_positive_mail', $data['0']->send_positive_mail);

            $form['tests']['selected']  = set_value('tests', list2array($data['0']->tests));
            $form['offers']['selected'] = set_value('offers', list2array($data['0']->offers));

            if ($data['0']->get_booking_mail == 'TRUE') $form['getBookingMail']['checked'] = 'TRUE';
            if ($data['0']->get_certificate_mail == 'TRUE') $form['getCertificateMail']['checked'] = 'TRUE';

            $form['hidden'] = ['identifier' => 'partnerEdit'];

            $form['buttonTodo'] = [
                'name'       => 'todo',
                'class'      => 'btn btn-success',
                'value'      => 'Ändern',
            ];
        }

        return $form;
    }

    function addPartner($data, $file = NULL)
    {
        // Prepare data
        if (!isset($data['get_booking_mail']))
            $data['get_booking_mail'] = 'FALSE';
        else
            $data['get_booking_mail'] = 'TRUE';

        if (!isset($data['get_certificate_mail']))
            $data['get_certificate_mail'] = 'FALSE';
        else
            $data['get_certificate_mail'] = 'TRUE';

        // Wenn eine E-Mail hier übermittelt wurde, dann on the fly validieren
        if (!empty($data['send_positive_mail']))
        {
            $fieldName = 'send_positive_mail';
            $fieldRules = 'trim|valid_email';

            $this->setValidationRule($fieldName, $fieldRules);
        }

        // Geheime ID erstellen
        $secret = random_string('ALNUM', '60');

        // Verzeichnis erstellen
        $path = 'partner/'.$secret;

        if(!is_dir($path))
        {
            mkdir($path, 0777, TRUE);
        }

        // Logo hochladen wenn vorhanden
        if ($file->isValid())
        {
            $name = 'logo.'.$file->guessExtension();
            $file->move($path, $name);
        }

        $query = [
            'secret'    => $secret,
            'name'      => $data['name'],
            'address_1' => $data['address1'],
            'address_2' => $data['address2'],
            'zip'       => $data['zip'],
            'city'      => $data['city'],
            'email'     => $data['email'],
            'phone'     => $data['phone'],
            'zulassung' => $data['zulassung'],
            'get_booking_mail'     => $data['get_booking_mail'],
            'get_certificate_mail' => $data['get_certificate_mail'],
            'send_positive_mail'   => $data['send_positive_mail'],
            'tests'  => arr2list($data['tests']),
            'offers' => arr2list($data['offers']),
        ];

        if ($this->insert($query))
        {
            // ID zurückgeben
            return $this->insertID();
        }
        else
            return FALSE;
    }

    function getAllPartner($id = NULL)
    {
        $this->builder()->select('*');

        if ($id != NULL)
            $this->builder->where('id', $id);

        return $this->builder->get()->getResult();
    }

    function getOnePartner($id)
    {
        $query = $this->builder()->getWhere(['id' => $id]);

        return $query->getResult();
    }

    function editPartner($data, $id, $file = NULL)
    {
        // Prepare data
        if (!isset($data['get_booking_mail']))
            $data['get_booking_mail'] = 'FALSE';
        else
            $data['get_booking_mail'] = 'TRUE';

        if (!isset($data['get_certificate_mail']))
            $data['get_certificate_mail'] = 'FALSE';
        else
            $data['get_certificate_mail'] = 'TRUE';

        // Wenn eine E-Mail hier übermittelt wurde, dann on the fly validieren
        if (!empty($data['send_positive_mail']))
        {
            $fielName = 'send_positive_mail';
            $filedRule = 'trim|valid_email';
            $fieldMsg = ['valid_email' => 'Die E-Mail-Adresse für die Positivmeldungen ist keine gültige Mailadresse. '];

            $this->setValidationRule($fielName, $filedRule);
            $this->setValidationMessage($fielName, $fieldMsg);
        }

        // Logo hochladen wenn vorhanden
        if ($file->isValid())
        {
            $partner = $this->select('secret')->find($id);

            $path = 'partner/'.$partner->secret.'/';
            $name = 'logo.'.$file->guessExtension();

            $file->move($path, $name);
        }

        $update = [
            'name'       => $data['name'],
            'address_1'  => $data['address1'],
            'address_2'  => $data['address2'],
            'zip'        => $data['zip'],
            'city'       => $data['city'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
            'zulassung'  => $data['zulassung'],
            'get_booking_mail'     => $data['get_booking_mail'],
            'get_certificate_mail' => $data['get_certificate_mail'],
            'send_positive_mail'   => $data['send_positive_mail'],
            'tests'  => arr2list($data['tests']),
            'offers' => arr2list($data['offers']),
        ];

        $this->builder()->where('id', $id);

        return $this->builder()->update($update);
    }

}