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
              <a href="<?php echo base_url(); ?>index.php/menu/mensajes" class="text-danger">Mensajes</a>
            </li>
            <li class="breadcrumb-item active">
              <?php echo $filaData['tipo']; ?>
            </li>
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">            
            <h4><?php echo $filaData['tipo']; ?></h4>
              <div class="text-left"> 
            <div class="btn-group" role="group">
            <button id="btnGroupDrop1" type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Acciones
            </button>
            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">             
              <a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/eliminar/<?php echo $filaData['id']; ?>/contacto">Eliminar</a>
            </div>
          </div>
          </div>
           
          <hr>
          <div class="row">
           <div class="col-md-6">
              <input type="hidden" name="idper" value="<?php echo $filaData['id'];?>">

              <p><label for="Clase" class="font-weight-bold">Nombre del emisor:</label>
                <?php echo $filaData['nombre']; ?> </p>

                  <p><label for="Clase" class="font-weight-bold">tipo:</label>
                <?php echo $filaData['tipo']; ?> </p>

                <p><label for="Clase" class="font-weight-bold">Fecha de publicación:</label>
                <?php echo $filaData['fecha']; ?> </p>

              <p><label for="Clase" class="font-weight-bold">Descripción:</label>
                <?php echo $filaData['descripcion']; ?> </p>

                <p><label for="Clase" class="font-weight-bold">Correo:</label>
                <?php echo $filaData['correo']; ?> </p>
              

                           
            </div>
            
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


