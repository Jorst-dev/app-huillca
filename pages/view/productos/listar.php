<!DOCTYPE html>
<html lang="es">
    <?php
        $ruta = "../../../";
        $titulo = "Listar Productos";
        include("../../includes/cabecera.php");
    ?>
<body>
    <?php
        include("../../includes/menu.php");
        include("../../includes/cargar_clases.php");

        $crud_pro = new CRUDProducto();       
        $rs_pro = $crud_pro->Listar();  // ← CORREGIDO: $rs_cli → $rs_pro
    ?>
    
    <div class="container mt-3">
        <header>
            <h1><?=$titulo?></h1>
            <hr />
        </header>

        <nav>
            <div class="btn-group col-md-5">
                <a href="registrar.php" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-plus-circle"></i> Registrar
                </a>
                <a href="consultar.php" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-search"></i> Consultar
                </a>
                <a href="filtrar.php" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-filter"></i> Filtrar
                </a>
            </div>
        </nav>
        <br>

        <section>
            <article>
                <div class="row justify-content-center">
                    <div class="col-md-12">  <!-- ← Cambiado de 10 a 12 -->
                        <table class="table table-striped table-bordered text-center" style="width: 100%;">
                            <tr>
                                <th>Número</th>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Costo</th>  <!-- ← CORREGIDO: "Costoss" → "Costo" -->
                                <th>Ganancia</th>
                                <th>Stock</th>
                                <th>Categoría</th>
                                <th>Presentación</th>
                                <th colspan="3">Acciones</th>
                            </tr>
                            <?php
                                if ($rs_pro && count($rs_pro) > 0) {
                                    $nr = 0;    
                                    foreach ($rs_pro as $pro){
                                        $nr++;
                            ?>
                            <tr class="reg_producto">
                                <td><?=$nr?></td>
                                <td class="cod_prod"><?=$pro->codigo_producto?></td>
                                <td class="prod"><?=$pro->producto?></td>
                                <td><?=$pro->costo?></td>
                                <td><?=$pro->ganancia?></td>
                                <td><?=$pro->stock?></td>
                                <td><?=$pro->categoria?></td>
                                <td><?=$pro->presentacion?></td>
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
                                    $mensaje = "No existen registros de productos en el sistema.";
                            ?>
                            <tr>
                                <td colspan="11" class="text-center text-danger fw-bold">  <!-- ← Cambiado de 8 a 11 -->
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