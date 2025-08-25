<?php
// Establecer la conexión con la base de datos
$link = mysqli_connect("localhost", "root", "", "ainhoa") or die('No se pudo conectar: ' . mysqli_connect_error());

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger los datos del formulario
    $nombre = $_POST["nombre"];
    $telefono = $_POST["telefono"];
    $calle = $_POST["calle"];
    $localidad = $_POST["localidad"];
    $provincia = $_POST["provincia"];
    $codigo_postal = $_POST["codigo_postal"];
    $total_compra = $_POST["total_compra"];
    $fecha = $_POST["fecha"];



    // Validar los datos
    if (empty($nombre)  || empty($telefono) || empty($calle) || empty($localidad) || empty($provincia) || empty($codigo_postal) || empty($total_compra)) {
        echo "Por favor, rellena todos los campos del formulario.";
        exit;
    }

    if (!preg_match("/[678]\d{8}/", $telefono)) {
        echo "El número de teléfono no es válido.";
        exit;
    }

    if (!preg_match("/\d{5}/", $codigo_postal)) {
        echo "El código postal no es válido.";
        exit;
    }

    if (!is_numeric($total_compra) || $total_compra <= 0) {
        echo "El total de la compra no es válido.";
        exit;
    }

    // Escapar caracteres especiales en las entradas para prevenir inyecciones SQL
    $nombre = mysqli_real_escape_string($link, $nombre);
    $telefono = mysqli_real_escape_string($link, $telefono);
    $calle = mysqli_real_escape_string($link, $calle);
    $localidad = mysqli_real_escape_string($link, $localidad);
    $provincia = mysqli_real_escape_string($link, $provincia);
    $codigo_postal = mysqli_real_escape_string($link, $codigo_postal);
    $total_compra = mysqli_real_escape_string($link, $total_compra);
    $fecha = mysqli_real_escape_string($link, $fecha);


    // Este es un lugar reservado para el procesamiento real del pago.
    echo "Pago procesado correctamente.<br>";

    // Guardar los datos en la base de datos
$consulta = "INSERT INTO formulario_pago (nombre, telefono, calle, localidad, provincia, codigo_postal, total_compra, fecha) 
VALUES ('$nombre', '$telefono', '$calle', '$localidad', '$provincia', '$codigo_postal', '$total_compra', '$fecha')";

$resultado = mysqli_query($link, $consulta);

// Verificar si la inserción fue exitosa y mostrar un mensaje correspondiente
if ($resultado) {
echo "Datos guardados correctamente.";
} else {
echo "Error al guardar los datos: " . mysqli_error($link);
}
;

    // Verificar si la inserción fue exitosa y mostrar un mensaje correspondiente
    if ($resultado) {
        echo "Datos guardados correctamente.";
    } else {
        echo "Error al guardar los datos: " . mysqli_error($link);
    }

    // Cerrar la conexión a la base de datos
    mysqli_close($link);
}
?>