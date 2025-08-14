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
              <a href="<?php echo base_url(); ?>index.php/menu/proyectosAdmin" class="text-danger">Proyectos</a>
            </li>
            <li class="breadcrumb-item active">
              <a>Crear nuevo</a>
            </li>
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php echo form_open_multipart("menu/nuevoProyecto"); ?>

          <h4>Crear proyecto nuevo</h4>
          <hr>
          <input type="hidden" name="idper" value="<?php echo $fila['id'];?>">
          <div class="form-group has-success">
          <alinieado class="row"> 
            <div class="col-6">
              <div class="form-group">
                <label for="Nombre">Nombre del proyecto:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="nombreProyecto" name ="nombreProyecto" placeholder="Nombre del proyecto" style="text-transform:uppercase" value="<?php echo set_value('nombreProyecto') ?>">
                <small id="nombreProyectoAyuda" class="form-text text-danger"><?php echo form_error('nombreProyecto'); ?></small>
              </div>
            </div>          
          <div class="col-6">
            <div class="form-group">
              <label for="Director">Nombre del director:<rojo class="text-danger">*</rojo></label>
              <input type="text" class="form-control" id="director" name="director" placeholder="Nombre del director" value="<?php echo set_value('director') ?>">
              <small id="directorAyuda" class="form-text text-danger"><?php echo form_error('director'); ?></small>
            </div>
          </div>
          
          <div class="col-4">
            <div class="form-group">
              <label for="unidadAcademica">Unidad Académica:<rojo class="text-danger">*</rojo></label>
              <select class="form-control" id="unidadAcademica" name="unidadAcademica" value="<?php echo set_select('unidadAcademica') ?>">
                <option value="FCFMN" selected>Facultad de Ciencias Físico, Matemáticas y Naturales</option>
                <option value="FCEJS">Facultad de Ciencias Económicas, Jurídicas y Sociales</option>
                <option value="FQBF">Facultad de Química, Bioquímica y Farmacia</option>
                <option value="FaPsi">Facultad de Psicología</option>
                <option value="FCH">Facultad de Ciencias Humanas</option>
                <option value="FICA">Facultad de Ingeniería y Ciencias Agropecuarias</option>
                <option value="FCS">Facultad de Ciencias de la Salud</option>
                <option value="FTU">Facultad de Turismo y Urbanismo</option>              
              </select>            
            </div>
          </div>
          <div class="col-4">
            <div class="form-group">
              <label for="Contacto">Correo de contacto:<rojo class="text-danger">*</rojo></label>
              <input type="text" class="form-control" id="contacto" name="contacto" placeholder="ejemplo@seu.unsl.edu.ar" value="<?php echo set_value('contacto') ?>">
              <small id="contactoAyuda" class="form-text text-danger"><?php echo form_error('contacto'); ?></small>
            </div>
          </div>
          <div class="col-4">
            <div class="form-group">
              <label for="Adjunto">Adjunto <small>(pdf/docx/jpg)</small>:<rojo class="text-danger">*</rojo></label>
              <input type="file" class="form-control-file" id="adjunto" name="adjunto" placeholder="Seleccine un archivo" value="<?php echo set_value('adjunto') ?>">
              <small id="adjuntoAyuda" class="form-text text-danger"><?php if(isset($error)){echo $error;}?></small>
            </div>
          </div>
          <div class="col-6">
            <div class="form-group">
              <label for="Locacion">Lugar de locación:<rojo class="text-danger">*</rojo></label>
              <input type="text" class="form-control" id="locacion" name="locacion" placeholder="San Luis, Argentina" value="<?php echo set_value('locacion') ?>">
              <small id="locacionAyuda" class="form-text text-danger"><?php echo form_error('locacion'); ?></small>
            </div>
          </div>
          <div class="col-6">
            <div class="form-group">
              <label for="Participantes">Participantes <small>(Opcional)</small>:</label>
              <input type="text" class="form-control" id="participantes" name="participantes" placeholder="Nombre de los participantes" value="<?php echo set_value('participantes') ?>">
              <small id="participantesAyuda" class="form-text text-danger"><?php echo form_error('participantes'); ?></small>
            </div>
          </div>
          <div class="col-3">
            <div class="form-group">
              <label for="Duracion">Duración en días:<rojo class="text-danger">*</rojo></label>
              <input type="number" class="form-control" id="duracion" name="duracion" placeholder="365"value="<?php echo set_value('duracion') ?>">
              <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('duracion'); ?></small>
            </div>
          </div>
          <div class="col-3">
            <div class="form-group">
              <label for="Financiamiento">Monto de financiamiento <small>(Opcional)</small>:</label>
              <input type="number" class="form-control" id="financiamiento" name="financiamiento" placeholder="1500000" value="<?php echo set_value('financiamiento') ?>">
              <small id="financiamientoAyuda" class="form-text text-danger"><?php echo form_error('financiamiento'); ?></small>
            </div>
          </div>
          <div class="col-6">
            <div class="form-group">
              <label for="tipo">Tipo de proyecto:<rojo class="text-danger">*</rojo></label>
              <select class="form-control" id="tipo" name="tipo" placeholder="<?php echo $fila['tipo']; ?>" value="<?php echo set_select('tipo') ?>">
                <option value="PEII" selected>Proyectos de Extensión de Interés Institucional (PEII)</option>
                <option value="PEIS">Proyectos de Extensión de Interés Social (PEIS)</option>
                <option value="PED">Proyectos de Extensión y Docencia (PED)</option>                           
              </select>  
            </div>
          </div>
          <div class="col-12">
            <div class="form-group">
              <label for="Descripcion">Descripción <small>(Opcional)</small></label>
              <textarea class="form-control" id="descripcion" rows="3" name="descripcion"><?php echo set_value('descripcion') ?></textarea>
              <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('descripcion'); ?></small>
            </div>
          </div>
          <div class="col-6">
            <div class="form-group">
              <label for="clasificacion">Clasificacion de proyecto:<rojo class="text-danger">*</rojo></label>
              <select class="form-control" id="clasificacion" name="clasificacion" placeholder="<?php echo $fila['clasificacion']; ?>" value="<?php echo set_select('clasificacion') ?>">
                <option value="educacion">Educación</option>
                <option value="habitat">Habitat</option>
                <option value="salud">Salud</option>
                <option value="derechosHumanos">Derechos Humanos</option>
                <option value="sistemaProductivo">Sistema Productivo</option>
                <option value="sistemaSocialySolidario">Sistema Social y Solidario</option>
                <option value="genero">Género</option>
                <option value="ambiente">Cuidado del Medio Ambiente</option>
                <option value="energiasRenovables">Energías renovables</option>
              </select>  
            </div>
          </div>
          <div class="container">
          <p><button type="submit" class="btn btn-danger btn-sig" name="envio" value="envio">Enviar</button> 
          </p>
          </div>
        </alinieado>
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


