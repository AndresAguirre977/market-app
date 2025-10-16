<?php
include '../config/database.php';
$conn = pg_connect($local_data_connection);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = isset($_POST['name']) ? trim($_POST['name']) : '';
    $abbrev = isset($_POST['abbrev']) ? trim($_POST['abbrev']) : '';
    $code   = isset($_POST['code']) ? trim($_POST['code']) : '';

    if ($name !== '' && $abbrev !== '' && $code !== '') {
        $query = "INSERT INTO countries (name, abbrev, code) VALUES ($1, $2, $3)";
        $result = pg_query_params($conn, $query, array($name, $abbrev, $code));

        if ($result) {
            echo "<script>alert(' País registrado correctamente'); window.location.href='Countries.php';</script>";
        } else {
            echo "<script>alert(' Error al registrar el país');</script>";
        }
    }
}


$countries = pg_query($conn, "SELECT * FROM countries ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar País</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        form {
            margin-bottom: 30px;
        }
        table {
            margin: 0 auto; /* CENTRAR TABLA */
            border-collapse: collapse;
            width: 60%;
        }
        th, td {
            padding: 10px;
            border: 1px solid #444;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Registrar País</h2>
    <form method="POST" action="">
        <label>Nombre:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Abreviatura:</label><br>
        <input type="text" name="abbrev" maxlength="10" required><br><br>

        <label>Código:</label><br>
        <input type="text" name="code" maxlength="10" required><br><br>

        <button type="submit">Guardar</button>
    </form>

    <hr>
    <h3>Lista de países registrados</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Abreviatura</th>
            <th>Código</th>
        </tr>
        <?php
        if ($countries && pg_num_rows($countries) > 0) {
            while ($row = pg_fetch_assoc($countries)) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['name']."</td>";
                echo "<td>".$row['abbrev']."</td>";
                echo "<td>".$row['code']."</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No hay países registrados</td></tr>";
        }
        ?>
    </table>
</body>
</html>
    }
    <?php

$local_host = "localhost";
$local_user = "postgres";
$local_password = "unicesmag"; // tu pass local
$local_dbname = "marketapp";
$local_port = "5432";

$local_data_connection = "
    host=$local_host
    user=$local_user
    password=$local_password
    dbname=$local_dbname
    port=$local_port
";


$supa_host = "aws-1-us-east-1.pooler.supabase.com";
$supa_user = "postgres.vlnerooludgfiokcaegt"; 
$supa_password = "andres2005"; 
$supa_dbname = "postgres";
$supa_port = "6543";

$supa_data_connection = "
    host=$supa_host
    user=$supa_user
    password=$supa_password
    dbname=$supa_dbname
    port=$supa_port
";
?>

