<?php
    function cariMax()
    {
        $nilai = [70, 90, 85, 60];
        $max = $nilai[0];

        for ($i = 0; $i < count($nilai); $i++) {
            if ($nilai[$i] > $max) {
                $max = $nilai[$i];
            }
        }
        return $max;
    }

    echo(cariMax());
?>