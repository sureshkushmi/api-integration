<?php

$url = "https://jsonplaceholder.typicode.com/users";

$response = file_get_contents($url);

$data = json_decode($response, true);

echo "<pre>";

print_r($data);

echo "</pre>";