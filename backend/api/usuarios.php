<?php
/**
 * API REST para el manejo de usuarios
 * Endpoints para operaciones CRUD
 */

// Headers necesarios para CORS y JSON
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Incluir archivos necesarios
include_once '../config/database.php';
include_once '../models/Usuario.php';

// Instanciar la base de datos y obtener la conexión
$database = new Database();
$db = $database->getConnection();

// Instanciar el objeto usuario
$usuario = new Usuario($db);

// Obtener el método HTTP
$method = $_SERVER['REQUEST_METHOD'];

// Obtener los datos de entrada
$input = json_decode(file_get_contents('php://input'), true);

// Manejar las diferentes operaciones según el método HTTP
switch($method) {
    case 'GET':
        // Verificar si se solicita un usuario específico
        if(isset($_GET['id'])) {
            // Obtener un usuario específico
            $usuario->id = $_GET['id'];
            
            if($usuario->leerUno()) {
                // Crear array con los datos del usuario
                $usuario_arr = array(
                    "id" => $usuario->id,
                    "nombres" => $usuario->nombres,
                    "apellidos" => $usuario->apellidos,
                    "telefono" => $usuario->telefono,
                    "email" => $usuario->email,
                    "estado" => $usuario->estado,
                    "fecha_registro" => $usuario->fecha_registro,
                    "fecha_modificacion" => $usuario->fecha_modificacion
                );
                
                // Respuesta exitosa
                http_response_code(200);
                echo json_encode($usuario_arr);
            } else {
                // Usuario no encontrado
                http_response_code(404);
                echo json_encode(array("mensaje" => "Usuario no encontrado"));
            }
        } else {
            // Obtener todos los usuarios
            $stmt = $usuario->leer();
            $num = $stmt->rowCount();
            
            if($num > 0) {
                // Array de usuarios
                $usuarios_arr = array();
                $usuarios_arr["registros"] = array();
                
                // Recuperar el contenido de la tabla
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    extract($row);
                    
                    $usuario_item = array(
                        "id" => $id,
                        "nombres" => $nombres,
                        "apellidos" => $apellidos,
                        "telefono" => $telefono,
                        "email" => $email,
                        "estado" => $estado,
                        "fecha_registro" => $fecha_registro,
                        "fecha_modificacion" => $fecha_modificacion
                    );
                    
                    array_push($usuarios_arr["registros"], $usuario_item);
                }
                
                // Respuesta exitosa
                http_response_code(200);
                echo json_encode($usuarios_arr);
            } else {
                // No hay usuarios
                http_response_code(200);
                echo json_encode(array("registros" => array()));
            }
        }
        break;
        
    case 'POST':
        // Crear nuevo usuario
        
        // Verificar que se recibieron los datos necesarios
        if(!empty($input['nombres']) && !empty($input['apellidos']) && 
           !empty($input['telefono']) && !empty($input['email'])) {
            
            // Validar formato de email
            if(!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode(array("mensaje" => "Formato de email inválido"));
                break;
            }
            
            // Validar que el teléfono solo contenga números
            if(!preg_match('/^[0-9]+$/', $input['telefono'])) {
                http_response_code(400);
                echo json_encode(array("mensaje" => "El teléfono debe contener solo números"));
                break;
            }
            
            // Verificar que el email no exista
            if($usuario->emailExiste($input['email'])) {
                http_response_code(400);
                echo json_encode(array("mensaje" => "El email ya está registrado"));
                break;
            }
            
            // Asignar valores
            $usuario->nombres = $input['nombres'];
            $usuario->apellidos = $input['apellidos'];
            $usuario->telefono = $input['telefono'];
            $usuario->email = $input['email'];
            
            // Crear el usuario
            if($usuario->crear()) {
                http_response_code(201);
                echo json_encode(array("mensaje" => "Usuario creado exitosamente"));
            } else {
                http_response_code(503);
                echo json_encode(array("mensaje" => "No se pudo crear el usuario"));
            }
        } else {
            // Datos incompletos
            http_response_code(400);
            echo json_encode(array("mensaje" => "Datos incompletos. Verifique que todos los campos estén llenos"));
        }
        break;
        
    case 'PUT':
        // Actualizar usuario existente
        
        // Verificar que se recibieron los datos necesarios
        if(!empty($input['id']) && !empty($input['nombres']) && !empty($input['apellidos']) && 
           !empty($input['telefono']) && !empty($input['email'])) {
            
            // Validar formato de email
            if(!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode(array("mensaje" => "Formato de email inválido"));
                break;
            }
            
            // Validar que el teléfono solo contenga números
            if(!preg_match('/^[0-9]+$/', $input['telefono'])) {
                http_response_code(400);
                echo json_encode(array("mensaje" => "El teléfono debe contener solo números"));
                break;
            }
            
            // Verificar que el email no exista (excluyendo el usuario actual)
            if($usuario->emailExiste($input['email'], $input['id'])) {
                http_response_code(400);
                echo json_encode(array("mensaje" => "El email ya está registrado por otro usuario"));
                break;
            }
            
            // Asignar valores
            $usuario->id = $input['id'];
            $usuario->nombres = $input['nombres'];
            $usuario->apellidos = $input['apellidos'];
            $usuario->telefono = $input['telefono'];
            $usuario->email = $input['email'];
            
            // Actualizar el usuario
            if($usuario->actualizar()) {
                http_response_code(200);
                echo json_encode(array("mensaje" => "Usuario actualizado exitosamente"));
            } else {
                http_response_code(503);
                echo json_encode(array("mensaje" => "No se pudo actualizar el usuario"));
            }
        } else {
            // Datos incompletos
            http_response_code(400);
            echo json_encode(array("mensaje" => "Datos incompletos. Verifique que todos los campos estén llenos"));
        }
        break;
        
    case 'DELETE':
        // Eliminar usuario (borrado lógico)
        
        // Verificar que se recibió el ID
        if(!empty($input['id'])) {
            // Asignar ID
            $usuario->id = $input['id'];
            
            // Eliminar el usuario
            if($usuario->eliminar()) {
                http_response_code(200);
                echo json_encode(array("mensaje" => "Usuario eliminado exitosamente"));
            } else {
                http_response_code(503);
                echo json_encode(array("mensaje" => "No se pudo eliminar el usuario"));
            }
        } else {
            // ID no proporcionado
            http_response_code(400);
            echo json_encode(array("mensaje" => "ID de usuario requerido"));
        }
        break;
        
    default:
        // Método no permitido
        http_response_code(405);
        echo json_encode(array("mensaje" => "Método no permitido"));
        break;
}
?>
