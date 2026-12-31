<?php

$url = "https://jsonplaceholder.typicode.com/users";

$data = [
    "name" => "Ram Sharma",
    "email" => "ram@example.com",
    "username" => "ram123"
];

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);

$response = curl_exec($ch);

$statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

echo "HTTP Status Code: " . $statusCode . "<br>";

echo "<pre>";
print_r(json_decode($response, true));
echo "</pre>";