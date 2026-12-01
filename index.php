<?php

/**
 * Fallback entry point apabila Document Root web server mengarah ke folder induk
 * dan .htaccess tidak aktif (misalnya pada server Nginx).
 */
header('Location: public/login', true, 302);
exit;
