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
              <a>Politicas públicas y ODS</a>
            </li>
            
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php 
            $num = $fila['id'];
            echo form_open_multipart("menu/peis/politicas-publicas-ods/".$num); ?>  

          <input type="hidden" name="idproyecto" value="<?php echo $num;?>">
          <div class="form-group has-success">
          <alinieado class="row">
             
            <div class="col-12">
              <h4>Vinculación con las políticas públicas y ODS</h4><hr>
              <div class="form-group">
                <label for="Descripcion">Políticas públicas existentes en la temática abordada:</label>                
                <textarea class="form-control" id="politicasPublicasExistentes" rows="3" name="politicasPublicasExistentes">
                  <?php
                    if (($dataBaseOds)!= '') {
                       if($dataBaseOds[0]['politicasPublicasExistentes'] == ""){
                        echo set_value('politicasPublicasExistentes');
                      }else{
                        echo $dataBaseOds[0]['politicasPublicasExistentes'];
                      }
                    }?>                    
                  </textarea>
                <small id="politicasPublicasExistentesAyuda" class="form-text text-danger"><?php echo form_error('politicasPublicasExistentes'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="Descripcion">Políticas públicas implementadas en el territorio, con Organizaciones de la Sociedad Civil y/o instituciones con las que se vincule el proyecto:</label>                
                <textarea class="form-control" id="politicasPublicasConOrg" rows="3" name="politicasPublicasConOrg">
                  <?php
                  if (($dataBaseOds)!= '') {
                     if($dataBaseOds[0]['politicasPublicasConOrg'] == ""){
                      echo set_value('politicasPublicasConOrg');
                    }else{
                      echo $dataBaseOds[0]['politicasPublicasConOrg'];
                    }
                  }?>
                    
                  </textarea>
                <small id="politicasPublicasConOrgAyuda" class="form-text text-danger"><?php echo form_error('politicasPublicasConOrg'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="Descripcion">ODS con el/los que el proyecto se relaciona principalmente:</label>                
                <textarea class="form-control" id="ods" rows="3" name="ods">
                  <?php
                  if (($dataBaseOds)!= '') {
                     if($dataBaseOds[0]['ods'] == ""){
                      echo set_value('ods');
                    }else{
                      echo $dataBaseOds[0]['ods'];
                    }
                  }?>                    
                  </textarea>
                <small id="odsAyuda" class="form-text text-danger"><?php echo form_error('ods'); ?></small>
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