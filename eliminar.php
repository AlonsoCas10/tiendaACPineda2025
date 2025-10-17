<?php

    $id = $_GET["id"]; // obtener el id desde la URL
    
    //print $id;
    require_once("claseConexion.php");

    $pdo = Conectar::conexion();

        $cadenasql = "CALL pa_eliminar(:id)";

        $preparar = $pdo->prepare($cadenasql);

        $preparar->bindParam(":id", $id, PDO::PARAM_INT);

        $preparar->execute();

        header("Location: consultarRegistros.php?msg=Registro eliminado correctamente");
        exit;
?>
