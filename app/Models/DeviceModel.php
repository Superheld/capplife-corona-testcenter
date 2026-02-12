<?php

namespace App\Models;

use phpDocumentor\Reflection\Types\False_;
use Sinergi\BrowserDetector\Browser;
use Sinergi\BrowserDetector\Device;
use Sinergi\BrowserDetector\Os;

class DeviceModel extends MasterModel
{
    protected $table         = 'devices';
    protected $primaryKey    = 'id';
    protected $returnType    = 'object';

    protected $dateFormat    = 'datetime';
    protected $useTimestamps = FALSE;
    protected $createdField  = 'insert_at';
    protected $updatedField  = 'update_at';

    protected $allowedFields = [
        'app_id', 'device_id', 'bind_to', 'status', 'identification', 'verification_code', 'verification_date',
    ];

    protected $validationRules = [
        'app_id'    => 'required',
        'device_id' => 'required|unique',
        'bind_to'   => 'numeric'
    ];

    protected $validationMessages = [
        'device_id' => [
            'unique'  => 'Device-Code existiert bereits. ',
        ],
    ];

    ######################################################

    /**
     * @throws \ReflectionException
     */
    public function sendRegistration($appId, $mail, $child = NULL): string
    {
        // Bereinigung der DB
        $this->delete(['device_id' => '', 'status' => 'FALSE', 'verification_date <' => 'DATE_SUB(now(), 1 Day)']);

        // Generate Code
        $verify = rand('123456', '987654');

        // Insert bauen
        // Muss builder weil im dritten set kein array verwendet werden kann
        $this->builder()->set('app_id', $appId);
        $this->builder()->set('verification_code', $verify);
        $this->builder()->set('verification_date', 'NOW()', FALSE);

        // Für Kinder eine Bindung zur ID herstellen
        if ($child !== NULL)
            $this->builder()->set('bind_to', $child);

        // Code per Mail versenden
        if ($this->builder()->insert() !== FALSE)
        {
            $email = service('email');

            $email->setTo($mail);
            $email->setSubject('Dein Anmeldung');
            $email->setMessage(view('proband/email/device', ['verify' => $verify]));

            if (!$email->send())
                $messages = 'Fehler beim versenden der E-Mail. ';

            else
                $messages = TRUE;
        }
        else
            $messages = 'Fehler beim erzeugen des Zugangscodes. ';

        return $messages;
    }

    /**
     * @throws \ReflectionException
     */
    public function updateDevice()
    {

        $device  = new Device();
        $browser = new Browser();
        $os      = new Os();

        $this->set('identification', $device->getName().', '.$os->getName().', '.$browser->getName().' '.$browser->getVersion());

        $this->where(['app_id' => get_cookie('app_id'), 'device_id' => get_cookie('device_id')]);

        $this->update();
    }

    public function setDevice ($appId, $verification, $deviceId, $ageCheck = FALSE)
    {
        $this->builder()->set([
            'device_id'         => $deviceId,
            'status'            => 'TRUE',
            'verification_code' => NULL,
            'verification_date' => NULL
        ]);

        return $this->builder()->where([
                'app_id'            => $appId,
                'verification_code' => $verification,
            ])->update();
    }

    public function getAll($binding = NULL)
    {
        $this->where('device_id IS NOT NULL', '', FALSE);
        $this->where('app_id', get_cookie('app_id'));

        if (!is_null($binding))
            $this->where('bind_to', $binding);

        return $this;
    }

    public function getBinding()
    {
        helper('cookie');

        $return = $this->where('device_id', get_cookie('device_id'))->find();

        if (count($return) == 0)
            return FALSE;
        else
            return $return[0]->bind_to;
    }

}
