<?php

include "../model/conexion.php";
include "../model/crudcliente.php";

if ($_POST && isset($_POST['btn_registrar_cli'])) {
    
    $crudcliente = new CRUDCliente();
    
    
    $codigo_cliente = $_POST["txt_codcli"];
    $nombre_cliente = $_POST["txt_nombre"];
    $apellido_cliente = $_POST["txt_apellido"];
    $correo = $_POST["txt_correo"];
    $telefono = $_POST["txt_telefono"];
    $tipo_documento = $_POST["cbo_documento"];
    $nro_documento = $_POST["txt_nrodoc"];
    
    
    $resultado = $crudcliente->RegistrarCliente(
        $codigo_cliente, 
        $nombre_cliente, 
        $apellido_cliente, 
        $correo, 
        $telefono, 
        $tipo_documento, 
        $nro_documento
    );
    
    if ($resultado) {
        header("location: ../view/clientes/listar.php?success=1");
    } else {
        header("location: ../view/clientes/registrar.php?error=1");
    }
    exit();
    
} else {
    header("location: ../view/clientes/registrar.php");
    exit();
}
?>