<!doctype html>
<html lang="es">
  <head>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-146125585-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-146125585-1');
</script>


    
    <title>Dr. Rafael Paez | Contacto</title>
    <meta charset="utf-8">
    <meta name="description" content="Odontólogo de Tucumán (Argentina) con especialidad en articulación temporo mandibular, dolor orofacial y ortodoncia. Se desempeña también como docente e investigador. ">
    <meta name="keywords" content="Rafael Paez, odontólogo, dentista, odontología, Tucumán, Yerba Buena, Argentina, articulación temporo mandibular, articulaciones temporomandibulares, ATM, ATM tucumán, disfunción temporo mandibular, dolor orofacial, ortodoncia, ortodoncia tucumán, brackets, brakets, dolor mandibula, mordida">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="apple-touch-icon" sizes="57x57" href="favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192"  href="favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon/favicon-16x16.png">
    <link rel="manifest" href="favicon/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">

    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">

    <link rel="stylesheet" href="fonts/ionicons/css/ionicons.min.css">
    <link rel="stylesheet" href="fonts/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">

    <script src="https://kit.fontawesome.com/007e783d51.js"></script>

      <meta property="og:title" content="Dr. Rafael Paez"/>
      <meta property="og:type" content="website"/>
      <meta property="og:image" content="/img/logowp.png"/>
      <meta property="og:url" content="https://www.rafaelpaez.com.ar/"/>
      <meta property="og:site_name" content="Dr. Rafael Paez"/>
      <meta property="og:description" content="Odontólogo tucumano con especialidad en ATM, dolor orofacial y ortodoncia"/>


    <!-- Theme Style -->
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    
  <!-- Header section -->
<?php include('inc/header.php'); ?> 
  <!-- Header section end -->


    
    <div class="section contacto stretch-section">
        <div class="row justify-content-center mb-5 element-animate">
          <div class="col-md-8 text-center mb-5">
            <h2 class="text-uppercase heading border-bottom mb-4 line-effect">Contacto</h2>
          </div>
        </div>
      </div>

                   <?php if(isset($_GET['envio']) && $_GET['envio']=='ok'){ ?>
                   <div class="msjok">Ocurrió un error inesperado.<br>Por favor, enviá un correo a <b>rafaelpaez515@gmail.com</b><br>y te contestaremos a la brevedad.</div>
                   <?php } ?>


    <section class="section contacto formulario">
      <div class="container">
        <div class="row">
          <div class="col-md-6 mb-5 element-animate">
            <form action="procesador_contacto.php" method="post">
              <div class="row">
                <div class="col-md-6 form-group">
                  <label for="nombre">Nombre y Apellido</label>
                  <input class="form-control form-control-lg"type="text" name="nombre" id="nombre" required />
                </div>
                <div class="col-md-6 form-group">
                  <label for="tel">Teléfono</label>
                  <input type="text" class="form-control form-control-lg" name="tel" id="tel" required />
                </div>
              </div>
              <div class="row">
                <div class="col-md-12 form-group">
                  <label for="email">E-mail</label>
                  <input class="form-control form-control-lg" type="text" name="email" id="email" required />
                </div>
              </div>
              <div class="row">
                <div class="col-md-12 form-group">
                  <label for="comentario">Mensaje</label>
                  <textarea name="comentario" id="comentario" class="form-control form-control-lg" cols="30" rows="8"></textarea>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 form-group">
                  <input type="submit" value="Enviar Mensaje" class="btn btn-primary btn-lg btn-block">
                </div>
              </div>
            </form>
 
 
          </div>
          <div class="col-md-1"></div>
          <div class="col-md-5 element-animate">
            
            <h5 class="text-uppercase mb-3">Dirección</h5>
            <p class="mb-5">Cariola 1700 &nbsp|&nbsp Yerba Buena &nbsp|&nbsp Argentina</p>
                      
            <h5 class="text-uppercase mb-3">Teléfono</h5>
            <p class="mb-5">(+54) 381 - 528 5433</p>

            <h5 class="text-uppercase mb-3">Horario de Atención y Turnos</h5>  
                <table class="mb-5">
                  <tr>
                    <td>Lunes</td>
                    <td>9:00 - 12:30</td>
                  </tr>
                  <tr>
                    <td>Martes</td>
                    <td>16:00 - 20:30</td>
                  </tr>
                  <tr>
                    <td>Miércoles</td>
                    <td>9:00 - 18:00</td>
                  </tr>
                  <tr>
                    <td>Jueves</td>
                    <td>16:00 - 20:30</td>
                  </tr>
                  <tr>
                    <td>Viernes</td>
                    <td>9:00 - 12:30</td>
                  </tr>
                </table>

            <h5 class="text-uppercase mb-3">Email</h5>
            <p class="mb-5"><a href="mailto:rafaelpaez515@gmail.com">rafaelpaez515@gmail.com</a></p>

          </div>
        </div>
      </div>
    <div>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3560.7711805765207!2d-65.29693512366302!3d-26.815413589147056!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x942242d6321efec5%3A0xd99a494ceb0e362d!2sCariola%201700%2C%20T4107CSF%20Yerba%20Buena%2C%20Tucum%C3%A1n!5e0!3m2!1ses!2sar!4v1741781033175!5m2!1ses!2sar" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    </section>

    

  <!-- Footer -->
<?php include('inc/footer.php'); ?>
  <!-- Footer end -->


    <!-- Modal -->
    <div class="modal fade" id="modalAppointment" tabindex="-1" role="dialog" aria-labelledby="modalAppointmentLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalAppointmentLabel">Contacto</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form action="procesador_contacto.php" method="post">
              <div class="form-group">
                <label for="nombre" class="text-black">Nombre y Apellido</label>
                <input type="text" class="form-control" name="nombre" id="nombre" required />
              </div>
              <div class="form-group">
                <label for="tel" class="text-black">Teléfono</label>
                <input type="text" class="form-control" name="tel" id="tel" required />
              </div>
              <div class="form-group">
                <label for="email" class="text-black">E-mail</label>
                <input type="text" class="form-control" name="email" id="email" required />
              </div>
              <div class="form-group">
                <label for="comentario" class="text-black">Mensaje</label>
                <textarea name="comentario" id="comentario" class="form-control" cols="30" rows="10"></textarea>
              </div>
              <div class="form-group">
                <input type="submit" value="Enviar Mensaje" class="btn btn-primary">
              </div>
            </form>
          </div>
         </div>
      </div>
    </div>

    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/bootstrap-datepicker.js"></script>
    <script src="js/jquery.timepicker.min.js"></script>
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>