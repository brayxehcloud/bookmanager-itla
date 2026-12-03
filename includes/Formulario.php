<?php
class Formulario
{
    public static function texto(array $datos, string $campo, string $nombre, int $max, bool $obligatorio = true): string
    {
        $valor = $datos[$campo] ?? '';
        if (!is_string($valor)) {
            throw new InvalidArgumentException("Revisa el campo $nombre.");
        }
        $valor = trim($valor);
        if ($obligatorio && $valor === '') {
            throw new InvalidArgumentException("Completa el campo $nombre.");
        }
        if (mb_strlen($valor, 'UTF-8') > $max) {
            throw new InvalidArgumentException("$nombre admite hasta $max caracteres.");
        }
        return $valor;
    }

    public static function codigo(array $datos, string $campo, int $max): string
    {
        $codigo = self::texto($datos, $campo, 'Código', $max);
        if (!ctype_alnum($codigo)) {
            throw new InvalidArgumentException('Usa solo letras y números en el código.');
        }
        return $codigo;
    }

    public static function numero(array $datos, string $campo, string $nombre, bool $entero = false): ?string
    {
        $valor = self::texto($datos, $campo, $nombre, 20, false);
        if ($valor === '') {
            return null;
        }
        $patron = $entero ? '/^[0-9]+$/' : '/^[0-9]{1,8}(\.[0-9]{1,2})?$/';
        if (!preg_match($patron, $valor) || ($entero && (float)$valor > 2147483647)) {
            throw new InvalidArgumentException("Revisa $nombre. Ingresa una cantidad válida mayor o igual a cero.");
        }
        return $valor;
    }
}
