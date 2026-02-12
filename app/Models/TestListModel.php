<?php

namespace App\Models;

class TestListModel extends MasterModel
{
    protected $table         = 'tests_list';
    protected $primaryKey    = 'id';
    protected $returnType    = 'object';

    protected $useTimestamps = TRUE;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
    protected $useSoftDeletes = TRUE;


    protected $allowedFields = [
        'partner_id', 'hersteller', 'testname', 'zulassung', 'menge',
    ];

    protected $validationRules = [
        'hersteller' => 'required|regex_match[/[a-zA-Z0-9 ÄäÖöÜüß]/]|trim',
        'testname'   => 'required|regex_match[/[a-zA-Z0-9 ÄäÖöÜüß]/]|trim',
        'zulassung'  => 'required|trim',
    ];

    protected $validationMessages = [
        'hersteller' => [
            'regex_match' => 'Der Hersteller darf nur Buchstaben und Zahlen beinhalten. ',
            'required' => 'Der Hersteller wird immer benötigt. ',
        ],
        'testname' => [
            'regex_match' => 'Der Testname darf nur Buchstaben und Zahlen beinhalten. ',
            'required'    => 'Der Testname wird benötigt. ',
        ],
        'zulassung' => [
            'required' => 'Die Zulassungsnummer wird benötigt. ',
        ],
    ];


    /****************************************************************/

    /**
     * @throws \ReflectionException
     */
    public function addTest($data, $id)
    {
        $this->set([
            'partner_id' => $id,
            'hersteller' => $data['hersteller'],
            'testname'  => $data['testname'],
            'zulassung' => $data['zulassungsnummer'],
        ]);


        return $this->insert();
        ;
    }

    public function getTests($id)
    {
        $this->where('tests_list.partner_id', $id);

        // $this->join('tests_codes AS c', 'tests_list.id = c.tests_list_id');
        // $this->groupBy('tests_list.id');
        // $this->selectCount('tests_list.id', 'used');

        return $this;
    }

}
