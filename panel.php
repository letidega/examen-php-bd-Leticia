<?php

require_once 'conexion.php';

$consultaUsers = $conexion->prepare("SELECT * FROM usuarios");
$consultaUsers->execute();
$usuarios = $consultaUsers->fetchAll(PDO::FETCH_ASSOC);

// Gestión de imagen
if($_SERVER['REQUEST_METHOD'] == 'POST') {
$img = $_SERVER['imagen']['name'];
$tmp = $_SERVER['imagen']['tmp_name'];
$ruta = "./perfil/" . $img . "/";
move_uploaded_file($tmp,$ruta);
}


?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de usuario</title>
</head>
<body>

    <table>
    <th>Foto perfil</th>
    <th>ID</th>
    <th>Username</th>
    <th>Nombre completo</th>
    <th>Fecha nacimiento</th>
    <th>Condición/rol</th>

    <?php foreach ($usuarios as $usuario) { 
        // Gestión menor de edad
$fecha_nac = new DateTime($usuarios[0]['fecha_nac']);
$hoy = new DateTime();
$edad = $hoy->diff($fecha_nac)->y;
echo $edad;
 ?>
    
    <tr>
    <td></td>
    <td><?= $usuario['id'] ?></td>
    <td><?= $usuario['username'] ?></td>
    <td><?= $usuario['nombre'] ?> <?= $usuario['apellido'] ?></td>
    <td><?= $usuario['fecha_nac'] ?></td>
    <td><?= $usuario['es_admin'] ?></td>
    </tr>
    <?php } ?>
    </table>
</body>
</html>