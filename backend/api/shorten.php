<?php
declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

header('Content-Type: application/json');

handle_cors(['POST', 'OPTIONS'], ['Content-Type', 'Accept']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = trim(file_get_contents('php://input'));
$data = [];
if ($input !== '') {
    $data = json_decode($input, true) ?? [];
}

$url = $data['url'] ?? ($_POST['url'] ?? '');
$url = is_string($url) ? trim($url) : '';

if (!is_valid_url($url)) {
    http_response_code(422);
    echo json_encode(['error' => 'Please provide a valid http(s) URL.']);
    exit;
}

$pdo = db();

try {
    $code = generate_unique_code($pdo, 6);
    $stmt = $pdo->prepare('INSERT INTO short_urls (code, original_url) VALUES (:code, :original_url)');
    $stmt->execute([
        'code' => $code,
        'original_url' => $url,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Could not shorten the URL. Try again later.']);
    exit;
}

$shortUrl = base_url() . '/' . $code;

echo json_encode([
    'code' => $code,
    'shortUrl' => $shortUrl,
    'originalUrl' => $url,
]);
