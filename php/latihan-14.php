<?php
    function bentrok()
    {
        $jadwal = [8,9,10,9];
        for($i=0; $i < count($jadwal); $i++) {
            for($j=$i+1; $j < count($jadwal); $j++) {
                if($jadwal[$i] == $jadwal[$j]) {
                    return 'jadwal bentrok di jam ' . $jadwal[$i];
                }
            }
        }
        return $jadwal;
    }

    echo(bentrok());
?>