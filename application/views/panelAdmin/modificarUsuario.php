      <div id="content-wrapper">
        <div class="container-fluid">
          <!-- Breadcrumbs-->
          <?php //if (isset($usuario)) { 
                  //foreach($usuario as $fila){ ?> 
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a>Editar Información</a>
            </li>           
          </ol>

          <!-- Page Content -->
          <?php  if (isset($dataBase)) {
                      foreach($dataBase as $fila2){  ?>     
           
          <div class="col-md-6">
            <?php 
             $num = $fila2['id'];
            echo form_open("menu/modificarUsuario/".$num); ?>

          <h4>Datos del Usuario</h4>
          <hr>
          <input type="hidden" name="idper" value="<?php echo $fila2['id'];?>">
        <div class="form-group has-success">                   
          
          <p>Correo electrónico: <input class="form-control" type="text" name="nombre" value="<?php echo $fila2['nombre'];?>">
          </p><span class="text-danger"> <?php echo form_error('nombre'); ?></span>

          <p>Contraseña:<input class="form-control" type="password" name="clave" value="" disabled></p>
          <span class="text-danger"> <?php echo form_error('clave'); ?></span>

           <p>Rol:<select class="form-control" name="rol"></p>
            <option value="admin" <?php echo set_select('rol','admin', ( !empty($fila2['rol']) && $fila2['rol'] == "admin" ? TRUE : FALSE )); ?>>Administrador</option>
            <option value="usuario" <?php echo set_select('rol','usuario', ( !empty($fila2['rol']) && $fila2['rol'] == "usuario" ? TRUE : FALSE )); ?>>Gestor de proyecto</option>
            <option value="prensa" <?php echo set_select('rol','prensa', ( !empty($fila2['rol']) && $fila2['rol'] == "prensa" ? TRUE : FALSE )); ?>>Gestor de prensa</option>
            </select>
          <span class="text-danger"> <?php echo form_error('rol'); ?></span>        

          <p><button type="submit" class="btn btn-warning btn-sig" name="envio" value="envio">Modificar</button> 
          </p></form>
          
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
