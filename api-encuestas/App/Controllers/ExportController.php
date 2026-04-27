<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../../Config/Database.php';
require_once __DIR__ . '/../Middleware/AuthMiddleware.php';

// Validar Token
$userData = AuthMiddleware::checkToken();

$database = new Database();
$db = $database->getConnection();

$type = isset($_GET['type']) ? $_GET['type'] : 'todas';

// Construir consulta según el tipo
$query = "SELECT * FROM especiales";
if ($type === 'registradas') {
    // Solo aquellas encuestas donde dig_especial = 1
    $query .= " WHERE dig_especial = 1";
}
$query .= " ORDER BY id_especial DESC";

$stmt = $db->prepare($query);
$stmt->execute();

// Nombres de las columnas
$columnNames = [
    'ID', 'Matrícula', 'Suscriptor', 'Medidor', 'Barrio', 'Dirección', 'Latitud', 'Longitud', 
    'Estrato', 'Teléfono', 'Email', 'Efectividad', 'Habitantes', 'Frecuencia', 'Días Servicio', 
    'Almacenamiento', 'Tipo Almac.', 'Detalle Almac.', 'Largo (m)', 'Ancho (m)', 'Alto (m)', 
    'Puntos Hidr.', 'Tipo Vivienda', 'Det. Vivienda', 'Tamaño (m2)', 'Nro. Cuartos', 'Nro. Baños', 
    'Zonas Verdes', 'Frente (m)', 'Fondo (m)', 'Usos', 'Inst. Medidor', 'Digitador (ID)', 'Estado'
];

// Mapeo inverso de los nombres de columnas de base de datos
$dbFields = [
    'id_especial', 'matr_especial', 'susc_especial', 'medi_especial', 'barr_especial', 'dire_especial', 
    'lati_especial', 'long_especial', 'estr_especial', 'tele_especial', 'email_especial', 'efect_especial', 
    'habi_especial', 'frec_especial', 'defr_especial', 'alma_especial', 'tial_especial', 'deal_especial', 
    'larg_especial', 'anch_especial', 'alto_especial', 'punt_especial', 'vivi_especial', 'devi_especial', 
    'tama_especial', 'cuar_especial', 'bani_especial', 'zona_especial', 'fren_especial', 'fond_especial', 
    'usos_especial', 'inst_especial', 'dig_especial', 'estado_especial'
];

// Almacenar todos los datos en un array multidimensional
$excelData = [];
$excelData[] = $columnNames; // Fila de encabezados

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $lineData = [];
    foreach ($dbFields as $field) {
        $lineData[] = isset($row[$field]) ? $row[$field] : '';
    }
    $excelData[] = $lineData;
}

// Generar y descargar el .xlsx real
$xlsx = \Shuchkin\SimpleXLSXGen::fromArray($excelData);
$xlsx->downloadAs('encuestas.xlsx');
exit();
