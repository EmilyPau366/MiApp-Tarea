<?php include __DIR__ . '/layout/header.php'; ?>

<style>
    .img-carrusel {
        max-height: 100px;
        object-fit: contain;
    }
</style>

<div class="container mt-5 text-center">
    <h2>Bienvenidos al Sistema de Gestión Académica</h2>
    <p class="lead">Gestión de alumnos, docentes y cursos de forma eficiente y centralizada</p>
    <a class="btn btn-outline-primary" href="index.php?accion=login">Iniciar Sesion</a>

    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide-to="0" class="active" aria-current="true"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide-to="2"></button>
        </div>

  <div class="carousel-inner">
    <div class="carousel-item active">
      <img class="d-block w-100" src="./asset/img/alumnos.png" alt="Gestión de Alumnos">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="./asset/img/docentes.jpg" alt="Gestión de Docentes">
    </div>
    <div class="carousel-item">
      <img class="d-block w-100" src="./asset/img/carreras.jpg" alt="Gestión de Carreras">
    </div>
  </div>

        <button class="carousel-control-prev" type="button"
            data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button"
            data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
  
    </div>
</div>
<?php include __DIR__ . '/layout/footer.php'; ?>