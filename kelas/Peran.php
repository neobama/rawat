<?php

class Peran
{
    const PELAPOR = 'pelapor';
    const PENGELOLA = 'pengelola';

    public static function semua()
    {
        return [self::PELAPOR, self::PENGELOLA];
    }

    public static function sah($peran)
    {
        return in_array($peran, self::semua(), true);
    }
}
