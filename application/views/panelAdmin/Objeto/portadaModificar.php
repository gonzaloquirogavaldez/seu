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
              <a href="<?php echo base_url(); ?>index.php/menu/bannerPrincipal" class="text-danger">Banner principal</a>
            </li>
            <li class="breadcrumb-item active">
              <a><?php echo $filaData['nombre']?> (Modificar)</a>
            </li>
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php
            $num = $filaData['id'];
             echo form_open_multipart("menu/modificar/portada/".$num); ?>
           

          <h4>Modificar portada</h4>
          <hr>
          <input type="hidden" name="idPortada" value="<?php echo $filaData['id'];?>">
          <div class="form-group has-success">

          <div class="form-group">
            <label for="Nombre">Nombre del banner:</label>
            <input type="text" class="form-control" id="nombreBanner" name ="nombreBanner" placeholder="" value="<?php echo $filaData['nombre']?>">
            <small id="nombreBannerAyuda" class="form-text text-danger"><?php echo form_error('nombreBanner'); ?></small>
          </div>

          <div class="form-group">
            <label for="textoOpcional">Texto <small>(Opcional)</small>:</label>
            <input type="text" class="form-control" id="texto Opcional" name="textoOpcional" placeholder="<?php // echo $fila['resolucion']; ?>" value="<?php echo $filaData['textoOpcional']?>">
            <small id="resolucionAyuda" class="form-text text-danger"><?php echo form_error('textoOpcional'); ?></small>
          </div>

          <div class="form-group">
            <label for="enlaceOpcional">Enlace <small>(Opcional)</small>:</label>
            <textarea class="form-control" id="enlaceOpcional" rows="3" name="enlaceOpcional"><?php echo $filaData['enlaceOpcional']?></textarea>
            <small id="enlaceAyuda" class="form-text text-danger"><?php echo form_error('enlaceOpcional'); ?></small>
          </div>

          <label for="posicion">Posición:</label>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="posicion" id="1" value="1" <?php echo set_radio('posicion','1', ( !empty($filaData['posicion']) && $filaData['posicion'] == "1" ? TRUE : FALSE )); ?>>
              <label class="form-check-label" for="1">1</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="posicion" id="2" value="2" <?php echo set_radio('posicion','2', ( !empty($filaData['posicion']) && $filaData['posicion'] == "2" ? TRUE : FALSE )); ?>>
              <label class="form-check-label" for="2" >2</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="posicion" id="3" value="3" <?php echo set_radio('posicion','3', ( !empty($filaData['posicion']) && $filaData['posicion'] == "3" ? TRUE : FALSE )); ?>>
              <label class="form-check-label" for="3" >3</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="posicion" id="4" value="4" <?php echo set_radio('posicion','4', ( !empty($filaData['posicion']) && $filaData['posicion'] == "4" ? TRUE : FALSE )); ?>>
              <label class="form-check-label" for="4">4</label>
            </div>
            <small id="posicionAyuda" class="form-text text-danger"><?php echo form_error('posicion'); ?></small>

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


