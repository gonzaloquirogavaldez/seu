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
              <a href="<?php echo base_url(); ?>index.php/menu/proyectosAdmin" class="text-danger">Proyectos</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/adminPEIS" class="text-danger">PEIS</a>
            </li>
            <li class="breadcrumb-item active">
              <a>Instituciones</a>
            </li>
            
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
           

          <h4><?php echo $fila['titulo'];?>:</h4>
          <hr>
          
          <h5>Instituciones y/o organizaciónes</h5>
           <alinieado class="row">           

            <div class="col-12">              
              <a href="#" class="btn btn-secondary" data-toggle="modal" data-target="#institucionModal"><i class="fa fa-university"></i> Añadir Institución</a>              
            </div>         
          </alinieado><br>
          <?php 
          if (($dataBase2)!="") {
            echo ('<div class="row container col-12">');
                  foreach($dataBase2 as $fila2){
          ?>
              <div class="card text-white bg-secondary mb-3 mr-2" style="max-width: 18rem;">
                <div class="card-header"><?php echo $fila2['denominacion']; ?></div>
                <div class="card-body">                  
                  <p class="card-text">Correo: <?php echo $fila2['correo']; ?><br> Domicilio: <?php echo $fila2['domicilio'] ?><br> Teléfono: <?php echo $fila2['telefono'] ?><br> Autoridad a cargo: <?php echo $fila2['nombreAutoridad'] ?></p>
                </div>
                <div class="card-footer">
                  <a href="#" class="btn btn-success" data-toggle="modal" data-target="#institucionModalModificar"><i class="fas fa-pencil-alt"></i></a> <a href="<?php echo base_url(); ?>index.php/menu/eliminar/<?php echo $fila2['id']; ?>/institucion" class="btn btn-warning"><i class="fa fa-trash"></i></a>
                </div>
              </div>
          <?php                      
                  }
              echo ('</div>');            
          }else{
            echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
            No existen datos de instituciones en la base.
          </p>');
          }?>                   

          <hr>
          <h5>Avales</h5>          
          <alinieado class="row">   
            <div class="col-12">                            
              <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#avalModal"><i class="fa fa-certificate"></i> Añadir Aval</a>
            </div> 
          </alinieado> <br>

          <?php 
          if (($dataBase3)!="") {
            echo ('<div class="row container col-12">');
                  foreach($dataBase3 as $fila3){
          ?>
              <div class="card text-white bg-primary mb-3 mr-2" style="max-width: 18rem;">
                <div class="card-header"><?php echo $fila3['nombre']; ?></div>
                <div class="card-body">                  
                  <p class="card-text">Cargo: <?php echo $fila3['cargo']; ?><br> Correo electrónico: <?php echo $fila3['correo'] ?><br> Teléfono: <?php echo $fila3['telefono'] ?></p>
                </div>
                <div class="card-footer">
                  <a href="#" class="btn btn-success" data-toggle="modal" data-target="#avalModalModificar"><i class="fas fa-pencil-alt"></i></a> <a href="<?php echo base_url(); ?>index.php/menu/eliminar/<?php echo $fila3['id']; ?>/aval" class="btn btn-warning"><i class="fa fa-trash"></i></a>
                </div>
              </div>
          <?php                      
                  }
              echo ('</div>');            
          }else{
            echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
            No existen datos de avales en la base.
          </p>');
          }?>
          <p>Para proceder debe descargar el <a href="<?php echo base_url(); ?>application/assets/doc/avalPEIS2021.docx" class=" btn-link" target="_blank">siguiente Documento <i class="fa fa-file"></i></a> y subir el aval firmado haciendo <a class="btn btn-danger" data-toggle="modal" data-target="#subirAvalModal">clic aquí</a></p>    
          
          <hr>
          <a href="<?php echo base_url(); ?>index.php/menu/peis/problema/<?php echo $fila['id']; ?>" class="btn btn-warning">Siguiente <i class="fa fa-angle-double-right" aria-hidden="true"></i></a>
          <a href="<?php echo base_url(); ?>index.php/menu/mostrarObjeto/peis/<?php echo $fila['id']; ?>" class="btn btn-secondary"><i class="fa fa-angle-double-left"></i> Volver</a>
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

    
    </div>

    <!-- Subir Aval -->
    <div class="modal fade" id="subirAvalModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <?php echo form_open_multipart("menu/peis/instituciones/".$fila['id']); ?>
          <div class="modal-header">
            <h5 class="modal-title">Cargar Aval Firmado</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">          
          <input type="hidden" name="idProyecto" value="<?php echo $fila['id'];?>">
          <div class="form-group has-success">
          <alinieado class="row"> 
            <div class="col-12">
              <div class="form-group">
                <label for="NombreDirector">Cargar documento:<rojo class="text-danger">*</rojo></label><br>
                <input type="file" id="aval" name ="aval"  value="<?php echo set_value('aval') ?>">
                <small id="avalAyuda" class="form-text text-danger"><?php echo form_error('aval'); ?></small>
              </div>
            </div>
          </alinieado>
          </div>          
        </div>
        
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger" name="envioPC" value="envioPC">Cargar <i class="fa fa-angle-double-right" aria-hidden="true"></i></button>
          </div>
        </form>
        </div>
      </div>
    </div>

    <!-- Añadir Institución -->
    <div class="modal fade" id="institucionModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <?php
            $num = $fila['id'];
            echo form_open_multipart("menu/peis/instituciones/".$num."/#institucionModal"); ?>   
          <div class="modal-header">
            <h5 class="modal-title">Añadir Institución/Organización</h5>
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
                <label for="denominacion">Denominación:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="denominacion" name ="denominacion" placeholder="Denominación de la institución"  value="<?php echo set_value('denominacion') ?>">
                <small id="denominacionAyuda" class="form-text text-danger"><?php echo form_error('denominacion'); ?></small>
              </div>
            </div>            

            <div class="col-md-6 col-sm-12">
              <div class="form-group">
                <label for="correoDirector">Correo electrónico:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="correoDirector" name ="correoDirector" placeholder="correodirector@seu.unsl.edu.ar"  value="<?php echo set_value('correoDirector') ?>">
                <small id="correoDirectorAyuda" class="form-text text-danger"><?php echo form_error('correoDirector'); ?></small>
              </div>
            </div>

            <div class="col-md-6 col-sm-12">
              <div class="form-group">
                <label for="telefonoInstitucion">Teléfono:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="telefonoInstitucion" name ="telefonoInstitucion"  value="<?php echo set_value('telefonoInstitucion') ?>">
                <small id="telefonoInstitucionAyuda" class="form-text text-danger"><?php echo form_error('telefonoInstitucion'); ?></small>
              </div>
            </div>       

            <div class="col-12">
              <div class="form-group">
                <label for="domicilioInstitucion">Domicilio:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="domicilioInstitucion" name ="domicilioInstitucion" value="<?php echo set_value('domicilioInstitucion') ?>">
                <small id="domicilioInstitucionAyuda" class="form-text text-danger"><?php echo form_error('domicilioInstitucion'); ?></small>
              </div>
            </div>
            

            <div class="col-12">
              <div class="form-group">
                <label for="Descripcion">Antecedentes:</label>                                            
                <textarea class="form-control" id="antecedentes" rows="3" name="antecedentes"><?php echo set_value('antecedentes') ?></textarea>
                <small id="antecedentesAyuda" class="form-text text-danger"><?php echo form_error('antecedentes'); ?></small>
              </div>
            </div>
           <div class="row">
           <div class="col-md-6 col-sm-12" style="border-right: 1px dashed #9E9E9E;">
            <h4 class="container">Autoridad a cargo de la institución</h4><hr>
            <div class="col-12">
              <div class="form-group">
                <label for="nombreAutoridad">Nombre completo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="nombreAutoridad" name ="nombreAutoridad" placeholder=""  value="<?php echo set_value('nombreAutoridad') ?>">
                <small id="nombreAutoridadAyuda" class="form-text text-danger"><?php echo form_error('nombreAutoridad'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="dniAutoridad">DNI:<rojo class="text-danger">*</rojo></label>
                <input type="number" class="form-control" id="dniAutoridad" name ="dniAutoridad" placeholder=""  value="<?php echo set_value('dniAutoridad') ?>">
                <small id="dniAutoridadAyuda" class="form-text text-danger"><?php echo form_error('dniAutoridad'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="correoAutoridad">Correo electrónico:<rojo class="text-danger">*</rojo></label>
                <input type="email" class="form-control" id="correoAutoridad" name ="correoAutoridad" placeholder=""  value="<?php echo set_value('correoAutoridad') ?>">
                <small id="correoAutoridadAyuda" class="form-text text-danger"><?php echo form_error('correoAutoridad'); ?></small>
              </div>
            </div>

            </div>
            <div class="col-md-6 col-sm-12">

            <h4 class="container">Identificación del responsable</h4><hr>
            <div class="col-12">
              <div class="form-group">
                <label for="nombreResponsable">Nombre completo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="nombreResponsable" name ="nombreResponsable" placeholder=""  value="<?php echo set_value('nombreResponsable') ?>">
                <small id="nombreResponsableAyuda" class="form-text text-danger"><?php echo form_error('nombreResponsable'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="dniResponsable">DNI:<rojo class="text-danger">*</rojo></label>
                <input type="number" class="form-control" id="dniResponsable" name ="dniResponsable" placeholder=""  value="<?php echo set_value('dniResponsable') ?>">
                <small id="dniResponsableAyuda" class="form-text text-danger"><?php echo form_error('dniResponsable'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="correoResponsable">Correo electrónico:<rojo class="text-danger">*</rojo></label>
                <input type="email" class="form-control" id="correoResponsable" name ="correoResponsable" placeholder=""  value="<?php echo set_value('correoResponsable') ?>">
                <small id="correoResponsableAyuda" class="form-text text-danger"><?php echo form_error('correoResponsable'); ?></small>
              </div>
            </div>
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

    <!-- Añadir Institución Modificar -->
    <div class="modal fade" id="institucionModalModificar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <?php
            $num = $fila['id'];
            echo form_open_multipart("menu/peis/instituciones/".$num."/#institucionModalModificar"); ?>   
          <div class="modal-header">
            <h5 class="modal-title">Añadir Institución/Organización</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">                   
          
          <input type="hidden" name="idproyecto" value="<?php echo $fila['id'];?>">
          <input type="hidden" name="idObjeto" value="<?php echo $fila2['id'];?>">
          <div class="form-group has-success">
          <alinieado class="row"> 
            <div class="col-12">
              <div class="form-group">
                <label for="denominacion">Denominación:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="denominacion" name ="denominacion" placeholder="Denominación de la institución"  value="<?php echo $fila2['denominacion'];?>">
                <small id="denominacionAyuda" class="form-text text-danger"><?php echo form_error('denominacion'); ?></small>
              </div>
            </div>            

            <div class="col-md-6 col-sm-12">
              <div class="form-group">
                <label for="correoDirector">Correo electrónico:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="correoDirector" name ="correoDirector" placeholder="correodirector@seu.unsl.edu.ar"  value="<?php echo $fila2['correo'];?>">
                <small id="correoDirectorAyuda" class="form-text text-danger"><?php echo form_error('correoDirector'); ?></small>
              </div>
            </div>

            <div class="col-md-6 col-sm-12">
              <div class="form-group">
                <label for="telefonoInstitucion">Teléfono:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="telefonoInstitucion" name ="telefonoInstitucion"  value="<?php echo $fila2['telefono'];?>">
                <small id="telefonoInstitucionAyuda" class="form-text text-danger"><?php echo form_error('telefonoInstitucion'); ?></small>
              </div>
            </div>       

            <div class="col-12">
              <div class="form-group">
                <label for="domicilioInstitucion">Domicilio:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="domicilioInstitucion" name ="domicilioInstitucion" value="<?php echo $fila2['domicilio'];?>">
                <small id="domicilioInstitucionAyuda" class="form-text text-danger"><?php echo form_error('domicilioInstitucion'); ?></small>
              </div>
            </div>
            

            <div class="col-12">
              <div class="form-group">
                <label for="Descripcion">Antecedentes:</label>                                            
                <textarea class="form-control" id="antecedentes" rows="3" name="antecedentes"><?php echo $fila2['antecedentes'];?></textarea>
                <small id="antecedentesAyuda" class="form-text text-danger"><?php echo form_error('antecedentes'); ?></small>
              </div>
            </div>
           <div class="row">
           <div class="col-md-6 col-sm-12" style="border-right: 1px dashed #9E9E9E;">
            <h4 class="container">Autoridad a cargo de la institución</h4><hr>
            <div class="col-12">
              <div class="form-group">
                <label for="nombreAutoridad">Nombre completo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="nombreAutoridad" name ="nombreAutoridad" placeholder=""  value="<?php echo $fila2['nombreAutoridad'];?>">
                <small id="nombreAutoridadAyuda" class="form-text text-danger"><?php echo form_error('nombreAutoridad'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="dniAutoridad">DNI:<rojo class="text-danger">*</rojo></label>
                <input type="number" class="form-control" id="dniAutoridad" name ="dniAutoridad" placeholder=""  value="<?php echo $fila2['dniAutoridad'];?>">
                <small id="dniAutoridadAyuda" class="form-text text-danger"><?php echo form_error('dniAutoridad'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="correoAutoridad">Correo electrónico:<rojo class="text-danger">*</rojo></label>
                <input type="email" class="form-control" id="correoAutoridad" name ="correoAutoridad" placeholder=""  value="<?php echo $fila2['correoAutoridad'];?>">
                <small id="correoAutoridadAyuda" class="form-text text-danger"><?php echo form_error('correoAutoridad'); ?></small>
              </div>
            </div>

            </div>
            <div class="col-md-6 col-sm-12">

            <h4 class="container">Identificación del responsable</h4><hr>
            <div class="col-12">
              <div class="form-group">
                <label for="nombreResponsable">Nombre completo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="nombreResponsable" name ="nombreResponsable" placeholder=""  value="<?php echo $fila2['nombreResponsable'];?>">
                <small id="nombreResponsableAyuda" class="form-text text-danger"><?php echo form_error('nombreResponsable'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="dniResponsable">DNI:<rojo class="text-danger">*</rojo></label>
                <input type="number" class="form-control" id="dniResponsable" name ="dniResponsable" placeholder=""  value="<?php echo $fila2['dniResponsable'];?>">
                <small id="dniResponsableAyuda" class="form-text text-danger"><?php echo form_error('dniResponsable'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="correoResponsable">Correo electrónico:<rojo class="text-danger">*</rojo></label>
                <input type="email" class="form-control" id="correoResponsable" name ="correoResponsable" placeholder=""  value="<?php echo $fila2['correoResponsable'];?>">
                <small id="correoResponsableAyuda" class="form-text text-danger"><?php echo form_error('correoResponsable'); ?></small>
              </div>
            </div>
            </div>
            </div>
          </alinieado>
          </div>
          
        </div>
        
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger" name="modificar" value="modificar">Modificar <i class="fa fa-angle-double-right" aria-hidden="true"></i></button>            
          </div>
          </form>
        </div>
      </div>
    </div>    

<!-- Añadir Aval -->
    <div class="modal fade" id="avalModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <?php 
            $num = $fila['id'];
            echo form_open_multipart("menu/peis/instituciones/".$num); ?>  
          <div class="modal-header">
            <h5 class="modal-title">Añadir Aval</h5>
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
        </div>
        
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger" name="envioAval" value="envioAval">Añadir <i class="fa fa-angle-double-right" aria-hidden="true"></i></button>
          </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Añadir Aval Modificar-->
    <div class="modal fade" id="avalModalModificar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <?php 
            $num = $fila['id'];
            echo form_open_multipart("menu/peis/instituciones/".$num); ?>  
          <div class="modal-header">
            <h5 class="modal-title">Añadir Aval</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">          
          <input type="hidden" name="idproyecto" value="<?php echo $fila['id'];?>">
          <input type="hidden" name="idObjeto" value="<?php echo $fila3['id'];?>">
          <div class="form-group has-success">
          <alinieado class="row"> 
            <div class="col-12">
              <div class="form-group">
                <label for="NombreAval">Nombre de la institución:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="nombreAval" name ="nombreAval" placeholder="Nombre del Item"  value="<?php echo $fila3['nombre'] ?>">
                <small id="nombreAvalAyuda" class="form-text text-danger"><?php echo form_error('nombreAval'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="cargoAval">Cargo:</label>
                <input type="text" class="form-control" id="cargoAval" name ="cargoAval" value="<?php echo $fila3['cargo'] ?>">
                <small id="cargoAvalAyuda" class="form-text text-danger"><?php echo form_error('cargoAval'); ?></small>
              </div>
            </div>            

            <div class="col-12">
              <div class="form-group">
                <label for="correoAval">Correo electrónico:</label>
                <input type="text" class="form-control" id="correoAval" name ="correoAval"  value="<?php echo $fila3['correo'] ?>">
                <small id="correoAvalAyuda" class="form-text text-danger"><?php echo form_error('correoAval'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="telefonoAval">Teléfono:</label>
                <input type="text" class="form-control" id="telefonoAval" name ="telefonoAval"  value="<?php echo $fila3['telefono'] ?>">
                <small id="telefonoAvalAyuda" class="form-text text-danger"><?php echo form_error('telefonoAval'); ?></small>
              </div>
            </div>

          </alinieado>
          </div>          
        </div>
        
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger" name="modificarAval" value="modificarAval">Modificar <i class="fa fa-angle-double-right" aria-hidden="true"></i></button>
          </div>
          </form>
        </div>
      </div>
    </div>


<script type="text/javascript">
 $(function () {
  $('[data-toggle="tooltip"]').tooltip()
}) 
</script>
