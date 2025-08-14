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
              <a href="<?php echo base_url(); ?>index.php/menu/elencos" class="text-danger">Elencos</a>
            </li>
            <li class="breadcrumb-item active">
              <a><a><?php echo $filaData['nombre']?> (Modificar)</a></a>
            </li>
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            
            <?php
            $num = $filaData['id'];
            echo form_open_multipart("menu/modificar/elenco/".$num); ?>

          <h4>Crear elenco nuevo</h4>
          <hr>
          <input type="hidden" name="idElenco" value="<?php echo $filaData['id'];?>">
          <div class="form-group has-success">

          <div class="form-group">
            <label for="Nombre">Nombre del elenco:</label>
            <input type="text" class="form-control" id="nombreElenco" name ="nombreElenco" placeholder="Nombre de ejemplo" value="<?php echo $filaData['nombre'];?>">
            <small id="nombreElencoAyuda" class="form-text text-danger"><?php echo form_error('nombreElenco'); ?></small>
          </div>          

          <div class="form-group">
            <label for="Descripcion">Descripción:</label>
            <textarea class="form-control" id="duracion" rows="3" name="descripcion" ><?php echo $filaData['descripcion'];?></textarea>
            <small id="descripcionAyuda" class="form-text text-danger"><?php echo form_error('descripcion'); ?></small>
          </div>

          <div class="form-group">
            <label for="unidadAcademica">Contacto:</label>            
            <input type="text" class="form-control" id="contacto" name="contacto" placeholder="https://www.facebook.com/extension.unsl" value="<?php echo $filaData['contacto'];?>">
            <small id="contactoAyuda" class="form-text text-danger"><?php echo form_error('contacto'); ?></small>           
          </div>         
          <div class="form-group">
            <label for="Adjunto">Adjunto</label>
            <input type="file" class="form-control-file" id="adjunto" name="adjunto" disabled>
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


<script>
    tinymce.init({
      selector: 'textarea',
      plugins: ' autolink lists  media  table ',
      toolbar: ' addcomment showcomments checklist code formatpainter pageembed permanentpen table',
      toolbar_mode: 'floating',
      tinycomments_mode: 'embedded',
      language: 'es',
    });
  </script>