<!DOCTYPE html>
<html lang="es">
    <?php
        $ruta = "../../../";
        $titulo = "Aplicacion de Ventas - Información del Producto";
        include("../../includes/cabecera.php");
    ?>
<body>
    <?php
        include("../../includes/menu.php");
        include("../../includes/cargar_clases.php");

        if (isset($_GET["cod_prod"])) {
            $cod_prod = $_GET["cod_prod"];
            $crud_pro = new CRUDProducto();

            $rs_pro = $crud_pro->MostrarProductoPorCodigo($cod_prod);

            if (empty($rs_pro)) {
                header("location: listar.php");
            }
        }  else {
            header("location: listar.php");
        }
    ?>
    <div class ="container mt-3">
        <header>
            <h1 class="text-info">
                <i class="fas fa-info-circle"></i> Información del Producto</h1>
                <hr/>
        </header>

        <nav>
            <a href="listar.php" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-circle-left"></i> Regresar
            </a>
        </nav>
        <section>
            <article>
                <div class="row justify-content-center mt-3">
                    <div class="card col-md-6">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <h5 class="card-title">Código</h5>
                                    <p class="card-text"><?=$cod_prod?></p>
                                </div>
                                <div class="col-md-8">
                                    <h5 class="card-title">Producto</h5>
                                    <p class="card-text"><?=$rs_pro->producto?></p>
                                </div>
                                <div class="col-md-4">
                                    <h5 class="card-title">Costo</h5>
                                    <p class="card-text"><?=$rs_pro->costo?></p>
                                </div>
                                <div class="col-md-8">
                                    <h5 class="card-title">Ganancia</h5>
                                    <p class="card-text"><?=$rs_pro->ganancia?></p>
                                </div>
                                <div class="col-md-4">
                                    <h5 class="card-title">Precio</h5>
                                    <p class="card-text"><?=$rs_pro->precio?></p>
                                </div>
                                <div class="col-md-8">
                                    <h5 class="card-title">Categoria</h5>
                                    <p class="card-text"><?=$rs_pro->categoria?></p>
                                </div>
                                <div class="col-md-4">
                                    <h5 class="card-title">Presentación</h5>
                                    <p class="card-text"><?=$rs_pro->presentacion?></p>
                                </div>
                            </div>
                        </div>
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