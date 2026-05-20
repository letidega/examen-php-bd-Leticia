<?php

session_start();

require_once 'conexion.php';

$consultaUsers = $conexion->prepare("SELECT * FROM usuarios");
$consultaUsers->execute();
$usuarios = $consultaUsers->fetchAll(PDO::FETCH_ASSOC);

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

    <?php foreach ($usuarios as $usuario) { ?>
    
    <tr>
    <td> 
        <!-- Gestión de imagen -->
            <?= "<img src=" . $img = "./perfil/" . $usuario['id'] . ".png </img>"; ?>
    </td>
    <td><?= $usuario['id'] ?></td>
    <td><?= $usuario['username'] ?></td>
    <td><?= $usuario['nombre'] ?> <?= $usuario['apellido'] ?></td>
    <td><?= $usuario['fecha_nac'] ?></td>
    <td><?php if($usuario['es_admin'] === 0){
            echo "User ";
        } else{
            echo "Admin";
        }
        // Gestión menor de edad
            $fecha_nac = new DateTime($usuario['fecha_nac']);
            $hoy = new DateTime();
            $edad = $hoy->diff($fecha_nac)->y;
            if($edad < 18){
                echo "Menor de edad";
            }

    ?> </td>
    </tr>
    <?php } ?>
    </table>
</body>
</html>