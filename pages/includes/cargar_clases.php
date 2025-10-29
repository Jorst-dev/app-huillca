<?php
    spl_autoload_register("CargarClases");

    function CargarClases($clase){
        $ruta = "../../model/";

        $archivo = $ruta.$clase.".php";

        include_once("$archivo");
    }