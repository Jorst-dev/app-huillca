<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background: linear-gradient(135deg, #000000ff 0%, #2d5e6aff 100%);">
  <div class="container-fluid px-3 px-lg-4">
    <a class="navbar-brand fw-bold fs-4">
      <i class="bi bi-mortarboard-fill me-2"></i>SENATI
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Abrir menú de navegación">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto gap-1">
        <li class="nav-item">
          <a class="nav-link px-3 rounded text-white fw-bold" href="<?= $ruta ?>">
            <i class="bi bi-house-fill me-1"></i>Inicio
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 rounded text-white fw-bold" href="<?= $ruta ?>/categoria">
            <i class="bi bi-grid-fill me-1"></i>Categoría
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 rounded text-white fw-bold" href="<?= $ruta ?>/presentacion">
            <i class="bi bi-box-seam me-1"></i>Presentación
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 rounded text-white fw-bold" href="<?= $ruta ?>/producto">
            <i class="bi bi-tag-fill me-1"></i>Producto
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link px-3 rounded text-white fw-bold" href="<?= $ruta ?>/cliente">
            <i class="bi bi-people-fill me-1"></i>Cliente
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>