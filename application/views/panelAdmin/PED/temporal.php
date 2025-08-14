      <div id="content-wrapper">

        <div class="container-fluid">
          <!-- Breadcrumbs-->
          <?php if (isset($dataBase)) { 
                  foreach($dataBase as $fila){ ?> 
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/administrador" class="text-danger">Inicio</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/proyectosAdmin" class="text-danger">Proyectos</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/adminPED" class="text-danger">PED</a>
            </li>
            <li class="breadcrumb-item active">
              <a>Crear</a>
            </li>
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php echo form_open_multipart("menu/modificar/proyectos-gestor/".$fila['id']); ?>

          <h4>Crear proyecto PED:</h4>
          <hr>
          <p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">

            <strong>Tienen por objeto integrar las acciones de extensión al proceso de enseñanza y de aprendizaje. Su desarrollo debe posibilitar el aprendizje de contenidos especificos de los programas curriculares en situación de contexto real e iniciar la formación de los alumnos a partír de la identificación de una situación-problema.
          </p>
          <input type="hidden" name="idproyecto" value="<?php echo $fila['id'];?>">
          <div class="form-group has-success">
          <alinieado class="row"> 
            <div class="col-12">
              <div class="form-group">
                <label for="titulo">Título de la propuesta:<rojo class="text-danger">*</rojo></label>
                <a class="" style="cursor: pointer; " data-toggle="tooltip" data-placement="top" title="El título debe ser conciso, claro y pertinente a la temática">
                 <i class="fa fa-question-circle"></i>
                </a>              
                <input type="text" class="form-control" id="titulo" name ="titulo" placeholder="Posible título del proyecto" style="text-transform:uppercase" value="<?php echo $fila['titulo']?>">
                <small id="tituloAyuda" class="form-text text-danger"><?php echo form_error('titulo'); ?></small>
              </div>
            </div>

            

            <div class="col-md-12 col-sm-12">
              <div class="form-group">
              <label for="unidadAcademica">Unidad Académica:<rojo class="text-danger">*</rojo></label>
              <select class="form-control" id="unidadAcademica" name="unidadAcademica" value="<?php echo $fila['unidadAcademica']?>">
                <option value="FCFMN" <?php echo set_select('unidadAcademica','FCFMN', ( !empty($fila['unidadAcademica']) && $fila['unidadAcademica'] == "FCFMN" ? TRUE : FALSE )); ?>>Facultad de Ciencias Físico, Matemáticas y Naturales</option>
                <option value="FCEJS"  <?php echo set_select('unidadAcademica','FCEJS', ( !empty($fila['unidadAcademica']) && $fila['unidadAcademica'] == "FCEJS" ? TRUE : FALSE )); ?>>Facultad de Ciencias Económicas, Jurídicas y Sociales</option>
                <option value="FQBF" <?php echo set_select('unidadAcademica','FQBF', ( !empty($fila['unidadAcademica']) && $fila['unidadAcademica'] == "FQBF" ? TRUE : FALSE )); ?>>Facultad de Química, Bioquímica y Farmacia</option>
                <option value="FaPsi" <?php echo set_select('unidadAcademica','FaPsi', ( !empty($fila['unidadAcademica']) && $fila['unidadAcademica'] == "FaPsi" ? TRUE : FALSE )); ?>>Facultad de Psicología</option>
                <option value="FCH" <?php echo set_select('unidadAcademica','FCH', ( !empty($fila['unidadAcademica']) && $fila['unidadAcademica'] == "FCH" ? TRUE : FALSE )); ?>>Facultad de Ciencias Humanas</option>
                <option value="FICA" <?php echo set_select('unidadAcademica','FICA', ( !empty($fila['unidadAcademica']) && $fila['unidadAcademica'] == "FICA" ? TRUE : FALSE )); ?>>Facultad de Ingeniería y Ciencias Agropecuarias</option>
                <option value="FCS" <?php echo set_select('unidadAcademica','FCS', ( !empty($fila['unidadAcademica']) && $fila['unidadAcademica'] == "FCS" ? TRUE : FALSE )); ?>>Facultad de Ciencias de la Salud</option>
                <option value="FTU" <?php echo set_select('unidadAcademica','FTU', ( !empty($fila['unidadAcademica']) && $fila['unidadAcademica'] == "FTU" ? TRUE : FALSE )); ?>>Facultad de Turismo y Urbanismo</option>              
              </select>            
              </div>
            </div>            

             <div class="col-12">
              <button href="#" class="btn btn-danger" type="submit" name="envio" value="envio">Modificar  proyecto</button>
              <!--button href="#" class="btn btn-secondary" type="submit" name="borrador" value="borrador">Guardar como borrador</button-->
            </div>

        </alinieado>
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


    

<script type="text/javascript">
 $(function () {
  $('[data-toggle="tooltip"]').tooltip()
}) 
</script>
