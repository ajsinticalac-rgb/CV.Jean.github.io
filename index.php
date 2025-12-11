<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Jean Paul Sinticala Caceres</title>

    <!-- Logo superior -->
    <link rel="icon" href="img/icono.ico">

    <!--================ CDN CSS ================-->
      <!-- AOS animation -->
      <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

      <!-- Bootstrap 5.0.2 -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
      
      <!-- Bootstrap Icon 1.10.3 -->
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

      <!-- Box icons 2.1.4 -->
      <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

      <!-- GLightbox (para visualizador de portafolio) -->
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />

      <!-- swiper (para slider de portafolio) -->
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css"/>
    <!--=========================================-->

    <!-- Template Main CSS File -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/header.css" rel="stylesheet">
    <link href="css/about.css" rel="stylesheet">
    <link href="css/educa.css" rel="stylesheet">
    <link href="css/services.css" rel="stylesheet">
    <link href="css/portafolio.css" rel="stylesheet">
    <link href="css/contact.css" rel="stylesheet">
    <link href="css/footer.css" rel="stylesheet">
    <!-- <link href="css/testimonial.css" rel="stylesheet"> SE AÑADIRA MAS ADELANTE -->

    <!-- Quitar anuncio -->
    <style>
        	#ultimo + div{
            		visibility: hidden;
        	}
    	</style>
  </head>

  <body>
    <!--============== Header ==============-->
    <?php include("include/header.php"); ?>

    <main id="main">

      <!--======= About Section =======-->
      <?php include("include/about.php"); ?>

      <!--=== Educacion y Capacitacion Section ===-->
      <?php include("include/educa.php"); ?>

      <!--=== Experiencia Laboral Section ===-->
      <?php include("include/experiencia.php"); ?>

      <!--======= Portfolio Section =======-->
      <?php include("include/portafolio.php"); ?>

      <!--======= Testimonials Section =======-->
      <!-- include("include/testimonial.php") SE AÑADIRA EN UN FUTURO--> 

      <!--======= Contact Section =======-->
      <?php include("include/contact.php"); ?>

    </main>

    <!--======= Footer =======-->
    <footer id="footer">
      <div class="container">
        <div class="copyright">
          &copy; Todos los derechos reservados
        </div>
        <div class="credits">
          Hecho por <a href="#">Jean</a> con <i class='bx bx-heart' style='color: tomato;'></i>
        </div>
      </div>
    </footer>

    <!--======= Boton que sube =======-->
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!--================ CDN JS ================-->
      <!-- AOS animation -->
      <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

      <!-- Bootstrap 5.0.2 -->
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    
      <!-- PureCounter Vanilla -->
      <script src="https://cdn.jsdelivr.net/npm/@srexi/purecounterjs/dist/purecounter_vanilla.js"></script>

      <!-- GLightbox (para visualizador de portafolio) -->
      <script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>

      <!-- Isotope Layout (para filtrar portafolio) -->
      <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>

      <!-- swiper (para slider de portafolio) -->
      <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>

      <!-- Aun por descubrir -->
      <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
    <!--========================================-->

    <!-- Main JS -->
    <script src="js/main.js"></script>

    <!-- Quitar anuncio -->
    <div id="ultimo"></div>
  </body>
</html>