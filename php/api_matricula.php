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
            $sql  = "SELECT m.*, 
                            a.NOMBRES, a.APELLIDOS, a.DNI_ALUMNO,
                            c.NOM_CURSO, c.CODIGO_CURSO, c.CREDITO
                     FROM MATRICULA m
                     JOIN ALUMNO a ON m.ID_ALUMNO = a.ID_ALUMNO
                     JOIN CURSO  c ON m.ID_CURSO  = c.ID_CURSO
                     WHERE m.ID_MATRICULA = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $_GET['id']]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $sql  = "SELECT m.*, 
                            a.NOMBRES, a.APELLIDOS, a.DNI_ALUMNO,
                            c.NOM_CURSO, c.CODIGO_CURSO, c.CREDITO
                     FROM MATRICULA m
                     JOIN ALUMNO a ON m.ID_ALUMNO = a.ID_ALUMNO
                     JOIN CURSO  c ON m.ID_CURSO  = c.ID_CURSO";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        echo json_encode($resultado ? $resultado : []);
        break;

    // ==================== POST ====================
    case 'POST':
        $datosJSON = json_decode(file_get_contents("php://input"));

        if (!empty($datosJSON->id_alumno) && !empty($datosJSON->id_curso)) {

            $sql = "INSERT INTO MATRICULA (ID_ALUMNO, ID_CURSO, FECHA_MATRICULA, ESTADO)
                    VALUES (:id_alumno, :id_curso, :fecha, :estado)";

            $stmt  = $pdo->prepare($sql);
            $exito = $stmt->execute([
                'id_alumno' => $datosJSON->id_alumno,
                'id_curso'  => $datosJSON->id_curso,
                'fecha'     => $datosJSON->fecha_matricula ?? date('Y-m-d'),
                'estado'    => $datosJSON->estado ?? 'Activo'
            ]);

            if ($exito) {
                http_response_code(201);
                echo json_encode(["mensaje" => "Matrícula registrada con éxito."]);
            } else {
                http_response_code(503);
                echo json_encode(["mensaje" => "No se pudo registrar la matrícula."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["mensaje" => "Faltan el ID del alumno o del curso."]);
        }
        break;

    // ==================== PUT ====================
    case 'PUT':
        $datosJSON = json_decode(file_get_contents("php://input"));

        if (!empty($datosJSON->id_matricula)) {

            $sql = "UPDATE MATRICULA 
                    SET ID_ALUMNO = :id_alumno, ID_CURSO = :id_curso,
                        FECHA_MATRICULA = :fecha, ESTADO = :estado
                    WHERE ID_MATRICULA = :id";

            $stmt  = $pdo->prepare($sql);
            $exito = $stmt->execute([
                'id_alumno' => $datosJSON->id_alumno,
                'id_curso'  => $datosJSON->id_curso,
                'fecha'     => $datosJSON->fecha_matricula,
                'estado'    => $datosJSON->estado,
                'id'        => $datosJSON->id_matricula
            ]);

            if ($exito) {
                http_response_code(200);
                echo json_encode(["mensaje" => "Matrícula actualizada correctamente."]);
            } else {
                http_response_code(503);
                echo json_encode(["mensaje" => "No se pudo actualizar la matrícula."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["mensaje" => "Falta el ID de la matrícula a actualizar."]);
        }
        break;

    // ==================== DELETE ====================
    case 'DELETE':
        $datosJSON = json_decode(file_get_contents("php://input"));

        if (!empty($datosJSON->id_matricula)) {
            $sql   = "DELETE FROM MATRICULA WHERE ID_MATRICULA = :id";
            $stmt  = $pdo->prepare($sql);
            $exito = $stmt->execute(['id' => $datosJSON->id_matricula]);

            if ($exito) {
                http_response_code(200);
                echo json_encode(["mensaje" => "Matrícula eliminada correctamente."]);
            } else {
                http_response_code(503);
                echo json_encode(["mensaje" => "No se pudo eliminar la matrícula."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["mensaje" => "Falta el ID de la matrícula a eliminar."]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["mensaje" => "Método no soportado."]);
        break;
}
?>