<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RutValido implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Eliminar puntos, guiones y espacios
        $rut = strtoupper(str_replace(['.', '-', ' '], '', $value));

        // Debe tener entre 8 y 9 caracteres
        // Ejemplo: 215748121
        if (!preg_match('/^[0-9]{7,8}[0-9K]$/', $rut)) {
            $fail('RUT inválido.');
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
            $fail('RUT inválido.');
        }
    }
}