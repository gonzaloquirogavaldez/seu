      <div id="content-wrapper">

        <div class="container-fluid">
          <!-- Breadcrumbs-->
          <?php if (isset($dataBase)) {
                  foreach($dataBase as $fila){  ?> 
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/administrador" class="text-danger">Inicio</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/adminPEIS" class="text-danger">Proyectos</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/mostrarObjeto/proyectos-gestor/<?php echo $fila['id']; ?>" class="text-danger">PEIS</a>
            </li>
            <li class="breadcrumb-item active">
              <a>Integracion Extension-Docencia-Investigacion</a>
            </li>
            
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php 
            $num = $fila['id'];
            echo form_open_multipart("menu/peis/integracion-extension-docencia-investigacion/".$num); ?>  

          <input type="hidden" name="idproyecto" value="<?php echo $num;?>">
          <div class="form-group has-success">
          <alinieado class="row">

            <div class="col-12">
              <div class="form-group">
                <h4>Integración Extensión - Docencia - Investigación</h4><hr>
                <label for="Descripcion">Desarrollar brevemente la propuesta del equipo extensionista en torno a la integración entre extensión-docencia-investigación. Especifique también qué producciones resultarían de la puesta en marcha del proyecto (artículos, presentaciones en congresos, material didáctico, material de difusión, etc.):</label>                
                <textarea class="form-control" id="propuestasEquipoExt" rows="3" name="propuestasEquipoExt">
                   <?php
                  if (($dataBase6)!= '') {                      
                      if($dataBase6[0]['propuestasEquipoExt']==""){
                        echo set_value('propuestasEquipoExt');
                      }else{
                        echo $dataBase6[0]['propuestasEquipoExt'];
                  }
                }?> 
                  </textarea>
                <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('propuestasEquipoExt'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">                
                <label for="Descripcion">Si el proyecto contemplara propuestas de capacitación (cursos) necesarios para la implementación del proyecto, indique las características generales de la propuesta. (De acuerdo con lo establecido en el punto 2 de la Convocatoria, las actividades de capacitación se protocolizarán en cada Unidad Académica):</label>                
                <textarea class="form-control" id="propuestasCursos" rows="3" name="propuestasCursos">
                  <?php
                  if (($dataBase6)!= '') {                      
                      if($dataBase6[0]['propuestasCursos']==""){
                        echo set_value('propuestasCursos');
                      }else{
                        echo $dataBase6[0]['propuestasCursos'];
                  }
                  }?>                                      
                  </textarea>
                <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('propuestasCursos'); ?></small>
              </div>
            </div>         


          <div class="col-12">
              <button type="submit" class="btn btn-warning" name="envio" value="envio">Siguiente <i class="fa fa-angle-double-right" aria-hidden="true"></i></button>          
              <button type="submit" class="btn btn-secondary" name="borrador" value="borrador" class="btn btn-secondary"><i class="fa fa-cloud"></i>  Guardar y salir</button>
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
  </form>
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

    <!-- Publicar Modal-->
    <div class="modal fade" id="publicarModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">¿Desea publicar su idea de proyecto?</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">Al momento de confirmar su publicación no podrá modificar los datos de la idea de proyecto.</div>
          <div class="modal-footer">            
            <a class="btn btn-warning" href="#"><i class="fa fa-angle-double-right" aria-hidden="true"></i> Siguiente</a>
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
          </div>
        </div>
      </div>
    </div>

    
<script type="text/javascript">
 $(function () {
  $('[data-toggle="tooltip"]').tooltip()
}) 
</script>
<script>
    tinymce.init({
      selector: 'textarea',
      plugins: ' autolink lists table ',
      toolbar: ' addcomment showcomments checklist code formatpainter pageembed permanentpen table',
      toolbar_mode: 'floating',
      tinycomments_mode: 'embedded',      
      language: 'es',
    });
  </script>