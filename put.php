
<?php

$url = "https://jsonplaceholder.typicode.com/users/1";

$data = [
    "id" => 1,
    "name" => "Ram Sharma Updated",
    "email" => "ram.updated@example.com",
    "username" => "ram_updated"
];

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Accept: application/json"
]);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
    curl_close($ch);
    exit;
}

$statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

echo "HTTP Status Code: " . $statusCode . "<br>";

$result = json_decode($response, true);

echo "<pre>";
print_r($result);
echo "</pre>";

?>
