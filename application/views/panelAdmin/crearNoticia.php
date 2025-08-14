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
              <a href="<?php echo base_url(); ?>index.php/menu/noticiasAdmin" class="text-danger">Noticias</a>
            </li>
            <li class="breadcrumb-item active">
              <a>Crear nueva entrada</a>
            </li>
          </ol>

          <!-- Page Content -->        
           
          
          
                      
            <?php echo form_open_multipart("menu/crearNoticia"); ?>

            <h4>Crear noticia nueva</h4>
            <hr>
             <div class="col-md-12">
              
            <input type="hidden" name="idper" value="<?php echo $fila['id'];?>">
            <div class="form-group has-success">

            <div class="form-group">
              <label for="Titulo">Título de la noticia:</label>
              <input type="text" class="form-control" id="titulo" name ="titulo" placeholder="Título de ejemplo" value="<?php echo set_value('titulo') ?>">
              <small id="tituloAyuda" class="form-text text-danger"><?php echo form_error('titulo'); ?></small>
            </div>

             <div class="form-group">
              <label for="categoria">Categoría:</label>            
              <select class="form-control" id="categoria" name="categoria">
              <option value="interesGeneral">Interés general</option>
              <option value="institucional">Institucional</option>
              <option value="agendaCultural">Agenda cultural</option>
              </select>
              <small id="categoriaAyuda" class="form-text text-danger"><?php echo form_error('categoria'); ?></small>           
            </div>      

          <div class="form-group">
            <label for="Descripcion">Descripción:</label>
            <textarea class="form-control" id="descripcion" rows="5" name="descripcion"><?php echo set_value('descripcion') ?></textarea>
            <small id="descripcionAyuda" class="form-text text-danger"><?php echo form_error('descripcion'); ?></small>
          </div>

         
            
            <label for="destacado">Destacado:</label>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="destacado" id="si" value="si" checked>
                <label class="form-check-label" for="si">Si</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="destacado" id="no" value="no">
                <label class="form-check-label" for="no">No</label>
              </div>            
              <small id="destacadoAyuda" class="form-text text-danger"><?php echo form_error('destacado'); ?></small>
            
              <div class="form-group">
                <label for="estado">Estado:</label>          
                <select class="form-control" id="estado" name="estado">
                <option value="borrador">Borrador</option>
                <option value="publicada">Publicada</option>                
                </select>
                <small id="estadoAyuda" class="form-text text-danger"><?php echo form_error('estado'); ?></small>           
              </div>
            
                 
          <div class="form-group">
            <label for="Adjunto">Imagen destacada:</label>
            <input type="file" class="form-control-file" id="adjunto" name="adjunto">
            <small id="adjuntoAyuda" class="form-text text-danger"><?php if(isset($error)){echo $error;}?></small>
          </div>
          
          <p><button type="submit" class="btn btn-danger btn-sig" name="envio" value="envio">Publicar</button> 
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
      tinycomments_author: 'Author name',
      language: 'es',
    });
  </script>