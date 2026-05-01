<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "tabula", 3307);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed"]));
}

$result = $conn->query("SELECT * FROM buildings");
$buildings = [];

while ($row = $result->fetch_assoc()) {
    $buildings[] = $row;
}

echo json_encode($buildings);
$conn->close();
?>