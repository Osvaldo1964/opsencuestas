<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../../Config/Database.php';
require_once __DIR__ . '/../Middleware/AuthMiddleware.php';

$userData = AuthMiddleware::checkToken();

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if (isset($_GET['rol_id'])) {
        $rol_id = $_GET['rol_id'];
        
        $query = "SELECT m.id as modulo_id, m.nombre as modulo_nombre, 
                         p.r_read, p.w_write, p.u_update, p.d_delete 
                  FROM modulos m 
                  LEFT JOIN role_modulo_permisos p ON m.id = p.modulo_id AND p.rol_id = :rol_id
                  ORDER BY m.id ASC";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':rol_id', $rol_id);
        $stmt->execute();
        
        $matrix = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Clean nulls to 0
        foreach($matrix as &$row) {
            $row['r_read'] = $row['r_read'] == 1 ? 1 : 0;
            $row['w_write'] = $row['w_write'] == 1 ? 1 : 0;
            $row['u_update'] = $row['u_update'] == 1 ? 1 : 0;
            $row['d_delete'] = $row['d_delete'] == 1 ? 1 : 0;
        }
        
        echo json_encode($matrix);
    } else if (isset($_GET['mis_permisos'])) {
        // Obtenemos los permisos del rol del usuario autenticado (para ocultar menús)
        $rol_id = $userData->rol_id;
        $query = "SELECT m.id, m.nombre as modulo_nombre, p.r_read, p.w_write, p.u_update, p.d_delete 
                  FROM role_modulo_permisos p
                  JOIN modulos m ON p.modulo_id = m.id
                  WHERE p.rol_id = :rol_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':rol_id', $rol_id);
        $stmt->execute();
        $perms = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($perms);
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Debe especificar un rol_id"]);
    }
} elseif ($method === 'POST') {
    // Guarda la matriz
    $data = json_decode(file_get_contents("php://input"));
    
    if (!empty($data->rol_id) && isset($data->permisos)) {
        $rol_id = $data->rol_id;
        
        try {
            $db->beginTransaction();
            
            // Delete old perms for this role
            $del = $db->prepare("DELETE FROM role_modulo_permisos WHERE rol_id = :rol_id");
            $del->bindParam(':rol_id', $rol_id);
            $del->execute();
            
            // Insert new perms
            $query = "INSERT INTO role_modulo_permisos (rol_id, modulo_id, r_read, w_write, u_update, d_delete) 
                      VALUES (:rol_id, :modulo_id, :r, :w, :u, :d)";
            $stmt = $db->prepare($query);
            
            foreach ($data->permisos as $perm) {
                $stmt->bindParam(':rol_id', $rol_id);
                $stmt->bindParam(':modulo_id', $perm->modulo_id);
                $stmt->bindParam(':r', $perm->r_read);
                $stmt->bindParam(':w', $perm->w_write);
                $stmt->bindParam(':u', $perm->u_update);
                $stmt->bindParam(':d', $perm->d_delete);
                $stmt->execute();
            }
            
            $db->commit();
            http_response_code(200);
            echo json_encode(["message" => "Permisos actualizados correctamente"]);
        } catch (Exception $e) {
            $db->rollBack();
            http_response_code(500);
            echo json_encode(["message" => "Error interno al guardar: " . $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Datos incompletos"]);
    }
}
