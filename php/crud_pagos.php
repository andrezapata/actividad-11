<?php
header('Content-Type: application/json');
error_reporting(0);

try {
    $pdo = new PDO("mysql:host=localhost;dbname=MATRICULA;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $opcion = $_POST['opcion'] ?? '';

    switch ($opcion) {

        case '1': // INSERTAR PAGO
            if (empty($_POST['ID_ALUMNO']) || empty($_POST['MONTO']) || 
                empty($_POST['CONCEPTO']) || empty($_POST['METODO_PAGO'])) {
                echo json_encode(["exito" => false, "error" => "Faltan datos obligatorios"]);
                break;
            }
            $sql = "INSERT INTO PAGO (ID_ALUMNO, MONTO, CONCEPTO, METODO_PAGO) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $_POST['ID_ALUMNO'],
                $_POST['MONTO'],
                $_POST['CONCEPTO'],
                $_POST['METODO_PAGO']
            ]);
            echo json_encode(["exito" => true]);
            break;

        case '2': // LISTAR PAGOS
            $sql = "SELECT P.ID_PAGO, 
                           CONCAT(A.NOMBRES, ' ', A.APELLIDOS) AS ALUMNO, 
                           P.MONTO, 
                           P.CONCEPTO, 
                           P.METODO_PAGO, 
                           P.FECHA_PAGO,
                           P.ESTADO_PAGO
                    FROM PAGO P 
                    INNER JOIN ALUMNO A ON P.ID_ALUMNO = A.ID_ALUMNO 
                    ORDER BY P.ID_PAGO DESC";
            $stmt = $pdo->query($sql);
            $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($datos);
            break;

        case '3': // ELIMINAR PAGO
            if (empty($_POST['ID_PAGO'])) {
                echo json_encode(["exito" => false, "error" => "ID de pago no enviado"]);
                break;
            }
            $stmt = $pdo->prepare("DELETE FROM PAGO WHERE ID_PAGO = ?");
            $stmt->execute([$_POST['ID_PAGO']]);
            echo json_encode(["exito" => true]);
            break;

        case '4': // LISTAR ALUMNOS (para el select del modal)
            $sql = "SELECT ID_ALUMNO, NOMBRES, APELLIDOS 
                    FROM ALUMNO 
                    ORDER BY APELLIDOS ASC";
            $stmt = $pdo->query($sql);
            $alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($alumnos);
            break;

        default:
            echo json_encode(["exito" => false, "error" => "Opción no válida"]);
            break;
    }

} catch (Exception $e) {
    echo json_encode(["exito" => false, "error" => $e->getMessage()]);
}
?>