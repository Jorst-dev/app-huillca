<?php
    include "../includes/cargar_clases.php";

    $crudproducto = new CRUDProducto();

    if (isset($_POST["p_nombre"])) {
        $p_nombre = $_POST["p_nombre"];

        $crudproducto->FiltrarPorNombre($p_nombre);
    }


    include "../includes/cargar_clases.php";

    $crudcliente = new CRUDCliente();

    if (isset($_POST["p_nombre"])) {
        $p_nombre = $_POST["p_nombre"];

        $crudproducto->FiltrarPorNombre($p_nombre);
    }