<?php

include "../model/conexion.php";
include "../model/crudproducto.php";

if ($_POST && isset($_POST['btn_registrar_pro'])) {
    
    $crudproducto = new CRUDProducto();
    
    $codigo = $_POST["txt_codpro"];
    $producto = $_POST["txt_producto"];
    $costo = $_POST["txt_costo"];
    $ganancia = $_POST["txt_ganancia"];
    $stock = $_POST["txt_stock"];
    $categoria = $_POST["cbo_categoria"];
    $presentacion = $_POST["cbo_presentacion"];
    
    
    $resultado = $crudproducto->RegistrarProducto(
        $codigo,
        $producto,
        $costo,
        $ganancia,
        $stock,
        $categoria,
        $presentacion
    );
    
    
    if ($resultado) {
        header("location: ../view/productos/listar.php?success=1");
    } else {
        header("location: ../view/productos/registrar.php?error=1");
    }
    exit();
    
} else {
    header("location: ../view/productos/registrar.php");
    exit();
}
?>