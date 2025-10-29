<?php
    class CRUDPresentacion extends Conexion {
        public function Listar(){
            $arr = null;
            $cn = $this->Conectar();
            $sql = "select * from tb_presentacion";

            $sentencia = $cn->prepare($sql);
            $sentencia->execute();

            $arr = $sentencia->fetchAll(PDO::FETCH_OBJ);

            $cn = null;

            return $arr;
        }
    }