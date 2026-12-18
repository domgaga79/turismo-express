<?php



declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NAME = 'SEU_BANCO';
const DB_USER = 'SEU_USUARIO';
const DB_PASS = 'SUA_SENHA';
const DB_CHARSET = 'utf8mb4';

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ));

        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        exit('Erro ao conectar ao banco de dados. Verifique config/db.php.');
    }
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function brl($value): string
{
    return 'R$ ' . number_format((float) $value, 2, ',', '.');
}

function date_br($date): string
{
    if (!$date) {
        return '-';
    }

    $timestamp = strtotime((string) $date);
    return $timestamp ? date('d/m/Y', $timestamp) : '-';
}

function datetime_br($date): string
{
    if (!$date) {
        return '-';
    }

    $timestamp = strtotime((string) $date);
    return $timestamp ? date('d/m/Y H:i', $timestamp) : '-';
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function flash(string $type, string $message): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        $_SESSION['flash'] = array();
    }

    $_SESSION['flash'][] = array(
        'type' => $type,
        'message' => $message,
    );
}

function consume_flash(): array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $messages = isset($_SESSION['flash']) && is_array($_SESSION['flash'])
        ? $_SESSION['flash']
        : array();

    unset($_SESSION['flash']);
    return $messages;
}

function get_config(): array
{
    $fallback = array(
        'id' => 0,
        'nome_agencia' => 'Turismo Express',
        'whatsapp' => '5571999999999',
        'email' => '',
        'cnpj' => '',
        'endereco' => '',
        'logo' => '',
    );

    try {
        $stmt = db()->query('SELECT * FROM configuracoes ORDER BY id ASC LIMIT 1');
        $config = $stmt->fetch();
        return $config ? $config : $fallback;
    } catch (Throwable $e) {
        return $fallback;
    }
}

function reserva_pago(int $reservaId): float
{
    $stmt = db()->prepare('SELECT COALESCE(SUM(valor), 0) AS total FROM pagamentos WHERE reserva_id = ?');
    $stmt->execute(array($reservaId));
    $row = $stmt->fetch();

    return (float) (isset($row['total']) ? $row['total'] : 0);
}

function reserva_saldo(array $reserva): float
{
    $valorTotal = isset($reserva['valor_total']) ? (float) $reserva['valor_total'] : 0.0;
    $id = isset($reserva['id']) ? (int) $reserva['id'] : 0;

    return max(0, $valorTotal - reserva_pago($id));
}

function codigo_reserva(): string
{
    return 'TX-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
}
