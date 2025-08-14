
     
      <div id="content-wrapper">

        <div class="container-fluid">

          <!-- Breadcrumbs-->
          <ol class="breadcrumb">
          <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/administrador" class="text-danger">Inicio</a>
            </li>            
            <li class="breadcrumb-item active">Usuarios</li>
          </ol>
          
          <!-- DataTables Example -->
          <div class="card mb-3">
            <div class="card-header">
              <i class="fas fa-table"></i>
              Ver todos los usuarios
            
              <a href="<?php echo base_url() ?>index.php/menu/crearUsuario">
            <button type="button" class="btn btn-secondary">Añadir usuario</button></a>                        
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>                      
                      <th>Correo</th>
                      <th>Rol</th>
                      <th></th>                                                            
                    </tr>
                  </thead>                 
                  <tfoot>
                    <tr>
                      <th>Correo</th>
                      <th>Rol</th>
                      <th></th>                                            
                    </tr>
                  </tfoot>
                  <tbody>
                    <?php  if (isset($dataBase)) {
                      foreach($dataBase as $fila){  ?> 
                        <tr>                        
                        <td><?php echo $fila['nombre']; ?></td>
                        <td><?php echo $fila['rol']; ?></td>
                        <td><a href="<?php echo base_url(); ?>index.php/menu/modificarUsuario/<?php echo $fila['id']; ?>"><button type="button" class="btn btn-info">
                              Modificar
                            </button></a>
                            <a href="<?php echo base_url(); ?>index.php/menu/eliminarUsuario/<?php echo $fila['id']; ?>"><button type="button" class="btn btn-warning">
                              Eliminar
                            </button></a>
                        </td>                                            
                      </tr>                         
                  <?php }
                    }
                       ?>
                    
                  </tbody>
                </table>
              </div>
            </div>
            <div class="card-footer small text-muted">Desarrollo a cargo de Gonzalo Quiroga Valdéz</div>
          </div>

        </div>
        <!-- /.container-fluid -->

        <!-- Sticky Footer -->
        <footer class="sticky-footer">
          <div class="container my-auto">
            <div class="copyright text-center my-auto">
              <span>Copyright © SEU Secretaría de extensión universitaria</span>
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
            <a class="btn btn-danger" href="<?php echo base_url(); ?>index.php/menu/destroy">Salir</a>
          </div>
        </div>
      </div>
    </div>

 <!-- Eliminar usuario-->
    <div class="modal fade" id="EliminarUsuarioModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">¿Eliminar usuario?</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">Seleccione salir si desea eliminar usuario.</div>
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <a class="btn btn-warning" href="<?php echo base_url(); ?>index.php/menu/destroy">Eliminar</a>
          </div>
        </div>
      </div>
    </div>  

  </body>

  <footer>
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
  </footer>

</html>