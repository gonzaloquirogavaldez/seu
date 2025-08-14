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
              <a>Integrantes</a>
            </li>
            
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
           

          <h4><?php echo $fila['titulo'];?>:</h4>
          <hr>
          <!--h5>Palabras clave:</h5>          
          <alinieado class="row">           

            <div class="col-12">
              <a href="#" class="btn btn-danger" data-toggle="modal" data-target="#palabraClaveModal"><i class="fa fa-hashtag" aria-hidden="true"></i> Añadir Palabra clave</a>
            </div>
          </alinieado><br>

          <?php          
          if (($dataBase4)!="") {
            echo ('<div class="row container col-12">');            
                  foreach($dataBase4 as $fila4){                    
          ?>
                <div class="card text-dark bg-light mb-3 mr-2" style="max-width: 18rem;">
                <div class="card-body"><?php echo $fila4['nombre']; ?> &nbsp;
                  <a class="close" type="button" href="<?php echo base_url(); ?>index.php/menu/eliminar/<?php echo $fila4['id']; ?>/palabraclave">
                  <i class="fas fa-times-circle"></i>
                  </a> 
                </div>
              </div>
          <?php                      
                  }
              echo ('</div>');            
          }else{
            echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
            No existen datos de palabras claves en la base.
          </p>');
          }?>
          <hr-->
          <h5>Integrantes</h5>                 
          
          <alinieado class="row">           

            <div class="col-12">
              <a href="#" class="btn btn-info" data-toggle="modal" data-target="#docenteModal"><i class="fa fa-user-plus"></i> Añadir Integrante Docente</a>
              <!--a href="#" class="btn btn-info" data-toggle="modal" data-target="#directorModal"><i class="fa fa-user-plus"></i> Añadir Director/Co-Director</a>
              <a href="#" class="btn btn-warning" data-toggle="modal" data-target="#especialistaModal"><i class="fa fa-user-plus"></i> Añadir Especialista Asociado</a-->
              <a href="#" class="btn btn-warning" data-toggle="modal" data-target="#integranteModal"><i class="fa fa-user-plus"></i> Añadir Integrante</a>
              <!--a href="#" class="btn btn-light" data-toggle="modal" data-target="#voluntariosModal"><i class="fa fa-user-plus"></i> Añadir Voluntarios</a-->
            </div>         
          </alinieado><br>
          <?php          
          if (($dataBase2)!="") {
            echo ('<div class="row container col-12">');            
                  foreach($dataBase2 as $fila2){                     
                    if ($fila2['responsabilidadAsignatura']!=""){
                    ?>
                    <div class="card text-white bg-info mb-3 mr-2" style="max-width: 18rem;">
                      <div class="card-header">Integrante Docente</div>
                      <div class="card-body">                  
                        <p class="card-text">Nombre: <?php echo $fila2['nombre']; ?><br> DNI: <?php echo $fila2['dni'] ?>
                        <br> correo: <?php echo $fila2['correo'] ?><br> Título: <?php echo $fila2['titulo'] ?><br> Cargo: <?php echo $fila2['cargo'] ?></p>
                      </div>
                      <div class="card-footer">
                        <a href="#" class="btn btn-success" data-toggle="modal" data-target="#docenteModalModificar" data-docente-id="<?php echo $fila2['id'];?>" data-docente-nombre="<?php echo $fila2['nombre'];?>" data-docente-dni="<?php echo $fila2['dni'];?>" data-docente-correo="<?php echo $fila2['correo'];?>" data-docente-cargo="<?php echo $fila2['cargo'];?>" data-docente-telefono="<?php echo $fila2['telefono'];?>" data-docente-domicilio="<?php echo $fila2['domicilio'];?>" data-docente-titulo="<?php echo $fila2['titulo'];?>" data-docente-asignatura="<?php echo $fila2['responsabilidadAsignatura'];?>" data-docente-responsable-proyecto="<?php echo $fila2['responsabilidadProyecto'];?>"><i class="fas fa-pencil-alt"></i></a> <a href="<?php echo base_url(); ?>index.php/menu/eliminar/<?php echo $fila2['id']; ?>/persona" class="btn btn-warning"><i class="fa fa-trash"></i></a>
                      </div>
                    </div>
                    <?php
                    }
                    if ($fila2['funcion']!=""){
                    ?>
                    <div class="card text-white bg-warning mb-3 mr-2" style="max-width: 18rem;">
                      <div class="card-header"><?php echo $fila2['funcion']; ?></div>
                      <div class="card-body">                  
                        <p class="card-text">Nombre: <?php echo $fila2['nombre']; ?><br> DNI: <?php echo $fila2['dni'] ?>
                        <br> correo: <?php echo $fila2['correo'] ?><br> Título: <?php echo $fila2['titulo'] ?><br> Cargo: <?php echo $fila2['cargo'] ?></p>
                      </div>
                      <div class="card-footer">
                        <a href="#" class="btn btn-success" data-toggle="modal" data-target="#integranteModalModificar" data-integrante-id="<?php echo $fila2['id'];?>" data-integrante-nombre="<?php echo $fila2['nombre'];?>" data-integrante-dni="<?php echo $fila2['dni'];?>" data-integrante-correo="<?php echo $fila2['correo'];?>" data-integrante-cargo="<?php echo $fila2['cargo'];?>" data-integrante-telefono="<?php echo $fila2['telefono'];?>" data-integrante-domicilio="<?php echo $fila2['domicilio'];?>" data-integrante-titulo="<?php echo $fila2['titulo'];?>" data-integrante-academica="<?php echo $fila2['unidadAcademica'];?>" data-integrante-funcion="<?php echo $fila2['funcion'];?>" data-integrante-profesion="<?php echo $fila2['profesion'];?>" data-integrante-actividades="<?php echo $fila2['actividadesACargo'];?>"><i class="fas fa-pencil-alt"></i></a> <a href="<?php echo base_url(); ?>index.php/menu/eliminar/<?php echo $fila2['id']; ?>/persona" class="btn btn-warning"><i class="fa fa-trash"></i></a>
                      </div>
                    </div>
                    <?php
                    }
                  ?>  
                
          <?php                      
                  }
              echo ('</div>');            
          }else{
            echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
            No existen datos de integrantes en la base.
          </p>');
          }?> 
          <hr>          
          <!--h5>Participantes directos</h5>          
          <alinieado class="row">           

            <div class="col-12">
              <a href="#" class="btn btn-danger" data-toggle="modal" data-target="#participanteDirectoModal"><i class="fa fa-user-plus"></i> Añadir participante</a>                            
            </div>         
          </alinieado><br>

          <?php          
          if (($dataBase3)!="") {
            echo ('<div class="row container col-12">');            
                  foreach($dataBase3 as $fila3){                    
          ?>
                <div class="card text-white bg-danger mb-3 mr-2" style="max-width: 18rem;">
                <div class="card-header">Participante directo</div>
                <div class="card-body">                  
                  <p class="card-text">Destinatario: <?php echo $fila3['destinatario']; ?><br> Actividades: $<?php echo $fila3['actividades'] ?></p>
                </div>
                <div class="card-footer">
                  <a href="#" class="btn btn-success" data-toggle="modal" data-target="#participanteDirectoModal"><i class="fas fa-pencil-alt"></i></a> <a href="<?php echo base_url(); ?>index.php/menu/eliminar/<?php echo $fila3['id']; ?>/participantedirecto" class="btn btn-warning"><i class="fa fa-trash"></i></a>
                </div>
              </div>
          <?php                      
                  }
              echo ('</div>');            
          }else{
            echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
            No existen datos de presupuestos en la base.
          </p>');
          }?> <br>
          <hr-->

          <a href="<?php echo base_url(); ?>index.php/menu/ped/instituciones/<?php echo $fila['id']; ?>" class="btn btn-warning">Siguiente <i class="fa fa-angle-double-right" aria-hidden="true"></i></a>
          <a href="<?php echo base_url(); ?>index.php/menu/mostrarObjeto/proyectos-gestor/<?php echo $fila['id']; ?>" class="btn btn-secondary"><i class="fa fa-angle-double-left"></i> Volver</a>

            



                  <?php }} $num = $fila['id'];?>

              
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

    <!-- PALABRA CLAVE -->
    <div class="modal fade" id="palabraClaveModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <?php echo form_open_multipart("menu/peis/integrantes/".$num); ?>
          <div class="modal-header">
            <h5 class="modal-title">Añadir Palabra Clave</h5>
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
                <label for="NombreDirector">Palabra Clave:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="nombre" name ="nombre" placeholder="Palabra clave"  value="<?php echo set_value('nombre') ?>">
                <small id="nombreAyuda" class="form-text text-danger"><?php echo form_error('nombre'); ?></small>
              </div>
            </div>
          </alinieado>
          </div>          
        </div>
        
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger" name="envioPC" value="envioPC">Añadir <i class="fa fa-angle-double-right" aria-hidden="true"></i></button>
          </div>
        </form>
        </div>
      </div>
    </div>

    <!-- VOLUNTARIOS -->
    <div class="modal fade" id="voluntariosModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <?php
              echo form_open_multipart("menu/peis/integrantes/".$num);
            ?> 
          <div class="modal-header">
            <h5 class="modal-title">Añadir Volutarios</h5>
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
                <label for="voluntario">Indicar si el proyecto podría recibir voluntarios provenientes de los programas de intercambio internacional de los que forma parte la UNSL que tengan interés en participar de las actividades del proyecto durante su estancia. <br> En caso afirmativo, se solicita especificar cuántas personas podría recibir y en qué tareas se podrían desempeñar.:<rojo class="text-danger">*</rojo></label>
                <textarea class="form-control" id="voluntario" rows="3" name="voluntario"><?php echo set_value('voluntario') ?></textarea>
                <small id="voluntarioAyuda" class="form-text text-danger"><?php echo form_error('voluntario'); ?></small>
              </div>
            </div>
          </alinieado>
          </div>         
        </div>        
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger" name="envioVol" value="envioVol">Añadir <i class="fa fa-angle-double-right" aria-hidden="true"></i></button>
          </div>
        </form>
        </div>
      </div>
    </div>

    <!-- VOLUNTARIOS MODIFICAR-->
    <div class="modal fade" id="voluntariosModificar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <?php
              echo form_open_multipart("menu/peis/integrantes/".$num."/#voluntariosModificar");
            ?> 
          <div class="modal-header">
            <h5 class="modal-title">Añadir Volutarios</h5>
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
                <label for="voluntario">Indicar si el proyecto podría recibir voluntarios provenientes de los programas de intercambio internacional de los que forma parte la UNSL que tengan interés en participar de las actividades del proyecto durante su estancia. <br> En caso afirmativo, se solicita especificar cuántas personas podría recibir y en qué tareas se podrían desempeñar.:<rojo class="text-danger">*</rojo></label>
                <textarea class="form-control" id="voluntario" rows="3" name="voluntario"><?php echo $fila2['voluntario'];?></textarea>
                <small id="voluntarioAyuda" class="form-text text-danger"><?php echo form_error('voluntario'); ?></small>
              </div>
            </div>
          </alinieado>
          </div>         
        </div>        
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger" name="envioVol" value="envioVol">Añadir <i class="fa fa-angle-double-right" aria-hidden="true"></i></button>
          </div>
        </form>
        </div>
      </div>
    </div>

    <!-- PARTICIPANTE DIRECTO -->
    <div class="modal fade" id="participanteDirectoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <?php
              echo form_open_multipart("menu/peis/integrantes/".$num);
            ?> 
          <div class="modal-header">
            <h5 class="modal-title">Añadir Participante Directo</h5>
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
                <label for="destinatario">Destinatario:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="destinatario" name ="destinatario" value="<?php echo set_value('destinatario') ?>">
                <small id="destinatarioAyuda" class="form-text text-danger"><?php echo form_error('destinatario'); ?></small>
              </div>
            </div>
            <div class="col-12">
              <div class="form-group">
                <label for="actividades">Actividades:<rojo class="text-danger">*</rojo></label>
                <textarea class="form-control" id="actividades" rows="3" name="actividades"><?php echo set_value('actividades') ?></textarea>
                <small id="actividadesAyuda" class="form-text text-danger"><?php echo form_error('actividades'); ?></small>
              </div>
            </div>
          </alinieado>
          </div>          
        </div>
        
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger" name="envioPar" value="envioPar">Añadir <i class="fa fa-angle-double-right" aria-hidden="true"></i></button>
          </div>
        </form>
        </div>
      </div>
    </div>

    <!-- Añadir docente -->
    <div class="modal fade" id="docenteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <?php
              $num = $fila['id'];
              echo form_open_multipart("menu/ped/integrantes/".$num);
            ?> 
          <div class="modal-header">
            <h5 class="modal-title">Añadir integrante del equipo docente</h5>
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
                <label for="NombreDirector">Nombre completo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="nombreDirector" name ="nombreDirector" placeholder="Nombre completo"  value="<?php echo set_value('nombreDirector') ?>">
                <small id="nombreDirectorAyuda" class="form-text text-danger"><?php echo form_error('nombreDirector'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="dniDirector">DNI:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="dniDirector" name ="dniDirector" placeholder="Documento nacional de identidad"  value="<?php echo set_value('dniDirector') ?>">
                <small id="dniDirectorAyuda" class="form-text text-danger"><?php echo form_error('dniDirector'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="correoDirector">Correo electrónico:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="correoDirector" name ="correoDirector" placeholder="correodirector@seu.unsl.edu.ar"  value="<?php echo set_value('correoDirector') ?>">
                <small id="correoDirectorAyuda" class="form-text text-danger"><?php echo form_error('correoDirector'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="tituloDirector">Título:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="tituloDirector" name ="tituloDirector"  value="<?php echo set_value('tituloDirector') ?>">
                <small id="tituloDirectorAyuda" class="form-text text-danger"><?php echo form_error('tituloDirector'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="cargoDirector">Cargo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="cargoDirector" name ="cargoDirector"  value="<?php echo set_value('cargoDirector') ?>">
                <small id="cargoDirectorAyuda" class="form-text text-danger"><?php echo form_error('cargoDirector'); ?></small>
              </div>
            </div>

            <!--div class="col-12">
            <div class="form-group">
              <label for="unidadAcademicaDirectorDirector">Unidad Académica:<rojo class="text-danger">*</rojo></label>
              <select class="form-control" id="unidadAcademicaDirector" name="unidadAcademicaDirector" value="<?php echo set_select('unidadAcademicaDirector') ?>">
                <option value="FCFMN" selected>Facultad de Ciencias Físico, Matemáticas y Naturales</option>
                <option value="FCEJS">Facultad de Ciencias Económicas, Jurídicas y Sociales</option>
                <option value="FQBF">Facultad de Química, Bioquímica y Farmacia</option>
                <option value="FaPsi">Facultad de Psicología</option>
                <option value="FCH">Facultad de Ciencias Humanas</option>
                <option value="FICA">Facultad de Ingeniería y Ciencias Agropecuarias</option>
                <option value="FCS">Facultad de Ciencias de la Salud</option>
                <option value="FTU">Facultad de Turismo y Urbanismo</option>              
              </select>            
            </div>
          </div-->

            <div class="col-12">
              <div class="form-group">
                <label for="domicilioDirector">Domicilio:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="domicilioDirector" name ="domicilioDirector" value="<?php echo set_value('domicilioDirector') ?>">
                <small id="domicilioDirectorAyuda" class="form-text text-danger"><?php echo form_error('domicilioDirector'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="telefonoDirector">Teléfono:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="telefonoDirector" name ="telefonoDirector" placeholder="2664000000"  value="<?php echo set_value('telefonoDirector') ?>">
                <small id="telefonoDirectorAyuda" class="form-text text-danger"><?php echo form_error('telefonoDirector'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="responsabilidadAsignatura">Responsabilidad en la/s asignatura/s:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="responsabilidadAsignatura" name ="responsabilidadAsignatura" value="<?php echo set_value('responsabilidadAsignatura') ?>">
                <small id="responsabilidadAsignaturaAyuda" class="form-text text-danger"><?php echo form_error('responsabilidadAsignatura'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="responsabilidadProyecto">Responsabilidad en el proyecto:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="responsabilidadProyecto" name ="responsabilidadProyecto" value="<?php echo set_value('responsabilidadProyecto') ?>">
                <small id="responsabilidadProyectoAyuda" class="form-text text-danger"><?php echo form_error('responsabilidadProyecto'); ?></small>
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

            <!-- Añadir docente MODIFICAR-->
    <div class="modal fade" id="docenteModalModificar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <?php
              echo form_open_multipart("menu/ped/integrantes/".$fila['id']);
            ?> 
          <div class="modal-header">
            <h5 class="modal-title">Añadir integrante del equipo docente</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">          
          <input type="hidden" name="idProyecto" value="<?php echo $fila['id'];?>">
          <input type="hidden" name="idObjeto" value="">
          <div class="form-group has-success">
          <alinieado class="row"> 
            <div class="col-12">
              <div class="form-group">
                <label for="NombreDirector">Nombre completo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="nombreDirector" name ="nombreDirector" placeholder="Nombre completo"  value="<?php echo set_value('nombreDirector') ?>">
                <small id="nombreDirectorAyuda" class="form-text text-danger"><?php echo form_error('nombreDirector'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="dniDirector">DNI:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="dniDirector" name ="dniDirector" placeholder="Documento nacional de identidad"  value="<?php echo set_value('dniDirector') ?>">
                <small id="dniDirectorAyuda" class="form-text text-danger"><?php echo form_error('dniDirector'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="correoDirector">Correo electrónico:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="correoDirector" name ="correoDirector" placeholder="correodirector@seu.unsl.edu.ar"  value="<?php echo set_value('correoDirector') ?>">
                <small id="correoDirectorAyuda" class="form-text text-danger"><?php echo form_error('correoDirector'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="tituloDirector">Título:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="tituloDirector" name ="tituloDirector"  value="<?php echo set_value('tituloDirector') ?>">
                <small id="tituloDirectorAyuda" class="form-text text-danger"><?php echo form_error('tituloDirector'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="cargoDirector">Cargo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="cargoDirector" name ="cargoDirector"  value="<?php echo set_value('cargoDirector') ?>">
                <small id="cargoDirectorAyuda" class="form-text text-danger"><?php echo form_error('cargoDirector'); ?></small>
              </div>
            </div>

            <!--div class="col-12">
            <div class="form-group">
              <label for="unidadAcademicaDirectorDirector">Unidad Académica:<rojo class="text-danger">*</rojo></label>
              <select class="form-control" id="unidadAcademicaDirector" name="unidadAcademicaDirector" value="<?php echo set_select('unidadAcademicaDirector') ?>">
                <option value="FCFMN" selected>Facultad de Ciencias Físico, Matemáticas y Naturales</option>
                <option value="FCEJS">Facultad de Ciencias Económicas, Jurídicas y Sociales</option>
                <option value="FQBF">Facultad de Química, Bioquímica y Farmacia</option>
                <option value="FaPsi">Facultad de Psicología</option>
                <option value="FCH">Facultad de Ciencias Humanas</option>
                <option value="FICA">Facultad de Ingeniería y Ciencias Agropecuarias</option>
                <option value="FCS">Facultad de Ciencias de la Salud</option>
                <option value="FTU">Facultad de Turismo y Urbanismo</option>              
              </select>            
            </div>
          </div-->

            <div class="col-12">
              <div class="form-group">
                <label for="domicilioDirector">Domicilio:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="domicilioDirector" name ="domicilioDirector" value="<?php echo set_value('domicilioDirector') ?>">
                <small id="domicilioDirectorAyuda" class="form-text text-danger"><?php echo form_error('domicilioDirector'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="telefonoDirector">Teléfono:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="telefonoDirector" name ="telefonoDirector" placeholder="2664000000"  value="<?php echo set_value('telefonoDirector') ?>">
                <small id="telefonoDirectorAyuda" class="form-text text-danger"><?php echo form_error('telefonoDirector'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="responsabilidadAsignatura">Responsabilidad en la/s asignatura/s:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="responsabilidadAsignatura" name ="responsabilidadAsignatura" value="<?php echo set_value('responsabilidadAsignatura') ?>">
                <small id="responsabilidadAsignaturaAyuda" class="form-text text-danger"><?php echo form_error('responsabilidadAsignatura'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="responsabilidadProyecto">Responsabilidad en el proyecto:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="responsabilidadProyecto" name ="responsabilidadProyecto" value="<?php echo set_value('responsabilidadProyecto') ?>">
                <small id="responsabilidadProyectoAyuda" class="form-text text-danger"><?php echo form_error('responsabilidadProyecto'); ?></small>
              </div>
            </div>

            <!--div class="col-12">
              <div class="form-group">
                <label for="clasDirector">Clasificación:<rojo class="text-danger">*</rojo></label>
                <select class="form-control" id="clasDirector" name="clasDirector" value="<?php echo set_select('clasDirector') ?>">
                  <option value="Director" selected>Director</option>
                  <option value="Co-Director">Co-Director</option>                
                </select>            
              </div>
            </div-->
          </alinieado>
          </div>          
        </div>
        
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger" name="modificarDoc" value="modificarDoc">Modificar <i class="fa fa-angle-double-right" aria-hidden="true"></i></button>
          </div>
        </form>
        </div>
      </div>
    </div>

    

    <!-- Añadir Integrante -->
    <div class="modal fade" id="integranteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <?php
              echo form_open_multipart("menu/ped/integrantes/".$num);
            ?> 
          <div class="modal-header">
            <h5 class="modal-title">Añadir Integrante</h5>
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
                <label for="nombre">Nombre completo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="nombre" name ="nombre" placeholder="Nombre completo"  value="<?php echo set_value('nombre') ?>">
                <small id="nombreAyuda" class="form-text text-danger"><?php echo form_error('nombre'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="dni">DNI:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="dni" name ="dni" placeholder="Documento nacional de identidad"  value="<?php echo set_value('dni') ?>">
                <small id="dniAyuda" class="form-text text-danger"><?php echo form_error('dni'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="correo">Correo electrónico:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="correo" name ="correo" placeholder="correo@seu.unsl.edu.ar"  value="<?php echo set_value('correo') ?>">
                <small id="correoAyuda" class="form-text text-danger"><?php echo form_error('correo'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="titulo">Título:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="titulo" name ="titulo"  value="<?php echo set_value('titulo') ?>">
                <small id="tituloAyuda" class="form-text text-danger"><?php echo form_error('titulo'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="cargo">Cargo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="cargo" name ="cargo" placeholder=""  value="<?php echo set_value('cargo') ?>">
                <small id="cargoAyuda" class="form-text text-danger"><?php echo form_error('cargo'); ?></small>
              </div>
            </div>

            <div class="col-12">
            <div class="form-group">
              <label for="unidadAcademica">Unidad Académica:<rojo class="text-danger">*</rojo></label>
              <select class="form-control" id="unidadAcademica" name="unidadAcademica" value="<?php echo set_select('unidadAcademica') ?>">
                <option value="FCFMN" selected>Facultad de Ciencias Físico, Matemáticas y Naturales</option>
                <option value="FCEJS">Facultad de Ciencias Económicas, Jurídicas y Sociales</option>
                <option value="FQBF">Facultad de Química, Bioquímica y Farmacia</option>
                <option value="FaPsi">Facultad de Psicología</option>
                <option value="FCH">Facultad de Ciencias Humanas</option>
                <option value="FICA">Facultad de Ingeniería y Ciencias Agropecuarias</option>
                <option value="FCS">Facultad de Ciencias de la Salud</option>
                <option value="FTU">Facultad de Turismo y Urbanismo</option>              
              </select>            
            </div>
          </div>

            <div class="col-12">
              <div class="form-group">
                <label for="domicilio">Domicilio:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="domicilio" name ="domicilio" value="<?php echo set_value('domicilio') ?>">
                <small id="domicilioAyuda" class="form-text text-danger"><?php echo form_error('domicilio'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="telefono">Teléfono:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="telefono" name ="telefono" placeholder="2664000000"  value="<?php echo set_value('telefono') ?>">
                <small id="telefonoAyuda" class="form-text text-danger"><?php echo form_error('telefono'); ?></small>
              </div>
            </div>

            <!--div class="col-12">
              <div class="form-group">
                <label for="clasDirector">Clasificación:<rojo class="text-danger">*</rojo></label>
                <select class="form-control" id="clasDirector" name="clasDirector" value="<?php echo set_select('clasDirector') ?>">
                  <option value="Director" selected>Director</option>
                  <option value="Co-Director">Co-Director</option>                
                </select>            
              </div>
            </div-->

            <div class="col-12">
            <div class="form-group">
              <label for="Funcion">Función:<rojo class="text-danger">*</rojo></label>
              <select class="form-control" id="funcion" name="funcion" value="<?php echo set_select('funcion') ?>">
                <option value="Actor Social">Actor social</option>
                <option value="Docente" selected>Docente</option>
                <option value="Estudiante">Estudiante</option>
                <option value="Graduado">Graduado</option>
                <option value="Nodocente">Nodocente</option>                                              
              </select>            
            </div>
          </div>

            <div class="col-12">
              <div class="form-group">
                <label for="profesion">Profesión:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="profesion" name ="profesion" value="<?php echo set_value('profesion') ?>">
                <small id="profesionAyuda" class="form-text text-danger"><?php echo form_error('profesion'); ?></small>
              </div>
            </div>

            <!--div class="col-12">
              <div class="form-group">
                <label for="organizacion">Organización de referencia:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="organizacion" name ="organizacion" placeholder=""  value="<?php echo set_value('organizacion') ?>">
                <small id="organizacionAyuda" class="form-text text-danger"><?php echo form_error('organizacion'); ?></small>
              </div>
            </div-->

            <div class="col-12">
              <div class="form-group">
                <label for="actividades">Actividades a cargo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="actividades" name ="actividades" placeholder=""  value="<?php echo set_value('actividades') ?>">
                <small id="actividadesAyuda" class="form-text text-danger"><?php echo form_error('actividades'); ?></small>
              </div>
            </div>

          </alinieado>
          </div>          
        </div>
        
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger" name="envioInt" value="envioInt">Añadir <i class="fa fa-angle-double-right" aria-hidden="true"></i></button>
          </div>
          </form>
        </div>
      </div>
    </div>

        

<!-- Añadir Integrante MODIFICAR-->
    <div class="modal fade" id="integranteModalModificar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <?php
              echo form_open_multipart("menu/ped/integrantes/".$num);
            ?> 
          <div class="modal-header">
            <h5 class="modal-title">Añadir Integrante</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">          
          <input type="hidden" name="idProyecto" value="<?php echo $fila['id'];?>">
          <input type="hidden" name="idObjeto" value="">
          <div class="form-group has-success">
          <alinieado class="row"> 
            <div class="col-12">
              <div class="form-group">
                <label for="nombre">Nombre completo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="nombre" name ="nombre" placeholder="Nombre completo"  value="<?php echo set_value('nombre') ?>">
                <small id="nombreAyuda" class="form-text text-danger"><?php echo form_error('nombre'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="dni">DNI:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="dni" name ="dni" placeholder="Documento nacional de identidad"  value="<?php echo set_value('dni') ?>">
                <small id="dniAyuda" class="form-text text-danger"><?php echo form_error('dni'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="correo">Correo electrónico:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="correo" name ="correo" placeholder="correo@seu.unsl.edu.ar"  value="<?php echo set_value('correo') ?>">
                <small id="correoAyuda" class="form-text text-danger"><?php echo form_error('correo'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="titulo">Título:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="titulo" name ="titulo"  value="<?php echo set_value('titulo') ?>">
                <small id="tituloAyuda" class="form-text text-danger"><?php echo form_error('titulo'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="cargo">Cargo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="cargo" name ="cargo" placeholder=""  value="<?php echo set_value('cargo') ?>">
                <small id="cargoAyuda" class="form-text text-danger"><?php echo form_error('cargo'); ?></small>
              </div>
            </div>

            <div class="col-12">
            <div class="form-group">
              <label for="unidadAcademica">Unidad Académica:<rojo class="text-danger">*</rojo></label>
              <select class="form-control" id="unidadAcademica" name="unidadAcademica" value="<?php echo set_select('unidadAcademica') ?>">
                <option value="FCFMN" selected>Facultad de Ciencias Físico, Matemáticas y Naturales</option>
                <option value="FCEJS">Facultad de Ciencias Económicas, Jurídicas y Sociales</option>
                <option value="FQBF">Facultad de Química, Bioquímica y Farmacia</option>
                <option value="FaPsi">Facultad de Psicología</option>
                <option value="FCH">Facultad de Ciencias Humanas</option>
                <option value="FICA">Facultad de Ingeniería y Ciencias Agropecuarias</option>
                <option value="FCS">Facultad de Ciencias de la Salud</option>
                <option value="FTU">Facultad de Turismo y Urbanismo</option>              
              </select>            
            </div>
          </div>

            <div class="col-12">
              <div class="form-group">
                <label for="domicilio">Domicilio:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="domicilio" name ="domicilio" value="<?php echo set_value('domicilio') ?>">
                <small id="domicilioAyuda" class="form-text text-danger"><?php echo form_error('domicilio'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="telefono">Teléfono:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="telefono" name ="telefono" placeholder="2664000000"  value="<?php echo set_value('telefono') ?>">
                <small id="telefonoAyuda" class="form-text text-danger"><?php echo form_error('telefono'); ?></small>
              </div>
            </div>

            <div class="col-12">
            <div class="form-group">
              <label for="Funcion">Función:<rojo class="text-danger">*</rojo></label>
              <select class="form-control" id="funcion" name="funcion" value="<?php echo set_select('funcion') ?>">
                <option value="Actor Social">Actor social</option>
                <option value="Docente" selected>Docente</option>
                <option value="Estudiante">Estudiante</option>
                <option value="Graduado">Graduado</option>
                <option value="Nodocente">Nodocente</option>                                              
              </select>            
            </div>
          </div>

            <div class="col-12">
              <div class="form-group">
                <label for="profesion">Profesión:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="profesion" name ="profesion" value="<?php echo set_value('profesion') ?>">
                <small id="profesionAyuda" class="form-text text-danger"><?php echo form_error('profesion'); ?></small>
              </div>
            </div>          

            <div class="col-12">
              <div class="form-group">
                <label for="actividades">Actividades a cargo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="actividades" name ="actividades" placeholder=""  value="<?php echo set_value('actividades') ?>">
                <small id="actividadesAyuda" class="form-text text-danger"><?php echo form_error('actividades'); ?></small>
              </div>
            </div>
          </alinieado>
          </div>          
        </div>
        
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger" name="modificarInt" value="modificarInt">Modificar <i class="fa fa-angle-double-right" aria-hidden="true"></i></button>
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



              

<script type="text/javascript">
$('#docenteModalModificar').on('show.bs.modal', function(e) {
    var docenteId = $(e.relatedTarget).data('docente-id');
    $(e.currentTarget).find('input[name="idObjeto"]').val(docenteId);

    var nombre = $(e.relatedTarget).data('docente-nombre');
    $(e.currentTarget).find('input[name="nombreDirector"]').val(nombre);

    var dni = $(e.relatedTarget).data('docente-dni');
    $(e.currentTarget).find('input[name="dniDirector"]').val(dni);

    var correo = $(e.relatedTarget).data('docente-correo');
    $(e.currentTarget).find('input[name="correoDirector"]').val(correo);

    var cargo = $(e.relatedTarget).data('docente-cargo');
    $(e.currentTarget).find('input[name="cargoDirector"]').val(cargo);

    var telefono = $(e.relatedTarget).data('docente-telefono');
    $(e.currentTarget).find('input[name="telefonoDirector"]').val(telefono);

    var domicilio = $(e.relatedTarget).data('docente-domicilio');
    $(e.currentTarget).find('input[name="domicilioDirector"]').val(domicilio);

    var titulo = $(e.relatedTarget).data('docente-titulo');
    $(e.currentTarget).find('input[name="tituloDirector"]').val(titulo);
    
    var asignatura = $(e.relatedTarget).data('docente-asignatura');
    $(e.currentTarget).find('input[name="responsabilidadAsignatura"]').val(asignatura);

    var proyecto = $(e.relatedTarget).data('docente-responsable-proyecto');
    $(e.currentTarget).find('input[name="responsabilidadProyecto"]').val(proyecto);
    
    });

$('#integranteModalModificar').on('show.bs.modal', function(e) {
    var integranteId = $(e.relatedTarget).data('integrante-id');
    $(e.currentTarget).find('input[name="idObjeto"]').val(integranteId);

    var nombre = $(e.relatedTarget).data('integrante-nombre');
    $(e.currentTarget).find('input[name="nombre"]').val(nombre);

    var dni = $(e.relatedTarget).data('integrante-dni');
    $(e.currentTarget).find('input[name="dni"]').val(dni);

    var correo = $(e.relatedTarget).data('integrante-correo');
    $(e.currentTarget).find('input[name="correo"]').val(correo);

    var cargo = $(e.relatedTarget).data('integrante-cargo');
    $(e.currentTarget).find('input[name="cargo"]').val(cargo);

    var telefono = $(e.relatedTarget).data('integrante-telefono');
    $(e.currentTarget).find('input[name="telefono"]').val(telefono);

    var domicilio = $(e.relatedTarget).data('integrante-domicilio');
    $(e.currentTarget).find('input[name="domicilio"]').val(domicilio);

    var titulo = $(e.relatedTarget).data('integrante-titulo');
    $(e.currentTarget).find('input[name="titulo"]').val(titulo);
    
    var unidadAcademica = $(e.relatedTarget).data('integrante-academica');
    $(e.currentTarget).find('select[name="unidadAcademica"]').val(unidadAcademica);

    var funcion = $(e.relatedTarget).data('integrante-funcion');
    $(e.currentTarget).find('input[name="funcion"]').val(funcion);

    var profesion = $(e.relatedTarget).data('integrante-profesion');
    $(e.currentTarget).find('input[name="profesion"]').val(profesion);

    var funcion = $(e.relatedTarget).data('integrante-funcion');
    $(e.currentTarget).find('select[name="funcion"]').val(funcion);
    
    var actividades = $(e.relatedTarget).data('integrante-actividades');
    $(e.currentTarget).find('input[name="actividades"]').val(actividades);
    });
</script>