<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Testungen extends Entity
{
    public function getProbandPaymentType()
    {
        if ($this->attributes['proband_payment_type'] == "3EUR")
        {
            return "Zuzahlung 3,00 Euro";
        }

        if ($this->attributes['proband_payment_type'] == "FREE")
        {
            return "Test kostenlos";
        }

        if ($this->attributes['proband_payment_type'] == "PAY")
        {
            return "Vollzahler";
        }
    }
}