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
            $sql  = "SELECT * FROM ALUMNO WHERE ID_ALUMNO = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $_GET['id']]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $sql  = "SELECT * FROM ALUMNO";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        echo json_encode($resultado ? $resultado : []);
        break;

    // ==================== POST ====================
    case 'POST':
        $datosJSON = json_decode(file_get_contents("php://input"));

        if (!empty($datosJSON->dni_alumno) && !empty($datosJSON->nombres) && !empty($datosJSON->apellidos)) {

            $sql = "INSERT INTO ALUMNO (
                        DNI_ALUMNO, NOMBRES, APELLIDOS, FECHA_NACIMIENTO, EDAD,
                        GENERO, DIRECCION, CELULAR, CORREO, NOMBRE_APODERADO,
                        CELULAR_APODERADO, USERNAME, PASSWORD_HASH
                    ) VALUES (
                        :dni, :nombres, :apellidos, :fecha_nac, :edad,
                        :genero, :direccion, :celular, :correo, :nom_apoderado,
                        :cel_apoderado, :username, :password_hash
                    )";

            $stmt  = $pdo->prepare($sql);
            $exito = $stmt->execute([
                'dni'           => $datosJSON->dni_alumno,
                'nombres'       => $datosJSON->nombres,
                'apellidos'     => $datosJSON->apellidos,
                'fecha_nac'     => $datosJSON->fecha_nacimiento,
                'edad'          => $datosJSON->edad,
                'genero'        => $datosJSON->genero,
                'direccion'     => $datosJSON->direccion,
                'celular'       => $datosJSON->celular,
                'correo'        => $datosJSON->correo,
                'nom_apoderado' => $datosJSON->nombre_apoderado,
                'cel_apoderado' => $datosJSON->celular_apoderado,
                'username'      => $datosJSON->username,
                'password_hash' => password_hash($datosJSON->password, PASSWORD_BCRYPT)
            ]);

            if ($exito) {
                http_response_code(201);
                echo json_encode(["mensaje" => "Alumno creado con éxito."]);
            } else {
                http_response_code(503);
                echo json_encode(["mensaje" => "No se pudo crear el alumno."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["mensaje" => "Datos incompletos. Faltan campos requeridos."]);
        }
        break;

    // ==================== PUT ====================
    case 'PUT':
        $datosJSON = json_decode(file_get_contents("php://input"));

        if (!empty($datosJSON->id_alumno)) {

            $sql = "UPDATE ALUMNO 
                    SET DNI_ALUMNO = :dni, NOMBRES = :nombres, APELLIDOS = :apellidos,
                        FECHA_NACIMIENTO = :fecha_nac, EDAD = :edad, GENERO = :genero,
                        DIRECCION = :direccion, CELULAR = :celular, CORREO = :correo,
                        NOMBRE_APODERADO = :nom_apoderado, CELULAR_APODERADO = :cel_apoderado,
                        ESTADO = :estado
                    WHERE ID_ALUMNO = :id";

            $stmt  = $pdo->prepare($sql);
            $exito = $stmt->execute([
                'dni'           => $datosJSON->dni_alumno,
                'nombres'       => $datosJSON->nombres,
                'apellidos'     => $datosJSON->apellidos,
                'fecha_nac'     => $datosJSON->fecha_nacimiento,
                'edad'          => $datosJSON->edad,
                'genero'        => $datosJSON->genero,
                'direccion'     => $datosJSON->direccion,
                'celular'       => $datosJSON->celular,
                'correo'        => $datosJSON->correo,
                'nom_apoderado' => $datosJSON->nombre_apoderado,
                'cel_apoderado' => $datosJSON->celular_apoderado,
                'estado'        => $datosJSON->estado,
                'id'            => $datosJSON->id_alumno
            ]);

            if ($exito) {
                http_response_code(200);
                echo json_encode(["mensaje" => "Alumno actualizado correctamente."]);
            } else {
                http_response_code(503);
                echo json_encode(["mensaje" => "No se pudo actualizar el alumno."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["mensaje" => "Falta el ID del alumno a actualizar."]);
        }
        break;

    // ==================== DELETE ====================
    case 'DELETE':
        $datosJSON = json_decode(file_get_contents("php://input"));

        if (!empty($datosJSON->id_alumno)) {
            $sql   = "DELETE FROM ALUMNO WHERE ID_ALUMNO = :id";
            $stmt  = $pdo->prepare($sql);
            $exito = $stmt->execute(['id' => $datosJSON->id_alumno]);

            if ($exito) {
                http_response_code(200);
                echo json_encode(["mensaje" => "Alumno eliminado correctamente."]);
            } else {
                http_response_code(503);
                echo json_encode(["mensaje" => "No se pudo eliminar el alumno."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["mensaje" => "Falta el ID del alumno a eliminar."]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["mensaje" => "Método no soportado."]);
        break;
}
?>