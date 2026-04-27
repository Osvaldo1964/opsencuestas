<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../../Config/Database.php';
require_once __DIR__ . '/../Middleware/AuthMiddleware.php';

// Validar Token JWT
$userData = AuthMiddleware::checkToken();

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    // Obtener configuración
    $query = "SELECT llave, valor FROM configuracion_general";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $settings = array();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $settings[$row['llave']] = $row['valor'];
    }
    
    http_response_code(200);
    echo json_encode($settings);
} elseif ($method == 'POST') {
    // Guardar configuración (requiere validación de permisos en un sistema real, por ahora simple)
    $data = json_decode(file_get_contents("php://input"));
    
    // Asumimos que data viene como {"nombre_institucion": "algo", "telefono": "123"}
    if (!empty($data)) {
        foreach ($data as $key => $value) {
            $query = "INSERT INTO configuracion_general (llave, valor) VALUES (:key, :value) 
                      ON DUPLICATE KEY UPDATE valor = :value";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':key', $key);
            $stmt->bindParam(':value', $value);
            $stmt->execute();
        }
        http_response_code(200);
        echo json_encode(array("message" => "Configuración actualizada."));
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Datos inválidos."));
    }
}
