<?php

namespace App\Models;

class CenterModel extends MasterModel
{
    protected $table = 'testcenter';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $allowedFields = [
        'id', 'partner_id', 'name', 'address_1', 'address_2',
        'zip', 'city', 'offers', 'booking_block', 'booking_blocks',
    ];

    // *******************************************************************************

    function crtFormCenter($id, $data = NULL)
    {


        $form['name'] = [
            'name'          => 'name',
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

        $form['offers'] = [
            'name'     => 'offers[]',
            'options'  => $this->getOfferTypes(),
            'selected' => [],
            'extra'    => 'class="form-control" required',
        ];

        $form['bookingBlock'] = [
            'name'     => 'bookingBlock',
            'options'  => [
                '2'  => '2 Minuten',
                '5'  => '5 Minuten',
                '7'  => '7 Minuten',
                '10' => '10 Minuten',
                '15' => '15 Minuten',
            ],
            'selected' => [],
            'extra'    => 'class="form-control"',
        ];

        $form['bookingBlocks'] = [
            'name'          => 'bookingBlocks',
            'type'          => 'number',
            'class'         => 'form-control',
        ];

        $form['hidden'] = [
            'partnerId'  => $id,
        ];


        // Create Update or Insert form
        if ($data == NULL)
        {
            $form['buttonTodo'] = [
                'name'          => 'todo',
                'value'         => 'Hinzufügen',
                'class'         => 'btn btn-success',
            ];

            $form['hidden'] += [
                'identifier' => 'centerAdd',
            ];
        }
        else
        {
            /* build the details for an update-form */
            $form['name']['value']          = set_value('name', $data['0']->name);
            $form['address1']['value']      = set_value('address_1', $data['0']->address_1);
            $form['address2']['value']      = set_value('address_2', $data['0']->address_2);
            $form['zip']['value']           = set_value('zip', $data['0']->zip);
            $form['city']['value']          = set_value('city', $data['0']->city);
            $form['bookingBlocks']['value'] = set_value('booking_blocks', $data['0']->booking_blocks);

            $form['offers']['selected']       = set_value('offers', list2array($data['0']->offers));
            $form['bookingBlock']['selected'] = set_value('booking_block', $data['0']->booking_block);

            $form['hidden'] += [
                'identifier' => 'centerEdit',
            ];

            $form['buttonTodo'] = [
                'name'       => 'todo',
                'class'      => 'btn btn-success',
                'value'      => 'Ändern',
            ];
        }

        return $form;
    }

    function addCenter($data, $group)
    {

        $query = [
            'name'           => $data['name'],
            'partner_id'     => $data['partnerId'],
            'address_1'      => $data['address1'],
            'address_2'      => $data['address2'],
            'zip'            => $data['zip'],
            'city'           => $data['city'],
            'offers'         => arr2list($data['offers']),
            'booking_block'  => $data['bookingBlock'],
            'booking_blocks' => $data['bookingBlocks'],
        ];

        return $this->save($query);

    }

    function getAllCenter($id)
    {

        $query = $this->builder()
            ->where('partner_id', $id)
            ->get()
        ;

        return $query->getResult();

    }

    function getCenterWithOffer($offer)
    {
        $this->where('booking_blocks !=', '0');

        if (is_array($offer))
        {
            foreach ($offer AS $item)
                $this->like('offers', $item);
        };

        $this->join('openingtime AS o', 'ON (testcenter.id = o.testcenter_id)')->groupBy('o.testcenter_id', 'ASC');

        $this->select('testcenter.*');

        return $this->get()->getResult();
    }

    function getOneCenter($id)
    {
        $query = $this->builder()->getWhere(['id' => $id]);

        return $query->getResult();
    }

    function editCenter($data, $id)
    {
        // Prepare data
        $update = [
            'name'       => $data['name'],
            'address_1'  => $data['address1'],
            'address_2'  => $data['address2'],
            'zip'        => $data['zip'],
            'city'       => $data['city'],
            'offers'     => arr2list($data['offers']),
            'booking_block'  => $data['bookingBlock'],
            'booking_blocks' => $data['bookingBlocks'],
        ];

        $this->builder()->where('id', $id);

        return $this->builder()->update($update);
    }


}