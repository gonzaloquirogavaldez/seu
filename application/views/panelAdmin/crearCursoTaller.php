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
              <a href="<?php echo base_url(); ?>index.php/menu/cursoTaller" class="text-danger">Cursos y Talleres</a>
            </li>
            <li class="breadcrumb-item active">
              <a>Crear nuevo</a>
            </li>
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php echo form_open_multipart("menu/nuevoCursoTaller"); ?>

          <h4>Crear nuevo</h4>
          <hr>
          <input type="hidden" name="idCt" value="<?php echo $fila['id'];?>">
          <div class="form-group has-success">

          
            <label for="Clase">Clasificasión:</label>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="clase" id="curso" value="curso" checked>
              <label class="form-check-label" for="curso">Curso</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="clase" id="taller" value="taller">
              <label class="form-check-label" for="taller">Taller</label>
            </div>
            <small id="claseAyuda" class="form-text text-danger"><?php echo form_error('clase'); ?></small>
          
          <alinieado class="row"> 
            <div class="col-6">
              <div class="form-group">
                <label for="NombreCyT">Nombre del curso/taller:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="nombreTaller" name ="nombreTaller" placeholder="Nombre de ejemplo" value="<?php echo set_value('nombreTaller') ?>">
                <small id="nombreTallerAyuda" class="form-text text-danger"><?php echo form_error('nombreTaller'); ?></small>
              </div>
            </div>
            <div class="col-6">
              <div class="form-group">
                <label for="Responsable">Nombre del responsable a cargo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="responsable" name="responsable" placeholder="nombre de ejemplo" value="<?php echo set_value('responsable') ?>">
                <small id="responsableAyuda" class="form-text text-danger"><?php echo form_error('responsable'); ?></small>
              </div>
            </div>
            <div class="col-12">
              <div class="form-group">
                <label for="Objetivos">Objetivos <small>(Opcional)</small></label>
                <textarea class="form-control" id="objetivos" rows="3" name="objetivos"><?php echo set_value('objetivos') ?></textarea>
                <small id="objetivosAyuda" class="form-text text-danger"><?php echo form_error('objetivos'); ?></small>
              </div> 
            </div>
            <div class="col-4">
              <div class="form-group">
                <label for="Inicio">Fecha de inicio:<rojo class="text-danger">*</rojo></label>
                <input type="date" class="form-control" id="inicio" name="inicio" value="<?php echo set_value('inicio') ?>">
                <small id="inicioAyuda" class="form-text text-danger"><?php echo form_error('inicio'); ?></small>
              </div>
            </div>
            <div class="col-4">
              <div class="form-group">
                <label for="Lugar">Lugar:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="lugar" name="lugar" placeholder="San Luis, Argentina" value="<?php echo set_value('lugar') ?>">
                <small id="lugarAyuda" class="form-text text-danger"><?php echo form_error('lugar'); ?></small>
              </div>
            </div>
            <div class="col-4">
              <div class="form-group">
              <label for="Duracion">Duración en días:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="duracion" name="duracion" placeholder="365" value="<?php echo set_value('duracion') ?>">
                <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('duracion'); ?></small>
              </div>
            </div>
            <div class="col-12">
              <div class="form-group">
                <label for="Destinatario">Destinatarios <small>(Opcional)</small>:</label>
                <input type="text" class="form-control" id="destinatario" name="destinatario" placeholder="Todo público" value="<?php echo set_value('destinatario') ?>">
                <small id="destinatarioAyuda" class="form-text text-danger"><?php echo form_error('destinatario'); ?></small>
              </div>
            </div>
          
        <div class="col-6">
          <div class="form-group-inline">
            <label for="Arancel">Arancel <small>(Opcional)</small>:</label>
            <input type="text" class="form-control" id="arancel" name="arancel" placeholder="$350 estudiantes universitarios" value="<?php echo set_value('arancel') ?>">
            <small id="arancelAyuda" class="form-text text-danger"><?php echo form_error('arancel'); ?></small>
          </div>
        </div>
        <div class="col-6">
          <div class="form-group">
            <label for="Contacto">Correo/teléfono de Contacto:<rojo class="text-danger">*</rojo></label>
            <input type="text" class="form-control" id="contacto" name="contacto" placeholder="ejemplo@seu.unsl.edu.ar" value="<?php echo set_value('contacto') ?>">
            <small id="contactoAyuda" class="form-text text-danger"><?php echo form_error('contacto'); ?></small>
          </div>
        </div>
        <div class="col-12">
          <div class="form-group">
            <label for="inscripcion">Link de inscripción:<rojo class="text-danger">*</rojo></label>
            <input type="text" class="form-control" id="inscripcion" name="inscripcion" value="<?php echo set_value('inscripcion') ?>">
            <small id="inscripcionAyuda" class="form-text text-danger"><?php echo form_error('inscripcion'); ?></small>
          </div>
        </div>
  <div class="col-12">
          <div class="form-group">
            <label for="Adjunto">Adjunto:<rojo class="text-danger">*</rojo></label>
            <input type="file" class="form-control-file" id="adjunto" name="adjunto">
            <small id="adjuntoAyuda" class="form-text text-danger"><?php if(isset($error)){echo $error;}?></small>
          </div>    
          </div>
            <div class="container">      
          <p><button type="submit" class="btn btn-danger btn-sig" name="envio" value="envio">Enviar</button> 
          </p>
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


