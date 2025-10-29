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

        $codigo = $_GET['codigo'] ?? '';
        $nombre = $_GET['nombre'] ?? '';

        if (!empty($codigo) && empty($nombre)) {

            $rs_pro = $crud_pro->BuscarPorCodigo($codigo);

        } elseif (!empty($nombre) && empty($codigo)) {

            $rs_pro = $crud_pro->FiltrarPorNombre($nombre);

        } else {

            $rs_pro = $crud_pro->Listar();

        }
    ?>
    <div class="container mt-3">
        <header>
            <h1><?=$titulo?></h1>
            <hr />
        </header>
    <div class="row mb-4">
        <div class="col-md-4">
            <form method="get">
                <div class="input-group">
                    <input type="text" name="codigo" class="form-control"
                        placeholder="Ingrese el código"
                        value="<?= htmlspecialchars($_GET['codigo'] ?? '') ?>">
                    <button type="submit" class="btn text-white fw-semibold" style="background-color: #2CD0F5; border: none;">Buscar</button>
                </div>
            </form>
        </div>
        <div class="col-md-4">
            <form method="get">
                <div class="input-group">
                    <input type="text" name="nombre" class="form-control"
                        placeholder="Ingrese un nombre"
                        value="<?= htmlspecialchars($_GET['nombre'] ?? '') ?>">
                    <button type="submit" class="btn text-white fw-semibold" style="background-color: #28a745; border: none;">Filtrar</button>
                </div>
            </form>
        </div>
        <div class="col-md-4 d-flex align-items-center">
            <a href="listar.php" class="btn text-white fw-semibold ms-auto" style="background-color: #6c757d; border: none;">
                Mostrar todos los productos</a>
        </div>
    </div>
        <section>
            <article>
                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <table class="table table-striped table-bordered text-center" style="width: 100%;">
                            <tr>
                                <th>Número</th>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Costo</th>
                                <th>Ganancia</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Categoria</th>
                                <th>Presentacion</th>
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
                                <td><?=$pro->precio ?></td>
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