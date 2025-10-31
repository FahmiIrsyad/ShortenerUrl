<?php
declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

$requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath = parse_url(base_url(), PHP_URL_PATH) ?: '';

if ($basePath !== '' && strpos($requestUri, $basePath) === 0) {
    $requestUri = substr($requestUri, strlen($basePath));
    if ($requestUri === false) {
        $requestUri = '/';
    }
}

$cleanPath = trim($requestUri, '/');

$looksLikeApiRequest = substr($cleanPath, 0, 4) === 'api/';
$isAsset = strpos($cleanPath, '.') !== false;

if ($cleanPath !== '' && !$looksLikeApiRequest && !$isAsset) {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT original_url FROM short_urls WHERE code = :code');
    $stmt->execute(['code' => $cleanPath]);
    $original = $stmt->fetchColumn();

    if ($original) {
        header('Location: ' . $original, true, 302);
        exit;
    }

    http_response_code(404);
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Short URL Not Found</title>
        <style>
            body { font-family: Arial, sans-serif; padding: 2rem; margin: 0; background: #f9f9f9; color: #222; }
            .card { max-width: 520px; margin: 4rem auto; background: #fff; border-radius: 8px; box-shadow: 0 12px 24px rgba(0,0,0,0.08); padding: 2.5rem; text-align: center; }
            h1 { margin-bottom: 1rem; font-size: 1.8rem; }
            a { color: #2563eb; text-decoration: none; }
            a:hover { text-decoration: underline; }
        </style>
    </head>
    <body>
        <div class="card">
            <h1>Short link not found</h1>
            <p>The code <strong><?php echo htmlspecialchars($cleanPath, ENT_QUOTES, 'UTF-8'); ?></strong> does not exist.</p>
            <p><a href="<?php echo htmlspecialchars(base_url(), ENT_QUOTES, 'UTF-8'); ?>">Create a new short link</a></p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Render the single-page frontend.
$baseUrl = base_url();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Short URL Generator</title>
    <style>
        :root {
            color-scheme: light;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f9fafb, #dbeafe);
        }
        .wrapper {
            background: #ffffff;
            width: min(500px, 90vw);
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0px 20px 40px rgba(15, 23, 42, 0.12);
        }
        h1 {
            margin: 0 0 1rem;
            font-size: 2rem;
            color: #1f2937;
            text-align: center;
        }
        p.subtitle {
            margin: 0 0 2rem;
            color: #4b5563;
            text-align: center;
        }
        form {
            display: grid;
            gap: 1rem;
        }
        input[type="url"] {
            padding: 0.95rem 1.1rem;
            border-radius: 10px;
            border: 1px solid #cbd5f5;
            font-size: 1rem;
        }
        input[type="url"]:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.3);
        }
        button {
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 0.95rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease;
        }
        button:hover {
            background: #1e40af;
            transform: translateY(-1px);
        }
        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        .result {
            margin-top: 1.5rem;
            padding: 1rem;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            background: #f9fafb;
            display: none;
            word-break: break-all;
        }
        .result strong {
            color: #1f2937;
        }
        .error {
            color: #b91c1c;
            margin-top: 0.5rem;
            font-size: 0.95rem;
        }
        .success {
            display: block;
        }
        .footer {
            margin-top: 2rem;
            font-size: 0.9rem;
            text-align: center;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div id="root"></div>

    <script>
        window.APP_CONFIG = {
            baseUrl: '<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8"); ?>'
        };
    </script>
    <script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8"); ?>/public/js/app.js"></script>
</body>
</html>
