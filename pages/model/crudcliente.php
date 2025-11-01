<?php
    class CRUDCliente extends Conexion {
        public function Listar(){
            $arr = null;
            $cn = $this->Conectar();
            $sql = "call sp_listar_clientes";

            $sentencia = $cn->prepare($sql);
            $sentencia->execute();

            $arr = $sentencia->fetchAll(PDO::FETCH_OBJ);

            $cn = null;

            return $arr;
        }

        public function BuscarPorCodigo($cod_cli) {
            $arr = null;
            $cn = $this->Conectar();
            $sql = "call sp_buscar_por_codigo(:cod_cli);";

            $sentencia = $cn->prepare($sql);
            $sentencia->bindParam(":cod_cli", $cod_cli, PDO::PARAM_STR, 10);
            $sentencia->execute();

            $nr = $sentencia->rowCount();

            if ($nr > 0) {
                
                $arr = $sentencia->fetch(PDO::FETCH_OBJ);

            }

            $cn = null;

            return $arr;
        }



        /*public function FiltrarPorNombre($p_nombre) {
            $arr = null;
            $cn = $this->Conectar();
            $sql = "call sp_filtrar_por_nombre(:p_nombre);";

            $sentencia = $cn->prepare($sql);
            $sentencia->bindParam(":p_nombre", $p_nombre, PDO::PARAM_STR, 40);
            $sentencia->execute();

            $arr = $sentencia->fetchAll(PDO::FETCH_OBJ);
            $cn = null;

            return $arr;
        }
            */

            public function MostrarClientePorCodigo($cod_cli) {
            $arr = null;
            $cn = $this->Conectar();
            $sql = "call sp_mostrar_cliente_por_codigo(:cod_cli);";
            
            $sentencia = $cn->prepare($sql);
            $sentencia->bindParam(":cod_cli", $cod_cli, PDO::PARAM_STR, 10); 
            $sentencia->execute();
            
            $nr = $sentencia->rowCount();

            if ($nr > 0) {
                $arr = $sentencia->fetch(PDO::FETCH_OBJ);
            }

            $cn = null;

            return $arr;
        }

        public function ConsultarClientePorCodigo($cod_cli) {
            $arr = null;
            $cn = $this->Conectar();
            $sql = "call sp_mostrar_por_codigo(:cod_cli);";
            
            $sentencia = $cn->prepare($sql);
            $sentencia->bindParam("cod_cli", $cod_cli, PDO::PARAM_STR, 10);
            $sentencia->execute();
            
            $nr = $sentencia->rowCount();

            if ($nr > 0) {
                $arr = $sentencia->fetch(PDO::FETCH_OBJ);
            }

            $cn = null;

            echo json_encode($arr);

        }


        
        public function RegistrarCliente($codigo, $nombre, $apellido, $correo, $telefono, $tipo_doc, $nro_doc) {
    try {
        $cn = $this->Conectar();
        
        
        $sql = "CALL sp_insertar_cliente(:codigo, :nombre, :apellido, :correo, :telefono, :tipo_doc, :nro_doc)";
        
        $sentencia = $cn->prepare($sql);
        $sentencia->bindParam(":codigo", $codigo);
        $sentencia->bindParam(":nombre", $nombre);
        $sentencia->bindParam(":apellido", $apellido);
        $sentencia->bindParam(":correo", $correo);
        $sentencia->bindParam(":telefono", $telefono);
        $sentencia->bindParam(":tipo_doc", $tipo_doc);
        $sentencia->bindParam(":nro_doc", $nro_doc);
        
        $resultado = $sentencia->execute();
        $cn = null;
        
        return $resultado;
        
    } catch (PDOException $e) {
        echo "Error al registrar cliente: " . $e->getMessage();
        return false;
    }
}
    }