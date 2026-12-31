
<?php

header("Content-Type: application/json");

try {

    include "db.php";

    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);

    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid JSON"]);
        exit;
    }

    $name = trim($data['name'] ?? '');
    $email = trim($data['email'] ?? '');
    $position = trim($data['position'] ?? '');
    $salary = $data['salary'] ?? null;

    if ($name === "" || $email === "" || $salary === null) {
        http_response_code(400);
        echo json_encode(["error" => "Required fields are missing"]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid email"]);
        exit;
    }

    if (!is_numeric($salary) || $salary < 0) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid salary"]);
        exit;
    }

    $salary = (float) $salary;

    $stmt = $conn->prepare(
        "INSERT INTO employees (name, email, position, salary)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("sssd", $name, $email, $position, $salary);
    $stmt->execute();

    http_response_code(201);

    echo json_encode([
        "message" => "Employee created",
        "id" => $conn->insert_id
    ]);

    $stmt->close();

} catch (Throwable $e) {

    http_response_code(500);
    echo json_encode(["error" => "Internal server error"]);

} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
