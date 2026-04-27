<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../../Config/Database.php';
require_once __DIR__ . '/../Middleware/AuthMiddleware.php';

$userData = AuthMiddleware::checkToken();

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"));

switch($method) {
    case 'GET':
        // Left join with roles to get role name
        $query = "SELECT u.id, u.username, u.nombre_completo, u.estado, u.rol_id, r.nombre as rol_nombre 
                  FROM usuarios u 
                  LEFT JOIN roles r ON u.rol_id = r.id";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($users);
        break;

    case 'POST':
        if(!empty($data->username) && !empty($data->nombre_completo) && !empty($data->password)) {
            $query = "INSERT INTO usuarios (username, password, nombre_completo, rol_id, estado) 
                      VALUES (:username, :password, :nombre, :rol_id, :estado)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':username', $data->username);
            
            $hash = password_hash($data->password, PASSWORD_DEFAULT);
            $stmt->bindParam(':password', $hash);
            
            $stmt->bindParam(':nombre', $data->nombre_completo);
            $rol_id = isset($data->rol_id) ? $data->rol_id : null;
            $stmt->bindParam(':rol_id', $rol_id);
            $estado = isset($data->estado) ? $data->estado : 1;
            $stmt->bindParam(':estado', $estado);

            try {
                if($stmt->execute()) {
                    http_response_code(201);
                    echo json_encode(array("message" => "Usuario creado."));
                }
            } catch (PDOException $e) {
                http_response_code(400);
                echo json_encode(array("message" => "El usuario ya existe o error BD."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Faltan datos requeridos."));
        }
        break;

    case 'PUT':
        if(!empty($data->id) && !empty($data->username)) {
            // Check if password is provided to update it
            if(!empty($data->password)) {
                $query = "UPDATE usuarios SET username = :username, password = :password, 
                          nombre_completo = :nombre, rol_id = :rol_id, estado = :estado WHERE id = :id";
            } else {
                $query = "UPDATE usuarios SET username = :username, 
                          nombre_completo = :nombre, rol_id = :rol_id, estado = :estado WHERE id = :id";
            }

            $stmt = $db->prepare($query);
            $stmt->bindParam(':username', $data->username);
            $stmt->bindParam(':nombre', $data->nombre_completo);
            $rol_id = isset($data->rol_id) ? $data->rol_id : null;
            $stmt->bindParam(':rol_id', $rol_id);
            $estado = isset($data->estado) ? $data->estado : 1;
            $stmt->bindParam(':estado', $estado);
            $stmt->bindParam(':id', $data->id);

            if(!empty($data->password)) {
                $hash = password_hash($data->password, PASSWORD_DEFAULT);
                $stmt->bindParam(':password', $hash);
            }

            try {
                if($stmt->execute()) {
                    http_response_code(200);
                    echo json_encode(array("message" => "Usuario actualizado."));
                }
            } catch (PDOException $e) {
                http_response_code(400);
                echo json_encode(array("message" => "Error al actualizar (posible username duplicado)."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Faltan datos básicos para actualizar."));
        }
        break;

    case 'DELETE':
        if(!empty($_GET['id'])) {
            $query = "DELETE FROM usuarios WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $_GET['id']);
            if($stmt->execute()) {
                http_response_code(200);
                echo json_encode(array("message" => "Usuario eliminado."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "No se pudo eliminar el usuario."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Falta ID."));
        }
        break;
}
