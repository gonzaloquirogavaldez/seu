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
              <a href="<?php echo base_url(); ?>index.php/menu/noticiasAdmin" class="text-danger">Noticias</a>
            </li>
            <li class="breadcrumb-item active">
              <a><?php echo $filaData['titulo']?> (Modificar)</a>
            </li>
          </ol>

          <!-- Page Content -->                 
          
                      
            <?php 
            $num = $filaData['id'];
            echo form_open_multipart("menu/modificar/noticia/".$num); ?>

            <h4>Modificar noticia</h4>
            <hr>
             <div class="col-md-12">
              
            <input type="hidden" name="id" value="<?php echo $filaData['id'];?>">
            <input type="hidden" name="idUsuario" value="<?php echo $filaData['idusuario'];?>">
            <div class="form-group has-success">

            <div class="form-group">
              <label for="Titulo">Título de la noticia:</label>
              <input type="text" class="form-control" id="titulo" name ="titulo" value="<?php echo $filaData['titulo'];?>">
              <small id="tituloAyuda" class="form-text text-danger"><?php echo form_error('titulo'); ?></small>
            </div>

             <div class="form-group">
              <label for="categoria">Categoría:</label>            
              <select class="form-control" id="categoria" name="categoria">
                <option value="interesGeneral" <?php echo set_select('categoria','interesGeneral', ( !empty($filaData['categoria']) && $filaData['categoria'] == "interesGeneral" ? TRUE : FALSE )); ?>>Interés general</option>
                <option value="institucional" <?php echo set_select('categoria','institucional', ( !empty($filaData['categoria']) && $filaData['categoria'] == "institucional" ? TRUE : FALSE )); ?>>Institucional</option>
                <option value="agendaCultural" <?php echo set_select('categoria','agendaCultural', ( !empty($filaData['categoria']) && $filaData['categoria'] == "agendaCultural" ? TRUE : FALSE )); ?>>Agenda cultural</option>                        
              </select>
              <small id="categoriaAyuda" class="form-text text-danger"><?php echo form_error('categoria'); ?></small>           
            </div>
                    
        
      

          <div class="form-group">
            <label for="Descripcion">Descripción:</label>
            <textarea class="form-control" id="descripcion" rows="5" name="descripcion"><?php echo $filaData['descripcion'];?></textarea>
            <small id="descripcionAyuda" class="form-text text-danger"><?php echo form_error('descripcion'); ?></small>
          </div>

          <label for="destacado">Destacado:</label>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="destacado" id="si" value="si" <?php echo set_radio('destacado','si', ( !empty($filaData['destacado']) && $filaData['destacado'] == "si" ? TRUE : FALSE )); ?>>
              <label class="form-check-label" for="si">Si</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="destacado" id="no" value="no"<?php echo set_radio('destacado','no', ( !empty($filaData['destacado']) && $filaData['destacado'] == "no" ? TRUE : FALSE )); ?>>
              <label class="form-check-label" for="no">No</label>
            </div>            
            <small id="destacadoAyuda" class="form-text text-danger"><?php echo form_error('destacado'); ?></small>

            <div class="form-group">
                <label for="estado">Estado:</label>          
                <select class="form-control" id="estado" name="estado">
                <option value="borrador" <?php echo set_select('estado','borrador', ( !empty($filaData['estado']) && $filaData['estado'] == "borrador" ? TRUE : FALSE )); ?>>Borrador</option>
                <option value="publicada" <?php echo set_select('estado','publicada', ( !empty($filaData['estado']) && $filaData['estado'] == "publicada" ? TRUE : FALSE )); ?>>Publicada</option>                
                </select>
                <small id="estadoAyuda" class="form-text text-danger"><?php echo form_error('estado'); ?></small>           
              </div>
                 
          <div class="form-group">
            <label for="Adjunto">Imagen destacada:</label>
            <input type="file" class="form-control-file" id="adjunto" name="adjunto" disabled>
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
      plugins: 'a11ychecker advcode casechange formatpainter linkchecker autolink lists checklist media mediaembed pageembed permanentpen powerpaste table advtable tinycomments tinymcespellchecker',
      toolbar: 'a11ycheck addcomment showcomments casechange checklist code formatpainter pageembed permanentpen table',
      toolbar_mode: 'floating',
      tinycomments_mode: 'embedded',
      tinycomments_author: 'Author name',
      language: 'es',
      plugins: 'link image',
    });
  </script>

