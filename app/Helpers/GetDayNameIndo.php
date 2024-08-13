<?php

if (!function_exists('namaHari')) {
    
    function namaHari($day)
    {

        $namaHari = '';

        switch ($day) {
            case 'Sun':
                $namaHari = "Minggu";
                break;

            case 'Mon':
                $namaHari = "Senin";
                break;

            case 'Tue':
                $namaHari = "Selasa";
                break;

            case 'Wed':
                $namaHari = "Rabu";
                break;

            case 'Thu':
                $namaHari = "Kamis";
                break;

            case 'Fri':
                $namaHari = "Jumat";
                break;

            case 'Sat':
                $namaHari = "Sabtu";
                break;

            default:
                $namaHari = "Tidak di ketahui";
                break;
        }

        return $namaHari;
    }
}
