<?php


    $id = $_GET["id"];

    //print $id;
    require_once("claseConexion.php");

    $pdo = Conectar::conexion();

    $cadsql="select * from contacto where id=$id";
    $comando = $pdo->query($cadsql);

    $resultados = $comando->fetchAll(PDO::FETCH_ASSOC);

    //......
    if ($_SERVER["REQUEST_METHOD"] == "POST")
    {   
        //-----
        $nombre   = $_POST["txtnombre"];
        $apellido = $_POST["txtapellido"];
        $correo   = $_POST["txtcorreo"];
        $telefono = $_POST["txttelefono"];
        $estado   = $_POST["cboestado"];
        $fecha    = $_POST["txtfechanac"];
        $mensaje    = $_POST["txtmensaje"];
        $tarjeta = isset($_POST["chktarjeta"])?"Con tarjeta":"Sin tarjeta";
    
        $cadenasql="CALL pa_editar(:id, :nom, :ape, :correo, :tel, :ec, :fecha, :forma, :msg)";
    
        $preparar  =  $pdo -> prepare($cadenasql);
        $preparar -> execute([
                ":id" => $id,
                ":nom" => $nombre,
                ":ape" => $apellido,
                ":correo" => $correo,
                ":tel" => $telefono,
                ":ec" => $estado,
                ":fecha" => $fecha,
                ":forma" => $tarjeta,
                ":msg" => $mensaje

            ]);

                header("Location: consultarRegistros.php?msg=Registro actualizado correctamente");
                exit;


    }

?>

<form name="frmcontacto" id="frmcontacto" class="col-md-9 m-auto" method="post" role="form">

    
    <?php foreach($resultados as $fila): ?>
        <input type="text" class="form-control" 
        name="txtnombre" id="txtnombre" value= <?=$fila['nombre']; ?>>
        <br>

        Apellido: <input type="text" class="form-control" 
        name="txtapellido" id="txtapellido" value= <?=$fila['apellido']; ?>><br>
           
        Correo: <input type="text" class="form-control" 
        name="txtcorreo" id="txtcorreo" value= <?=$fila['correo']; ?>><br>

        Telefono: <input type="text" class="form-control" 
        name="txttelefono" id="txttelefono" value= <?=$fila['telefono']; ?>><br>
        
        Estado Civil:
        <select name="cboestado">
            <option <?=($fila['estadocivil']=='Soltero')?"selected":""; ?>>Soltero</option>
            <option <?=($fila['estadocivil']=='Casado')?"selected":""; ?>>Casado</option>
            <option <?=($fila['estadocivil']=='Viudo')?"selected":""; ?>>Viudo</option>
            <option <?=($fila['estadocivil']=='Divorciado')?"selected":""; ?>>Divorciado</option>
        </select><br>
        
        Fecha de nacimiento: <input type="date" class="form-control" 
        name="txtfechanac" id="txtfechanac" value= <?=$fila['fechanac']; ?>><br>
        
        <input type="checkbox" name="chktarjeta" id="chktarjeta"
        <?=($fila['formacompra']=="Con tarjeta")?"checked":""; ?>> Pago con tarjeta
        <br>

        Mensaje
        <textarea name="txtmensaje" id="txtmensaje"><?=$fila['mensaje'];?></textarea>


        <?php endforeach; ?>

        <input type="submit" value="Actualizar">*/
    </form>