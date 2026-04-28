<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require_once __DIR__ . '/../../Config/Database.php';
require_once __DIR__ . '/../Middleware/AuthMiddleware.php';

$userData = AuthMiddleware::checkToken();

$database = new Database();
$db = $database->getConnection();

// Campos categóricos disponibles para graficar
$allowedFields = [
    'efect_especial'   => 'Efectividad',
    'estr_especial'    => 'Estrato',
    'alma_especial'    => 'Almacenamiento',
    'tial_especial'    => 'Tipo de Almacenamiento',
    'vivi_especial'    => 'Tipo de Vivienda',
    'cuar_especial'    => 'Número de Cuartos',
    'bani_especial'    => 'Número de Baños',
    'zona_especial'    => 'Zonas Verdes',
    'usos_especial'    => 'Usos del Predio',
    'inst_especial'    => 'Instalar Medidor',
    'frec_especial'    => 'Frecuencia de Servicio',
    'habi_especial'    => 'Número de Habitantes',
];

// Si piden la lista de campos disponibles
if (!isset($_GET['field'])) {
    echo json_encode([
        'success' => true,
        'fields'  => $allowedFields
    ]);
    exit();
}

$field = $_GET['field'];

// Validar que el campo sea permitido (evitar SQL injection)
if (!array_key_exists($field, $allowedFields)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Campo no permitido.']);
    exit();
}

// Agrupar y contar solo los registros actualizados (dig_especial = 1)
$stmt = $db->prepare("
    SELECT 
        COALESCE(NULLIF(TRIM($field), ''), 'Sin datos') AS label, 
        COUNT(*) AS total 
    FROM especiales 
    WHERE dig_especial = 1
    GROUP BY label 
    ORDER BY total DESC
");
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$labels = [];
$data   = [];
foreach ($rows as $row) {
    $labels[] = $row['label'];
    $data[]   = (int) $row['total'];
}

echo json_encode([
    'success'   => true,
    'field'     => $field,
    'fieldName' => $allowedFields[$field],
    'labels'    => $labels,
    'data'      => $data,
    'total'     => array_sum($data)
]);
