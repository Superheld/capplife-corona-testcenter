<?php

namespace App\Controllers;

class Seite extends BaseController
{

    public function index ($page)
    {
        echo view('singlePage', ['page' => $page]);
    }
}
