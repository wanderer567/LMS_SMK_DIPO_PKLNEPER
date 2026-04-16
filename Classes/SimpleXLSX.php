<?php
class SimpleXLSX {
    private $rows = [];

    public static function parse($filename) {
        $xlsx = new self();

        if (!file_exists($filename)) {
            return false;
        }

        $zip = new ZipArchive;
        if ($zip->open($filename) === TRUE) {

            $xml = $zip->getFromName('xl/worksheets/sheet1.xml');
            $sharedStrings = $zip->getFromName('xl/sharedStrings.xml');

            $strings = [];
            if ($sharedStrings) {
                $xmlStrings = simplexml_load_string($sharedStrings);
                foreach ($xmlStrings->si as $val) {
                    $strings[] = (string)$val->t;
                }
            }

            $xmlSheet = simplexml_load_string($xml);

            foreach ($xmlSheet->sheetData->row as $row) {
                $r = [];
                foreach ($row->c as $c) {
                    $value = (string)$c->v;
                    if ((string)$c['t'] === 's') {
                        $value = $strings[(int)$value];
                    }
                    $r[] = $value;
                }
                $xlsx->rows[] = $r;
            }

            return $xlsx;
        }

        return false;
    }

    public function rows() {
        return $this->rows;
    }
}