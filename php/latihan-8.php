<?php
    function hitungStatus()
    {
        $data = ['hadir', 'alpa', 'izin', 'sakit', 'sakit', 'hadir'];
        $hitung = 0;
        for($i=0; $i < count($data); $i++) {
            if($data[$i] == 'alpa') {
                $hitung = $hitung + 1;
            }
        }
        return $hitung;
    }

    echo(hitungStatus());
?>