<!DOCTYPE html>
<html lang="es">
    <?php
        $ruta = ".";
        $titulo = "Aplicación de Ventas - Jorst Franklin Huilca Cordova";
        include("pages/includes/cabecera.php");
    ?>
<body>
    <?php
        include("pages/includes/menu.php")
    ?>
    <style>
        #img-carousel {
            height: 700px;
            width: 100px;
        }
    </style>
    <div class="container mt-3">
        <header>
            <h1><?=$titulo?></h1>
            <hr />
        </header>
        <div id="carouselExampleRide" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="image/carrusel/producto_laptop.jpg" class="d-block w-100" alt="..." id="img-carousel">
                </div>
                <div class="carousel-item">
                    <img src="image/carrusel/producto_placam.jpg" class="d-block w-100" alt="..." id="img-carousel">
                </div>
                <div class="carousel-item">
                    <img src="image/carrusel/producto_ryzen7.jpg" class="d-block w-100" alt="..." id="img-carousel">
                </div>
                <div class="carousel-item">
                    <img src="image/carrusel/producto_teclado.jpg" class="d-block w-100" alt="..." id="img-carousel">
                </div>
                <div class="carousel-item">
                    <img src="image/carrusel/producto_monitor.jpg" class="d-block w-100" alt="..." id="img-carousel">
                </div>
                <div class="carousel-item">
                    <img src="image/carrusel/producto_impresora.jpg" class="d-block w-100" alt="..." id="img-carousel">
                </div>
                <div class="carousel-item">
                    <img src="image/carrusel/producto_ram.jpg" class="d-block w-100" alt="..." id="img-carousel">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</body>
    <?php
        include("pages/includes/footer.php")
    ?>
</html>