<?php

require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$token = $_ENV['API_TOKEN'] ?? '';

if ($token === '') {
    die("API token is missing.");
}

$url = "https://httpbin.org/bearer";

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer " . $token
    ],
]);

$response = curl_exec($ch);

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

echo "HTTP Status Code: " . $httpCode . "<br>";

if ($httpCode === 200) {
    echo "Bearer Token received successfully.";
} elseif ($httpCode === 401) {
    echo "Unauthorized: Token missing or invalid.";
} else {
    echo $response;
}