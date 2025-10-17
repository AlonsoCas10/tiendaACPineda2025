<?php
    $nombre   = $_POST["txtnombre"];
    $apellido = $_POST["txtapellido"];
    $correo   = $_POST["txtcorreo"];
    $telefono = $_POST["txttelefono"];
    $estado   = $_POST["cbestado"];
    $fecha    = $_POST["txtfechanac"];
    $mensaje    = $_POST["txtmensaje"];
    $tarjeta = $_POST["chktarjeta"];

    print "<b>Nombre:</b> $nombre <br>";
    print "<b>Apellido:</b> $apellido <br>";
    print "<b>Correo:</b> $correo <br>";
    print "<b>Teléfono:</b> $telefono <br>";
    print "<b>Estado Civil:</b> $estado <br>";
    print "<b>Fecha de Nacimiento:</b> $fecha <br>";
   
    print "<b>Mensaje:</b> $mensaje <br>";
    
    if($tarjeta=='on')
    {
        $tarjeta="Con Tarjeta";
    }
    else
    {
        $tarjeta="Sin Tarjeta";
    }

    print "<b>Pago con tarjeta?:</b> $tarjeta <br><br>";

    require_once("claseConexion.php");

    $pdo = Conectar::conexion();

    //Llamar al PA para insertar
    $comando = $pdo ->prepare("CALL pa_insertar(:nom,:ape,:correo,:tel,:ec,:fecha,:forma,:msg)");

    $comando->execute([
        ":nom" => $nombre,
        ":ape" => $apellido,
        ":correo" => $correo,
        ":tel" => $telefono,
        ":ec" => $estado,
        ":fecha" => $fecha,
        ":forma" => $tarjeta,
        ":msg" => $mensaje
    ]);

    //print "Registro insertado Ok";
    //redicionamos a otra pagina web
    header("Location: consultarRegistros.php?msg=Registro insertardo correctamente");
?>


<a href="consultarRegistros.php"> Consultar Registros </a>