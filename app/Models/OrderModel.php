<?php

namespace App\Models;

class OrderModel extends MasterModel
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'object';

    protected $useTimestamps = TRUE;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'order_time';

    protected $allowedFields = [
        'proband_id', 'proband_name', 'proband_anschrift', 'proband_birthday',
        'offer_key',

        'testcenter_id', 'testcenter_time',
        'testungen_id', 'testung_time', 'testung_approved',

        'partner_id', 'partner_name', 'partner_anschrift', 'partner_zulassung',

        'test_name', 'test_producer',  'tests_list_id',

        'result', 'result_time', 'result_cwa', 'result_answer',
    ];

    /**** **** SET ORDER **** ****/


    /**** **** GET ORDERS **** ****/
    public function ordersOfCenter($id)
    {
        // Was 1 Tag alt ist und nicht wahrgenommen wurde
        // kann weg. Ausgegeben wird aber nur was jetzt und
        // bis vor einer Stunde geplant und nicht da war
        // REMOVE
        $this->where(
            'testcenter_time < DATE_SUB(now(), interval 6 hour)
            AND testcenter_id = '.$id.'
            AND testung_time IS NULL',
        )->delete();

        // GET
        $this->where(
                'testcenter_time < DATE_ADD(CURDATE(), interval 7 day)
                AND testcenter_id = '.$id.'
                AND testung_time IS NULL',
            )->orderBy('testcenter_time', 'ASC');

        return $this;
    }

    /**
     * @param array $id
     * @param string $date
     * @return OrderModel
     *
     * $date = Zeiteinheit in Tagen
     */
    public function ordersOfProband(array $id, string $date = NULL)
    {
        // READ NEW
        $this->select('
                orders.*, 
                pro.fname, pro.lname, pro.street_no, pro.zip, pro.city,
                center.name, center.address_1, center.address_2, center.zip, center.city,
            ')->whereIn('proband_id', $id)
            ->where('testung_time', NULL, FALSE)
            ->join('probanden AS pro', 'orders.proband_id = pro.id')
            ->join('testcenter AS center', 'orders.testcenter_id = center.id')
            ->orderBy('orders.testcenter_time', 'ASC')
        ;

        // Zeitrahmen
        if ($date != NULL)
            if ($date == '1')
                $this->where('date(testcenter_time) = curdate()');
            else
                $this->where('testcenter_time < date_add(now(), interval '.($date + 1).' day)');

        return $this;
    }

    public function resultsOfProband(array $id)
    {
        // READ NEW
        $this->select('
                orders.*, 
                pro.fname, pro.lname, pro.street_no, pro.zip, pro.city,
                center.name, center.address_1, center.address_2, center.zip, center.city,
            ')->whereIn('proband_id', $id)
            ->where('testung_time > date_sub(now(), interval 2 day)')
            ->join('probanden AS pro', 'orders.proband_id = pro.id')
            ->join('testcenter AS center', 'orders.testcenter_id = center.id')
            ->orderBy('orders.testung_time', 'DESC')
        ;

        return $this;
    }

    /**** **** UPDATE ORDERS **** ****/

    public function setTestung($oid, $cid, $partner, $tid, $tpid)
    {
        // Create address nice
        $address = $partner->address_1.', ';

        if (!empty($partner->address_2))
            $address .= $partner->address_2;

        $address .= $partner->zip.' '.$partner->city;

        $this->builder->set('testung_time', 'NOW()', FALSE);
        $this->builder->set('testungen_id', $tid);
        $this->builder->set('testcenter_id', $cid);
        $this->builder->set('partner_id', $partner->id);
        $this->builder->set('partner_name', $partner->name);
        $this->builder->set('partner_anschrift', $address);
        $this->builder->set('partner_zulassung', $partner->zulassung);
        $this->builder->set('tests_list_id', $tpid);

        $this->builder->set('order_qr', sha1(rand(10000, 99999).time()));

        $this->builder->where('id', $oid);

        return $this->builder->update();
    }

    public function setResult($tid, $form, $testProducer)
    {
        // Eingabewerte müssen noch an die DB-Felder angepasst werden.
        if ($form['result'] == 'Positiv')
            $result = 'POSITIVE';
        elseif ($form['result'] == 'Negativ')
            $result = 'NEGATIVE';
        else
            $result = 'BROKEN';

        $query = $this->builder();

        $query->set('result_time', 'NOW()', FALSE);
        $query->set('result', $result);
        $query->set('tests_list_id', $form['test_producer_id']);
        $query->set('test_name', $testProducer->testname);
        $query->set('test_producer', $testProducer->hersteller);

        $query->where('testungen_id', $tid);

        return $query->update();
    }

    public function setApprove($testQr, $approveType)
    {
        $this->set('testung_approved', $approveType);

        $this->where(['order_qr' => $testQr]);

        return $this->update();
    }

}
