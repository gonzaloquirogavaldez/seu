      <div id="content-wrapper">
        <div class="container-fluid">
          <!-- Breadcrumbs-->          
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a>Crear Usuario</a>
            </li>           
          </ol>

          <!-- Page Content -->
          <?php // if (isset($dataBase)) {
                     // foreach($dataBase as $fila2){  ?>     
           
          <div class="col-md-6">
            <?php echo form_open("menu/crearUsuario"); ?>

          <h4>Datos del Usuario</h4>
          <hr>
          
        <div class="form-group has-success">                   
          
          <p>Correo electrónico: <input class="form-control" type="text" name="nombreCorreo" value="<?php echo set_value('nombreCorreo') ?>">
          </p><span class="text-danger"> <?php echo form_error('nombreCorreo'); ?></span>

          <p>Contraseña:<input class="form-control" type="text" name="clave" value="<?php echo set_value('clave') ?>"></p>
          <span class="text-danger"> <?php echo form_error('clave'); ?></span>

           <p>Rol:<select class="form-control" name="rol" value="<?php echo set_value('rol') ?>"></p>
            <option value="admin">Administrador</option>
            <option value="usuario">Gestor de proyecto</option>
            <option value="prensa">Gestor de prensa</option>
            </select>
          <span class="text-danger"> <?php echo form_error('rol'); ?></span>        

          <p><button type="submit" class="btn btn-primary btn-sig" name="envio" value="envio">Enviar</button> 
          </p>
          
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

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Page level plugin JavaScript-->
    <script src="vendor/chart.js/Chart.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin.min.js"></script>

    <!-- Demo scripts for this page-->
    <script src="js/demo/datatables-demo.js"></script>
    <script src="js/demo/chart-area-demo.js"></script>

  </body>

</html>
