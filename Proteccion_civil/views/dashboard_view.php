<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel - Protección Civil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">
    <div class="container">
        <div class="header-flex">
            <h2 style="text-align: left;">Bienvenido, <?php echo $nombre_completo; ?> (<?php echo $rol; ?>)</h2>
            <a href="dashboard.php?logout=true" class="btn btn-rojo">Cerrar Sesión</a>
        </div>

        <hr>

        <h3>Mis Solicitudes de Constancias</h3>
        
        <form method="POST" action="dashboard.php">
            <button type="submit" name="solicitar" class="btn-crear">➕ Solicitar Nueva Constancia</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha Solicitud</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($constancias as $fila): ?>
                    <tr>
                        <td><?php echo $fila['id_constancia']; ?></td>
                        <td><?php echo $fila['fecha_solicitud']; ?></td>
                        <td><?php echo $fila['estado']; ?></td>
                        <td>
                            <a href='dashboard.php?eliminar=<?php echo $fila['id_constancia']; ?>' class='btn btn-rojo'>Eliminar</a>
                            
                            <?php if ($rol == 'RRHH' && $fila['estado'] == 'Pendiente'): ?>
                                <a href='dashboard.php?aprobar=<?php echo $fila['id_constancia']; ?>' class='btn btn-azul'>Aprobar</a>
                            <?php endif; ?>
                            
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>