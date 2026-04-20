<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$servidor   = "localhost";
$usuario    = "root";
$password   = "";
$base_datos = "MATRICULA";
$port       = "3306";

try {
    $dsn = "mysql:host=$servidor;port=$port;dbname=$base_datos;charset=utf8";
    $pdo = new PDO($dsn, $usuario, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["mensaje" => "Error de conexion: " . $e->getMessage()]);
    exit();
}

$metodoHTTP = $_SERVER['REQUEST_METHOD'];

switch ($metodoHTTP) {

    // ==================== GET ====================
    case 'GET':
        if (isset($_GET['id'])) {
            $sql  = "SELECT c.*, a.NIVEL, a.GRADO, a.SECCION 
                     FROM CURSO c 
                     JOIN AULA a ON c.ID_AULA = a.ID_AULA 
                     WHERE c.ID_CURSO = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $_GET['id']]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $sql  = "SELECT c.*, a.NIVEL, a.GRADO, a.SECCION 
                     FROM CURSO c 
                     JOIN AULA a ON c.ID_AULA = a.ID_AULA";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        echo json_encode($resultado ? $resultado : []);
        break;

    // ==================== POST ====================
    case 'POST':
        $datosJSON = json_decode(file_get_contents("php://input"));

        if (!empty($datosJSON->id_aula) && !empty($datosJSON->codigo_curso) && !empty($datosJSON->nom_curso)) {

            $sql = "INSERT INTO CURSO (ID_AULA, CODIGO_CURSO, NOM_CURSO, CREDITO)
                    VALUES (:id_aula, :codigo, :nombre, :credito)";

            $stmt  = $pdo->prepare($sql);
            $exito = $stmt->execute([
                'id_aula' => $datosJSON->id_aula,
                'codigo'  => $datosJSON->codigo_curso,
                'nombre'  => $datosJSON->nom_curso,
                'credito' => $datosJSON->credito
            ]);

            if ($exito) {
                http_response_code(201);
                echo json_encode(["mensaje" => "Curso creado con éxito."]);
            } else {
                http_response_code(503);
                echo json_encode(["mensaje" => "No se pudo crear el curso."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["mensaje" => "Datos incompletos. Faltan campos requeridos."]);
        }
        break;

    // ==================== PUT ====================
    case 'PUT':
        $datosJSON = json_decode(file_get_contents("php://input"));

        if (!empty($datosJSON->id_curso)) {

            $sql = "UPDATE CURSO 
                    SET ID_AULA = :id_aula, CODIGO_CURSO = :codigo, 
                        NOM_CURSO = :nombre, CREDITO = :credito
                    WHERE ID_CURSO = :id";

            $stmt  = $pdo->prepare($sql);
            $exito = $stmt->execute([
                'id_aula' => $datosJSON->id_aula,
                'codigo'  => $datosJSON->codigo_curso,
                'nombre'  => $datosJSON->nom_curso,
                'credito' => $datosJSON->credito,
                'id'      => $datosJSON->id_curso
            ]);

            if ($exito) {
                http_response_code(200);
                echo json_encode(["mensaje" => "Curso actualizado correctamente."]);
            } else {
                http_response_code(503);
                echo json_encode(["mensaje" => "No se pudo actualizar el curso."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["mensaje" => "Falta el ID del curso a actualizar."]);
        }
        break;

    // ==================== DELETE ====================
    case 'DELETE':
        $datosJSON = json_decode(file_get_contents("php://input"));

        if (!empty($datosJSON->id_curso)) {
            $sql   = "DELETE FROM CURSO WHERE ID_CURSO = :id";
            $stmt  = $pdo->prepare($sql);
            $exito = $stmt->execute(['id' => $datosJSON->id_curso]);

            if ($exito) {
                http_response_code(200);
                echo json_encode(["mensaje" => "Curso eliminado correctamente."]);
            } else {
                http_response_code(503);
                echo json_encode(["mensaje" => "No se pudo eliminar el curso."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["mensaje" => "Falta el ID del curso a eliminar."]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["mensaje" => "Método no soportado."]);
        break;
}
?>