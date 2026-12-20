<?php

namespace App\Validation;

class SipkaRules
{
    /** Tanggal kerusakan tidak boleh lebih dari hari ini. */
    public function tidak_melewati_hari_ini(?string $tanggal, ?string &$error = null): bool
    {
        if ($tanggal === null || $tanggal === '' || strtotime($tanggal) === false) {
            return true; // format sudah diperiksa oleh aturan valid_date
        }
        if ($tanggal > date('Y-m-d')) {
            $error = 'Tanggal kerusakan tidak boleh melewati hari ini.';

            return false;
        }

        return true;
    }
}
