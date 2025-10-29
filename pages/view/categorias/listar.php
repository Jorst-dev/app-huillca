<!DOCTYPE html>
<html lang="es">
    <?php
        $ruta = "../../../";
        $titulo = "Listar Categorías";
        include("../../includes/cabecera.php");
    ?>
<body>
    <?php
        include("../../includes/menu.php");
        include("../../includes/cargar_clases.php");

        $crud_cat = new CRUDCategoria();
        $rs_cat = $crud_cat->Listar();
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
                    <div class="col-md-8">
                        <table class="table table-striped table-bordered text-center" style="width: 100%;">
                            <tr>
                                <th>Número</th>
                                <th>Código</th>
                                <th>Categoría</th>
                            </tr>
                            <?php
                                $nr = 0;    
                                foreach ($rs_cat as $cat){
                                $nr++;
                            ?>
                            <tr>
                                <td><?=$nr?></td>
                                <td><?=$cat->codigo_categoria?></td>
                                <td><?=$cat->categoria?></td>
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