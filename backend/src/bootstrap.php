<?php
declare(strict_types=1);

/**
 * Load the application configuration.
 */
function app_config(): array
{
    static $config = null;

    if ($config !== null) {
        return $config;
    }

    $configPath = __DIR__ . '/../config.php';
    if (!file_exists($configPath)) {
        http_response_code(500);
        echo 'Configuration file missing. Copy config.example.php to config.php and update the values.';
        exit;
    }

    $config = require $configPath;
    return $config;
}

/**
 * Returns a shared PDO connection.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = app_config();
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $config['db']['host'],
        $config['db']['port'],
        $config['db']['database'],
        $config['db']['charset'] ?? 'utf8mb4'
    );

    $pdo = new PDO(
        $dsn,
        $config['db']['username'],
        $config['db']['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    return $pdo;
}

/**
 * Generates a random string suitable for a short code.
 */
function generate_code(int $length = 6): string
{
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    $maxIndex = strlen($alphabet) - 1;
    $code = '';

    for ($i = 0; $i < $length; $i++) {
        $code .= $alphabet[random_int(0, $maxIndex)];
    }

    return $code;
}

/**
 * Creates a unique code by checking for existing rows in the database.
 */
function generate_unique_code(PDO $pdo, int $length = 6, int $maxAttempts = 5): string
{
    $attempt = 0;

    while ($attempt < $maxAttempts) {
        $code = generate_code($length);
        $stmt = $pdo->prepare('SELECT 1 FROM short_urls WHERE code = :code');
        $stmt->execute(['code' => $code]);

        if ($stmt->fetch() === false) {
            return $code;
        }

        $attempt++;
    }

    // Increase length as a fallback to reduce collision risk.
    return generate_unique_code($pdo, $length + 1, $maxAttempts);
}

/**
 * Validates a candidate URL.
 */
function is_valid_url(string $url): bool
{
    if (trim($url) === '') {
        return false;
    }

    $filtered = filter_var($url, FILTER_VALIDATE_URL);
    if ($filtered === false) {
        return false;
    }

    $scheme = parse_url($filtered, PHP_URL_SCHEME);
    return in_array($scheme, ['http', 'https'], true);
}

/**
 * Returns the application's base URL from the configuration.
 */
function base_url(): string
{
    static $baseUrl = null;
    if ($baseUrl !== null) {
        return $baseUrl;
    }

    $config = app_config();
    $baseUrl = rtrim($config['base_url'], '/');

    return $baseUrl;
}

/**
 * Applies CORS headers for API routes and handles preflight checks.
 *
 * @param string[] $allowedMethods
 * @param string[] $allowedHeaders
 */
function handle_cors(array $allowedMethods = ['POST'], array $allowedHeaders = ['Content-Type']): void
{
    $origin = $_SERVER['HTTP_ORIGIN'] ?? null;
    $isPreflight = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS';

    if ($origin === null) {
        if ($isPreflight) {
            http_response_code(400);
            echo 'CORS preflight missing Origin header.';
            exit;
        }
        return;
    }

    $config = app_config();
    $allowedOrigins = $config['allowed_origins'] ?? ['*'];

    $originAllowed = $allowedOrigins === ['*'] || in_array($origin, $allowedOrigins, true);

    if (!$originAllowed) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Origin not allowed.']);
        exit;
    }

    if (!in_array('OPTIONS', $allowedMethods, true)) {
        $allowedMethods[] = 'OPTIONS';
    }

    if ($allowedOrigins === ['*']) {
        header('Access-Control-Allow-Origin: *');
    } else {
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Vary: Origin');
    }

    header('Access-Control-Allow-Methods: ' . implode(', ', $allowedMethods));
    header('Access-Control-Allow-Headers: ' . implode(', ', $allowedHeaders));
    header('Access-Control-Max-Age: 86400');

    if ($isPreflight) {
        http_response_code(204);
        exit;
    }
}
