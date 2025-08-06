<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Web reservation</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon1.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: West
  * Template URL: https://bootstrapmade.com/West-bootstrap-blog-template/
  * Updated: Feb 22 2025 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
<style>
    /* *{
        max-width: 100vw;
        overflow-x:hidden;
    } */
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

      <div class="top-row d-flex align-items-center justify-content-between">
        <a href="index.html" class="logo d-flex align-items-end">
          <!-- Uncomment the line below if you also wish to use an image logo -->
          <!-- <img src="assets/img/logo.webp" alt=""> -->
          <h1 class="sitename">West</h1><span>.</span>
        </a>

  <div class="d-flex align-items-center justify-content-center" style="gap: 10px; margin-top: 30px;">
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

<!-- Formulaire d'inscription -->
<div class="inscriptio" id="registerForm" style="display: none; margin-top: 20px;">
  <form class="form-inscription">
    <h2>Inscription</h2>

    <p class="description">Choisissez le mode d'envoi du code de vérification :</p>
    <div class="form-checks">
      <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" id="smsSwitch">
        <label class="form-check-label" for="smsSwitch">SMS</label>
      </div>
      <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" id="emailSwitch" checked>
        <label class="form-check-label" for="emailSwitch">E-mail</label>
      </div>
    </div>

    <label>Nom complet</label>
    <div class="input-group">
      <i class="fa fa-user"></i>
      <input type="text" placeholder="Nom complet" required name="nom">
    </div>

    <label>Numéro de téléphone</label>
    <div class="input-group">
      <i class="fa fa-phone"></i>
      <input type="tel" placeholder="Numéro de téléphone" required name="phone">
    </div>

    <label>Adresse</label>
    <div class="input-group">
      <i class="fa fa-map-marker-alt"></i>
      <input type="text" placeholder="Adresse" required name="adresse">
    </div>

    <label>Mot de passe</label>
    <div class="input-group">
      <i class="fa fa-lock"></i>
      <input type="password" placeholder="Mot de passe" required name="password">
    </div>

    <label>Confirmer le mot de passe</label>
    <div class="input-group">
      <i class="fa fa-lock"></i>
      <input type="password" placeholder="Confirmer le mot de passe" required name="confirm_password">
    </div>

    <div class="button-group">
      <button type="submit">S'inscrire</button>
      <button type="reset" class="reset">Annuler</button>
    </div>
    <div class="d-grid gap-2" style="padding: 10px;">
  <button class="btn btn-primary" type="button">se connecter</button>
</div>
  </form>
</div>


<div class="inscription" id="loginForm" style="display: none; margin-top: 20px;">
  <form class="form-inscription">
    <h2>Connexion</h2>
    <label>E-mail</label>
    <div class="input-group">
      <i class="fa fa-map-marker-alt"></i>
      <input type="text" placeholder="Adresse" required name="adresse">
    </div>

    <label>Mot de passe</label>
    <div class="input-group">
      <i class="fa fa-lock"></i>
      <input type="password" placeholder="Mot de passe" required name="password">
    </div>

<div class="block">
  <div class="options-row">
    <div class="remember">
      <input class="form-check-input" type="checkbox" id="checkboxNoLabel" name="remember">
      <label for="checkboxNoLabel">Se souvenir de moi</label>
    </div>
    <div class="oublier">
      <a href="#">Mot de passe oublié ?</a>
    </div>
  </div>
  <div class="d-grid gap-2" style="padding: 10px;">
  <button class="btn btn-primary" type="button">Se connecter</button>
</div>

<div class="compte">
  <a href="#">Tu n'as pas encore de compte ?</a>
</div>

  </form>
</div>



        </div>
      </div>

    </div>

    <div class="nav-wrap">
      <div class="container d-flex justify-content-center position-relative">
        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="{{ route("welcome") }}" class="active">Home</a></li>
    <li class="dropdown">
        <a href="#">Coiffeur(se)</a>
        <ul class="dropdown-content">
            <li><a href="{{ route('coiffureHommes') }}">Hommes</a></li>
            <li><a href="{{route('coiffureFemmes')}}">Femmes</a></li>
        </ul>
    </li>
            <li><a href="category.html">Electriciens</a></li>
            <li><a href="blog-details.html">Macons</a></li>
            <li><a href="author-profile.html">Mecanitiens</a></li>


  </header>
  <div class="partenaire">
    <div class="d-grid gap-2 d-md-block">
  <button class="btn btn-primary" type="button">Devenir partenaire</button>
</div>
  </div>

  <main class="main">

    <!-- Blog Hero Section -->
    <section id="blog-hero" class="blog-hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="blog-grid">

          <!-- Featured Post (Large) -->
          <article class="blog-item featured" data-aos="fade-up">
            <img src="{{ asset('assets/img/femmes/coiffuresallon1.jpg') }}" alt="Blog Image" class="img-fluid">
            <div class="blog-content">
              <div class="post-meta">
                {{-- <span class="date">Apr. 14th, 2025</span> --}}
                <span class="category">COIFFURE</span>
              </div>
              <h2 class="post-title">
                <a href="blog-details.html" title="Lorem ipsum dolor sit amet, consectetur adipiscing elit">Offrez-vous une mise
                     en beauté professionnelle sans vous déplacer ! Notre service de coiffure vous met
                    en relation avec des coiffeurs qualifiés, disponibles à domicile ou en salon.t</a>
              </h2>
            </div>
          </article><!-- End Featured Post -->

          <!-- Regular Posts -->
          <article class="blog-item" data-aos="fade-up" data-aos-delay="100">
            <img src="{{ asset('assets/img/femmes/macon2.jpg') }}"alt="Blog Image" class="img-fluid">
            <div class="blog-content">
              <div class="post-meta">

                <span class="category">Maçonnerie</span>
              </div>
              <h3 class="post-title">
                <a href="{{ asset('assets/img/femmes/macon2.jpg') }}" title="Sed do eiusmod tempor incididunt ut labore">Maçons disponibles pour tous vos travaux.</a>
              </h3>
            </div>
          </article><!-- End Blog Item -->

          <article class="blog-item" data-aos="fade-up" data-aos-delay="200">
            <img src= "{{ asset('assets/img/femmes/mecanicien1.jpg') }}"   alt="Blog Image" class="img-fluid">
            <div class="blog-content">
              <div class="post-meta">

                <span class="category">Mécanique</span>
              </div>
              <h3 class="post-title">
                <a href="{{ asset('assets/img/femmes/mecanicien1.jpg') }}" title="Ut enim ad minim veniam, quis nostrud exercitation">Mécanicien qualifié pour réparation.</a>
              </h3>
            </div>
          </article><!-- End Blog Item -->

          <article class="blog-item" data-aos="fade-up" data-aos-delay="300">
            <img src="{{ asset('assets/img/femmes/elect1.PNG') }}" alt="Blog Image" class="img-fluid">
            <div class="blog-content">
              <div class="post-meta">

                <span class="category">Électricité</span>
              </div>
              <h3 class="post-title">
                <a href="{{ asset('assets/img/femmes/elect1.PNG') }}" title="Adipiscing elit, sed do eiusmod tempor incididunt">Électriciens certifiés pour interventions sécurisées.</a>
              </h3>
            </div>
          </article><!-- End Blog Item -->

          <article class="blog-item" data-aos="fade-up" data-aos-delay="400">
            <img src="{{ asset('assets/img/femmes/coiffeuse.jpg') }}" alt="Blog Image" class="img-fluid">
            <div class="blog-content">
              <div class="post-meta">

                <span class="category">Coiffure</span>
              </div>
              <h3 class="post-title">
                <a href="{{ asset('assets/img/femmes/coiffeuse.jpg') }}" title="Excepteur sint occaecat cupidatat non proident">Coiffeurs qualifiés, à domicile ou en salon.</a>
              </h3>
            </div>
          </article><!-- End Blog Item -->

        </div>

      </div>

    </section><!-- /Blog Hero Section -->





    </section><!-- /Featured Posts Section -->

    <!-- Category Section Section -->
    <section id="category-section" class="category-section section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Category Section</h2>
        <div> <span class="description-title">Category Section</span></div>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <!-- Featured Posts -->
        <div class="row gy-4 mb-4">
          <div class="col-lg-4">
            <article class="featured-post">
              <div class="post-img">
                <img src="{{ asset('assets/img/femmes/coiffuresallon1.jpg') }}"  alt="" class="img-fluid" loading="lazy">
              </div>
              <div class="post-content">
                <div class="category-meta">
                  <span class="post-category">Coiffure</span>
                  <div class="author-meta">
                    <img src="{{ asset('assets/img/femmes/coiffuresallon1.jpg') }}"  alt="" class="author-img">
                    {{-- <span class="author-name">Coiffure</span> --}}

                  </div>
                </div>
                <h2 class="title">
                  <a href="{{ asset('assets/img/femmes/coiffuresallon1.jpg') }}" >Offrez-vous une mise en beauté professionnelle sans vous déplacer ! </a>
                </h2>
              </div>
            </article>
          </div>

          <div class="col-lg-4">
            <article class="featured-post">
              <div class="post-img">
                <img src="{{ asset('assets/img/femmes/elect1.PNG') }}" alt="" class="img-fluid" loading="lazy">
              </div>
              <div class="post-content">
                <div class="category-meta">
                  <span class="post-category">Électricité</span>
                  <div class="author-meta">
                    <img src="{{ asset('assets/img/femmes/elect1.PNG') }}" alt="" class="author-img">


                  </div>
                </div>
                <h2 class="title">
                  <a href="blog-details.html">Des électriciens certifiés pour sécuriser ou réaliser vos installations rapidement et efficacement.</a>
                </h2>
              </div>
            </article>
          </div>

          <div class="col-lg-4">
            <article class="featured-post">
              <div class="post-img">
                <img src="{{ asset('assets/img/femmes/macon2.jpg') }}" alt="" class="img-fluid" loading="lazy">
              </div>
              <div class="post-content">
                <div class="category-meta">
                  <span class="post-category">Maçonnerie</span>
                  <div class="author-meta">
                    <img src="{{ asset('assets/img/femmes/macon2.jpg') }}" alt="" class="author-img">

                  </div>
                </div>
                <h2 class="title">
                  <a href="blog-details.html">Des maçons expérimentés disponibles pour vos travaux de construction, rénovation ou réparation.</a>
                </h2>
              </div>
            </article>
          </div>
        </div>

        <!-- List Posts -->
        <div class="row">
          <div class="col-xl-4 col-lg-6">
            <article class="list-post">
              <div class="post-img">
                <img src="{{ asset('assets/img/femmes/coiffuresallon1.jpg') }}"  alt="" class="img-fluid" loading="lazy">
              </div>
              <div class="post-content">
                <div class="category-meta">
                  <span class="post-category">Coiffure</span>
                </div>
                <h3 class="title">
                  <a href="blog-details.html">Offrez-vous une mise en beauté professionnelle sans vous déplacer ! </a>
                </h3>

              </div>
            </article>
          </div>

          <div class="col-xl-4 col-lg-6">
            <article class="list-post">
              <div class="post-img">
                <img src="{{ asset('assets/img/femmes/elect1.PNG') }}" alt="" class="img-fluid" loading="lazy">
              </div>
              <div class="post-content">
                <div class="category-meta">
                  <span class="post-category">Électricité</span>
                </div>
                <h3 class="title">
                  <a href="{{ asset('assets/img/femmes/elect1.PNG') }}">Sécurisez votre installation électrique ou réalisez vos projets grâce à nos électriciens certifiés.

</a>
                </h3>
              </div>
            </article>
          </div>

          <div class="col-xl-4 col-lg-6">
            <article class="list-post">
              <div class="post-img">
                <img src="{{ asset('assets/img/femmes/macon2.jpg') }}" alt="" class="img-fluid" loading="lazy">
              </div>
              <div class="post-content">
                <div class="category-meta">
                  <span class="post-category">Maçonnerie</span>
                </div>
                <h3 class="title">
                  <a href="{{ asset('assets/img/femmes/macon2.jpg') }}">Besoin de construire, rénover ou réparer ? Nos maçons professionnels sont disponibles pour tous vos travaux.</a>
                </h3>
              </div>
            </article>
          </div>



    </section><!-- /Category Section Section -->






    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4 justify-content-between align-items-center">
          <div class="col-lg-6">
            <div class="cta-content" data-aos="fade-up" data-aos-delay="200">
              <h2>Subscribe to our newsletter</h2>
              <p>Proin eget tortor risus. Mauris blandit aliquet elit, eget tincidunt nibh pulvinar a. Curabitur aliquet quam id dui posuere blandit.</p>
              <form action="forms/newsletter.php" method="post" class="php-email-form cta-form" data-aos="fade-up" data-aos-delay="300">
                <div class="input-group mb-3">
                  <input type="email" class="form-control" placeholder="Email address..." aria-label="Email address" aria-describedby="button-subscribe">
                  <button class="btn btn-primary" type="submit" id="button-subscribe">Subscribe</button>
                </div>
                <div class="loading">Loading</div>
                <div class="error-message"></div>
                <div class="sent-message">Your subscription request has been sent. Thank you!</div>
              </form>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="cta-image" data-aos="zoom-out" data-aos-delay="200">
              <img src="assets/img/cta/cta-1.webp" alt="" class="img-fluid">
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Call To Action Section -->






  </main>

  <footer id="footer" class="footer">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="sitename">Blo</span>
          </a>
          <div class="footer-contact pt-3">
            <p>A108 Adam Street</p>
            <p>New York, NY 535022</p>
            <p class="mt-3"><strong>Phone:</strong> <span>+1 5589 55488 55</span></p>
            <p><strong>Email:</strong> <span>info@example.com</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">About us</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Terms of service</a></li>
            <li><a href="#">Privacy policy</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><a href="#">Web Design</a></li>
            <li><a href="#">Web Development</a></li>
            <li><a href="#">Product Management</a></li>
            <li><a href="#">Marketing</a></li>
            <li><a href="#">Graphic Design</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Hic solutasetp</h4>
          <ul>
            <li><a href="#">Molestiae accusamus iure</a></li>
            <li><a href="#">Excepturi dignissimos</a></li>
            <li><a href="#">Suscipit distinctio</a></li>
            <li><a href="#">Dilecta</a></li>
            <li><a href="#">Sit quas consectetur</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Nobis illum</h4>
          <ul>
            <li><a href="#">Ipsam</a></li>
            <li><a href="#">Laudantium dolorum</a></li>
            <li><a href="#">Dinera</a></li>
            <li><a href="#">Trodelas</a></li>
            <li><a href="#">Flexo</a></li>
          </ul>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">West</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>
  <script>
  const smsSwitch = document.getElementById('smsSwitch');
  const emailSwitch = document.getElementById('emailSwitch');

  // Quand l'utilisateur clique sur SMS
  smsSwitch.addEventListener('change', () => {
    if (smsSwitch.checked) {
      emailSwitch.checked = false;
    } else {
      // empêcher les deux d'être décochés
      smsSwitch.checked = true;
    }
  });

  // Quand l'utilisateur clique sur Email
  emailSwitch.addEventListener('change', () => {
    if (emailSwitch.checked) {
      smsSwitch.checked = false;
    } else {
      // empêcher les deux d'être décochés
      emailSwitch.checked = true;
    }
  });


// Sélection des boutons et formulaires
const btnRegister = document.getElementById("showRegister"); // Bouton pour afficher le formulaire d'inscription
const btnLogin = document.getElementById("showLogin");       // Bouton pour afficher le formulaire de connexion
const formRegister = document.getElementById("registerForm"); // Formulaire d'inscription
const formLogin = document.getElementById("loginForm");       // Formulaire de connexion

// Fonction pour afficher le formulaire d'inscription
btnRegister.addEventListener("click", (e) => {
  e.stopPropagation(); // Empêche que le clic se propage au document (et donc ferme le formulaire)
  formRegister.style.display = "block";   // Affiche le formulaire d'inscription
  formLogin.style.display = "none";       // Cache le formulaire de connexion
});

// Fonction pour afficher le formulaire de connexion
btnLogin.addEventListener("click", (e) => {
  e.stopPropagation(); // Empêche que le clic se propage au document
  formLogin.style.display = "block";      // Affiche le formulaire de connexion
  formRegister.style.display = "none";    // Cache le formulaire d'inscription
});

// On attend que la page soit entièrement chargée
window.addEventListener("DOMContentLoaded", () => {
  // Ajoute un écouteur de clic sur toute la page
  setTimeout(() => {
    document.addEventListener("click", (event) => {
      // Si le clic n'est PAS sur un des formulaires ou un des boutons
      if (
        !formRegister.contains(event.target) &&
        !formLogin.contains(event.target) &&
        !btnRegister.contains(event.target) &&
        !btnLogin.contains(event.target)
      ) {
        // On ferme les deux formulaires
        formRegister.style.display = "none";
        formLogin.style.display = "none";
      }
    });
  }, 50); // On attend 50ms pour que les clics des boutons soient traités avant
});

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


</body>

</html>
