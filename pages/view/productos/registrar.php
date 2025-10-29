<!DOCTYPE html>
<html lang="es">
    <?php
        $ruta = "../../../";
        $titulo = "Aplicacion de Ventas - Registrar Producto";
        include("../../includes/cabecera.php");
    ?>
<body>
    <?php
        include("../../includes/menu.php");
        include("../../includes/cargar_clases.php");

        $crudpre = new CRUDPresentacion();
        $crudcat = new CRUDCategoria();

        $rs_mar = $crudcat->Listar();
        $rs_pre = $crudpre->Listar();
    ?>
    <div class ="container mt-3">
        <header>
            <h1 class="text-primary">
                <i class="fas fa-plus-circle"></i> Registrar Producto</h1>
                <hr/>
        </header>

        <nav>
            <a href="listar.php" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-circle-left"></i> Regresar
            </a>
        </nav>
        <section>
            <article>
                <div class="row justify-content-center">
                    <div class="card col-md-6">
                        <div class="card-body">
                        <form>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Código</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Producto</label>
                            <input type="password" class="form-control" id="exampleInputPassword1">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Costo</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Ganancia</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Precio</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Stock</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Categoria</label>
                            <select name="form-select form-select-lg mb-3" id="cbo_cat" name="cbo_cat">
                                <option value="" selected>[Seleccione categoria]</option>
                                <?php
                                    foreach($rs_cat as $cat) {
                                ?>
                                    <option value="<?=$cat->codigo_categoria?>"<?=$cat->categoria?></option>
                                <?php        
                                    }
                                ?>

                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Presentacion</label>
                            <select name="form-select form-select-lg mb-3" id="cbo_pre" name="cbo_pre">
                                <option value="" selected>[Seleccione presentacion]</option>
                                <?php
                                    foreach($rs_pre as $pre) {
                                ?>
                                    <option value="<?=$pre->codigo_presentacion?>"<?=$pre->presentacion?></option>
                                <?php        
                                    }
                                ?>

                            </select>                        </div>
                        <button type="submit" class="btn btn-primary">Registrar producto</button>
                        </form>
                           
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