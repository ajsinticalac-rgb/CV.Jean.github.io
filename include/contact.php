<section id="contact" class="contact">
  <div class="container">
    <div class="section-title">
      <h2>Contacta conmigo</h2>
      <p>¿Buscar digitalizar tu negocio o servicio? Contactame y comienza a diversificarte.</p>
    </div>
    <div class="row" data-aos="fade-in">
      <div class="col-lg-5 d-flex align-items-stretch">
        <div class="info">
          <div class="email">
            <i class="bi bi-envelope"></i>
            <h4>Correo:</h4>
            <p>jeanpaulsinticalacaceres@gmail.com</p>
            <p>jeanpaulsinticala@gmail.com</p>
            <p>a_jsinticalac@unjbg.edu.pe</p>
            <p>jeanpaulsinticala@hotmail.com</p>
          </div>
          <div class="phone">
            <i class="bi bi-phone"></i>
            <h4>Celular:</h4>
            <p>+51 998 255 450</p>
            <p>+51 935 765 795</p>
          </div>
        </div>
      </div>
      <div class="col-lg-7 mt-5 mt-lg-0 d-flex align-items-stretch">
        <form action="php/envio.php" method="post" class="php-email-form">
          <div class="row">
            <div class="form-group col-md-6">
              <label for="name">Tu nombre</label>
              <input type="text" name="nombre" class="form-control" id="name" required>
            </div>
            <div class="form-group col-md-6">
              <label for="name">Asunto</label>
              <input type="text" class="form-control" name="asunto" id="subject" required>
            </div>
          </div>
          <div class="form-group">
            <label for="name">Mensage</label>
            <textarea class="form-control" name="mensaje" rows="10" required></textarea>
          </div>
          <div class="text-center"><button type="submit" id="send">Enviar Mensaje</button></div>
        </form>
      </div>
    </div>
  </div>
</section>