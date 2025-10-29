<?php
    class Conexion {
        private $usuario = "root";
        private $password = "";
        private $servidor = "localhost";
        private $bd = "bd_venta_ds501";

        public function Conectar (){
            try {
                $cnx = new PDO("mysql:host=$this->servidor; dbname=$this->bd;", $this->usuario, $this->password);

                $cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                //echo "Conexion realizada con exito de manera exitosa y todo bien";
                return $cnx;
            } catch (PDOException $ex){
                echo "Hay errores: ".$ex->getMessage();
            }
        }
    }

    //$conexion = new Conexion();
    //$conexion->Conectar();