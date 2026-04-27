<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Require JWT Library and configs
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../Config/Database.php';
require_once __DIR__ . '/../../Config/Config.php';

use \Firebase\JWT\JWT;

$database = new Database();
$db = $database->getConnection();

// Get posted data
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->username) && !empty($data->password)) {
    // Validate user in DB
    $query = "SELECT id, username, password, nombre_completo, rol_id FROM usuarios WHERE username = :username AND estado = 1 LIMIT 0,1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":username", $data->username);
    $stmt->execute();
    
    $num = $stmt->rowCount();

    if ($num > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $id = $row['id'];
        $username = $row['username'];
        $password_hash = $row['password'];
        $nombre_completo = $row['nombre_completo'];
        $rol_id = $row['rol_id'];

        if (password_verify($data->password, $password_hash)) {
            $token = array(
                "iss" => "opsencuestas_api",
                "iat" => time(),
                "exp" => time() + JWT_EXPIRATION,
                "data" => array(
                    "id" => $id,
                    "username" => $username,
                    "nombre_completo" => $nombre_completo,
                    "rol_id" => $rol_id
                )
            );

            // Generate JWT
            $jwt = JWT::encode($token, JWT_SECRET, JWT_ALGORITHM);

            http_response_code(200);
            echo json_encode(array(
                "message" => "Login exitoso.",
                "jwt" => $jwt,
                "user" => $token["data"]
            ));
            exit();
        }
    }
    
    http_response_code(401);
    echo json_encode(array("message" => "Credenciales incorrectas."));
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Faltan credenciales."));
}
