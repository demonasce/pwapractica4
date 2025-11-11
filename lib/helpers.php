<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/db.php';

/**
 * Calcula la base del proyecto de forma estable, sin importar desde qué subcarpeta se ejecute el script.
 * Ej.: si el proyecto está en /pwapractica4, siempre devolverá "/pwapractica4".
 */
function base_path(): string {
    // Rutas absolutas normalizadas (Windows/Linux)
    $doc = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\','/', realpath($_SERVER['DOCUMENT_ROOT'])) : '';
    $app = str_replace('\\','/', realpath(__DIR__ . '/..')); // __DIR__ = lib/, .. = raíz del proyecto

    if ($doc && $app && strpos($app, $doc) === 0) {
        $base = substr($app, strlen($doc));
        if ($base === false) $base = '';
        $base = rtrim($base, '/');
        return $base === '' ? '' : ( ($base[0] === '/') ? $base : '/' . $base );
    }

    // Fallback si no se pudo resolver (casos raros)
    $sn = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\','/', $_SERVER['SCRIPT_NAME']) : '';
    $dir = rtrim(dirname($sn), '/');
    return $dir === '/' ? '' : $dir;
}

function url(string $path): string {
    if ($path === '' || $path[0] !== '/') $path = '/' . $path;
    return base_path() . $path;
}

function redirect(string $path) {
    header('Location: ' . url($path));
    exit;
}

function current_user(){ return $_SESSION['user'] ?? null; }
function is_logged_in(): bool { return !!current_user(); }
function is_teacher(): bool { return is_logged_in() && (int)current_user()['rol'] === 1; }
function is_student(): bool { return is_logged_in() && (int)current_user()['rol'] === 2; }

function require_login(){ if(!is_logged_in()) redirect('/index.php'); }

function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function now_time(){ return (new DateTime('now', new DateTimeZone('America/Guayaquil')))->format('H:i:s'); }
function user_id(){ return current_user()['id'] ?? null; }

function audit_fill_create(array $extra = []) : array {
    return array_merge($extra, [
        'usuario_id_creacion' => user_id(),
        'fecha_creacion'      => (new DateTime('now', new DateTimeZone('America/Guayaquil')))->format('Y-m-d H:i:s'),
        'hora_creacion'       => now_time(),
    ]);
}
