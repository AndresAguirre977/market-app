<?php
include '../config/database.php';

$conn = pg_connect($supa_data_connection);

if ($conn) {
    echo "✅ Conectado a Supabase<br>";
    $res = pg_query($conn, "SELECT * FROM countries");
    if ($res) {
        echo "✅ Tabla countries encontrada";
    } else {
        echo "❌ No se encontró la tabla countries";
    }
} else {
    echo "❌ Error al conectar a Supabase";
}
?>
