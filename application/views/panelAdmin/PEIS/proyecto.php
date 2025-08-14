      <div id="content-wrapper">

        <div class="container-fluid">
          <!-- Breadcrumbs-->
          <?php 
                     if (isset($dataBase)) {
                      foreach($dataBase as $filaData){ 

                   ?> 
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
              <?php echo $filaData['titulo']; ?>
            </li>
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">            
            <h4 class="display-4"><?php echo $filaData['titulo']; ?></h4>            
            <div class="text-left" style="display: inline-block;"> 
            <div class="btn-group" role="group">                       
            <button id="btnGroupDrop1" type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              Acciones
            </button>
            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
              <?php if ($this->session->userdata('user')== 'admin'){ ?>
                <a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/estado/proyectos-gestor/<?php echo $filaData['id']; ?>">Cambiar estado del proyecto</a>
              <?php } ?>
              <?php if ($this->session->userdata('user')== 'admin'){ ?>
              <a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/modificar/peis/<?php echo $filaData['id']; ?>">Editar</a>
              <?php } ?>
              <?php if (($this->session->userdata('user')== 'usuario') && ($filaData['estado'] != 'aprobado')){ ?>
              <!--a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/modificar/proyectos-gestor/<?php echo $filaData['id']; ?>">Editar</a-->
              <?php } ?>
              <a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/eliminar/<?php echo $filaData['id']; ?>/proyectos-gestor">Eliminar</a>
              <?php if (($this->session->userdata('user')== 'usuario') || ($this->session->userdata('user')== 'admin')){ ?>
              <a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/generarPDF/<?php echo $filaData['id']; ?>" target="_blank">Descargar PDF</a>
              <?php } ?>              
              <!--a class="dropdown-item" href="#">Publicar</a-->
            </div>
          </div>
          </div>
           
          <hr>
          <div class="row">
           <div class="col-md-6 col-sm-12">
              <input type="hidden" name="idper" value="<?php echo $filaData['id'];?>">

              <p><label for="Clase" class="font-weight-bold">Duración:</label>
                <?php echo $filaData['duracion']; ?> </p>              
          
              <p><label for="Objetivos" class="font-weight-bold">Unidad académica:</label>
              <?php echo $filaData['unidadAcademica']; ?></p>
              <p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;  display:inline-block;">
                 <i class="fas fa-exclamation-circle"></i> Estado del proyecto: <?php echo $filaData['estado']; ?>
              </p>
              </div>

              <div class="card-deck col-6 mb-2">                
                  <div class="card">
                    <a href="<?php echo base_url(); ?>index.php/menu/peis/integrantes/<?php echo $filaData['id']; ?>">
                      <img class="card-img-top" src="<?php echo base_url(); ?>application/assets/iconos/seu/user2.png" alt="Card image cap">
                      <div class="card-body">
                        <p class="card-text text-center">Integrantes</p>
                      </div>
                    </a>
                  </div>                
                  <div class="card">
                    <a href="<?php echo base_url(); ?>index.php/menu/peis/instituciones/<?php echo $filaData['id']; ?>">
                      <img class="card-img-top" src="<?php echo base_url(); ?>application/assets/iconos/seu/institute2.png" alt="Card image cap">
                      <div class="card-body">
                        <p class="card-text text-center">Instituciones</p>
                      </div>
                    </a>
                  </div>                
                
                  <div class="card">
                    <a href="<?php echo base_url(); ?>index.php/menu/peis/presupuesto/<?php echo $filaData['id']; ?>">
                      <img class="card-img-top" src="<?php echo base_url(); ?>application/assets/iconos/seu/presupuesto2.png" alt="Card image cap">
                      <div class="card-body">
                        <p class="card-text text-center">Presupuesto</p>
                      </div>
                    </a>
                  </div>
                
                
              </div>
            
            <nav class="col-12">
              <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#objetivos" role="tab" aria-controls="objetivos" aria-selected="true">Objetivos</a>
                <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#problema" role="tab" aria-controls="problema" aria-selected="false">Problema</a>
                <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#contexto" role="tab" aria-controls="contexto" aria-selected="false">Contexto situacional</a>
                <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#ods" role="tab" aria-controls="ods" aria-selected="false">ODS</a>
                <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#plan" role="tab" aria-controls="plan" aria-selected="false">Plan</a>
                <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#coherencia" role="tab" aria-controls="coherencia" aria-selected="false">Coherencia interna</a>
                <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#integracion" role="tab" aria-controls="integracion" aria-selected="false">Integración</a>
                <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#estrategias" role="tab" aria-controls="estrategias" aria-selected="false">Estrategias</a>
              </div>
            </nav>

            <div class="tab-content col-12" id="nav-tabContent">
              <div class="tab-pane fade show active" id="objetivos" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="container pt-4">                
                  <h4 style="display: inline-block;">Objetivos</h4>              
                  <a href="<?php echo base_url(); ?>index.php/menu/peis/objetivos/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>
              
                  <div class="form-group">
                    <label for="Descripcion">Objetivos generales:</label>                 
                    <div class="card-body">
                      <?php 
                      if ($filaData['objetivosGenerales'] != "") {
                        echo ('<div class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">');
                        echo $filaData['objetivosGenerales'];
                        echo ('</div>');
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>
                
                  <div class="form-group">
                    <label for="Descripcion">Objetivos específicos:</label>                
                    <div class="card-body">
                      <?php 
                      if ($filaData['objetivosEspecificos'] != "") {
                        echo ('<div class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">');
                        echo $filaData['objetivosEspecificos'];
                        echo ('</div>');
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>
                </div>
              </div>

              <div class="tab-pane fade" id="problema" role="tabpanel" aria-labelledby="nav-profile-tab">
                  <div class="container pt-4">
                   <h4 style="display: inline-block;">Problema que se abordará</h4>              
                        <a href="<?php echo base_url(); ?>index.php/menu/peis/problema/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>
                    <?php if ($dataBaseProblema != '') {  ?>
                    <div class="form-group">
                      <label for="Descripcion">Conceptualización del problema:</label>                
                      <div class="card-body">
                        <?php 
                        if ($dataBaseProblema[0]['conceptualizacionProblema'] != "") {
                          echo $dataBaseProblema[0]['conceptualizacionProblema'];
                        }else{
                          echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                            No existen datos en la base.</p>');
                        }
                         ?>
                      </div>
                    </div>
                  

                  
                    <div class="form-group">
                      <label for="Descripcion">Situación problemática contextual:</label>                
                      <div class="card-body">
                        <?php 
                        if ($dataBaseProblema[0]['situacionProblematicaContextual'] != "") {
                          echo $dataBaseProblema[0]['situacionProblematicaContextual'];
                        }else{
                          echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                            No existen datos en la base.</p>');
                        }
                         ?>
                      </div>
                    </div>
                  

                  
                    <div class="form-group">
                      <label for="Descripcion">Marco teórico:</label>                
                      <div class="card-body">
                        <?php 
                        if ($dataBaseProblema[0]['marcoTeorico'] != "") {
                          echo $dataBaseProblema[0]['marcoTeorico'];
                        }else{
                          echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                            No existen datos en la base.</p>');
                        }
                         ?>
                      </div>
                    </div>
                  

                  
                    <div class="form-group">
                      <label for="Descripcion">Identificar proyectos ejecutados o en ejecución relacionados al tema: Mencionar resultados más significativos de los proyectos citados.</label>                
                      <div class="card-body">
                        <?php 
                        if ($dataBaseProblema[0]['proyectosEjecutados'] != "") {
                          echo $dataBaseProblema[0]['proyectosEjecutados'];
                        }else{
                          echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                            No existen datos en la base.</p>');
                        }
                         ?>
                      </div>
                    </div>
                  

                  
                    <div class="form-group">
                      <label for="Descripcion">Integración disciplinar: participación de una o más disciplinas y criterios que justifiquen el abordaje del proyecto.</label>                
                      <div class="card-body">
                        <?php 
                        if ($dataBaseProblema[0]['integracionDisciplinar'] != "") {
                          echo $dataBaseProblema[0]['integracionDisciplinar'];
                        }else{
                          echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                            No existen datos en la base.</p>');
                        }
                         ?>
                      </div>
                    </div>
                    <?php 
                    }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">No existen datos en la base.</p>');
                    }
                   ?>                    
                  </div>  
              </div>

              <div class="tab-pane fade" id="contexto" role="tabpanel" aria-labelledby="nav-contact-tab">
                <div class="container pt-4">
                  <h4 style="display: inline-block;">Contexto Situacional</h4>              
                      <a href="<?php echo base_url(); ?>index.php/menu/peis/contexto-situacional/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>
                  <?php if ($dataBaseContextoSituacional != '') {  ?>
                  <div class="form-group">
                    <label for="Descripcion">Locación territorial(física): Indicar manzana/s y/o Barrio/s, municipio o comuna a la que pertenece. Adjuntar planos.
                      <a class="" style="cursor: pointer;"  data-toggle="tooltip" data-placement="top" title="Indicar manzana/s y/o barrio/s, municipios o comuna a la que pertenece, adjuntar planos.">
                        <i class="fa fa-question-circle"></i>
                      </a>                                                 
                    </label>                
                    <div class="card-body">
                      <?php 
                      if ($dataBaseContextoSituacional[0]['locacionTerritorial'] != "") {
                        echo $dataBaseContextoSituacional[0]['locacionTerritorial'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>
                

                
                <div class="form-group">
                  <label for="Adjunto">Adjunto <small>(un solo archivo JPEG)</small>:<rojo class="text-danger">*</rojo></label>
                  <div class="card-body">
                      <?php 
                      if ($dataBaseContextoSituacional[0]['adjunto'] != "") {
                        echo('<a class="btn btn-primary" href="/application/assets/bd/peis/');                        
                        echo($dataBaseContextoSituacional[0]['adjunto']);
                        echo('" target="_blank">Ver adjunto</a>');
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                </div>
              

                
                  <div class="form-group">
                    <label for="Descripcion">Caracterización somera del medio social con el que se trabajará:</label>                
                    <div class="card-body">
                      <?php 
                      if ($dataBaseContextoSituacional[0]['caracterizacionSomera'] != "") {
                        echo $dataBaseContextoSituacional[0]['caracterizacionSomera'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>
                  <?php 
                    }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">No existen datos en la base.</p>');
                    }
                   ?>
                </div>                
              </div>


              <div class="tab-pane fade" id="ods" role="tabpanel" aria-labelledby="nav-contact-tab">
                <div class="container pt-4">
                  <h4 style="display: inline-block;">Vinculación con las políticas públicas y ODS</h4>              
                    <a href="<?php echo base_url(); ?>index.php/menu/peis/politicas-publicas-ods/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>
                  <?php if ($dataBaseOds != '') {  ?>
                  <div class="form-group">
                    <label for="Descripcion">Políticas públicas existentes en la temática abordada:</label>                
                    <div class="card-body">
                      <?php                      
                      if ($dataBaseOds[0]['politicasPublicasExistentes'] != "") {
                        echo $dataBaseOds[0]['politicasPublicasExistentes'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }                    
                       ?>
                    </div>
                  </div>
                

                
                  <div class="form-group">
                    <label for="Descripcion">Políticas públicas implementadas en el territorio, con Organizaciones de la Sociedad Civil y/o instituciones con las que se vincule el proyecto:</label>                
                    <div class="card-body">
                      <?php                       
                      if ($dataBaseOds[0]['politicasPublicasConOrg'] != "") {
                        echo $dataBaseOds[0]['politicasPublicasConOrg'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>
                

                
                  <div class="form-group">
                    <label for="Descripcion">ODS con el/los que el proyecto se relaciona principalmente:</label>                
                    <div class="card-body">
                      <?php 
                      if ($dataBaseOds[0]['ods'] != "") {
                        echo $dataBaseOds[0]['ods'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>
                  <?php 
                  }else{
                    echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">No existen datos en la base.</p>');
                  } ?>
                </div>
              </div>

              <div class="tab-pane fade" id="plan" role="tabpanel" aria-labelledby="nav-contact-tab">
                <div class="container pt-4">
                  <h4 style="display: inline-block;">Plan y cronograma de actividades</h4>             
                    <a href="<?php echo base_url(); ?>index.php/menu/peis/plan-cronograma/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>
                    
                  <div class="form-group">
                    <label for="Descripcion">Plan y cronograma de actividades:</label>                
                    <div class="card-body">
                      <?php                      
                    if ($dataBase4 != '') {
                      foreach($dataBase4 as $filaData4){                      
                        echo $filaData4['cronograma'];
                      }
                    }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }                   
                       ?>
                    </div>
                  </div>
                
                </div>
              </div>

              <div class="tab-pane fade" id="coherencia" role="tabpanel" aria-labelledby="nav-contact-tab">
                <div class="container pt-4">
                  <h4 style="display: inline-block;">Coherencia interna</h4>             
                    <a href="<?php echo base_url(); ?>index.php/menu/peis/coherencia-interna/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>
                  <div class="form-group">
                    <label for="Descripcion">Coherencia interna:</label>                
                    <div class="card-body">
                      <?php                      
                    if ($dataBase3 != '') {
                      foreach($dataBase3 as $filaData3){                      
                        echo $filaData3['coherenciaInterna'];
                      }
                    }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }                   
                       ?>                      
                    </div>
                  </div>
                </div>
              </div>

              <div class="tab-pane fade" id="integracion" role="tabpanel" aria-labelledby="nav-contact-tab">
                <div class="container pt-4">
                  <h4 style="display: inline-block;">Integración - Extensión - Docencia - Investigación</h4>             
                      <a href="<?php echo base_url(); ?>index.php/menu/peis/integracion-extension-docencia-investigacion/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>
                  <?php
                  if ($dataBase6 != '') {
                      foreach($dataBase6 as $filaData6){
                  ?>
                  <div class="form-group">                    
                    <label for="Descripcion">Desarrollar brevemente la propuesta del equipo extensionista en torno a la integración entre extensión-docencia-investigación. Especifique también qué producciones resultarían de la puesta en marcha del proyecto (artículos, presentaciones en congresos, material didáctico, material de difusión, etc.):</label>                
                    <div class="card-body">
                      <?php                    
                        if ($filaData6['propuestasEquipoExt'] != "") {
                          echo $filaData6['propuestasEquipoExt'];
                        }else{
                          echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                        }
                    ?>                     
                    </div>
                  </div>
                
                  <div class="form-group">                
                    <label for="Descripcion">Si el proyecto contemplara propuestas de capacitación (cursos) necesarios para la implementación del proyecto, indique las características generales de la propuesta. (De acuerdo con lo establecido en el punto 2 de la Convocatoria, las actividades de capacitación se protocolizarán en cada Unidad Académica):</label>                
                    <div class="card-body">
                      <?php 
                      if ($filaData6['propuestasCursos'] != "") {
                        echo $filaData6['propuestasCursos'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>
                   <?php
                      }//FOREACH CIERRE                  
                    }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }                   
                       ?>
                </div>
              </div>
              <div class="tab-pane fade" id="estrategias" role="tabpanel" aria-labelledby="nav-contact-tab">
                <div class="container pt-4">
                  <h4 style="display: inline-block;">Estrategias de sostenimiento de las acciones</h4>             
                      <a href="<?php echo base_url(); ?>index.php/menu/peis/estrategias/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>
                  <div class="form-group">
                    <label for="Descripcion">Especificar de que manera se prevé que pueda sostenerse en el tiempo la vinculación institucional y qué proyección se espera para las acciones planificadas:</label>                
                    <div class="card-body">
                      <?php
                    if ($dataBase5 != '') {
                      if ($dataBase5[0]['sostenimiento'] != "") {
                        echo $dataBase5[0]['sostenimiento'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                    }
                       ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
            <!--div class="col-6">         
              <a href="<?php echo base_url();?>application/assets/bd/proyecto/<?php echo $filaData['adjunto'] ?>" target="_blank"><button class="btn btn-danger btn-lg btn-block">Ver adjunto</button></a>
              <a class="btn btn-secondary" href="<?php echo base_url(); ?>index.php/menu/modificarAdjunto/proyecto/<?php echo $filaData['id']; ?>">Cambiar adjunto</a> <br>
              <div class=" card container pt-2">
              <p><label for="Contacto" class="font-weight-bold">Usuario postulante:</label>
              <?php echo $dataBaseUser[0]['nombre']; ?></p>
              <p><label for="Contacto" class="font-weight-bold">Rol del usuario:</label>
              <?php echo $dataBaseUser[0]['rol']; ?></p>
               </div> 
            </div-->
            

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


