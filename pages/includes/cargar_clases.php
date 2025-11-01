<?php
spl_autoload_register("CargarClases");

function CargarClases($clase){
    $ruta = "../../model/";
    $archivo = $ruta . $clase . ".php";
    
    echo "<!-- DEBUG: Buscando archivo: $archivo -->";
    
    if (file_exists($archivo)) {
        include_once($archivo);
        echo "<!-- DEBUG: Archivo cargado: $archivo -->";
    } else {
        echo "<!-- DEBUG: Archivo NO existe: $archivo -->";
        // Intentar con minúsculas
        $archivo_min = $ruta . strtolower($clase) . ".php";
        if (file_exists($archivo_min)) {
            include_once($archivo_min);
            echo "<!-- DEBUG: Archivo cargado (minúsculas): $archivo_min -->";
        } else {
            throw new Exception("No se pudo cargar la clase: $clase. Buscó en: $archivo y $archivo_min");
        }
    }
}
?>