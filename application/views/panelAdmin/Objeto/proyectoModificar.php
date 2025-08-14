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
            <li class="breadcrumb-item active">
              <a><?php echo $filaData['nombre']?> (Modificar)</a>
            </li>
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php
            $num = $filaData['id'];
             echo form_open_multipart("menu/modificar/proyecto/".$num); ?>

          <h4>Modificar proyecto</h4>
          <hr>
          <input type="hidden" name="idproyecto" value="<?php echo $filaData['id'];?>">
          <input type="hidden" name="idusuario" value="<?php echo $filaData['idusuario'];?>">  
                  
          <div class="form-group has-success">
          <alinieado class="row"> 
            <div class="col-6">
              <div class="form-group">
                <label for="Nombre">Nombre del proyecto:</label>
                <input type="text" class="form-control" id="nombreProyecto" name ="nombreProyecto" style="text-transform:uppercase" placeholder="Nombre del proyecto" value="<?php echo $filaData['nombre']?>">
                <small id="nombreProyectoAyuda" class="form-text text-danger"><?php echo form_error('nombreProyecto'); ?></small>
              </div>
            </div>
            <div class="col-6">
              <div class="form-group">
                <label for="Director">Nombre del director:</label>
                <input type="text" class="form-control" id="director" name="director" value="<?php echo $filaData['director']?>">
                <small id="directorAyuda" class="form-text text-danger"><?php echo form_error('director'); ?></small>
              </div>
            </div>
          </alineado>
          <div class="col-4">
          <div class="form-group">
            <label for="unidadAcademica">Unidad Académica:</label>
            <select class="form-control" id="unidadAcademica" name="unidadAcademica" value="<?php echo $filaData['unidadAcademica']?>">
              <option value="FCFMN" <?php echo set_select('unidadAcademica','FCFMN', ( !empty($filaData['unidadAcademica']) && $filaData['unidadAcademica'] == "FCFMN" ? TRUE : FALSE )); ?>>Facultad de Ciencias Físico, Matemáticas y Naturales</option>
              <option value="FCEJS" <?php echo set_select('unidadAcademica','FCEJS', ( !empty($filaData['unidadAcademica']) && $filaData['unidadAcademica'] == "FCEJS" ? TRUE : FALSE )); ?>>Facultad de Ciencias Económicas, Jurídicas y Sociales</option>
              <option value="FQBF"<?php echo set_select('unidadAcademica','FQBF', ( !empty($filaData['unidadAcademica']) && $filaData['unidadAcademica'] == "FQBF" ? TRUE : FALSE )); ?>>Facultad de Química, Bioquímica y Farmacia</option>
              <option value="FaPsi"<?php echo set_select('unidadAcademica','FaPsi', ( !empty($filaData['unidadAcademica']) && $filaData['unidadAcademica'] == "FaPsi" ? TRUE : FALSE )); ?>>Facultad de Psicología</option>
              <option value="FCH"<?php echo set_select('unidadAcademica','FCH', ( !empty($filaData['unidadAcademica']) && $filaData['unidadAcademica'] == "FCH" ? TRUE : FALSE )); ?>>Facultad de Ciencias Humanas</option>
              <option value="FICA"<?php echo set_select('unidadAcademica','FICA', ( !empty($filaData['unidadAcademica']) && $filaData['unidadAcademica'] == "FICA" ? TRUE : FALSE )); ?>>Facultad de Ingeniería y Ciencias Agropecuarias</option>
              <option value="FCS"<?php echo set_select('unidadAcademica','FCS', ( !empty($filaData['unidadAcademica']) && $filaData['unidadAcademica'] == "FCS" ? TRUE : FALSE )); ?>>Facultad de Ciencias de la Salud</option>
              <option value="FTU"<?php echo set_select('unidadAcademica','FTU', ( !empty($filaData['unidadAcademica']) && $filaData['unidadAcademica'] == "FTU" ? TRUE : FALSE )); ?>>Facultad de Turismo y Urbanismo</option>              
            </select>            
          </div> 
        </div>
        <div class="col-4">
          <div class="form-group">
            <label for="Contacto">Correo de contacto:</label>
            <input type="text" class="form-control" id="contacto" name="contacto" value="<?php echo $filaData['contacto']?>">
            <small id="contactoAyuda" class="form-text text-danger"><?php echo form_error('contacto'); ?></small>
          </div>
        </div>
          <div class="col-4">
          <div class="form-group">
            <label for="Adjunto">Adjunto:</label>
            <input type="file" class="form-control-file" id="adjunto" name="adjunto" value="<?php echo $filaData['adjunto']?>" disabled>
            <small id="adjuntoAyuda" class="form-text text-danger"><?php if(isset($error)){echo $error;}?></small>            
          </div>
        </div>
        <div class="col-6">
          <div class="form-group">
            <label for="Locacion">Locación:</label>
            <input type="text" class="form-control" id="locacion" name="locacion" value="<?php echo $filaData['locacion']?>">
            <small id="locacionAyuda" class="form-text text-danger"><?php echo form_error('locacion'); ?></small>
          </div>
        </div>
          <div class="col-6">
          <div class="form-group">
            <label for="Participantes">Participantes:</label>
            <input type="text" class="form-control" id="participantes" name="participantes" value="<?php echo $filaData['participantes']?>">
            <small id="participantesAyuda" class="form-text text-danger"><?php echo form_error('participantes'); ?></small>
          </div>
        </div>
        <div class="col-3">
          <div class="form-group">
            <label for="Duracion">Duración en días:</label>
            <input type="number" class="form-control" id="duracion" name="duracion" value="<?php echo $filaData['duracion']?>">
            <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('duracion'); ?></small>
          </div>
        </div>
          <div class="col-3">
          <div class="form-group">
            <label for="Financiamiento">Monto de Financiamiento:</label>
            <input type="number" class="form-control" id="financiamiento" name="financiamiento" value="<?php echo $filaData['financiamiento']?>">
            <small id="financiamientoAyuda" class="form-text text-danger"><?php echo form_error('financiamiento'); ?></small>
          </div>
        </div>
        <div class="col-6">
        <div class="form-group">
            <label for="tipo">Tipo de proyecto:</label>
            <select class="form-control" id="tipo" name="tipo" value="<?php echo $filaData['tipo']?>">
              <option value="PEII" <?php echo set_select('tipo','PEII', ( !empty($filaData['tipo']) && $filaData['tipo'] == "PEII" ? TRUE : FALSE )); ?>>Proyectos de Extensión de Interés Institucional (PEII)</option>
              <option value="PEIS" <?php echo set_select('tipo','PEIS', ( !empty($filaData['tipo']) && $filaData['tipo'] == "PEIS" ? TRUE : FALSE )); ?>>Proyectos de Extensión de Interés Social (PEIS)</option>
              <option value="PED" <?php echo set_select('tipo','PED', ( !empty($filaData['tipo']) && $filaData['tipo'] == "PED" ? TRUE : FALSE )); ?>>Proyectos de Extensión y Docencia (PED)</option>                           
            </select>  
          </div>
        </div>
        <div class="col-12">
          <div class="form-group">
            <label for="Descripcion">Descripción <small>(Opcional)</small>:</label>
            <textarea class="form-control" id="descripcion" rows="3" name="descripcion"><?php echo $filaData['descripcion']?></textarea>
            <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('descripcion'); ?></small>
          </div>
        </div>
        <div class="col-6">
          <div class="form-group">
            <label for="clasificacion">Clasificacion de proyecto:</label>
            <select class="form-control" id="clasificacion" name="clasificacion">              
              <option value="educacion" <?php echo set_select('clasificacion','educacion', ( !empty($filaData['clasificacion']) && $filaData['clasificacion'] == "educacion" ? TRUE : FALSE )); ?>>Educación</option>
              <option value="habitat" <?php echo set_select('clasificacion','habitat', ( !empty($filaData['clasificacion']) && $filaData['clasificacion'] == "habitat" ? TRUE : FALSE )); ?>>Habitat</option>
              <option value="salud"<?php echo set_select('clasificacion','salud', ( !empty($filaData['clasificacion']) && $filaData['clasificacion'] == "salud" ? TRUE : FALSE )); ?>>Salud</option>
              <option value="derechosHumanos" <?php echo set_select('clasificacion','derechosHumanos', ( !empty($filaData['clasificacion']) && $filaData['clasificacion'] == "derechosHumanos" ? TRUE : FALSE )); ?>>Derechos Humanos</option>
              <option value="sistemaProductivo"<?php echo set_select('clasificacion','sistemaProductivo', ( !empty($filaData['clasificacion']) && $filaData['clasificacion'] == "sistemaProductivo" ? TRUE : FALSE )); ?>>Sistema Productivo</option>
              <option value="sistemaSocialySolidario"<?php echo set_select('clasificacion','sistemaSocialySolidario', ( !empty($filaData['clasificacion']) && $filaData['clasificacion'] == "sistemaSocialySolidario" ? TRUE : FALSE )); ?>>Sistema Social y Solidario</option>
              <option value="genero"<?php echo set_select('clasificacion','genero', ( !empty($filaData['clasificacion']) && $filaData['clasificacion'] == "genero" ? TRUE : FALSE )); ?>>Género</option>
              <option value="ambiente"<?php echo set_select('clasificacion','ambiente', ( !empty($filaData['clasificacion']) && $filaData['clasificacion'] == "ambiente" ? TRUE : FALSE )); ?>>Cuidado del Medio Ambiente</option>
              <option value="energiasRenovables"<?php echo set_select('clasificacion','energiasRenovables', ( !empty($filaData['clasificacion']) && $filaData['clasificacion'] == "energiasRenovables" ? TRUE : FALSE )); ?>>Energías renovables</option>
            </select>  
          </div>
        </div>              
        <div class="container">
          <button type="submit" class="btn btn-danger btn-sig" name="envio" value="envio">Modificar</button> 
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


