<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Category - Westy </title>
  <meta name="description" content="">
  <meta name="keywords" content="">


<!-- Favicon -->
<link href="{{ asset('assets/img/femmes/coiffuresallon1.jpg') }}" rel="icon">
<link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">


<!-- Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">

<!-- CSS Files -->
<link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
<link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
<link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
<link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">


  <!-- =======================================================
  * Template Name: Westy
  * Template URL: https://bootstrapmade.com/Westy-bootstrap-blog-template/
  * Updated: Feb 22 2025 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->

<style>
    .partenaire{
        position: relative;
        left: 1240px;
    }
.inscription{
    width: 40%;
    position: relative;
    left: 15px;
    border-radius: 5px;
    padding: 50px;
}
    .form-inscription {
  background-color: #fff;
  padding: 50px;
  border-radius: 10px;
  max-width: 400px;
  margin: 50px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.form-inscription h2 {
  text-align: center;
  margin-bottom: 20px;
}

.input-group {
  position: relative;
  margin-bottom: 15px;
}

.input-group i {
  position: absolute;
  top: 50%;
  left: 10px;
  transform: translateY(-50%);
  color: #888;
}

.input-group input {
  width: 100%;
  padding: 10px 10px 10px 35px;
  border: 1px solid #ccc;
  border-radius: 5px;
}

.form-inscription button {
  width: 100%;
  padding: 12px;
  border: none;

  color: white;
  border-radius: 5px;
  font-size: 16px;
  cursor: pointer;
}


.inscriptio {
  display: flex;
  justify-content: center;
  padding: 50px 15px;
  min-height: 100vh;
  /* position: absolute; */
  /* left: 870px;
  top: -31px; */
}

.inscription {
  display: flex;
  justify-content: center;
  padding: 50px 15px;
  min-height: 100vh;
  position: absolute;
  left: 870px;
  top: -31px;
}

.form-inscription {
  background: #ffffff;
  padding: 30px 25px;
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  max-width: 450px;
  width: 100%;
}

.form-inscription h2 {
  text-align: center;
  color: #007bff;
  margin-bottom: 20px;
}

.description {
  font-size: 14px;
  margin-bottom: 10px;
  color: #555;
}

.form-checks {
  display: flex;
  justify-content: space-between;
  margin-bottom: 20px;
}

.form-check {
  display: flex;
  align-items: center;
  gap: 8px;
}

.input-group {
  position: relative;
  margin-bottom: 15px;
}

.input-group i {
  position: absolute;
  top: 50%;
  left: 12px;
  transform: translateY(-50%);
  color: #888;
}

.input-group input {
  width: 100%;
  padding: 10px 12px 10px 38px;
  border: 1px solid #ccc;
  border-radius: 6px;
  transition: border-color 0.3s, box-shadow 0.3s;
}

.input-group input:focus {
  border-color: #007bff;
  box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
  outline: none;
}

label {
  font-weight: bold;
  font-size: 14px;
  margin-bottom: 5px;
  display: block;
  color: #333;
}

.button-group {
  margin-top: 20px;
  display: flex;
  gap: 10px;
}

button[type="submit"],
button.reset {
  flex: 1;
  padding: 10px;
  border: none;
  background: #007bff;
  color: white;
  font-weight: bold;
  border-radius: 6px;
  cursor: pointer;
  transition: background 0.3s;
}



button:hover {
  background: #0056b3;
}

button.reset:hover {
  background: #495057;
}
.options-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 14px;
  margin-top: 10px;
}

.remember {
  display: flex;
  align-items: center;
  gap: 8px;
}

.oublier a {
  text-decoration: none;
  color: #007bff;
  transition: color 0.3s;
}

.oublier a:hover {
  color: #0056b3;
}
.compte {
  text-align: center;
  margin-top: 10px;
}

.compte a {
  text-decoration: none;
  color: #007bff;
  font-size: 14px;
  transition: color 0.3s;
}

.compte a:hover {
  color: #0056b3;
}
#registerForm{
    position:absolute;
    right: -45px;
    top: -33px;
}

.blur {
  filter: blur(5px); /* Floute les éléments */
  pointer-events: none; /* Désactive les clics sur les éléments floutés */
}
  .user-menu {
    position: relative;
    display: inline-block;
    cursor: pointer;
    font-family: sans-serif;
  }

  .user-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    vertical-align: middle;
  }

  .user-name {
    margin-left: 8px;
    font-weight: bold;
    vertical-align: middle;
  }

  .user-actions {
    display: none; /* caché par défaut */
    position: absolute;
    background-color: #fff;
    border: 1px solid #ddd;
    margin-top: 8px;
    padding: 10px;
    list-style: none;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    right: 0;
    z-index: 100;
  }

  .user-actions li {
    margin: 5px 0;
  }

  .user-actions a {
    text-decoration: none;
    color: #333;
    display: block;
  }

  .user-actions a:hover {
    color: #007bff;
  }
</style>
</head>

<body class="index-page">
<header id="header" class="header position-relative">
  <div class="container-fluid container-xl position-relative">

    {{-- Première ligne : Logo + Boutons --}}
    <div class="top-row d-flex align-items-center justify-content-between py-2">
      <a href="{{ route('welcome') }}" class="logo d-flex align-items-end">
        <h1 class="sitename">West</h1><span>.</span>
      </a>
      <div class="d-flex align-items-center" style="gap: 10px;">
        <button class="btn btn-primary" type="button" id="showRegister">S'inscrire</button>
        <button class="btn btn-primary" type="button" id="showLogin">Se connecter</button>
        <div class="user-menu" onclick="toggleMenu()">
  <img src="chemin/vers/image-utilisateur.jpg" alt="Photo de profil" class="user-avatar">
  <span class="user-name">Nom de l'utilisateur</span>

  <ul class="user-actions" id="userActions">
    <li><a href="/dashboard">📊 Dashboard</a></li>
    <li><a href="/profil">👤 Profil</a></li>
    <li><a href="/logout">🚪 Se déconnecter</a></li>
  </ul>
</div>
      </div>
    </div>

    {{-- Deuxième ligne : Navigation --}}
    <div class="nav-wrap mt-2">
      <nav id="navmenu" class="navmenu d-flex justify-content-center">
        <ul class="d-flex flex-wrap gap-3 list-unstyled mb-0">
          <li><a href="{{ route('welcome') }}" class="active">Home</a></li>
          <li class="dropdown position-relative">
            <a href="#">Coiffeur(se)</a>
            <ul class="dropdown-content position-absolute list-unstyled">
              <li><a href="{{ route('coiffureHommes') }}">Hommes</a></li>
              <li><a href="{{ route('coiffureFemmes') }}">Femmes</a></li>
            </ul>
          </li>
          <li><a href="#">Electriciens</a></li>
          <li><a href="#">Maçons</a></li>
          <li><a href="#">Mécaniciens</a></li>
        </ul>
      </nav>
    </div>

  </div>
<br>
  <div class="partenaire">
    <div class="d-grid gap-2 d-md-block">
  <button class="btn btn-primary" type="button">Devenir partenaire</button>
</div>
  </div>

  </header>
<script>
  function toggleMenu() {
    const menu = document.getElementById("userActions");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
  }

  // Pour fermer le menu si on clique en dehors
  document.addEventListener("click", function(event) {
    const menu = document.getElementById("userActions");
    const userMenu = document.querySelector(".user-menu");
    if (!userMenu.contains(event.target)) {
      menu.style.display = "none";
    }
  });
</script>
