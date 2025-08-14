
     
      <div id="content-wrapper">

        <div class="container-fluid">

          <!-- Breadcrumbs-->
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/administrador" class="text-danger">Inicio</a>
            </li>            
            <li class="breadcrumb-item active">Noticias</li>
          </ol>
          
          <!-- DataTables Example -->
          <div class="card mb-3">
            <div class="card-header">
              <i class="fas fa-table"></i>
              Noticias por orden de creación
              <a href="<?php echo base_url() ?>index.php/menu/crearNoticia">
              <button type="button" class="btn btn-secondary">Nueva noticia</button></a>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Foto</th>
                      <th>Título</th>                      
                      <th>Categoría</th>
                      <th>Destacado</th>
                      <th>Estado</th>
                      <th>Fecha</th>                                        
                    </tr>
                  </thead>                 
                  <tfoot>
                    <tr>
                      <th>Foto</th>
                      <th>Título</th>                      
                      <th>Categoría</th>
                      <th>Destacado</th>
                      <th>Estado</th>
                      <th>Fecha</th>                       
                    </tr>
                  </tfoot>
                  <tbody>
                    <?php  if ($dataBase != '') {
                      foreach($dataBase as $fila){  ?>
                        <tr>
                        <td><img src="<?php echo base_url();?>application/assets/bd/noticia/<?php echo $fila['miniatura'] ?>" class="img-fluid" style="max-width: 100px; max-height: 100px;"></td>
                        <td><a href="<?php echo base_url();?>index.php/menu/mostrarObjeto/noticia/<?php echo $fila['id'];?>" class="text-danger"><?php echo $fila['titulo']; ?></a></td>
                        <td><?php echo $fila['categoria']; ?></td>
                        <td><?php echo $fila['destacado'];?></td>                        
                        <td><?php echo $fila['estado'];?></td>
                        <td><?php echo $fila['fecha'] ?></td>                    
                      </tr>                                     
                  </tbody>
                  <?php }
                    }else{
                    echo("<tr><h2>No hay datos en la base</h2></tr>"); } 
                       ?>                                                                             
                </table>
                  
                <div class="container d-flex justify-content-center">      
                  <?php                  
                   echo $this->pagination->create_links(); ?>      
                </div>
                <?php  ?>                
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

 <!-- editar informacion>
    <div class="modal fade" id="editarInfo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Modificar información</h5>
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
    </div-->  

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