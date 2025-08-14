<!DOCTYPE html>
<html lang="es">
  <head>    
  <!-- Boostrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-38CHBJP6EY"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-38CHBJP6EY');
</script>

    
    <?php
  
  if (isset($dataBase)) {
            foreach($dataBase as $fila){
              $og_title = $fila['titulo'];
              $og_id = base_url()."index.php/menu/noticia/".$fila['id'];    
              $og_description = strip_tags($fila['descripcion']);
              $og_image2 = base_url()."application/assets/bd/noticia/".$fila['adjunto'];
              $og_image = "https://seu.unsl.edu.ar/application/assets/bd/noticia/".$fila['adjunto']; ?>



      <!-- meta globales -->
      <meta property="og:site_name" content="Secretaría de extensión universitaria">
      <meta property="og:locale" content="es_ES" />
      <meta property="og:url" content="<?php echo htmlspecialchars($og_id);?>"/>
      <!--meta property="fb:app_id" content="415093282703423" /-->
      <meta property="og:type" content="website" />
      <meta property="og:title" content="<?php echo htmlspecialchars($og_title);?>"/>    
      <meta property="og:description" content="<?php echo htmlspecialchars($og_description);?>"/>    
      <meta property="og:image" itemprop="image" content="<?php echo htmlspecialchars($og_image);?>"/>
      <!--meta property="og:image:url" itemprop="image" content="<?php echo htmlspecialchars($og_image);?>"/-->
      <!--meta property="og:image:secure_url" content="<?php echo htmlspecialchars($og_image2);?>" /-->
      <!-- Size of image. Any size up to 300. Anything above 300px will not work in WhatsApp -->
      <!--meta property="og:image:width" content="300"/-->
      


      <!-- Para whatsapp -->      
      
      <meta property="og:image:type" content="image/jpeg"/>

      
      <!-- Para twitter -->
      <meta name="twitter:card" content="summary_large_image" />
      <meta name="twitter:description" content="<?php echo htmlspecialchars($og_description);?>" />
      <meta name="twitter:title" content="<?php echo htmlspecialchars($og_title);?>" />
      <meta name="twitter:image" content="<?php echo htmlspecialchars($og_image);?>" />

      <!-- Para facebook, SMS -->      
      <!--meta property="og:image:width" content="1200" />
      <meta property="og:image:height" content="630" /-->
      <meta property="og:image:alt" content="<?php echo htmlspecialchars($og_description);?>" />

    <?php
      }
     }else{
      ?>
      <meta property="og:site_name" content="Secretaría de Extensión Universitaria | Universidad Nacional de San Luis" />
      <meta property="og:locale" content="es_ES" />
      <meta property="og:url"                content="https://seu.unsl.edu.ar" />
      <meta property="og:type"               content="website" />
      <meta property="og:title"              content="Secretaría de Extensión Universitaria | Universidad Nacional de San Luis" />
      <meta property="og:description"        content="La Secretaría de Extensión Universitaria (SEU) de la Universidad Nacional de San Luis (UNSL) busca contribuir al desarrollo cultural, la transferencia científica y tecnológica, la divulgación científica, la prestación de servicios y toda otra actividad tendiente a consolidar la relación entre la Universidad y el resto de la Sociedad. Promueve, auspicia y gestiona experiencias de formación, actividades artísticas y académicas, y la ejecución de proyectos que propician la transferencia de conocimientos y herramientas a partir del trabajo de campo de integrantes de la comunidad universitaria, en respuesta a necesidades y problemáticas de distintos sectores de la sociedad." />
      <meta property="og:image"              content="https://seu.unsl.edu.ar/application/assets/logos/portada.jpg" />
      <?php 
     } 
    ?>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="Secretaría de Extensión Universitaria - Universidad Nacional de San Luis">
    <meta name="description" content="La Secretaría de Extensión Universitaria (SEU) de la Universidad Nacional de San Luis (UNSL) busca contribuir al desarrollo cultural, la transferencia científica y tecnológica, la divulgación científica, la prestación de servicios y toda otra actividad tendiente a consolidar la relación entre la Universidad y el resto de la Sociedad. Promueve, auspicia y gestiona experiencias de formación, actividades artísticas y académicas, y la ejecución de proyectos que propician la transferencia de conocimientos y herramientas a partir del trabajo de campo de integrantes de la comunidad universitaria, en respuesta a necesidades y problemáticas de distintos sectores de la sociedad.">
    <meta name="keywords" content="universidad, san luis, educación, carreras, argentina, facultad, estudiar, universidad nacional">
    <link rel="icon" type="image/png" href="<?php echo base_url(); ?>application/assets/logos/faviconSeu.png">

    


    <title>Secretaría de Extensión Universitaria | Universidad Nacional de San Luis</title>
    <!-- modal -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

    

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="<?php echo base_url(); ?>home/js/wow.min.js"></script>
    
    <!-- Bootstrap CSS>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script-->


    <!-- Bootstrap CSS >
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous"-->  


              


    
    

    <!-- reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <!----  
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script-->

    <!-- Custom fonts for this template-->
    <link href="<?php echo base_url();?>home/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template-->
    <link href="<?php echo base_url();?>home/css/sb-admin.css" rel="stylesheet">
    
   <script src="<?php echo base_url(); ?>home/js/wow.min.js"></script>
   </head> 
  <body class="color-fondo-pagina contenedor">
    <?php echo base_url(); ?>
    <style type="text/css">


    /*------------ SEU PERSONALIZADO ------------*/
    /*.container{ max-width:1800px !important;}*/
     @media only screen and (min-width: 1800px) {
     .contenedor{
      width: 1800px;
      left: -100%;
      right: -100%;
      top: -100%;
      bottom: -100%;
      margin: auto;
      

    }
   }
    .thumbnail{
        position: relative;
        margin: 0px -15px 0px -15px;        
        height: 100%;
        width: 100%;
        max-height: 420px;
        object-fit: cover;        
        object-position: center center;}     
        
    .containerInicio{
      width: 100px;
      height: 100px;
      overflow: hidden;
      margin-bottom: 0px;
      position: flex;
    }
    .containerInicio > .crop{
      position: absolute;
      left: -100%;
      right: -100%;
      top: -100%;
      bottom: -100%;
      margin: auto;
      min-height: 100%;
      min-width: 100%;
    }

    .imagenNoticia{
        border-radius: 14px;
        max-width: 100%;
        position: relative;

      }
      .portada{
        width: 100%;        
        position: flex;
      }
      .containerMin{
      width: 200px;
      height: 250px;
      overflow: hidden;
      margin-bottom: : 0px;
      position: flex;
      border-radius: 14px;
    }
    .containerr{
      width: 200px;
      height: 400px;
      overflow: hidden;
      margin-bottom: : 0px;
      position: relative;
    }
    .containerr > .crop{
      position: absolute;
      left: -100%;
      right: -100%;
      top: -100%;
      bottom: -100%;
      margin: auto;
      min-height: 100%;
      min-width: 100%;
    }
    
    @media only screen and (max-width: 574px) {
        .containerMin{
          width: 100%;
          height: 200px;
          overflow: hidden;
          margin-bottom: : 0px;
          position: relative;
          border-radius: 14px;
        }
        .containerr{
          width: 200px;
          height: 150px;
          overflow: hidden;
          margin-bottom: : 0px;
          position: relative;
        }
        .display-4{
          font-size: 38px;
        }
        .textoSlider{
          font-size:12px;
        }        
      } 

    .imagenRedonda{
      border-radius: 50%;
    }

    .sombra{
      box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
    }    

    a{
        text-decoration-color: #B40404;
      }
      a:hover{
         text-decoration-color: #FE2E2E;
         text-decoration: none;
      }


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
    .oscurecer {
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.3);
    }
      


      .dot {
          cursor: pointer;
          height: 15px;
          width: 15px;
          margin: 0 2px;
          background-color: #bbb;
          border-radius: 50%;
          display: inline-block;
          transition: background-color 0.6s ease;
        }
        .activeDot, .dot:hover {
          background-color: #717171;
        }      
      .color-fondo-pagina{background-color:#ECECEC;}
      .margen-superior-cuerpo-pagina{padding-top: 5rem;}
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
      @media only screen and (max-width: 991px) {
        .noticiamovil{          
          height: 400px;
          overflow: hidden;
          margin-bottom: : 0px;
          position: flex;
          object-position: center center;
         
        }
        .containerr{
          width: 200px;
          height: 150px;
          overflow: hidden;
          margin-bottom: : 0px;
          position: relative;
        }
        .display-4{
          font-size: 38px;
        }
        .noticiamovil{
          height: 500px;   
        }
      } 
      .thumbnailNotiPrincipal{
        position: relative;        
        padding: 0px 0px 0px 0px;
        margin: 0px 0px 0px 0px;                                
        object-fit: cover;        
        object-position: center center;}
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
      @media only screen and (max-width: 400px) {
        .backgroundNoti{padding-bottom: 150px;}
        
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
      div.subt{        
      }
      div.tit{}   

      @media screen and (max-width: 500px) {
        div.subt {
          font-size: 12px;
        }
        div.tit {
          font-size: 16px;
        }
        .textowebinar {          
          font-size: 7px;                   
                 }
        .webinar {
          width: 60px;          
        }
        .itemsalineados{
          display: inline-block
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
      a{
        text-decoration-color: #8a0c18;
      }
      h1{
      font-size:25px;
      font-weight: bold;
      }
      h2{
        font-size: 20px;
        font-weight: bold;
        text-decoration-color: #8a0c18;
      }
      h3{
        font-size: 18px;
        text-decoration-color: #8a0c18;
      }
      h4{
        font-size: 2vw;
        overflow-wrap: break-word;        
      }
      .h7{
        font-size: 2.5vw;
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

    
      /*On smaller screens, decrease text size */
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
      ul#menuHeader li a:after{
        text-decoration: #B40404;      
        position: absolute;
        bottom: 7px;
        left: 0px;
        width: 100%;
        height: 4px;
        background-color: #B40404;
        content: "";
        opacity: 0;
        transition: opacity 0.3 ease 0s, transform 0.3s ease 0s;
        transform: translateY(20px);        
      }
      ul#menuHeader li a:hover:after{
        opacity:1;
        transform: translateY(15px);
        text-decoration: red;  
      }

      .opacidadAnulada{
        opacity: 1;
      }





    </style>
    
    
  
  <link itemprop="thumbnailUrl" href="<?php echo htmlspecialchars($og_image);?>">

<span itemprop="thumbnail" itemscope itemtype="http://schema.org/ImageObject">
<link itemprop="url" href="<?php echo htmlspecialchars($og_image);?>">
</span>
    <div class="fixed-top">
      <?php  if($this->session->userdata('acceso')== 'admin'){ ?>
    <header>
        <nav class="navbar navbar-expand navbar-dark flex-column flex-md-row bd-navbar" style="background-color: #2D2D2D;">
            <div class="container">                
                    <ul class="nav navbar-nav ml-auto ">                        
                        <a href="<?php echo base_url(); ?>index.php/menu/administrador" class="btn btn-outline-light btn-sm"><i class="fas fa-user-circle fa-fw"></i>Panel de administración</a>
                    </ul>                
            </div>
        </nav>
    </header>
    <?php  } ?>
    <nav class="navbar navbar-light navbar-expand-md navigation-clean-search fixed sombra" style="background-color: #8a0c18;">
    <div class="container">
      <a class="navbar-brand" href="<?php echo base_url(); ?>">
        <img src="<?php echo base_url(); ?>application/assets/logos/logoSecretariaDeExtensionUniversitaria.png" width="150" class="d-inline-block align-top" alt="Escudo SEU Secretaría de Extensión Universitaria">
      </a>
      <button data-toggle="collapse" data-target="#navcol-1" class="navbar-toggler"><span class="sr-only">Toggle navigation</span><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navcol-1">
              <ul class="navbar-nav pull-md-right">
                <!--li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url(); ?>" style="color: #FFFFFF">
                    INICIO
                  </a>
                </li-->
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url(); ?>index.php/menu/institucional/institucional" title="Organigrama de la UNSL" style="color: #FFFFFF">
                    INSTITUCIONAL</a>
                </li>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false" title="Conocé todos los cursos y talleres que te brinda la SEU" style="color: #FFFFFF">
                    FORMACIÓN
                  </a>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/diplomaturas">Diplomaturas</a>
                    <a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/capacitaciones" >Capacitaciones</a>
                  </div>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url(); ?>index.php/menu/extension" title="Información de proyectos extensionistas" style="color: #FFFFFF">
                    EXTENSIÓN
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url(); ?>index.php/menu/gestionCultural" title="Centro cultural, microcine, elencos..." style="color: #FFFFFF">
                    RESERVAS
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url(); ?>index.php/menu/gestionElencos" title="Centro cultural, microcine, elencos..." style="color: #FFFFFF">
                    ELENCOS
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url(); ?>index.php/menu/becas" title="Becas SEU" style="color: #FFFFFF">
                    BECAS
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="http://www.neu.unsl.edu.ar/wp-content/uploads/2022/06/Entre-lazos-n%C2%B01.pdf" title="Revista de extensión Entre Lazos" target="_blank" style="color: #FFFFFF">
                    REVISTA
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url(); ?>index.php/menu/noticias/principal" title="Prensa de SEU" style="color: #FFFFFF">
                    NOTICIAS
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="http://unsl.edu.ar" title="Sitio Universidad Nacional de San Luis" style="color: #FFFFFF" target="_blank">
                    UNSL
                  </a>
                </li>
              </ul>
              <div class="row col-sm-4">
                <div class="col-2">
                  <a class="nav-link" href="https://www.facebook.com/extension.unsl" title="Fan Page Facebook de la Secretaría de extensión Universitaria" target="_blank">
                    <img src="<?php echo base_url(); ?>application/assets/iconos/redes-sociales/logofb.png" width="30px" alt="Logo Facebook">
                  </a>
                </div>
                 <div class="col-2">
                  <a class="nav-link" href="https://www.instagram.com/extension.unsl/" title="Instagram de la SEU" target="_blank">
                    <img src="<?php echo base_url(); ?>application/assets/iconos/redes-sociales/logoinsta.png" width="30px" alt="Logo Instagram">
                  </a>
                </div>
                <div class="col-2">
                  <a class="nav-link" href="https://www.youtube.com/channel/UCxS_DtrkkrZ0c1gB9NTlmFg" title="Youtube de la SEU" target="_blank">
                    <img src="<?php echo base_url(); ?>application/assets/iconos/redes-sociales/logoyt.png" width="30px" alt="Logo Youtube">
                  </a>
                </div>                
            </div>
          </div>
      </div>
  </nav>
</div>
