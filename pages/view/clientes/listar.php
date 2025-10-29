<!DOCTYPE html>
<html lang="es">
    <?php
        $ruta = "../../../";
        $titulo = "Listar Clientes";
        include("../../includes/cabecera.php");
    ?>
<body>
    <?php
        include("../../includes/menu.php");
        include("../../includes/cargar_clases.php");

        $crud_cli = new CRUDCliente();
        $rs_cli = $crud_cli->Listar();
            
    

    ?>
    <div class="container mt-3">
        <header>
            <h1><?=$titulo?></h1>
            <hr />
        </header>
        <section>
            <article>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-12">
                        <table class="table table-striped table-bordered text-center" style="width: 100%;">
                            <tr>
                                <th>Número</th>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Correo</th>
                                <th>Telefono</th>
                                <th>Tipo de documento</th>
                                <th>Número de documento</th>
                                <th colspan="3">Acciones</th>
                            </tr>
                            <?php
                                if ($rs_cli && count($rs_cli) > 0) {
                                    $nr = 0;    
                                    foreach ($rs_cli as $cli){
                                        $nr++;
                            ?>
                            <tr class="reg_cliente">
                                <td><?=$nr?></td>
                                <td class="cod_cli"><?=$cli->codigo_cliente?></td>
                                <td class="cli"><?=$cli->nombre_cliente?></td>
                                <td><?=$cli->apellido_cliente?></td>
                                <td><?=$cli->correo?></td>
                                <td><?=$cli->telefono?></td>
                                <td><?=$cli->tipo_documento?></td>
                                <td><?=$cli->nro_documento?></td>

                                <td>
                                    <a href="#" class="btn_mostrar btn btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                                <td>
                                    <a href="#" class="btn_editar btn btn-outline-success">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                                <td>
                                    <a href="#" class="btn_eliminar btn btn-outline-danger">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>

                            </tr>
                            <?php
                                    }
                                } else {
                                    if (!empty($codigo)) {
                                        $mensaje = "No se encontró ningún producto con el código: <strong>" . htmlspecialchars($codigo) . "</strong>";
                                    } elseif (!empty($nombre)) {
                                        $mensaje = "No existen productos que coincidan con: <strong>" . htmlspecialchars($nombre) . "</strong>";
                                    } else {
                                        $mensaje = "No existen registros de productos en el sistema.";
                                    }
                            ?>
                            <tr>
                                <td colspan="8" class="text-center text-danger fw-bold">
                                    <?= $mensaje ?>
                                </td>
                            </tr>
                            <?php
                                }
                            ?>
                        </table>
                    </div>
                </div>
            </article>
        </section>
    </div>
</body>
    <?php
        include("../../includes/footer.php")
    ?>
</html>