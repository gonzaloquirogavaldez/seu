<!DOCTYPE html>
<html lang="es">
  <head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" href="<?php echo base_url(); ?>application/assets/logos/faviconSeu.png">
    <title>SEU Secretaría de Extensión Universitaria | Panel de administración</title>

    <meta property="og:title" content="SEU Secretaría de Extensión Universitaria"/>
    <meta property="og:url" content="http://seu.unsl.edu.ar"/>
      
      


    <!-- Bootstrap core CSS-->
    <link href="<?php echo base_url();?>home/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom fonts for this template-->
    <link href="<?php echo base_url();?>home/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template-->
    <link href="<?php echo base_url();?>home/css/sb-admin.css" rel="stylesheet">
    




    <style type="text/css">        
      .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active { 
       background-color: #2E2E2E;       
      }
      div.dropdown-menu.dpd2.show{
        background-color: gray; 
        position: absolute;
        background-position: absolute;
        color: white;           
      }
      a.dropdown-item:hover{
        background-color: gray;
        color:white;
      }
      
    </style>
<script src="https://cdn.tiny.cloud/1/63oyb6y0m2nzvxutyqnt3h97hf0gg65n5j0xs7vtqguxwgrb/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
  </head>
<!-- Bootstrap core CSS-->
    <link href="../../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom fonts for this template-->
    <link href="../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

    <!-- Page level plugin CSS-->
    <link href="../../vendor/datatables/dataTables.bootstrap4.css" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../../css/sb-admin.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>


  <body id="page-top">
    <nav class="navbar navbar-expand navbar-dark bg-dark static-top">

      <img src="<?php echo base_url();?>/application/assets/logos/seuLogoColor.png" width="40px"> &nbsp;
      <a class="navbar-brand mr-1" href="<?php echo base_url();?>index.php/menu/administrador"> SEU secretaría de extensión universitaria | Panel de administración</a>

      <a href="<?php echo base_url(); ?>" class="btn btn-outline-light btn-sm" target="_blank"> <i class="fa fa-home"></i> ir a sitio principal</a> 

      <!-- Navbar Search -->
      <?php if ($this->session->userdata('user')== 'prensa'){ ?>
        <form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-3 my-2 my-md-0" method="get" action="<?php echo base_url();?>index.php/menu/busquedaNoticia">
          <div class="input-group">
          <input type="text" class="form-control"  name="busqueda" aria-label="Search" aria-describedby="basic-addon2" placeholder="Buscar noticia...">          
          <div class="input-group-append">
            <button class="btn btn-danger" type="submit">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </div>
      </form>
      <?php } ?>
      <?php if ($this->session->userdata('user')== 'admin'){ ?>
      <form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-3 my-2 my-md-0" method="get" action="<?php echo base_url();?>index.php/menu/busqueda">
        <div class="input-group">
          <input type="text" class="form-control"  name="busqueda" aria-label="Search" aria-describedby="basic-addon2" placeholder="Buscar proyecto...">          
          <div class="input-group-append">
            <button class="btn btn-danger" type="submit">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </div>
      </form>
    <?php } ?>
    <?php if ($this->session->userdata('user')== 'usuario'){ ?>
      <form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-3 my-2 my-md-0" method="get" action="<?php echo base_url();?>index.php/menu/busqueda">
        <div class="input-group">
          <input type="text" class="form-control"  name="busqueda" aria-label="Search" aria-describedby="basic-addon2" placeholder="Buscar (sólo administrador)..." disabled>          
          <div class="input-group-append">
            <button class="btn btn-danger" type="submit" disabled>
              <i class="fas fa-search"></i>
            </button>
          </div>
        </div>
      </form>
    <?php } ?>

      <!-- Navbar -->

      <ul class="navbar-nav ml-auto ml-md-0">        
        <li class="nav-item dropdown no-arrow">
          <a class="nav-link dropdown-toggle" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-user-circle fa-fw"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
            <algo class="dropdown-item"> <?php echo ($this->session->userdata('nombre')); ?> | <?php echo ($this->session->userdata('user')); ?> </algo>
            <a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/editarInfo" >Editar información personal</a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">Cerrar sesión</a>
          </div>
        </li>
      </ul>

    </nav>

    <div id="wrapper">
