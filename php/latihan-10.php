<?php
    function cariDuplikat()
    {
        $data = ['Andra','Budi','Andra','Sinta'];

        for($i=0; $i < count($data); $i++) {
            for($j=$i+1; $i < count($data); $j++) {
                if($data[$i] == $data[$j]) {
                    return $data[$i];
                }
            }
        }
    }

    echo(cariDuplikat());
?>