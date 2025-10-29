<!DOCTYPE html>
<html lang="es">
    <?php
        $ruta = "../../../";
        $titulo = "Listar Presentaciónes";
        include("../../includes/cabecera.php");
    ?>
<body>
    <?php
        include("../../includes/menu.php");
        include("../../includes/cargar_clases.php");

        $crud_pre = new CRUDPresentacion();
        $rs_pre = $crud_pre->Listar();
    ?>
    <div class="container mt-3">
        <header>
            <h1><?=$titulo?></h1>
            <hr />
        </header>

        <nav></nav>

        <section>
            <article>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <table class="table table-striped table-bordered text-center" style="width: 100%;">
                            <tr>
                                <th>Número</th>
                                <th>Código</th>
                                <th>Presentacion</th>
                            </tr>
                            <?php
                                $nr = 0;    
                                foreach ($rs_pre as $pre){
                                $nr++;
                            ?>
                            <tr>
                                <td><?=$nr?></td>
                                <td><?=$pre->codigo_presentacion?></td>
                                <td><?=$pre->presentacion?></td>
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