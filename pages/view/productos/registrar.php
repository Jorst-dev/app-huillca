<!DOCTYPE html>
<html lang="es">
<head>
    <?php
    $ruta = "../../../";
    $titulo = "Aplicación de Ventas - Registrar Producto";
    include("../../includes/cabecera.php");  
    ?>
</head>
<body>
    <?php
    include("../../includes/menu.php"); 
    include "../../includes/cargar_clases.php";

    $crudpre = new CRUDPresentacion();
    $crudcat = new CRUDCategoria();
    $rs_pre = $crudpre->listar();
    $rs_cat = $crudcat->listar();
    ?>

    <div class="container mt-3">
        <header>
            <h1 class="text-primary">
                <i class="fas fa-box"></i> Registrar Producto 
            </h1>
            <hr/>
        </header>
        
        <nav>
            <a href="listar.php" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-circle-left"></i> Regresar
            </a>
        </nav>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <form id="frm_registrar_pro" name="frm_registrar_pro" method="post" 
                              action="../../controller/ctr_grabar_producto.php" autocomplete="off">
                              
                            <input type="hidden" id="txt_tipo" name="txt_tipo" value="r" />
                            
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="txt_codpro" class="form-label">Código</label>
                                    <input type="text" class="form-control" id="txt_codpro" name="txt_codpro" 
                                           placeholder="P0001" maxlength="5" autofocus required />  
                                </div>
                                
                                <div class="col-md-8">
                                    <label for="txt_producto" class="form-label">Producto</label>
                                    <input type="text" class="form-control" id="txt_producto" name="txt_producto" 
                                           placeholder="Nombre del producto" maxlength="40" required /> 
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="txt_costo" class="form-label">Costo</label>
                                    <input type="number" step="0.01" class="form-control" id="txt_costo" name="txt_costo" 
                                           placeholder="0.00" required />  
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="txt_ganancia" class="form-label">Ganancia (%)</label>
                                    <input type="number" step="0.01" class="form-control" id="txt_ganancia" name="txt_ganancia" 
                                           placeholder="0.00" required /> 
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="txt_stock" class="form-label">Stock Disponible</label>  
                                    <input type="number" class="form-control" id="txt_stock" name="txt_stock" 
                                           placeholder="0" required />
                                </div>

                                <div class="col-md-6">
                                    <label for="cbo_presentacion" class="form-label">Presentación</label>
                                    <select class="form-select" id="cbo_presentacion" name="cbo_presentacion" required>
                                        <option value="" selected>[Seleccione presentación]</option> 
                                        <?php
                                        foreach ($rs_pre as $pre) {
                                        ?>
                                        <option value="<?=$pre->codigo_presentacion?>"><?=$pre->presentacion?></option>  
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="cbo_categoria" class="form-label">Categoría</label>
                                    <select class="form-select" id="cbo_categoria" name="cbo_categoria" required>
                                        <option value="" selected>[Seleccione categoría]</option>
                                        <?php
                                        foreach ($rs_cat as $cat) {
                                        ?>
                                        <option value="<?=$cat->codigo_categoria?>"><?=$cat->categoria?></option>  
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-outline-primary" id="btn_registrar_pro"
                                        name="btn_registrar_pro">
                                    <i class="fas fa-save"></i> Grabar Producto
                                </button>
                                <button type="reset" class="btn btn-outline-secondary">
                                    <i class="fas fa-broom"></i> Limpiar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include("../../includes/footer.php"); ?>
</body>
</html>