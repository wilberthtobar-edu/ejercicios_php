<html>
<head>
<title>Resultado</title>
</head>

<body>

<?php

$nombre = $_POST['nombre'];
$hamburguesa = $_POST['hamburguesa'];
$bebida = $_POST['bebida'];
$direccion = $_POST['direccion'];
$ing_extra = $_POST['ing_extra'];

$total = $hamburguesa + $bebida;

echo "<h1>Resumen del Pedido</h1>";

echo "Cliente: ".$nombre."<br>";
echo "Direccion: ".$direccion."<br>";

echo "Ingrediente extra: ".$ing_extra."<br>";

echo "<br>Total a pagar: $".$total;

?>

</body>
</html>