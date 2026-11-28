
<?php

if (!function_exists('validarCPF')) {

    function validarCPF(string $cpf): bool
    {
        $cpf = preg_replace('/\D/', '', $cpf);

        if (strlen($cpf) !== 11) {
            return false;
        }

        if (preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        for ($i = 0, $soma = 0; $i < 9; $i++) {
            $soma += (int) $cpf[$i] * (10 - $i);
        }

        $resto = ($soma * 10) % 11;
        $digito1 = ($resto === 10) ? 0 : $resto;

        if ($digito1 !== (int) $cpf[9]) {
            return false;
        }

        for ($i = 0, $soma = 0; $i < 10; $i++) {
            $soma += (int) $cpf[$i] * (11 - $i);
        }

        $resto = ($soma * 10) % 11;
        $digito2 = ($resto === 10) ? 0 : $resto;

        return $digito2 === (int) $cpf[10];
    }
}
