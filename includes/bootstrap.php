<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Validation.php';
require_once __DIR__ . '/../models/Tienda.php';
require_once __DIR__ . '/../models/Titulo.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'use_strict_mode' => true]);
}
function e($value): string { return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function verifyCsrf(): void {
    $token = $_POST['csrf'] ?? null;
    if (!is_string($token) || !hash_equals(csrf(), $token)) { http_response_code(403); exit('Solicitud no válida. Regresa al formulario y vuelve a intentarlo.'); }
}
function flash(string $message): void { $_SESSION['flash'] = $message; }
function takeFlash(): ?string { $msg = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $msg; }
function redirect(string $path): void { header('Location: ' . $path, true, 303); exit; }
function db(): PDO {
    static $connection;
    if (!$connection) {
        try { $connection = (new Database())->connect(); }
        catch (PDOException $ex) { error_log($ex->getMessage()); http_response_code(503); exit('No se pudo conectar con MySQL. Revisa config/local.php, la base de datos y la extensión pdo_mysql.'); }
    }
    return $connection;
}
function dbMessage(PDOException $ex): string {
    $code = (int) ($ex->errorInfo[1] ?? 0);
    if ($code === 1062) { return 'Ya existe un registro con ese código.'; }
    if (in_array($code, [1451, 1452], true)) { return 'La operación no se puede completar porque existen registros relacionados.'; }
    error_log($ex->getMessage());
    return 'No se pudo guardar el cambio. Revisa los datos y la estructura de la base.';
}
function requestedId(): string {
    $id = $_GET['id'] ?? '';
    if (!is_string($id) || $id === '' || strlen($id) > 32) { http_response_code(400); exit('Código de registro no válido.'); }
    return $id;
}
function recordOr404($model, string $id): array {
    $row = $model->getById($id);
    if (!$row) { http_response_code(404); exit('El registro no existe.'); }
    return $row;
}
function field(string $key, string $label, array $data, int $max, bool $required = false, string $type = 'text', bool $readonly = false): void {
    echo '<div class="col-md-6"><label class="form-label" for="'.e($key).'">'.e($label).($required?' <span class="text-danger">*</span>':'').'</label>';
    echo '<input class="form-control" id="'.e($key).'" name="'.e($key).'" type="'.e($type).'" value="'.e($data[$key] ?? '').'" maxlength="'.$max.'"'.($required?' required':'').($readonly?' readonly':'').($type==='number'?' min="0" step="'.($key==='total_ventas'?'1':'0.01').'"':'').'></div>';
}
