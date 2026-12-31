<?php

// 1. Fetch data from API
$url = "https://jsonplaceholder.typicode.com/users";

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    die("cURL Error: " . curl_error($ch));
}

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($httpCode !== 200) {
    die("API request failed. HTTP Status: " . $httpCode);
}

// 2. Convert JSON into PHP array
$employees = json_decode($response, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    die("JSON Error: " . json_last_error_msg());
}

// 3. Connect to MySQL
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "employee_api"
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// 4. Prepare SQL query
$sql = "INSERT INTO api_employees
        (external_id, name, email, username)
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// 5. Insert each API user
$stmt->bind_param("isss", $externalId, $name, $email, $username);

$inserted = 0;
$skipped = 0;

foreach ($employees as $employee) {

    $externalId = $employee['id'];
    $name = $employee['name'];
    $email = $employee['email'];
    $username = $employee['username'];

    if ($stmt->execute()) {
        $inserted++;
    } else {
        if ($stmt->errno === 1062) {
            $skipped++;
        } else {
            die("Insert failed: " . $stmt->error);
        }
    }
}

// 6. Close connections
$stmt->close();
$conn->close();

// 7. Display result
echo "Import completed successfully.<br>";
echo "Inserted records: " . $inserted . "<br>";
echo "Skipped duplicate records: " . $skipped;

?>