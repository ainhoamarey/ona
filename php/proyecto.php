<?php
// Mostrar errores de PHP
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Establecer la conexión con la base de datos
$link = mysqli_connect("localhost", "root", "", "ainhoa") or die('No se pudo conectar: ' . mysqli_connect_error());

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger y validar los datos del formulario
    $nombre = isset($_POST["nombre"]) ? mysqli_real_escape_string($link, $_POST["nombre"]) : '';
    $correo = isset($_POST["correo"]) ? mysqli_real_escape_string($link, $_POST["correo"]) : '';
    $telefono = isset($_POST["telefono"]) ? mysqli_real_escape_string($link, $_POST["telefono"]) : '';
    $comentario = isset($_POST["comentario"]) ? mysqli_real_escape_string($link, $_POST["comentario"]) : '';

    // Validar que los campos no estén vacíos
    if (empty($nombre) || empty($correo) || empty($comentario)) {
        echo "Por favor, rellena todos los campos obligatorios del formulario.";
        exit;
    }

    // Validar el formato del correo electrónico
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo "El correo electrónico no es válido.";
        exit;
    }

    // Validar el formato del teléfono si se proporciona
    if (!empty($telefono) && !preg_match("/^[6789]\d{8}$/", $telefono)) {
        echo "El número de teléfono no es válido.";
        exit;
    }

    // Consulta SQL para insertar los datos en la tabla 'formulario_contacto'
    $consulta = "INSERT INTO formulario_contacto (nombre, correo, telefono, comentario) 
                VALUES ('$nombre', '$correo', '$telefono', '$comentario')";

    // Ejecutar la consulta y almacenar el resultado
    $resultado = mysqli_query($link, $consulta);

    // Verificar si la inserción fue exitosa y mostrar un mensaje correspondiente
    if ($resultado) {
        echo "¡Gracias! Hemos recibido sus datos.\n";
    } else {
        echo "<h3>Error al insertar en la tabla: " . mysqli_error($link) . "</h3>";
    }

    // Cerrar la conexión a la base de datos
    mysqli_close($link);
}
?>
