<!DOCTYPE html>
<html lang="es">
    <?php
        $ruta = "../../../";
        $titulo = "Aplicacion de Ventas - Información del Cliente";
        include("../../includes/cabecera.php");
    ?>
<body>
    <?php
        include("../../includes/menu.php");
        include("../../includes/cargar_clases.php");

        if (isset($_GET["cod_cli"])) {
            $cod_cli = $_GET["cod_cli"];
            $crud_cli = new CRUDCliente();

            $rs_cli = $crud_cli->MostrarClientePorCodigo($cod_cli);

            if (empty($rs_cli)) {
                header("location: listar.php");
            }
        }  else {
            header("location: listar.php");
        }
    ?>
    <div class ="container mt-3">
        <header>
            <h1 class="text-info">
                <i class="fas fa-info-circle"></i> Información del Cliente</h1>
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
                                    <p class="card-text"><?=$cod_cli?></p>
                                </div>
                                <div class="col-md-8">
                                    <h5 class="card-title">Nombre</h5>
                                    <p class="card-text"><?=$rs_cli->nombre_cliente?></p>
                                </div>
                                <div class="col-md-4">
                                    <h5 class="card-title">Apellido</h5>
                                    <p class="card-text"><?=$rs_cli->apellido_cliente?></p>
                                </div>
                                <div class="col-md-8">
                                    <h5 class="card-title">Correo</h5>
                                    <p class="card-text"><?=$rs_cli->correo?></p>
                                </div>
                                <div class="col-md-4">
                                    <h5 class="card-title">Telefono</h5>
                                    <p class="card-text"><?=$rs_cli->telefono?></p>
                                </div>
                                <div class="col-md-8">
                                    <h5 class="card-title">Tipo de documento</h5>
                                    <p class="card-text"><?=$rs_cli->tipo_documento?></p>
                                </div>
                                <div class="col-md-4">
                                    <h5 class="card-title">Número de documento</h5>
                                    <p class="card-text"><?=$rs_cli->nro_documento?></p>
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