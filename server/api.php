<?php
// ====== IZINKAN AKSES DARI IONIC FRONTEND ======
header("Access-Control-Allow-Origin: http://localhost:8100"); // boleh pakai * kalau mau semua origin
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Handle preflight (OPTIONS) request dari browser
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// lanjutkan ke kode API
include "config.php";

// ================= AUTH TOKEN =================
$VALID_TOKEN = "1234567890";

function getBearerToken() {
    $headers = apache_request_headers();
    if (isset($headers['Authorization'])) {
        if (preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
            return $matches[1];
        }
    }
    return null;
}

// Cek token
$token = getBearerToken();
if ($token !== $VALID_TOKEN) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized, token invalid or missing"]);
    exit();
}

// Fungsi untuk membaca input JSON
function getInput() {
    return json_decode(file_get_contents("php://input"), true);
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    // =========================== GET DATA ===========================
    case 'GET':
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $result = $conn->query("SELECT * FROM tb_ionic WHERE id_ionic = $id");
            if ($result) {
                $data = $result->fetch_assoc();
                echo json_encode([
                    "id" => $data['id_ionic'],
                    "title" => $data['judul'],
                    "body" => $data['deskripsi']
                ]);
            } else {
                http_response_code(500);
                echo json_encode(["error" => $conn->error]);
            }
        } else {
            $result = $conn->query("SELECT * FROM tb_ionic ORDER BY id_ionic DESC");
            if ($result) {
                $data = [];
                while ($row = $result->fetch_assoc()) {
                    $data[] = [
                        "id" => $row['id_ionic'],
                        "title" => $row['judul'],
                        "body" => $row['deskripsi']
                    ];
                }
                echo json_encode($data);
            } else {
                http_response_code(500);
                echo json_encode(["error" => $conn->error]);
            }
        }
        break;

    // =========================== CREATE DATA ===========================
    case 'POST':
        $input = getInput();
        $title = $conn->real_escape_string($input['title'] ?? '');
        $body = $conn->real_escape_string($input['body'] ?? '');

        if ($title && $body) {
            $sql = "INSERT INTO tb_ionic (judul, deskripsi) VALUES ('$title', '$body')";
            if ($conn->query($sql)) {
                $id = $conn->insert_id;
                echo json_encode(["id" => $id, "title" => $title, "body" => $body]);
            } else {
                http_response_code(500);
                echo json_encode(["error" => $conn->error]);
            }
        } else {
            echo json_encode(["error" => "Title dan body wajib diisi"]);
        }
        break;

    // =========================== UPDATE DATA ===========================
    case 'PUT':
        if (!isset($_GET['id'])) {
            echo json_encode(["error" => "ID wajib disertakan"]);
            break;
        }

        $id = intval($_GET['id']);
        $input = getInput();
        $title = $conn->real_escape_string($input['title'] ?? '');
        $body = $conn->real_escape_string($input['body'] ?? '');

        if ($title && $body) {
            $sql = "UPDATE tb_ionic SET judul='$title', deskripsi='$body' WHERE id_ionic=$id";
            if ($conn->query($sql)) {
                echo json_encode(["id" => $id, "title" => $title, "body" => $body]);
            } else {
                http_response_code(500);
                echo json_encode(["error" => $conn->error]);
            }
        } else {
            echo json_encode(["error" => "Title dan body wajib diisi"]);
        }
        break;

    // =========================== DELETE DATA ===========================
    case 'DELETE':
        if (!isset($_GET['id'])) {
            echo json_encode(["error" => "ID wajib disertakan"]);
            break;
        }

        $id = intval($_GET['id']);
        $sql = "DELETE FROM tb_ionic WHERE id_ionic=$id";
        if ($conn->query($sql)) {
            echo json_encode(["message" => "Data berhasil dihapus"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => $conn->error]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Metode tidak didukung"]);
        break;
}
?>
