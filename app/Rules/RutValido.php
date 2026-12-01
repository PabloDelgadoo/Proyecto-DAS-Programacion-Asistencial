<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RutValido implements ValidationRule
{
    /**
     * Deja el RUT en un solo formato para guardarlo: 12345678-9
     * (sin puntos, con guion y la K en mayúscula).
     */
    public static function formatear(?string $rut): string
    {
        $limpio = strtoupper(str_replace(['.', '-', ' '], '', (string) $rut));

        if (strlen($limpio) < 2) {
            return $limpio;
        }

        return substr($limpio, 0, -1) . '-' . substr($limpio, -1);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Eliminar puntos, guiones y espacios
        $rut = strtoupper(str_replace(['.', '-', ' '], '', $value));

        // Debe tener entre 8 y 9 caracteres
        // Ejemplo: 215748121
        if (!preg_match('/^[0-9]{7,8}[0-9K]$/', $rut)) {
            $fail('El RUT debe tener 7 u 8 dígitos más el dígito verificador (ej. 12.345.678-5).');
            return;
        }

        // Separar número y dígito verificador
        $numero = substr($rut, 0, -1);
        $dvIngresado = substr($rut, -1);

        // Calcular dígito verificador
        $suma = 0;
        $multiplicador = 2;

        for ($i = strlen($numero) - 1; $i >= 0; $i--) {
            $suma += intval($numero[$i]) * $multiplicador;

            $multiplicador++;

            if ($multiplicador > 7) {
                $multiplicador = 2;
            }
        }

        $resto = $suma % 11;
        $resultado = 11 - $resto;

        if ($resultado == 11) {
            $dvCalculado = '0';
        } elseif ($resultado == 10) {
            $dvCalculado = 'K';
        } else {
            $dvCalculado = (string) $resultado;
        }

        // Comparar dígitos verificadores
        if ($dvIngresado !== $dvCalculado) {
            $fail('El dígito verificador del RUT no corresponde. Revisa el dato (ej. 12.345.678-5).');
        }
    }
}