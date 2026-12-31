<?php

$response = '{"id":1,"name":"Ram Sharma","salary":60000}';

$data = json_decode($response, true);

echo $data['name'];
echo "<br>";
echo $data['salary'];
?>