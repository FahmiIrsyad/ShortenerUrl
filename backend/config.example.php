<?php
/**
 * Copy this file to config.php and update the values to match your MySQL setup.
 */

return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'database' => 'shortener',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'base_url' => 'http://localhost/testing/backend', // Update to match where the backend is hosted.
    'allowed_origins' => [
        'http://localhost:5173', // Frontend dev server
        'http://localhost/testing/frontend', // Example for a built frontend served locally
    ],
];
