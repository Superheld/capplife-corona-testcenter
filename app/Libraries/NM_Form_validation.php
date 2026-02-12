<?php

class NM_Form_validation extends CI_Form_validation {

    // https://stackoverflow.com/questions/14359158/codeigniter-date-format-form-validation

    public function __construct($rules = array()) {
        parent::__construct($rules);
    }

    public function valid_date($date) {
        $d = DateTime::createFromFormat('d-m-Y', $date);
        return $d && $d->format('d-m-Y') === $date;
    }
}