<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignaturas FP</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding: 20px; background-color: #f0f8ff; }
        table { margin: 0 auto; border-collapse: collapse; width: 70%; background: white; }
        th, td { border: 1px solid #ddd; padding: 12px; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Asignaturas DAW / DAM</h1>
    <table>
        <tr>
            <th>Asignatura</th>
            <th>Curso</th>
            <th>Horas Totales</th>
        </tr>
        <?php
        // Conexión usando variables de entorno
        $host = 'db'; 
        $user = getenv('DB_USER');
        $pass = getenv('DB_PASSWORD');
        $db_name = getenv('DB_NAME');

        $conn = new mysqli($host, $user, $pass, $db_name);

        if ($conn->connect_error) {
            die("<tr><td colspan='3'>Error de conexión: " . $conn->connect_error . "</td></tr>");
        }

        $sql = "SELECT * FROM asignaturas";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["nombre"] . "</td>
                        <td>" . $row["curso"] . "</td>
                        <td>" . $row["horas"] . "h</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No hay asignaturas registradas</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</body>
</html>
