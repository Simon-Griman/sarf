<?php

namespace App\Support;

final class NumeroALetras
{
    private const UNIDADES = [
        0 => '',
        1 => 'UNO',
        2 => 'DOS',
        3 => 'TRES',
        4 => 'CUATRO',
        5 => 'CINCO',
        6 => 'SEIS',
        7 => 'SIETE',
        8 => 'OCHO',
        9 => 'NUEVE',
        10 => 'DIEZ',
        11 => 'ONCE',
        12 => 'DOCE',
        13 => 'TRECE',
        14 => 'CATORCE',
        15 => 'QUINCE',
        16 => 'DIECISÉIS',
        17 => 'DIECISIETE',
        18 => 'DIECIOCHO',
        19 => 'DIECINUEVE',
        20 => 'VEINTE',
        21 => 'VEINTIUNO',
        22 => 'VEINTIDÓS',
        23 => 'VEINTITRÉS',
        24 => 'VEINTICUATRO',
        25 => 'VEINTICINCO',
        26 => 'VEINTISÉIS',
        27 => 'VEINTISIETE',
        28 => 'VEINTIOCHO',
        29 => 'VEINTINUEVE',
    ];

    private const DECENAS = [
        3 => 'TREINTA',
        4 => 'CUARENTA',
        5 => 'CINCUENTA',
        6 => 'SESENTA',
        7 => 'SETENTA',
        8 => 'OCHENTA',
        9 => 'NOVENTA',
    ];

    private const CENTENAS = [
        1 => 'CIENTO',
        2 => 'DOSCIENTOS',
        3 => 'TRESCIENTOS',
        4 => 'CUATROCIENTOS',
        5 => 'QUINIENTOS',
        6 => 'SEISCIENTOS',
        7 => 'SETECIENTOS',
        8 => 'OCHOCIENTOS',
        9 => 'NOVECIENTOS',
    ];

    public static function convertir(float $monto): string
    {
        [$entero, $centimos] = explode('.', number_format($monto, 2, '.', ''));

        return self::entero((int) $entero).' CON '.$centimos.'/100';
    }

    private static function entero(int $numero): string
    {
        if ($numero === 0) {
            return 'CERO';
        }

        $partes = [];
        $millones = intdiv($numero, 1_000_000);
        $resto = $numero % 1_000_000;
        $miles = intdiv($resto, 1_000);
        $unidades = $resto % 1_000;

        if ($millones > 0) {
            $partes[] = $millones === 1
                ? 'UN MILLÓN'
                : self::grupo($millones, true).' MILLONES';
        }

        if ($miles > 0) {
            $partes[] = $miles === 1 ? 'MIL' : self::grupo($miles, true).' MIL';
        }

        if ($unidades > 0) {
            $partes[] = self::grupo($unidades);
        }

        return implode(' ', $partes);
    }

    private static function grupo(int $numero, bool $apocopar = false): string
    {
        if ($numero < 30) {
            $palabras = self::UNIDADES[$numero];
        } elseif ($numero < 100) {
            $decena = self::DECENAS[intdiv($numero, 10)];
            $unidad = $numero % 10;
            $palabras = $unidad === 0 ? $decena : $decena.' Y '.self::UNIDADES[$unidad];
        } else {
            $centena = intdiv($numero, 100);
            $resto = $numero % 100;
            $palabras = $numero === 100
                ? 'CIEN'
                : self::CENTENAS[$centena].($resto === 0 ? '' : ' '.self::grupo($resto));
        }

        if (! $apocopar) {
            return $palabras;
        }

        if (str_ends_with($palabras, 'VEINTIUNO')) {
            return substr($palabras, 0, -3).'ÚN';
        }

        if (str_ends_with($palabras, ' Y UNO')) {
            return substr($palabras, 0, -3).'UN';
        }

        if ($palabras === 'UNO') {
            return 'UN';
        }

        if (str_ends_with($palabras, ' UNO')) {
            return substr($palabras, 0, -3).'UN';
        }

        return $palabras;
    }
}
