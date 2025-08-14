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
              <a>Problema</a>
            </li>
            
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php 
            $num = $fila['id'];
            echo form_open_multipart("menu/peis/problema/".$num); ?>  

          <input type="hidden" name="idproyecto" value="<?php echo $num;?>">
          <div class="form-group has-success">
          <alinieado class="row">


            <div class="col-12">
              <h4>Problema que se abordará</h4><hr>
              <div class="form-group">
                <label for="Conceptualizacion">1) Conceptualización del problema:</label>                
                <textarea class="form-control" id="conceptualizacionProblema" rows="3" name="conceptualizacionProblema">
                  <?php
                  if (($dataBaseProblema)!= '') {
                   if($dataBaseProblema[0]['conceptualizacionProblema'] == ""){
                    echo set_value('conceptualizacionProblema');
                    }else{
                      echo $dataBaseProblema[0]['conceptualizacionProblema'];
                    }
                  }?>
                </textarea>
                <small class="form-text text-danger"><?php echo form_error('conceptualizacionProblema'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="Situacion">2) Situación problemática contextual:</label>                
                <textarea class="form-control" id="situacionContextual" rows="3" name="situacionContextual">
                  <?php
                  if (($dataBaseProblema)!= '') {
                   if($dataBaseProblema[0]['situacionProblematicaContextual'] == ""){
                    echo set_value('situacionContextual');
                    }else{
                      echo $dataBaseProblema[0]['situacionProblematicaContextual'];
                    }
                  }?>
                </textarea>
                <small class="form-text text-danger"><?php echo form_error('situacionContextual'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="MarcoTeórico">3) Marco teórico:</label>                
                <textarea class="form-control" id="marcoTeorico" rows="3" name="marcoTeorico">
                  <?php
                  if (($dataBaseProblema)!= '') {
                   if($dataBaseProblema[0]['marcoTeorico'] == ""){
                    echo set_value('marcoTeorico');
                  }else{
                    echo $dataBaseProblema[0]['marcoTeorico'];
                  }
                }?>
                </textarea>
                <small class="form-text text-danger"><?php echo form_error('marcoTeorico'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="identificacion">4) Identificar proyectos ejecutados o en ejecución relacionados al tema: Mencionar resultados más significativos de los proyectos citados.</label>                
                <textarea class="form-control" id="proyectosEjecutados" rows="3" name="proyectosEjecutados">
                  <?php
                  if (($dataBaseProblema)!= '') {
                   if($dataBaseProblema[0]['proyectosEjecutados'] == ""){
                    echo set_value('proyectosEjecutados');
                  }else{
                    echo $dataBaseProblema[0]['proyectosEjecutados'];
                  }
                }?>
                </textarea>
                <small class="form-text text-danger"><?php echo form_error('proyectosEjecutados'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="integracion">5) Integración disciplinar: participación de una o más disciplinas y criterios que justifiquen el abordaje del proyecto.</label>                
                <textarea class="form-control" id="integracionDisciplinar" rows="3" name="integracionDisciplinar">
                  <?php
                  if (($dataBaseProblema)!= '') {
                   if($dataBaseProblema[0]['integracionDisciplinar'] == ""){
                    echo set_value('integracionDisciplinar');
                  }else{
                    echo $dataBaseProblema[0]['integracionDisciplinar'];
                  }
                }?>
                </textarea>
                <small class="form-text text-danger"><?php echo form_error('integracionDisciplinar'); ?></small>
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