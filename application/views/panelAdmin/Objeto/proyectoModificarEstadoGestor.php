      <div id="content-wrapper">

        <div class="container-fluid">
          <!-- Breadcrumbs-->
          <?php     if (isset($dataBase)) {
                      foreach($dataBase as $filaData){  ?> 
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/administrador" class="text-danger">Inicio</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/proyectosAdmin" class="text-danger">Proyectos</a>
            </li>
            <li class="breadcrumb-item">
              <a class="text-danger"><?php echo $filaData['proyecto-tipo']; ?></a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/mostrarObjeto/proyectos-gestor/<?php echo $filaData['id']; ?>" class="text-danger"><?php echo $filaData['titulo']?></a>
            </li>
            <li class="breadcrumb-item active">
               (Modificar estado)
            </li>
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php
            $num = $filaData['id'];
             echo form_open_multipart("menu/estado/proyectos-gestor/".$num); ?>

          <h4>Modificar estado de proyecto</h4>
          <hr>
          <input type="hidden" name="idproyecto" value="<?php echo $filaData['id'];?>">
          <input type="hidden" name="idusuario" value="<?php echo $filaData['idusuario'];?>">  
                  
          <div class="form-group has-success">
          <alinieado class="row"> 
            <div class="col-6">
              <div class="form-group">
                <label for="Nombre">Nombre del proyecto:</label>
                <h1><?php echo $filaData['titulo']?></h1>
              </div>
            </div>
            <div class="col-3">
              <div class="form-group">
                <label for="Director">Tipo de proyecto:</label>
                <h1><?php echo $filaData['proyecto-tipo']?></h1>                
              </div>
            </div>
            <div class="col-3">
              <div class="form-group">
                <label for="Director">Unidad académica:</label>
                <h1><?php echo $filaData['unidadAcademica']?></h1>                
              </div>
            </div>
          </alineado>
          <div class="col-6">
            <div class="form-group">
                <label for="tipo">Tipo de proyecto:</label>
                <select class="form-control" id="estado" name="estado" value="<?php echo $filaData['estado']?>">
                  <option value="Pendiente a revisión" <?php echo set_select('estado','Pendiente a revisión', ( !empty($filaData['estado']) && $filaData['estado'] == "Pendiente a revisión" ? TRUE : FALSE )); ?>>Pendiente a revisión</option>
                  <option value="En análisis" <?php echo set_select('estado','En análisis', ( !empty($filaData['estado']) && $filaData['estado'] == "En análisis" ? TRUE : FALSE )); ?>>En análisis</option>
                  <option value="Aprobado" <?php echo set_select('estado','Aprobado', ( !empty($filaData['estado']) && $filaData['estado'] == "Aprobado" ? TRUE : FALSE )); ?>>Aprobado</option>                           
                  <option value="Rechazado" <?php echo set_select('estado','Rechazado', ( !empty($filaData['estado']) && $filaData['estado'] == "Rechazado" ? TRUE : FALSE )); ?>>Rechazado</option>
                </select>  
              </div>
            </div>
          
        <div class="container">
          <button type="submit" class="btn btn-warning btn-sig" name="envio" value="envio">Modificar</button> 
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


