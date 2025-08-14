      <div id="content-wrapper">

        <div class="container-fluid">
          <!-- Breadcrumbs-->
          <?php     if (isset($dataBase)) {
            $tablasFinal= $tabla;
                    switch ($tablasFinal) {
                      case 'proyecto':
                        $tablasFinal='proyectos';
                        break;
                        case 'convocatoria':
                        $tablasFinal='convocatorias';
                        break;
                        case 'curso':
                        $tablasFinal='ResolucionesCursos';
                        break;
                        case 'taller':
                        $tablasFinal='cursoTaller';
                        break;
                        case 'elenco':
                        $tablasFinal='elencos';
                        break;
                        case 'noticia':
                         $tablasFinal = 'noticiasAdmin';
                          break;                      
                    }
                      foreach($dataBase as $filaData){?>
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/administrador" class="text-danger">Inicio</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/<?php echo $tablasFinal ?>" class="text-danger"><?php echo $tablasFinal; ?></a>
            </li>            
            <li class="breadcrumb-item active">
              <a><?php if ($tablasFinal == 'noticiasAdmin'){ echo $filaData['titulo'];
              }else{echo $filaData['nombre'];}?> (Modificar adjunto)</a>
            </li>
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php            
            $num = $filaData['id'];
             echo form_open_multipart("menu/modificarAdjunto/".$tabla."/".$num); ?>

          <h4>Modificar estado de proyecto</h4>
          <hr>
          <input type="hidden" name="idper" value="<?php echo($filaData['id']);?>">                      
                  
          <div class="form-group has-success">          
          <div class="col-12">
          <div class="form-group">
            <label for="Adjunto">Adjunto</label>
            <input type="file" class="form-control-file" id="adjunto" name="adjunto">
            <small id="adjuntoAyuda" class="form-text text-danger"><?php if(isset($error)){echo $error;}?></small>
          </div>    
          </div>
          
        <div class="container">
          <button type="submit" class="btn btn-warning btn-sig" name="envio" value="envio">Modificar</button> 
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


