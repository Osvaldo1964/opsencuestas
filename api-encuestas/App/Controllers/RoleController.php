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
        $query = "SELECT id, nombre, descripcion FROM roles";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($roles);
        break;

    case 'POST':
        if(!empty($data->nombre)) {
            $query = "INSERT INTO roles (nombre, descripcion) VALUES (:nombre, :descripcion)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':nombre', $data->nombre);
            $desc = isset($data->descripcion) ? $data->descripcion : '';
            $stmt->bindParam(':descripcion', $desc);
            if($stmt->execute()) {
                http_response_code(201);
                echo json_encode(array("message" => "Rol creado."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "No se pudo crear."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Datos incompletos."));
        }
        break;

    case 'PUT':
        if(!empty($data->id) && !empty($data->nombre)) {
            $query = "UPDATE roles SET nombre = :nombre, descripcion = :descripcion WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':nombre', $data->nombre);
            $desc = isset($data->descripcion) ? $data->descripcion : '';
            $stmt->bindParam(':descripcion', $desc);
            $stmt->bindParam(':id', $data->id);
            if($stmt->execute()) {
                http_response_code(200);
                echo json_encode(array("message" => "Rol actualizado."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "No se pudo actualizar."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Datos incompletos."));
        }
        break;

    case 'DELETE':
        if(!empty($_GET['id'])) {
            $query = "DELETE FROM roles WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $_GET['id']);
            try {
                if($stmt->execute()) {
                    http_response_code(200);
                    echo json_encode(array("message" => "Rol eliminado."));
                }
            } catch (PDOException $e) {
                // If it fails, probably restricted by foreign key check
                http_response_code(400);
                echo json_encode(array("message" => "No se puede eliminar porque está en uso."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Falta ID."));
        }
        break;
}
