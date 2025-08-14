      <div id="content-wrapper">

        <div class="container-fluid">
          <!-- Breadcrumbs-->
          <?php if (isset($dataBase)) {
                  foreach($dataBase as $fila){  ?> 
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/administrador" class="text-danger">Inicio</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/adminPED" class="text-danger">Proyectos</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/mostrarObjeto/proyectos-gestor/<?php echo $fila['id']; ?>" class="text-danger">PED</a>
            </li>
            <li class="breadcrumb-item active">
              <a>Presupuesto</a>
            </li>
            
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">

          <h4><?php echo $fila['titulo'];?>:</h4>
          <hr>           

          <h5>Presupuestos</h5>
          <p>La ejecución de gastos se rige de acuerdo a la <strong>Ord. C.S. Nº9/19</strong> de la Secretaría de Hacienda y Administración de la Universidad Nacional de San Luis.<br>
          Para realizar modificaciones luego de aprobado el presupuesto se deben solicitar mediante nota dirigida a la Secretaria de Extensión Universitaria. <i>RECORDAR que para la rendición sólo se aceptarán las probanzas (facturas/tickets) acordes al presupuesto presentado.</i></p>
          <alinieado class="row">           

            <div class="col-12">
              <a href="#" class="btn btn-danger" data-id="1" data-toggle="modal" data-target="#presupuestoModal"><i class="fa fa-paperclip"></i> Añadir Item</a>              
            </div>         
          </alinieado><hr>
          <?php
          $valorTotal=0;
          if (($dataBase2)!="") {
            echo ('<div class="row container col-12">');
            
                  foreach($dataBase2 as $fila2){
                    $valorTotal= $valorTotal+$fila2['monto'];
          ?>
              <div class="card text-white bg-secondary mb-3 mr-2" style="max-width: 18rem;">
                <div class="card-header"><?php echo $fila2['nombre']; ?></div>
                <div class="card-body">                  
                  <p class="card-text">Actividades: <?php echo $fila2['actividades']; ?><br> Monto: $<?php echo $fila2['monto'] ?></p>
                </div>
                <div class="card-footer">
                  <a href="#" class="btn btn-success" data-toggle="modal" data-target="#presupuestoModalModificar" data-presupuesto-id="<?php echo $fila2['id'];?>" data-presupuesto-nombre="<?php echo $fila2['nombre'];?>" data-presupuesto-actividades="<?php echo $fila2['actividades'];?>" data-presupuesto-monto="<?php echo $fila2['monto'];?>"><i class="fas fa-pencil-alt"></i></a> <a href="<?php echo base_url(); ?>index.php/menu/eliminar/<?php echo $fila2['id']; ?>/presupuesto" class="btn btn-warning"><i class="fa fa-trash"></i></a>
                </div>
              </div>
          <?php                      
                  }
              echo ('</div>');            
          }else{
            echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
            No existen datos de presupuestos en la base.
          </p>');
          }?>         
          <h3>Presupuesto Total: $<?php echo ($valorTotal); ?></h3>
          
          <hr>          
          <a href="<?php echo base_url(); ?>index.php/menu/mostrarObjeto/proyectos-gestor/<?php echo $fila['id']; ?>" class="btn btn-secondary"><i class="fa fa-angle-double-left"></i> Volver</a>

            



                  <?php }} ?>

              
        </div>
      </div>
    </div>
        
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

    <!-- Publicar Modal-->
    <div class="modal fade" id="publicarModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">¿Desea publicar su idea de proyecto?</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">Al momento de confirmar su publicación no podrá modificar los datos de la idea de proyecto.</div>
          <div class="modal-footer">            
            <a class="btn btn-warning" href="#"><i class="fa fa-angle-double-right" aria-hidden="true"></i> Siguiente</a>
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
          </div>
        </div>
      </div>
    </div>

<!-- Añadir item a Presupuesto -->
    <div class="modal fade" id="presupuestoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <?php
              $num = $fila['id'];
              echo form_open_multipart("menu/ped/presupuesto/".$num);
            ?> 
          <div class="modal-header">
            <h5 class="modal-title">Añadir item a presupuesto</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">          
            <input type="hidden" name="idproyecto" value="<?php echo $fila['id'];?>">
          <div class="form-group has-success">
          <alinieado class="row">             

            <div class="col-12">
            <div class="form-group">
              <label for="rubroItem">Rubro:<rojo class="text-danger">*</rojo></label>
              <select class="form-control" id="rubroitem" name="rubroitem" value="<?php echo set_select('rubroitem') ?>">
                <option value="Impresiones" selected>Impresiones</option>
                <option value="Pasajes">Pasajes</option>
                <option value="Alojamiento">Alojamiento</option>
                <option value="Servicios técnicos y profesionales">Servicios técnicos y profesionales</option>
                <option value="Refrigerios">Refrigerios</option>
                <option value="Asistencia a congresos y demás">Asistencia a Congresos y demás</option>
                <option value="Bienes de capital">Bienes de capital</option>
                <option value="Otros">Otros (aclarar)</option>              
              </select>            
            </div>
          </div>

          <div class="col-12">
              <div class="form-group">
                <label for="actividadeItem">Actividades:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="actividadeItem" name ="actividadeItem"  value="<?php echo set_value('actividadeItem') ?>">
                <small id="actividadeItemAyuda" class="form-text text-danger"><?php echo form_error('actividadeItem'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="montoItem">Monto:<rojo class="text-danger">*</rojo></label>
                <div class="input-group-prepend">
                  <span class="input-group-text">$</span>
                
                <input type="number" placeholder="1.0" step="0.01" class="form-control" id="montoItem" name ="montoItem" value="<?php echo set_value('montoItem') ?>">
              </div>
                <small id="montoItemAyuda" class="form-text text-danger"><?php echo form_error('montoItem'); ?></small>
              </div>
            </div>           

          </alinieado>
          </div>
          
        </div>
        
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger" name="envio" value="envio">Añadir <i class="fa fa-angle-double-right" aria-hidden="true"></i></button> 
          </div>
          </form>
        </div>
      </div>
    </div>
<?php if (($dataBase2)!="") { ?>
    <!-- Añadir item a Presupuesto -->
    <div class="modal fade" id="presupuestoModalModificar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <?php
              $num = $fila['id'];
              $idObj = "<script> document.writeln(varJs); </script>";
              echo form_open_multipart("menu/ped/presupuesto/".$num);
            ?> 
          <div class="modal-header">
            <h5 class="modal-title">Añadir item a presupuesto</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">          
            <input type="hidden" name="idproyecto" value="<?php echo $fila['id'];?>">
            <input type="hidden" name="idObjeto" value="">
          <div class="form-group has-success">
          <alinieado class="row">             

            <div class="col-12">
            <div class="form-group">
              <label for="rubroItem">Rubro:<rojo class="text-danger">*</rojo></label>
              <select class="form-control" id="rubroitem" name="rubroItem" value="<?php echo set_select('rubroItem') ?>">
                <option value="Impresiones" <?php echo set_select('rubroitem','Impresiones', ( !empty($dataBase2[$idObj]['nombre']) && $dataBase2[$idObj]['nombre'] == "Impresiones" ? TRUE : FALSE )); ?>>Impresiones</option>
                <option value="Pasajes" <?php echo set_select('nombre','Pasajes', ( !empty($dataBase2[$idObj]['nombre']) && $dataBase2[$idObj]['nombre'] == "Pasajes" ? TRUE : FALSE )); ?>>Pasajes</option>
                <option value="Alojamiento" <?php echo set_select('nombre','Alojamiento', ( !empty($dataBase2[$idObj]['nombre']) && $dataBase2[$idObj]['nombre'] == "Alojamiento" ? TRUE : FALSE )); ?>>Alojamiento</option>
                <option value="Servicios técnicos y profesionales" <?php echo set_select('nombre','Servicios técnicos y profesionales', ( !empty($dataBase2[$idObj]['nombre']) && $dataBase2[$idObj]['nombre'] == "Servicios técnicos y profesionales" ? TRUE : FALSE )); ?>>Servicios técnicos y profesionales</option>
                <option value="Refrigerios" <?php echo set_select('nombre','Refrigerios', ( !empty($dataBase2[$idObj]['nombre']) && $dataBase2[$idObj]['nombre'] == "Refrigerios" ? TRUE : FALSE )); ?>>Refrigerios</option>
                <option value="Asistencia a congresos y demás" <?php echo set_select('nombre','Asistencia a congresos y demás', ( !empty($dataBase2[$idObj]['nombre']) && $dataBase2[$idObj]['nombre'] == "Asistencia a congresos y demás" ? TRUE : FALSE )); ?>>Asistencia a Congresos y demás</option>
                <option value="Bienes de capital" <?php echo set_select('nombre','Bienes de capital', ( !empty($dataBase2[$idObj]['nombre']) && $dataBase2[$idObj]['nombre'] == "Bienes de capital" ? TRUE : FALSE )); ?>>Bienes de capital</option>
                <option value="Otros" <?php echo set_select('nombre','Otros', ( !empty($dataBase2[$idObj]['nombre']) && $dataBase2[$idObj]['nombre'] == "Otros" ? TRUE : FALSE )); ?>>Otros (aclarar)</option>              
              </select>            
            </div>
          </div>

          <div class="col-12">
              <div class="form-group">
                <label for="actividadeItem">Actividades:<rojo class="text-danger">*</rojo></label>                
                <input type="text" class="form-control" id="actividadeItem" name ="actividadeItem"  value="">
                <small id="actividadeItemAyuda" class="form-text text-danger"><?php echo form_error('actividadeItem'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="montoItem">Monto:<rojo class="text-danger">*</rojo></label>
                <div class="input-group-prepend">
                  <span class="input-group-text">$</span>
                
                <input type="number" placeholder="1.0" step="0.01" class="form-control" id="montoItem" name ="montoItem" value="">
              </div>
                <small id="montoItemAyuda" class="form-text text-danger"><?php echo form_error('montoItem'); ?></small>
              </div>
            </div>           

          </alinieado>
          </div>
          
        </div>
        
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger" name="modificarPresupuesto" value="modificarPresupuesto">Modificar <i class="fa fa-angle-double-right" aria-hidden="true"></i></button> 
          </div>
          </form>
        </div>
      </div>
    </div>
<?php } ?>
<!-- Añadir Aval -->
    <div class="modal fade" id="avalModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Añadir Aval</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">
            <?php echo form_open_multipart("menu/nuevoAval"); ?>          
          
          <input type="hidden" name="idper" value="<?php echo $fila['id'];?>">
          <div class="form-group has-success">
          <alinieado class="row"> 
            <div class="col-12">
              <div class="form-group">
                <label for="NombreAval">Nombre de la institución:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="nombreAval" name ="nombreAval" placeholder="Nombre del Item"  value="<?php echo set_value('nombreAval') ?>">
                <small id="nombreAvalAyuda" class="form-text text-danger"><?php echo form_error('nombreAval'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="cargoAval">Cargo:</label>
                <input type="text" class="form-control" id="cargoAval" name ="cargoAval" value="<?php echo set_value('cargoAval') ?>">
                <small id="cargoAvalAyuda" class="form-text text-danger"><?php echo form_error('cargoAval'); ?></small>
              </div>
            </div>            

            <div class="col-12">
              <div class="form-group">
                <label for="correoAval">Correo electrónico:</label>
                <input type="text" class="form-control" id="correoAval" name ="correoAval"  value="<?php echo set_value('correoAval') ?>">
                <small id="correoAvalAyuda" class="form-text text-danger"><?php echo form_error('correoAval'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="telefonoAval">Teléfono:</label>
                <input type="text" class="form-control" id="telefonoAval" name ="telefonoAval"  value="<?php echo set_value('telefonoAval') ?>">
                <small id="telefonoAvalAyuda" class="form-text text-danger"><?php echo form_error('telefonoAval'); ?></small>
              </div>
            </div>

          </alinieado>
          </div>
          </form>
        </div>
        
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <a class="btn btn-danger" href="#">Añadir</a>
          </div>
        </div>
      </div>
    </div>
<script type="text/javascript">
 $(function () {
  $('[data-toggle="tooltip"]').tooltip()
}) 
</script>
<script type="text/javascript">
  $(function () {
        $("a").click(function (e) {
            e.preventDefault();
            var id = $(this).attr('id');
            }
          })
</script>

<script type="text/javascript">
$('#presupuestoModalModificar').on('show.bs.modal', function(e) {
    var presupuestoId = $(e.relatedTarget).data('presupuesto-id');
    $(e.currentTarget).find('input[name="idObjeto"]').val(presupuestoId);

    var rubro = $(e.relatedTarget).data('presupuesto-nombre');
    $(e.currentTarget).find('select[name="rubroItem"]').val(rubro);

    var actividades = $(e.relatedTarget).data('presupuesto-actividades');
    $(e.currentTarget).find('input[name="actividadeItem"]').val(actividades);

    var monto = $(e.relatedTarget).data('presupuesto-monto');
    $(e.currentTarget).find('input[name="montoItem"]').val(monto);

});
</script>