<?php

namespace App\Models;

use DateInterval;
use DatePeriod;
use DateTime;
use phpDocumentor\Reflection\Types\False_;

class OpeningtimeModel extends MasterModel
{
    protected $table         = 'openingtime';
    protected $primaryKey    = 'id';
    protected $returnType    = 'object';
    protected $allowedFields = [
        'testcenter_id', 'day', 'from', 'to',
    ];

    public $weekArray = [];

    // ÖFFNUNGSZEITENSACHEN ***************************************************

    public function saveBatch($data, $id)
    {
        // ALLE EINTRÄGE LÖSCHEN...
        // TODO: Mit UPDATES mal machen
        $this->where('testcenter_id', $id)->delete();

        $batchInsert = [];

        // durch den request gehen
        foreach ($data AS $k => $v)
        {
            // bei tagen, die tage auslesen
            if ($k == 'day')
            {
                // durch die tage gehen
                foreach ($v as $key => $value) {

                    // standardeintrag, wenn normal gefüllt
                    if ((!empty($value[0]) AND !empty($value[1]) AND ($value[0] < $value[1])))
                    {
                        $batchInsert[] = [
                            'testcenter_id' => $id,
                            'day' => $key,
                            'from' => $value[0],
                            'to' => $value[1],
                        ];
                    }

                    if (!empty($value[2]) and !empty($value[3]) AND ($value[2] < $value[3]))
                    {
                        $batchInsert[] = [
                            'testcenter_id' => $id,
                            'day' => $key,
                            'from' => $value[2],
                            'to' => $value[3],
                        ];
                    }

                    // zusammenfügen wenn von vormittags und bis in den nachmittagsfelder steht
                    if ((!empty($value[0]) and empty($value[1]) and empty($value[2]) and !empty($value[3])) AND ($value[0] < $value[3]))
                    {
                        $batchInsert[] = [
                            'testcenter_id' => $id,
                            'day' => $key,
                            'from' => $value[0],
                            'to' => $value[3],
                        ];
                    }
                }
            }
        }

        if (!empty($batchInsert))
            $this->insertBatch($batchInsert);

        return $this;
    }

    public function getOpeningtimes($id)
    {
        $this->select('*, DATE_FORMAT(openingtime.from, "%H:%i"), TIME_FORMAT(openingtime.to, "%H:%i")')
            ->where('testcenter_id', $id)
            ->orderBy('day', 'ASC')
            ->orderBy('from', 'ASC');

        $raw = $this->findAll();
        
        // Build the very special openingtime-array
        $day = [];

        foreach ($raw as $item)
        {
            if (!key_exists($item->day, $day))
            {
                $day[$item->day][0]    = $item->from;
                $day[$item->day][1]    = $item->to;
                $day[$item->day]['id01'] = $item->id;
            }
            else
            {
                $day[$item->day][2]    = $item->from;
                $day[$item->day][3]    = $item->to;
                $day[$item->day]['id23'] = $item->id;
            }
        }

        return $day;
    }

    public function hasOpen($id)
    {
        $this->where('testcenter_id', $id);
        $cnt = $this->countAllResults($id);

        if ($cnt == 0)
            return FALSE;
        else
            return TRUE;
    }

    // ZEITSLOTSACHEN *********************************************************

    /**
     * @throws \Exception
     */
    public function createSlots($cid, $block, $blocks)
    {
        /*** Vorbereitungen ***/
        // Öffnungszeiten
        $dayarray = $this->getOpeningtimes($cid);

        // Aktueller Tag
        $date0 = new DateTime('TODAY');

        // Slotfunktion für später
        function slotMaker($dayarray, $key, $block, $blocks, $daytime, $date0): array
        {
            // Minuten innerhalb einer Öffnungszeit berechnen
            $openingTime = new DateTime($dayarray[$key][$daytime]);
            $closingTime = new DateTime($dayarray[$key][$daytime+1]);

            // Anhand der Blocklänge die anzahl der Blocks berechnen
            $interval  = DateInterval::createFromDateString($block.' minutes');
            $daterange = new DatePeriod($openingTime, $interval ,$closingTime);

            // Für jeden Slot ein neues Array mit der Zeit als key
            foreach($daterange as $date1)
            {
                $now = new DateTime('now');

                // sonntag is key 7, in php aber 0. oder umgedreht :)
                if ($date0->format('N') == '7')
                    $dayNumber = 0;
                else
                    $dayNumber = $date0->format('N');

                // Alle heutigen vergangenen Termine nicht weiter anzeigen
                if ( ($key == $dayNumber AND $date1->format('H:i') > $now->format('H:i')) OR $key != $dayNumber)
                {

                    $dayarray[$key]['slots'] += [
                        $date1->format('H:i') => [],
                    ];

                    // pro zeiteinheit die blocks, die möglich sind, einfügen
                    for ($i = 1; $i <= $blocks; $i++)
                    {
                        $dayarray[$key]['slots'][$date1->format('H:i')] += [$i => 'OPEN'];
                    }
                }
            }

            return $dayarray;
        }

        foreach ($dayarray AS $key => $value)
        {
            /*** *** LESBARE DATEN HINZUFÜGEN *** ***/

            $dayarray[$key] += [

                'datum' => '',
                'slots' => [],

            ];

            // Tage

            if ($key == 1)
                $dayarray[$key] += ['day' => 'Montag'];
            if ($key == 2)
                $dayarray[$key] += ['day' => 'Dienstag'];
            if ($key == 3)
                $dayarray[$key] += ['day' => 'Mittwoch'];
            if ($key == 4)
                $dayarray[$key] += ['day' => 'Donnerstag'];
            if ($key == 5)
                $dayarray[$key] += ['day' => 'Freitag'];
            if ($key == 6)
                $dayarray[$key] += ['day' => 'Samstag'];
            if ($key == 0)
                $dayarray[$key] += ['day' => 'Sonntag'];


            /*** *** SLOTS BERECHNEN UND ANLEGEN *** ***/
            // Anfangszeit finden und wenn vorhanden
            // Slots anlegen

            if (!empty($dayarray[$key][0]))
                $dayarray = slotMaker($dayarray, $key, $block, $blocks, '0', $date0);
            if (!empty($dayarray[$key][2]))
                $dayarray = slotMaker($dayarray, $key, $block, $blocks, '2', $date0);

        };

        // Write date to array
        for ($i=0; $i <= 6; $i++)
        {
            if (isset($dayarray[$date0->format('w')][0]))
            {
                $dayarray[$date0->format('w')]['date'] = $date0->format('Y-m-d');
                $dayarray[$date0->format('w')]['datum'] = $date0->format('d.m.Y');
            }

            $date0->add(new DateInterval('P1D'));
        }

        // Anhand des Datums neu sortieren
        function build_sorter($key)
        {
            return function ($a, $b) use ($key)
            {
                return strnatcmp($a[$key], $b[$key]);
            };
        }
        usort($dayarray, build_sorter('date'));

        $this->weekArray = $dayarray;

        return $this;
    }

    /*
     * $blocked = Bereits gebuchte Slots
     * Modus: Was passiert mit belegten Slots?
     */
    public function blockSlots($blocked, $modus = 'REMOVE')
    {
        // Alle slots durchgehen
        // Mit den Buchugen abgleichen
        // Wenn ein mit einer Buchung belegt ist,
        // zur nächsten Buchung springen und in den
        // nächsten Block einfügen, bis alle Buchungen
        // abgearbeitet sind

        // Sicherheitshalber Array-Zeiger auf 1 setzen
        reset($blocked);

        // Durch die Öffnngszeiten gehen
        foreach ($this->weekArray AS $k1 => $k2)
        {

            if (is_object(current($blocked)) AND
                $this->weekArray[$k1]['date'] == substr(current($blocked)->testcenter_time, '0', '10')
            )
            {
                // Falls in der Buchungstabelle alte Termine vorhahnden sind, muss
                // Auf das aktuelle Datum gesetzt werden. Der Arrayzeiger muss immer
                // auf einen Eintrag zeigen, bei dem das Datum > dem Datum im foreach ist.
                while($this->weekArray[$k1]['date'] > substr(current($blocked)->testcenter_time, '0', '10'))
                {
                    next($blocked);
                }

                // Durch die Slots innerhalb der Öffnungszeiten gehen
                foreach ($this->weekArray[$k1]['slots'] AS $k2 => $v2)
                {
                    // Genaue Zeit abgleichen
                    if (is_object(current($blocked)) AND
                        $this->weekArray[$k1]['date'] == substr(current($blocked)->testcenter_time, '0', '10') AND
                        $k2 >= substr(current($blocked)->testcenter_time, '11', '5')
                    )
                    {
                        // Slots auf Verfügbarkeit prüfen und
                        // besetzen oder enfernen, je nach Modus

                        $openSlots = count($v2);
                        $usedSlots = 0;

                        foreach ($v2 AS $k3 => $v3)
                        {
                            $this->weekArray[$k1]['slots'][$k2][$k3] = current($blocked)->id;

                            $usedSlots++;
                            next($blocked);

                            // Check if this was the last blocked date
                            if (key($blocked) == NULL)
                                break;
                        }

                        // MODUS???
                        if ($modus == 'REMOVE')
                        {
                            if ($usedSlots == $openSlots)
                                unset($this->weekArray[$k1]['slots'][$k2]);
                        }
                    }
                }
            }
        }

        return $this;


    }

    public function returnSlots()
    {
        return $this->weekArray;
    }




}