<?php include("includes/conexion.php"); ?>
<!DOCTYPE html>
<html>
<head><title>Autores</title></head>
<body>
<h2>Listado de Autores</h2>
<?php
$stmt = $conexion->query("SELECT * FROM autores");
foreach($stmt as $a){
    echo "<p>".$a['nombre']."</p>";
}
?>
</body>
</html>
