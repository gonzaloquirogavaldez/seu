
<!doctype html>
<html lang="en">
  <head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/css/bootstrap.min.css" />
  <style>
    .posts{
      display: -webkit-box;
      display: -webkit-flex;
      display: -ms-flexbox;
      display: flex;
      flex-wrap: wrap;
    }
    .like-comment{
      font-size: 10px;
      color:#333;
      padding-bottom: 40px;
      font-weight: bold;
    }
  </style>    
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Universidad Nacional de San Luis</title>
    <link rel="icon" type="image/png" href="application/assets/img/escudo-unsl-84x84.png">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">
   
    <style type="text/css">
      .color-fondo-pagina{background-color:#ECECEC;}
      .margen-superior-cuerpo-pagina{padding-top: 6rem;}
      .color-fondo-pregrado{background-color:#2088C3;}
      .color-fondo-grado{background-color: #349BD6;}
      .color-fondo-posgrado{background-color: #5EB4E4;}
      .altura-btn{padding: 5px}
      .encabezado-6{font-size: 0.80rem;}
      .color-unsl{background-color: #1F2449;}
      .color-fqbyf{background-color: #008D3B;}
      .color-fcs{background-color: #A5C614;}
      .color-fapsi{background-color: #F4B318;}
      .color-fch{background-color: #ED6F03;}
      .color-fcfmyn{background-color: #E42420;}
      .color-ipau{background-color: #972F70;}
      .color-fcejs{background-color: #502773;}
      .color-fica{background-color: #4B707F;}
      .color-ftu{background-color: #996A16;}
      .sin-borde{border: 0; border-radius: 0;}
      .thumbnailNoti{
        position: relative;
        margin: 0px -15px 0px -15px;        
        height: 100%;
        max-height: 420px;
        object-fit: cover;        
        object-position: center center;}     
      .containerNoti {
        background-color: #FFA500;
        padding: 10px;} 
      .textNoti {
          width: 200px;
          height: 100px;
          background-color: transparent;
          padding: 10px;
          color: #0000FF;
          position: absolute;
          z-index: 1;} 
      .backgroundNoti {
          position:absolute;
          bottom: 0%;
          width: 100%;
          height: 30%;
          background-color: black;          
          margin: 0px 0px 0px -15px;
          padding: 15px;} 
      .trans {opacity: 0.8;}
      .textoNoticia{
        text-align: left;        
      }
      .nopadding {
        padding: 0 !important;
        margin: 0 !important;
        }
      .ubicacionBoton{
        position: relative;
        margin-bottom: 5px;
      }      
      .vertical-center {
        margin: 0;
        position: absolute;
        top: 50%;
        -ms-transform: translateY(-50%);
        transform: translateY(-50%);
      }
      div.subt{}
      div.tit{}   

      @media screen and (max-width: 500px) {
        div.subt {
          font-size: 12px;
        }
        div.tit {
          font-size: 16px;
        }
      }
      .carreras2020-fondobw{
        
        background-image:url('<?php echo base_url(); ?>application/assets/img/carreras2020/fondobw.jpg');
       
        /* Full height */
        height: 100%;

        /* Create the parallax scrolling effect */
        background-attachment: fixed;
        background-position: center;
        background-repeat: no-repeat;
        background-size: 1366px;
      }
      @media only screen and (max-device-width: 500px) {
        div.carreras2020-fondobw {
          background-attachment: scroll;
        }
      } 

      .carreras2020-fondo{
        
        background-image:url('<?php echo base_url(); ?>application/assets/img/carreras2020/fondo.jpg');
       
        /* Full height */
        height: 100%;

        /* Create the parallax scrolling effect */
        background-attachment: fixed;
        background-position: center;
        background-repeat: no-repeat;
        background-size: 1366px;
      }
      @media only screen and (max-device-width: 500px) {
        div.carreras2020-fondo {
          background-attachment: scroll;
        }
      }      
      .imag:hover {
        /* Start the shake animation and make the animation last for 0.5 seconds */
        animation: shake 0.5s;

        /* When the animation is finished, start again */
        animation-iteration-count: infinite;
      }

      @keyframes shake {
        0% { transform: translate(1px, 1px) rotate(0deg); }
        10% { transform: translate(-1px, -2px) rotate(-1deg); }
        20% { transform: translate(-3px, 0px) rotate(1deg); }
        30% { transform: translate(3px, 2px) rotate(0deg); }
        40% { transform: translate(1px, -1px) rotate(1deg); }
        50% { transform: translate(-1px, 2px) rotate(-1deg); }
        60% { transform: translate(-3px, 1px) rotate(0deg); }
        70% { transform: translate(3px, 1px) rotate(-1deg); }
        80% { transform: translate(-1px, -1px) rotate(1deg); }
        90% { transform: translate(1px, 2px) rotate(0deg); }
        100% { transform: translate(1px, -2px) rotate(-1deg); }
      }
      .carrerasImg:hover{
        -webkit-filter: grayscale(100%); /* Convierte en gris los botones de carreras */
        filter: grayscale(100%);
      }
      .inclusionImg{
        -webkit-filter: grayscale(100%); /* Convierte en gris los botones de carreras */
        filter: grayscale(100%);
      }
      .inclusionImg:hover{
        -webkit-filter: grayscale(0%); /* Convierte en gris los botones de carreras */
        filter: grayscale(0%);
      }
      h1{
      font-size:18px;
      font-weight: bold;
      }
      h2{
        font-size: 16px;
        font-weight: bold;
        text-decoration-color: #007bff;
      }
      h3{
        font-size: 14px;
        text-decoration-color: #007bff;
      }
      h4{
        font-size: 2vw;
        overflow-wrap: break-word;        
      }
      .contenedorAcc {
        position: relative;
        text-align: center;
        color: white;
      }
      .centered {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
      }
      .modal-content {
        background-color: #fefefe;
        margin: auto;
        padding: 5px;
        border: 1px solid #888;
        width: 80%;
      }
      /* Modal Header */
      .modal-header {
        padding: 2px 16px;        
      }

      /* Modal Body */
      .modal-body {padding: 2px 16px;}

      /* Modal Footer */
      .modal-footer {
        padding: 2px 16px;
      }

      /* CSS DEL SLIDER */
      *{box-sizing:border-box}

      /* Slideshow container */
      .slideshow-container {  
        position: relative;
        margin: auto;
      }

      /* Hide the images by default */
      .mySlides {
        display: none;
      }

      /* Next & previous buttons */
      .prev, .next {
        cursor: pointer;
        position: absolute;
        top: 50%;
        width: auto;
        margin-top: -22px;
        padding: 16px;
        color: white;
        font-weight: bold;
        font-size: 18px;
        transition: 0.6s ease;
        border-radius: 0 3px 3px 0;
        user-select: none;
      }

      /* Position the "next button" to the right */
      .next {
        right: 0;
        border-radius: 3px 0 0 3px;
      }

      /* On hover, add a black background color with a little bit see-through */
      .prev:hover, .next:hover {
        background-color: rgba(0,0,0,0.8);
      }

     

      /* Number text (1/3 etc) */
      .numbertext {
        color: #f2f2f2;
        font-size: 12px;
        padding: 8px 12px;
        position: absolute;
        top: 0;
      }

    
      On smaller screens, decrease text size */
      @media only screen and (max-width: 300px) {
        .prev, .next, {font-size: 11px}
        
      }      

      /* LOADER CODE CSS*/
      .loader-page {
        position: fixed;
        z-index: 25000;
        background: rgb(255, 255, 255);
        left: 0px;
        top: 0px;
        height: 100%;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition:all .3s ease;
      }
      .loader-page::before {
        content: "";
        position: absolute;
        border: 2px solid rgb(50, 150, 176);
        width: 60px;
        height: 60px;
        border-radius: 50%;
        box-sizing: border-box;
        border-left: 2px solid rgba(50, 150, 176,0);
        border-top: 2px solid rgba(50, 150, 176,0);
        animation: rotarload 1s linear infinite;
        transform: rotate(0deg);
      }
      @keyframes rotarload {
          0%   {transform: rotate(0deg)}
          100% {transform: rotate(360deg)}
      }
      .loader-page::after {
        content: "";
        position: absolute;
        border: 2px solid rgba(50, 150, 176,.5);
        width: 60px;
        height: 60px;
        border-radius: 50%;
        box-sizing: border-box;
        border-left: 2px solid rgba(50, 150, 176, 0);
        border-top: 2px solid rgba(50, 150, 176, 0);
        animation: rotarload 1s ease-out infinite;
        transform: rotate(0deg);
      }




    </style>
    
    
  </head> 
  <body class="color-fondo-pagina">
    <!-- Encabezado -->
    <header>
      <div class="fixed-top" style="background-color: #30408B;">
        <div class="container">
          <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #30408B;">
            <a class="navbar-brand" href="http://www.unsl.edu.ar">
              <img src="<?php echo base_url(); ?>application/assets/logos/logo-unsl-negativo2.png" width="150" class="d-inline-block align-top" alt="Escudo UNSL">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav mr-auto">
                <li class="nav-item <?php $uri = $_SERVER['REQUEST_URI'];if(isset($uri) && $uri === '/'){echo 'active';} ?>">
                  <a class="nav-link" href="<?php echo base_url(); ?>">
                    INICIO <?php $uri = $_SERVER['REQUEST_URI'];if(isset($uri) && $uri === '/'){echo '<span class="sr-only">(current)</span>';} ?>
                  </a>
                </li>
                <li class="nav-item <?php $uri = $_SERVER['REQUEST_URI'];if(isset($uri) && $uri === '/index.php/menu/institucional/institucional'){echo 'active';} ?>">
                  <a class="nav-link" href="<?php echo base_url(); ?>index.php/menu/institucional/institucional" title="Organigrama de la UNSL">
                    INSTITUCIONAL <?php $uri = $_SERVER['REQUEST_URI'];if(isset($uri) && $uri === '/index.php/menu/institucional/institucional'){echo '<span class="sr-only">(current)</span>';} ?></a>
                </li>
                <li class="nav-item <?php $uri = $_SERVER['REQUEST_URI'];if(isset($uri) && $uri === '/index.php/menu/institucional/carreras'){echo 'active';} ?>">
                  <a class="nav-link" href="<?php echo base_url(); ?>index.php/menu/institucional/carreras" title="Conocé toda la oferta académica que ofrece la UNSL">
                    CARRERAS <?php $uri = $_SERVER['REQUEST_URI'];if(isset($uri) && $uri === '/index.php/menu/institucional/carreras'){echo '<span class="sr-only">(current)</span>';} ?></a>
                </li>
                <li class="nav-item <?php $uri = $_SERVER['REQUEST_URI'];if(isset($uri) && $uri === '/index.php/menu/institucional/ingreso'){echo 'active';} ?>">
                  <a class="nav-link" href="<?php echo base_url(); ?>index.php/menu/institucional/ingreso" title="Información para Ingresantes">
                    INGRESO <?php $uri = $_SERVER['REQUEST_URI'];if(isset($uri) && $uri === '/index.php/menu/institucional/ingreso'){echo '<span class="sr-only">(current)</span>';} ?>
                  </a>
                </li>
                <!--li class="nav-item">
                  <a class="nav-link" href="http://www.noticias.unsl.edu.ar/#cta" title="Eventos, convocatorias y fechas importantes de la UNSL" target="_blank">AGENDA</a>
                </li-->
                <li class="nav-item <?php $uri = $_SERVER['REQUEST_URI'];if(isset($uri) && $uri === '/index.php/menu/institucional/medios'){echo 'active';} ?>">
                  <a class="nav-link" href="<?php echo base_url(); ?>index.php/menu/institucional/medios" title="Medios de Comunicación de la UNSL">
                    MEDIOS <?php $uri = $_SERVER['REQUEST_URI'];if(isset($uri) && $uri === '/index.php/menu/institucional/medios'){echo '<span class="sr-only">(current)</span>';} ?>
                  </a>
                </li>
              </ul>
              <div class=" row col-md-4 col-sm-8 d-flex justify-content-end pr-2">
                <div class="col-2 pl-2">
                  <a class="nav-link" href="https://www.facebook.com/noticias.unsl/" title="Fan Page Facebook de la UNSL" target="_blank">
                    <img src="<?php echo base_url(); ?>application/assets/iconos/redes-sociales/logofb.png" width="30px" alt="Logo Facebook">
                  </a>
                </div>
                 <div class="col-2 pl-1">
                  <a class="nav-link" href="https://www.instagram.com/unslactiva/" title="Instagram de la UNSL" target="_blank">
                    <img src="<?php echo base_url(); ?>application/assets/iconos/redes-sociales/logoinsta.png" width="30px" alt="Logo Instagram">
                  </a>
                </div>
                 <div class="col-2 pl-1">
                  <a class="nav-link" href="https://www.youtube.com/channel/UC1NJ3ir99QUd0ErmD1-q-JA/videos" title="Canal de Youtube de la UNSL" target="_blank">
                    <img src="<?php echo base_url(); ?>application/assets/iconos/redes-sociales/logoyt.png" width="30px" alt="Logo Youtube">
                  </a>
                </div>
                 <div class="col-2 pl-1 pr-2">
                  <a class="nav-link" href="https://twitter.com/noticiasUNSL" title="Twitter de la UNSL" target="_blank">
                    <img src="<?php echo base_url(); ?>application/assets/iconos/redes-sociales/logotw.png" width="30px" alt="Logo Twitter">
                  </a>
                </div>
                <!--div class="col-4" style="margin: 0 0 0 0;">                  
                  <input class="form-control" id="myInput" type="text" placeholder="Buscador">
                </div-->
              </div>              
            </div>
          </nav>
        </div>
      </div>
    </header>