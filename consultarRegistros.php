<?php
    
    require_once("claseConexion.php");

    $pdo = Conectar::conexion();

    $cadsql="select * from contacto";
    $comando = $pdo->query($cadsql);

    $resultados = $comando->fetchAll(PDO::FETCH_ASSOC);

?>

<html>
<head>
    <title>Listar Contactos</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class = "container mt-4">

    <h2 class = "mb-3">Lista de Contactos</h2>

    <?php
        if(isset($_GET['msg'])):?>

        <div class="alert alert-souces">
            <?= htmlspecialchars($_GET['msg']) ?>
        </div>
    <?php endif; ?>

<table class="table table=bordered table-striped table=hover" id="tablacontacto">
    <thead class="table-dark">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Correo</th>
        <th>Telefono</th>
        <th>Estado Civil</th>
        <th>Fecha Nac.</th>
        <th>Forma de Compra</th>
        <th>Mensaje</th>
        <th>Acciones</th>
    </tr>
</thead>
 <tbody>
    <?php foreach($resultados as $fila): ?>
        <tr>
            <td> <?=$fila['id']; ?> </td>
            <td> <?=$fila['nombre']; ?> </td>
            <td> <?=$fila['apellido']; ?> </td>
            <td> <?=$fila['correo']; ?> </td>
            <td> <?=$fila['telefono']; ?> </td>
            <td> <?=$fila['estadocivil']; ?> </td>
            <td> <?=$fila['fechanac']; ?> </td>
            <td> <?=$fila['formacompra']; ?> </td>
            <td> <?=$fila['mensaje']; ?> </td>
            <td>
                <a href="editar.php?id=<?= $fila['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="eliminar.php?id=<?= $fila['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
                    onclick="return confirm"
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

    </body>
</html>