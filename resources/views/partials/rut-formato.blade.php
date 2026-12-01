{{-- Formatea el RUT mientras se escribe (12.345.678-9) y no deja pasar de 12 caracteres.
     Se usa en los campos que tienen el atributo data-rut. --}}
<script>
    document.querySelectorAll('input[data-rut]').forEach(function (campo) {
        campo.addEventListener('input', function () {
            // Solo números y la K, máximo 9 (8 del número + dígito verificador)
            let limpio = campo.value.replace(/[^0-9kK]/g, '').toUpperCase().slice(0, 9);

            if (limpio.length < 2) {
                campo.value = limpio;
                return;
            }

            let numero = limpio.slice(0, -1).replace(/K/g, '');
            let dv = limpio.slice(-1);

            // Agrega los puntos cada 3 dígitos
            numero = numero.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            campo.value = numero + '-' + dv;
        });
    });
</script>
