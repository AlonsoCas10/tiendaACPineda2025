<?php

class Conectar
{
    public static function conexion()
    {
        $servidor="localhost";
        $bd="bdtienda2025";
        $usuario="root";
        $clave="";

        try{

            $pdo= new PDO("mysql:host=$servidor;dbname=$bd",$usuario,$clave);

            return $pdo;

        }catch(PDOException $e)
        {
            die("Error:" .$e->getMessage());
        }
    }

}

?>