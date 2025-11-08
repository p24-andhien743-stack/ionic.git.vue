<?php
// ==== FIX CORS ====
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include "config.php";

$data = json_decode(file_get_contents("php://input"));

$username = $data->username;
$password = $data->password;

$result = $conn->query("SELECT * FROM login WHERE username='$username' AND password='$password'");

if ($result->num_rows > 0) {
  echo json_encode(["success" => true, "message" => "Login berhasil"]);
} else {
  echo json_encode(["success" => false, "message" => "Username atau password salah"]);
}
?>
