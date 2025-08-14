      <div id="content-wrapper">

        <div class="container-fluid">
          <!-- Breadcrumbs-->
          <?php 
                     if (isset($dataBase)) {
                      foreach($dataBase as $filaData){ 

                   ?> 
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/administrador" class="text-danger">Inicio</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/proyectosAdmin" class="text-danger">Proyectos</a>
            </li>
            <li class="breadcrumb-item active">
              <?php echo $filaData['nombre']; ?>
            </li>
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">            
            <h4 class="display-4"><?php echo $filaData['nombre']; ?></h4>
              <div class="text-left"> 
            <div class="btn-group" role="group">
            <button id="btnGroupDrop1" type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Acciones
            </button>
            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
              <?php if ($this->session->userdata('user')== 'admin'){ ?>
                <a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/estado/proyecto/<?php echo $filaData['id']; ?>">Cambiar estado del proyecto</a>
              <?php } ?>
              <?php if ($this->session->userdata('user')== 'admin'){ ?>
              <a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/modificar/proyecto/<?php echo $filaData['id']; ?>">Editar</a>
              <?php } ?>
              <?php if (($this->session->userdata('user')== 'usuario') && ($filaData['estado'] != 'aprobado')){ ?>
              <a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/modificar/proyecto/<?php echo $filaData['id']; ?>">Editar</a>
              <?php } ?>
              <a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/eliminar/<?php echo $filaData['id']; ?>/proyecto">Eliminar</a>
            </div>
          </div>
          </div>
           
          <hr>
          <div class="row">
           <div class="col-md-6">
              <input type="hidden" name="idper" value="<?php echo $filaData['id'];?>">

              <p><label for="Clase" class="font-weight-bold">Descripción:</label>
                <?php echo $filaData['descripcion']; ?> </p>

              <p><label for="Clase" class="font-weight-bold">Director:</label>
                <?php echo $filaData['director']; ?> </p>          
          
              <p><label for="Objetivos" class="font-weight-bold">Unidad académica:</label>
              <?php echo $filaData['unidadAcademica']; ?></p>          
          
              <p><label for="Responsable" class="font-weight-bold">Locación:</label>
              <?php echo $filaData['locacion']; ?></p>          
          
              <p><label for="Inicio" class="font-weight-bold">Duración:</label>
              <?php echo $filaData['duracion']; ?> días</p>
          
              <p><label for="Lugar" class="font-weight-bold">Financiamiento:</label>
              <k>$</k> <?php echo $filaData['financiamiento']; ?></p>
          
              <p><label for="Destinatario" class="font-weight-bold">Tipo:</label>
              <?php echo $filaData['tipo']; ?></p>
          
              <p><label for="Duracion" class="font-weight-bold">Clasificación:</label>
              <?php echo $filaData['clasificacion']; ?></p>          
          
              <p><label for="Arancel" class="font-weight-bold">Estado del Proyecto:</label>
              <?php echo $filaData['estado']; ?></p>
          
              <p><label for="Contacto" class="font-weight-bold">Contacto:</label>
              <?php echo $filaData['contacto']; ?></p>
            </div>
            <div class="col-6">         
              <a href="<?php echo base_url();?>application/assets/bd/proyecto/<?php echo $filaData['adjunto'] ?>" target="_blank"><button class="btn btn-danger btn-lg btn-block">Ver adjunto</button></a>
              <a class="btn btn-secondary" href="<?php echo base_url(); ?>index.php/menu/modificarAdjunto/proyecto/<?php echo $filaData['id']; ?>">Cambiar adjunto</a> <br>
              <div class=" card container pt-2">
              <p><label for="Contacto" class="font-weight-bold">Usuario postulante:</label>
              <?php echo $dataBaseUser[0]['nombre']; ?></p>
              <p><label for="Contacto" class="font-weight-bold">Rol del usuario:</label>
              <?php echo $dataBaseUser[0]['rol']; ?></p>
               </div> 
            </div>
            

          </div>
          
                  <?php }} ?>
                </span>
              </span>
            </span>
          </span>
        </div>
      </div>
    </div>
        </div>
          </div>
        </div>
          </conteiner>
        <!-- /.container-fluid -->


        <!-- Sticky Footer -->
        <footer class="sticky-footer">
          <div class="container my-auto">
            <div class="copyright text-center my-auto">
              <span>Copyright © SEU secretaría de extensión 2020</span>
            </div>
          </div>
        </footer>

      </div>
      <!-- /.content-wrapper -->

    </div>
    <!-- /#wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
      <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">¿Cerrar sesión?</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">Seleccione salir si desea cerrar su sesión activa.</div>
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <a class="btn btn-primary" href="<?php echo base_url(); ?>index.php/menu/destroy">Salir</a>
          </div>
        </div>
      </div>
    </div>


