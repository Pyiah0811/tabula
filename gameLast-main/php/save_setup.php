<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$database = "tabula";
$port = 3307; 

$conn = new mysqli($servername, $username, $password, $database, $port);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "DB connection failed"]));
}

$data = json_decode(file_get_contents("php://input"));

$email = $data->email;
$nick = $data->username;
$role = $data->role;
$avatar = $data->avatar;

// Update the existing user record
$sql = "UPDATE users SET username = ?, role = ?, avatar = ? WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $nick, $role, $avatar, $email);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to save data"]);
}

$conn->close();
?>