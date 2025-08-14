 <!-- Sidebar -->
      <ul class="sidebar navbar-nav nav-tabs">
        <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url();?>index.php/menu/administrador">
            <i class="fas fa-fw fa-bookmark"></i>
            <span>Principal</span>
          </a>
        </li>
        <?php if (($this->session->userdata('user')== 'usuario') || ($this->session->userdata('user')== 'admin')){ ?>       
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">  <i class="fas fa-fw fa-archive"></i>
            <span>Proyectos</span></a>            
            <div class="dropdown-menu dpd2">
              <!--a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/ideaProyecto">Idea de Proyecto</a>           
              <div class="dropdown-divider"></div-->
               <!--?php if ($this->session->userdata('user')== 'admin'){ ?-->   
              <a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/adminPEIS">PEIS</a>             
              <div class="dropdown-divider"></div>
              <!--?php } ?-->
              <a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/adminPED">PED</a>             
              <div class="dropdown-divider"></div>
              <!--a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/adminPEII">PEII</a>
              <div class="dropdown-divider"></div-->
              <a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/proyectosAdmin">Ver todos</a>
              <div class="dropdown-divider"></div>
              <!--a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/proyectosPublicadosAdmin">Publicados</a-->
            </div>
        </li>
        <?php } ?>
        <?php if (($this->session->userdata('user')== 'prensa') || $this->session->userdata('user')== 'admin'){ ?>
        <li class="nav-item dropdown">          
          <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-fw fa-calendar-check"></i>
            <span>Convocatorias</span></a>
            <div class="dropdown-menu dpd2">
              <a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/nuevaConvocatoria">Crear nuevo</a>              
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/convocatorias">Ver todos</a>
            </div>
        </li>        
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-fw fa-folder"></i>
            <span>Resol. de Cursos</span></a>
            <div class="dropdown-menu dpd2">
              <a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/nuevoResCurso">Crear nuevo</a>              
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/ResolucionesCursos">Ver todos</a>
            </div>
        </li>     
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-fw fa-award"></i>
            <span>Diplomaturas</span></a>
            <div class="dropdown-menu dpd2">
              <a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/crearDiplomaturas">Crear nuevo</a>              
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/resolucionesDiplomaturas">Ver todos</a>
            </div>
        </li>   
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-fw fa-table"></i>
            <span>Cursos y Talleres</span></a>
            <div class="dropdown-menu dpd2">
              <a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/nuevoCursoTaller">Crear nuevo</a>              
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/cursoTaller">Ver todos</a>
            </div>
        </li>
        <?php } ?>
        <?php if (($this->session->userdata('user')== 'prensa') || ($this->session->userdata('user')== 'admin')){ ?>
        <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url();?>index.php/menu/bannerPrincipal">
            <i class="fas fa-fw fa-image"></i>
            <span>Banner Principal</span></a>
        </li>
        <?php } ?>
        <?php if (($this->session->userdata('user')== 'prensa') || $this->session->userdata('user')== 'admin'){ ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-fw fa-box"></i>
            <span>Elencos</span></a>
            <div class="dropdown-menu dpd2">
              <a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/nuevoElenco">Crear nuevo</a>              
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="<?php echo base_url();?>index.php/menu/elencos">Ver todos</a>
            </div>
        </li>    
        <?php } ?>
        <?php if ($this->session->userdata('user')== 'admin'){ ?>   
        <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url();?>index.php/menu/usuarios">
            <i class="fas fa-fw fa-user"></i>
            <span>Usuarios</span></a>
        </li>
        <?php } ?>
        <?php if (($this->session->userdata('user')== 'prensa') || ($this->session->userdata('user')== 'admin')){ ?>
        <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url();?>index.php/menu/noticiasAdmin">
            <i class="fas fa-fw fa-comment"></i>
            <span>Noticias</span></a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="<?php echo base_url();?>index.php/menu/mensajes">
            <i class="fas fa-fw fa-envelope"></i>
            <span>Mensajes</span></a>
        </li>
      <?php } ?>
      </ul>