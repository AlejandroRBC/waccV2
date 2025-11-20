<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistema Costumbres Andinas</title>
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">

      <a class="navbar-brand" href="index.php">Costumbres Andinas</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="index.php?controller=costumbre&action=index" id="menu_costumbres">Costumbres</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?controller=comunidad&action=index" id="menu_comunidades">Comunidades</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?controller=festividad&action=index" id="menu_festividades">Festividades</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?controller=participante&action=index" id="menu_participantes">Participantes</a></li>

          <li class="nav-item">
            <button id="btn-tema" class="btn btn-outline-light ms-3">
              <i class="bi bi-moon-fill"></i> Modo Oscuro
            </button>
          </li>
          <li class="nav-item ms-3">
            <select id="select-idioma" class="form-select form-select-sm bg-light">
              <option value="es">Español</option>
              <option value="en">Inglés</option>
              <option value="qu">Quechua</option>
            </select>
          </li>
          
          <div class="ms-3">
            <label for="colorSelector" class="form-label text-light mb-0">Color de letra:</label>
            <input type="color" id="colorSelector" title="Cambiar color de letra" class="form-control form-control-color" style="width:50px; height:35px;">
          </div>


          <!-- Aviso de cookies -->
          <div id="cookieBanner" class="position-fixed bottom-0 w-100 bg-dark text-white p-3 text-center shadow-lg" style="display:none; z-index:1050;">
            <p class="mb-2">Este sitio utiliza cookies para mejorar la experiencia del usuario.</p>
            <button id="acceptCookies" class="btn btn-success btn-sm">Aceptar</button>
          </div>

          <script src="assets/js/cookies.js"></script>


        </ul>
        <form class="d-flex" role="search">
          <input id="searchInput" class="form-control me-2" type="search" placeholder="Buscar...">
        </form>
      </div>
    </div>
  </nav>
  <div class="container mt-4">