<?php
include("includes/conexion.php");

$sql = "INSERT INTO contacto (correo,nombre,asunto,comentario)
VALUES (:correo,:nombre,:asunto,:comentario)";

$stmt = $conexion->prepare($sql);
$stmt->execute([
':correo'=>$_POST['correo'],
':nombre'=>$_POST['nombre'],
':asunto'=>$_POST['asunto'],
':comentario'=>$_POST['comentario']
]);

echo "Mensaje guardado";
?>
