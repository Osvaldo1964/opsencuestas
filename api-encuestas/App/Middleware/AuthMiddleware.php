<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../Config/Config.php';

use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;

class AuthMiddleware {
    public static function checkToken() {
        $headers = apache_request_headers();
        $authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';
        
        if ($authHeader) {
            $arr = explode(" ", $authHeader);
            $token = isset($arr[1]) ? $arr[1] : '';

            if ($token) {
                try {
                    $decoded = JWT::decode($token, new Key(JWT_SECRET, JWT_ALGORITHM));
                    return $decoded->data;
                } catch (Exception $e) {
                    http_response_code(401);
                    echo json_encode(array(
                        "message" => "Acceso denegado. Token inválido.",
                        "error" => $e->getMessage()
                    ));
                    exit();
                }
            }
        }
        
        http_response_code(401);
        echo json_encode(array("message" => "Acceso denegado. Token no provisto."));
        exit();
    }
}
