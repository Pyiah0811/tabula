<?php
// Step 0: Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "tabula";
$port = 3307; // match your MySQL port
$conn = new mysqli($servername, $username, $password, $database, $port);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "DB connection failed"]));
}

// Step 1: Get the POSTed data
$data = json_decode(file_get_contents("php://input"));

$token = $data->credential; // JWT token from Google
$CLIENT_ID = "509785679401-9hlh0mcaft7miamq7j4pvl90pqqksun3.apps.googleusercontent.com";

// Step 2: Verify the token with Google
$token_info = file_get_contents("https://oauth2.googleapis.com/tokeninfo?id_token=" . $token);
$token_data = json_decode($token_info, true);

// Step 3: Check if token is valid
if (!$token_data || $token_data['aud'] !== $CLIENT_ID) {
    echo json_encode(["status" => "error", "message" => "Invalid token"]);
    exit();
}

// Step 4: Get user info from verified token
$email = $token_data['email'];
$name = $token_data['name'];
$google_id = $token_data['sub']; // unique Google ID

// Step 5: Verify email domain
if (!str_ends_with($email, "@dyci.edu.ph")) {
    echo json_encode(["status" => "error", "message" => "Use school email"]);
    exit();
}

// Step 6: Check if user exists
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["status" => "login"]);
} else {
    $sql = "INSERT INTO users (google_id, name, email) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $google_id, $name, $email);
    $stmt->execute();

    echo json_encode(["status" => "registered"]);
}

$conn->close();
?>