<!DOCTYPE html>
<html lang="es">
<head>
    <?php
    $ruta = "../../../";
    $titulo = "Aplicación de Ventas - Registrar Cliente";
    include("../../includes/cabecera.php");  
    ?>
</head>
<body>
    <?php
    include("../../includes/menu.php");  
    
    include "../../includes/cargar_clases.php";  
    
    $cruddocumento = new CRUDDocumento();
    $rs_doc = $cruddocumento->listar();
    ?>

    <div class="container mt-3">
        <header>
            <h1 class="text-primary">
                <i class="fas fa-user-plus"></i> Registrar Cliente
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
                      
                        <form id="frm_registrar_cli" name="frm_registrar_cli" method="post" 
                              action="../../controller/ctr_grabar_cliente.php" autocomplete="off">
                              
                            <input type="hidden" id="txt_tipo" name="txt_tipo" value="r" />
                            
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="txt_codcli" class="form-label">Código</label>
                                    <input type="text" class="form-control" id="txt_codcli" name="txt_codcli" 
                                           placeholder="C0001" maxlength="5" autofocus required />
                                </div>
                                
                                <div class="col-md-8">
                                    <label for="txt_nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="txt_nombre" name="txt_nombre" 
                                           placeholder="Nombre del cliente" maxlength="40" required />
                                </div>
                                
                                <div class="col-md-12">
                                    <label for="txt_apellido" class="form-label">Apellido</label>
                                    <input type="text" class="form-control" id="txt_apellido" name="txt_apellido" 
                                           placeholder="Apellido del cliente" maxlength="40" required />
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="txt_correo" class="form-label">Correo Electrónico</label>
                                    <input type="email" class="form-control" id="txt_correo" name="txt_correo" 
                                           placeholder="cliente@ejemplo.com" maxlength="40" required />
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="txt_telefono" class="form-label">Teléfono</label>
                                    <input type="text" class="form-control" id="txt_telefono" name="txt_telefono" 
                                           placeholder="Número de teléfono" maxlength="40" required />
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="cbo_documento" class="form-label">Tipo de Documento</label>
                                    <select class="form-select" id="cbo_documento" name="cbo_documento" required>
                                        <option value="" selected>[Seleccione documento]</option>
                                        <?php
                                        foreach ($rs_doc as $doc) {
                                        ?>
                                        <option value="<?=$doc->codigo_documento?>"><?=$doc->nombre?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="txt_nrodoc" class="form-label">Número de Documento</label>
                                    <input type="text" class="form-control" id="txt_nrodoc" name="txt_nrodoc" 
                                           placeholder="Número de documento" maxlength="40" required />
                                </div>
                            </div>
                            
                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-outline-primary" id="btn_registrar_cli"
                                        name="btn_registrar_cli">
                                    <i class="fas fa-save"></i> Grabar Cliente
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