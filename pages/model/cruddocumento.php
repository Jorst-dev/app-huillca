<?php
    class CRUDDocumento extends Conexion {
        public function Listar(){
            $arr = null;
            $cn = $this->Conectar();
            $sql = "select * from tb_documento";

            $sentencia = $cn->prepare($sql);
            $sentencia->execute();

            $arr = $sentencia->fetchAll(PDO::FETCH_OBJ);

            $cn = null;

            return $arr;
        }
    }