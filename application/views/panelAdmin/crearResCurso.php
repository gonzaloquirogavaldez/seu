      <div id="content-wrapper">

        <div class="container-fluid">
          <!-- Breadcrumbs-->
          <?php if (isset($usuario)) { 
                  foreach($usuario as $fila){ ?> 
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/administrador" class="text-danger">Inicio</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/resolucionesCursos" class="text-danger">Resoluciones de Cursos Aprobados</a>
            </li>
            <li class="breadcrumb-item active">
              <a>Crear nuevo</a>
            </li>
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php echo form_open_multipart("menu/nuevoResCurso"); ?>

          <h4>Crear resolución de curso aprobado</h4>
          <hr>
          <input type="hidden" name="idper" value="<?php echo $fila['id'];?>">
          <div class="form-group has-success">

          <div class="form-group">
            <label for="Nombre">Nombre del curso:<rojo class="text-danger">*</rojo></label>
            <input type="text" class="form-control" id="nombreCurso" name ="nombreCurso" placeholder="Curso de ejemplo" value="<?php echo set_value('nombreCurso')?>">
            <small id="nombreCursoAyuda" class="form-text text-danger"><?php echo form_error('nombreCurso'); ?></small> 
          </div>

          <div class="form-group">
            <label for="Resolucion">Resolución de aprobación <small>(url)</small>:<rojo class="text-danger">*</rojo></label>
            <input type="text" class="form-control" id="resolucion" name="resolucion" placeholder="http://seu.unsl.edu.ar/resolucion-ejemplo.pdf" value="<?php echo set_value('resolucion') ?>">
            <small id="resolucionAyuda" class="form-text text-danger"><?php echo form_error('resolucion'); ?></small>
          </div>

          <div class="form-group">
            <label for="Descripcion">Descripción:<rojo class="text-danger">*</rojo></label>
            <textarea class="form-control" id="descripcion" rows="3" name="descripcion"><?php echo set_value('descripcion') ?></textarea>
            <small id="descripcionAyuda" class="form-text text-danger"><?php echo form_error('descripcion'); ?></small>
          </div>

          <div class="form-group">
            <label for="unidadAcademica">Correo/teléfono de contacto:<rojo class="text-danger">*</rojo></label>            
            <input type="text" class="form-control" id="contacto" name="contacto" placeholder="ejemplo@seu.unsl.edu.ar" value="<?php echo set_value('contacto')?>">
            <small id="contactoAyuda" class="form-text text-danger"><?php echo form_error('contacto'); ?></small>           
          </div>         
          <div class="form-group">
            <label for="Adjunto">Adjunto:<rojo class="text-danger">*</rojo></label>
            <input type="file" class="form-control-file" id="adjunto" name="adjunto">
            <small id="adjuntoAyuda" class="form-text text-danger"><?php if(isset($error)){echo $error;}?></small>
          </div>
          
          <p><button type="submit" class="btn btn-danger btn-sig" name="envio" value="envio">Enviar</button> 
          </p>
          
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


