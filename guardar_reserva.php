<?php
// Configuración de la base de datos
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_de_datos = "reservas_db";

// Conectar a MySQL
$conn = new mysqli($host, $usuario, $contrasena, $base_de_datos);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Procesar datos del formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["name"]);
    $telefono = trim($_POST["phone"]);
    $servicio = $_POST["service"];
    $fecha = $_POST["date"];
    $hora = $_POST["time"];

    // Preparar la consulta
    $stmt = $conn->prepare("INSERT INTO reservas (nombre_completo, telefono, servicio, fecha, hora) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nombre, $telefono, $servicio, $fecha, $hora);

    if ($stmt->execute()) {
        echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'>";
        echo "<link rel='stylesheet' href='reserva.css'>";
        echo "<title>Reserva Confirmada</title></head><body>";
        echo "<div class='booking-container'>";
        echo "<h2>✅ Reserva Confirmada</h2>";
        echo "<p>Gracias, $nombre. Tu cita ha sido agendada para el $fecha a las $hora.</p>";
        echo "<a class='submit-btn' href='index.html'>Hacer otra reserva</a>";
        echo "</div></body></html>";
    } else {
        echo "Error al guardar la reserva: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Acceso inválido.";
}

$conn->close();
?>
