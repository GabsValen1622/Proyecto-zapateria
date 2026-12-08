<?php
declare(strict_types=1);

/* ============================================================
   Configuración general · Piso Firme
   ------------------------------------------------------------
   Copia este archivo como "config.php" y coloca tus datos:
       copy config.example.php config.php
   ============================================================ */

const DB_HOST = '127.0.0.1';
const DB_PORT = '5432';
const DB_NAME = 'zapateria_db';
const DB_USER = 'postgres';
const DB_PASS = 'TU_CONTRASEÑA_AQUI';

const TIENDA_NOMBRE = 'Piso Firme';
const TIENDA_LEMA   = 'Calzado & control de inventario';

date_default_timezone_set('America/Mexico_City');
mb_internal_encoding('UTF-8');
