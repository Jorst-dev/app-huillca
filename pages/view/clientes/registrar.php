<!DOCTYPE html>
<html lang="es">
    <?php
        $ruta = "../../../";
        $titulo = "Aplicacion de Ventas - Registrar Clientes";
        include("../../includes/cabecera.php");
    ?>
<body>
    <?php
        include("../../includes/menu.php");
        include("../../includes/cargar_clases.php");

        $crudpre = new CRUDPresentacion();
        $crudcli = new CRUDCliente();

        $rs_mar = $crudcli->Listar();
        $rs_pre = $crudpre->Listar();
    ?>
    <div class ="container mt-3">
        <header>
            <h1 class="text-primary">
                <i class="fas fa-plus-circle"></i> Registrar Cliente</h1>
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
                            <label for="exampleInputPassword1" class="form-label">Nombre</label>
                            <input type="password" class="form-control" id="exampleInputPassword1">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Apellido</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Correo</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Telefono</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Tipo de documento</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Numero de documento</label>
                            <select name="form-select form-select-lg mb-3" id="cbo_cat" name="cbo_cat">
                                <option value="" selected>[Seleccione Cliente]</option>
                                <?php
                                    foreach($rs_cli as $cli) {
                                ?>
                                    <option value="<?=$cli->codigo_cli?>"<?=$cli->cliente?></option>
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
                        <button type="submit" class="btn btn-primary">Registrar Cliente</button>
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