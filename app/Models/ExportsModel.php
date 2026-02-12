<?php

namespace App\Models;

class ExportsModel extends MasterModel
{
    protected $table         = 'exports';
    protected $primaryKey    = 'id';
    protected $returnType    = 'object';

    protected $dateFormat    = 'datetime';
    protected $useTimestamps = TRUE;

    protected $allowedFields = [
        'partner_id', 'secret', 'to_date',
    ];

    public function addExport($partnerId, $date)
    {
        $data = [
            'partner_id' => $partnerId,
            'to_date'    => $date,
        ];

        try {
            $this->save($data);
        } catch (\ReflectionException $e) {

        }

        return $this;
    }

    public function getPDFs($partnerId, $exportId)
    {
        //
    }

}
