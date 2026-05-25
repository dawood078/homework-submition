<?php
// Simple router to avoid loading problematic Laravel code
header('Content-Type: text/html; charset=utf-8');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = str_replace('/index_simple.php', '', $uri);

// Simple routing
if ($uri === '/' || $uri === '') {
    echo <<<HTML
<!DOCTYPE html>
<html>
<head>
    <title>Homework Submission and Grading System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        .info { background: #e7f3ff; border-left: 4px solid #2196F3; padding: 10px; margin: 20px 0; }
        a { color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Homework Submission and Grading System</h1>
        <div class="info">
            <p><strong>Application Status:</strong> ✓ Server is running</p>
            <p><strong>PHP Version:</strong> 8.0.30</p>
        </div>
        <p>Welcome to the Homework Submission and Grading System application.</p>
        <p><strong>Note:</strong> The application requires PHP 8.2+ for full functionality. Current system has PHP 8.0.30.</p>
        <hr>
        <h2>Available Endpoints:</h2>
        <ul>
            <li><a href="/api/status">API Status</a></li>
            <li><a href="/health">Health Check</a></li>
        </ul>
    </div>
</body>
</html>
HTML;
} elseif ($uri === '/api/status' || $uri === '/api/status/') {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'ok',
        'application' => 'Homework Submission and Grading System',
        'php_version' => PHP_VERSION,
        'timestamp' => date('c'),
    ]);
} elseif ($uri === '/health' || $uri === '/health/') {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'healthy',
        'message' => 'Server is running',
    ]);
} else {
    http_response_code(404);
    echo "404 - Page not found: " . htmlspecialchars($uri);
}
?>
