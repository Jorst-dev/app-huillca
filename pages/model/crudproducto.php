<?php
    class CRUDProducto extends Conexion {
        public function Listar(){
            $arr = null;
            $cn = $this->Conectar();
            $sql = "call sp_listar_producto()";

            $sentencia = $cn->prepare($sql);
            $sentencia->execute();

            $arr = $sentencia->fetchAll(PDO::FETCH_OBJ);

            $cn = null;

            return $arr;
        }

        public function BuscarPorCodigo($cod_pro) {
            $arr = null;
            $cn = $this->Conectar();
            $sql = "call sp_buscar_por_codigo(:cod_pro);";

            $sentencia = $cn->prepare($sql);
            $sentencia->bindParam(":cod_pro", $cod_pro, PDO::PARAM_STR, 10);
            $sentencia->execute();

            $nr = $sentencia->rowCount();

            if ($nr > 0) {
                
                $arr = $sentencia->fetch(PDO::FETCH_OBJ);

            }

            $cn = null;

            return $arr;
        }

        public function FiltrarPorNombre($p_nombre) {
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

        public function MostrarProductoPorCodigo($cod_prod) {
            $arr = null;
            $cn = $this->Conectar();
            $sql = "call sp_mostrar_producto_por_codigo(:cod_prod);";
            
            $sentencia = $cn->prepare($sql);
            $sentencia->bindParam(":cod_prod", $cod_prod, PDO::PARAM_STR, 10);
            $sentencia->execute();
            
            $nr = $sentencia->rowCount();

            if ($nr > 0) {
                $arr = $sentencia->fetch(PDO::FETCH_OBJ);
            }

            $cn = null;

            return $arr;

        }

        public function ConsultarProductoPorCodigo($cod_prod) {
            $arr = null;
            $cn = $this->Conectar();
            $sql = "call sp_mostrar_por_codigo(:cod_prod);";
            
            $sentencia = $cn->prepare($sql);
            $sentencia->bindParam("cod_prod", $cod_prod, PDO::PARAM_STR, 10);
            $sentencia->execute();
            
            $nr = $sentencia->rowCount();

            if ($nr > 0) {
                $arr = $sentencia->fetch(PDO::FETCH_OBJ);
            }

            $cn = null;

            echo json_encode($arr);

        }


            public function RegistrarProducto($codigo, $producto, $costo, $ganancia, $stock, $categoria, $presentacion) {
        try {
            $cn = $this->Conectar();
            
            
            $sql = "CALL sp_insertar_producto(:codigo, :producto, :costo, :ganancia, :stock, :categoria, :presentacion)";
            
            $sentencia = $cn->prepare($sql);
            $sentencia->bindParam(":codigo", $codigo);
            $sentencia->bindParam(":producto", $producto);
            $sentencia->bindParam(":costo", $costo);
            $sentencia->bindParam(":ganancia", $ganancia);
            $sentencia->bindParam(":stock", $stock);
            $sentencia->bindParam(":categoria", $categoria);
            $sentencia->bindParam(":presentacion", $presentacion);
            
            $resultado = $sentencia->execute();
            $cn = null;
            
            return $resultado;
            
        } catch (PDOException $e) {
            echo "Error al registrar producto: " . $e->getMessage();
            return false;
        }
    }
}
