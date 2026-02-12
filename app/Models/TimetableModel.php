<?php

namespace App\Models;

class TimetableModel extends MasterModel
{
    protected $table         = 'timetable';
    protected $primaryKey    = 'id';
    protected $returnType    = 'object';

    protected $allowedFields = [
        'testcenter_id', 'title', 'start_date', 'end_date',
    ];

}