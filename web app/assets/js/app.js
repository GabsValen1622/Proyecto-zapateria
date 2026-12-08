/* Piso Firme · interacciones ligeras */
(function () {
    'use strict';

    // Menú lateral en móvil
    var btnMenu = document.getElementById('btnMenu');
    var scrim   = document.getElementById('scrim');

    function cerrarMenu() {
        document.body.classList.remove('menu-abierto');
    }

    if (btnMenu) {
        btnMenu.addEventListener('click', function () {
            document.body.classList.toggle('menu-abierto');
        });
    }
    if (scrim) {
        scrim.addEventListener('click', cerrarMenu);
    }

    // Confirmación antes de enviar formularios destructivos
    document.querySelectorAll('[data-confirmar]').forEach(function (form) {
        form.addEventListener('submit', function (evento) {
            if (!window.confirm(form.getAttribute('data-confirmar'))) {
                evento.preventDefault();
            }
        });
    });

    // Ocultar mensajes flash después de 5 segundos
    document.querySelectorAll('.alerta').forEach(function (alerta) {
        window.setTimeout(function () {
            alerta.style.transition = 'opacity .4s ease, transform .4s ease';
            alerta.style.opacity = '0';
            alerta.style.transform = 'translateY(-4px)';
            window.setTimeout(function () { alerta.remove(); }, 420);
        }, 5000);
    });
})();
