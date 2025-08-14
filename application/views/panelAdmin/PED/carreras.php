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
              <a href="<?php echo base_url(); ?>index.php/menu/adminPED" class="text-danger">Proyectos</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/mostrarObjeto/proyectos-gestor/<?php echo $fila['id']; ?>" class="text-danger">PED</a>
            </li>
            <li class="breadcrumb-item active">
              <a>Carreras</a>
            </li>
            
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php 
            $num = $fila['id'];
            echo form_open_multipart("menu/ped/carreras/".$num); ?>          
          <hr>         
          
          <input type="hidden" name="idproyecto" value="<?php echo $num;?>">
          <div class="form-group has-success">
          <alinieado class="row">

             <div class="col-12">
              <h4>Carreras</h4><hr>
              <div class="form-group">
                <label for="Descripcion">Carrera/s y asignatura/s:</label>                
                <textarea class="form-control" id="carreras" rows="3" name="carreras">
                  <?php if($fila['carreras'] == ""){
                    echo set_value('carreras');
                  }else{
                    echo $fila['carreras'];
                  }?> 
                </textarea>
                <small id="carrerasAyuda" class="form-text text-danger"><?php echo form_error('carreras'); ?></small>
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
<script type="text/javascript">
  tinymce.init({
  selector: 'textarea',
  height: 500,
  menubar: false,
  plugins: [
    'advlist autolink lists link image charmap print preview anchor',
    'searchreplace visualblocks code',
    'insertdatetime media table paste code help wordcount'
  ],
  toolbar: 'undo redo | ' +
  'bold italic backcolor | alignleft aligncenter ' +
  'alignright alignjustify | bullist numlist |' +
  'removeformat'  ,
  content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }'
});
</script>