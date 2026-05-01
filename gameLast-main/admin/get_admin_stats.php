<?php
header('Content-Type: application/json');
$servername = "localhost";
$username = "root";
$password = "";
$database = "tabula";
$port = 3307; 

$conn = new mysqli($servername, $username, $password, $database, $port);

// 1. Total Users (all roles)
$resUsers = $conn->query("SELECT COUNT(*) as total FROM users");
$totalUsers = $resUsers->fetch_assoc()['total'];

// 2. Total Admins
$resAdmins = $conn->query("SELECT COUNT(*) as total FROM users WHERE role IN ('admin', 'superadmin')");
$totalAdmins = $resAdmins->fetch_assoc()['total'];

// 3. Total Buildings (Assuming you have a 'buildings' table)
$resBuild = $conn->query("SELECT COUNT(*) as total FROM buildings"); 
$totalBuildings = ($resBuild) ? $resBuild->fetch_assoc()['total'] : 0;

// 4. New Users This Week
$resWeek = $conn->query("SELECT COUNT(*) as total FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
$newThisWeek = $resWeek->fetch_assoc()['total'];

echo json_encode([
    "totalUsers" => $totalUsers,
    "totalAdmins" => $totalAdmins,
    "totalBuildings" => $totalBuildings,
    "newThisWeek" => $newThisWeek
]);

$conn->close();
?>