<?php include("includes/conexion.php"); ?>
<!DOCTYPE html>
<html>
<head><title>Libros</title></head>
<body>
<h2>Listado de Libros</h2>
<?php
$stmt = $conexion->query("SELECT * FROM libros");
$libros = $stmt->fetchAll();
echo "Total: ".count($libros);
foreach($libros as $l){
    echo "<p>".$l['titulo']."</p>";
}
?>
</body>
</html>
