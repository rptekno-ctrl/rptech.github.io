<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function app_config(): array
{
    static $config = null;

    if ($config === null) {
        $config = require dirname(__DIR__) . '/database.php';
    }

    return $config;
}

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = app_config();
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $config['host'],
        $config['port'],
        $config['database'],
        $config['charset']
    );

    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}

function json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function read_json_body(): array
{
    $raw = file_get_contents('php://input') ?: '';
    $data = json_decode($raw, true);

    return is_array($data) ? $data : [];
}

function money_idr($value): string
{
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}

function current_user(): ?array
{
    return isset($_SESSION['pos_user']) && is_array($_SESSION['pos_user'])
        ? $_SESSION['pos_user']
        : null;
}

function require_login(): array
{
    $user = current_user();

    if ($user === null) {
        header('Location: login.php');
        exit;
    }

    return $user;
}

function enkripsi($sumber)
{
    $p = strlen($sumber);
    $hasil = '';

    for ($i = 0; $i < $p; $i++) {
        $teks = substr($sumber, $i, 1);
        $nilaiTeks = ord($teks);
        $nilaiEnkrip = $nilaiTeks + 4 + $p;
        $hasil .= chr($nilaiEnkrip);
    }

    return $hasil;
}
function dekripsi($sumber)
{
    $p = strlen($sumber);
    $hasil = '';

    for ($i = 0; $i < $p; $i++) {
        $teks = substr($sumber, $i, 1);
        $nilaiTeks = ord($teks);
        $nilaiAsli = $nilaiTeks - 4 - $p;
        $hasil .= chr($nilaiAsli);
    }

    return $hasil;
}


function require_api_login(): array
{
    $user = current_user();

    if ($user === null) {
        json_response(['ok' => false, 'message' => 'Silakan login terlebih dahulu.'], 401);
    }

    return $user;
}

function attempt_login(string $identity, string $password): ?array
{
    $stmt = db()->prepare('
        SELECT KU, NU
        FROM `user`
        WHERE (KU = :identity_ku OR NU = :identity_nu) AND PSW = :password
        LIMIT 1
    ');
    $stmt->execute([
        'identity_ku' => trim($identity),
        'identity_nu' => trim($identity),
        'password' => enkripsi($password),
    ]);
    $user = $stmt->fetch();

    if (!$user) {
        return null;
    }

    return [
        'code' => trim((string) $user['KU']),
        'name' => trim((string) $user['NU']),
    ];
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['pos_user'] = $user;
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}
