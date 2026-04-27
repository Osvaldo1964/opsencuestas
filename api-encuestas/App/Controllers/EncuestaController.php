<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../../Config/Database.php';
require_once __DIR__ . '/../Middleware/AuthMiddleware.php';

// Validar Token
$userData = AuthMiddleware::checkToken();

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Si especifican ID, traemos todo el registro
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $stmt = $db->prepare("SELECT * FROM especiales WHERE id_especial = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            // Traer listado optimizado (DataTable)
            // Limit 1000 for safety instead of full 20K out-of-the-box if no pagination is sent.
            // Wait, DataTable handles 20k fine if slim json.
            $query = "SELECT id_especial, matr_especial, susc_especial, dire_especial, estr_especial, estado_especial 
                      FROM especiales ORDER BY id_especial DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data);
        }
        break;

    case 'POST':
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"), true);
        
        if ($data) {
            $isUpdate = ($method == 'PUT') && !empty($data['id_especial']);
            
            // Build query dynamically
            $fields = [
                'matr_especial', 'susc_especial', 'medi_especial', 'barr_especial', 'dire_especial', 'lati_especial', 'long_especial',
                'estr_especial', 'tele_especial', 'email_especial', 'efect_especial', 'habi_especial', 'frec_especial', 'defr_especial',
                'alma_especial', 'tial_especial', 'deal_especial', 'larg_especial', 'anch_especial', 'alto_especial', 'punt_especial',
                'vivi_especial', 'devi_especial', 'tama_especial', 'cuar_especial', 'bani_especial', 'zona_especial', 'fren_especial',
                'fond_especial', 'usos_especial', 'inst_especial', 'estado_especial'
            ];
            
            // Clean inputs safely
            foreach($fields as $field) {
                if(!isset($data[$field])) $data[$field] = ''; 
            }
            
            if ($isUpdate) {
                $sets = [];
                foreach($fields as $field) {
                    $sets[] = "$field = :$field";
                }
                $sql = "UPDATE especiales SET " . implode(", ", $sets) . " WHERE id_especial = :id_especial";
                $stmt = $db->prepare($sql);
                $stmt->bindParam(':id_especial', $data['id_especial']);
            } else {
                $placeholders = array_map(function($f){ return ":$f"; }, $fields);
                $sql = "INSERT INTO especiales (" . implode(", ", $fields) . ") VALUES (" . implode(", ", $placeholders) . ")";
                $stmt = $db->prepare($sql);
            }
            
            // Bind params
            foreach($fields as $field) {
                $stmt->bindValue(":$field", $data[$field]);
            }
            
            if ($stmt->execute()) {
                http_response_code($isUpdate ? 200 : 201);
                echo json_encode(["message" => "Encuesta guardada con éxito."]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Ocurrió un error al guardar.", "error" => $stmt->errorInfo()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Datos incompletos"]);
        }
        break;

    case 'DELETE':
        if (!empty($_GET['id'])) {
            $stmt = $db->prepare("DELETE FROM especiales WHERE id_especial = :id");
            $stmt->bindParam(':id', $_GET['id']);
            if ($stmt->execute()) {
                http_response_code(200);
                echo json_encode(["message" => "Registro eliminado."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "No se pudo eliminar el registro."]);
            }
        }
        break;
}
