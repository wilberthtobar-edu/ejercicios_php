<html>
<head>
    <title>Resultados</title>
</head>

<body>

<?php

$nombre = $_POST['nombre'];
$edad = $_POST['edad'];
$correo = $_POST['correo'];
$clave = $_POST['clave'];
$genero = $_POST['genero'];
$departamento = $_POST['departamento'];
$comentario = $_POST['comentario'];
$materia = $_POST['materia'];

echo "<h1>Datos del Estudiante</h1>";

echo "Nombre: ".$nombre."<br>";
echo "Edad: ".$edad."<br>";
echo "Correo: ".$correo."<br>";
echo "Contraseña: ".$clave."<br>";
echo "Genero: ".$genero."<br>";
echo "Departamento: ".$departamento."<br>";
echo "Comentario: ".$comentario."<br>";
echo "Materia favorita: ".$materia."<br>";

?>

</body>
</html>