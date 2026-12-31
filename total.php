
<?php
header("Content-Type: application/json");

try {
    include "db.php";

    $result = $conn->query("
        SELECT
            COUNT(id) AS total_employees,
            AVG(salary) AS avg_salary,
            MAX(salary) AS max_salary
        FROM employees
    ");

    $row = $result->fetch_assoc();

    http_response_code(200);
    echo json_encode($row);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(["error" => "Internal server error"]);
}
