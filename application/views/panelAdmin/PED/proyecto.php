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
              <a href="<?php echo base_url(); ?>index.php/menu/adminPED" class="text-danger">Proyectos</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/adminPED" class="text-danger">PED</a>
            </li>
            <li class="breadcrumb-item active">
              <?php echo $filaData['titulo']; ?>
            </li>
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">            
            <h4 class=""><?php echo $filaData['titulo']; ?></h4>            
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
              <a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/modificar/proyectos-gestor/<?php echo $filaData['id']; ?>">Editar</a>
              <?php } ?>
              <?php if (($this->session->userdata('user')== 'usuario') && ($filaData['estado'] != 'aprobado')){ ?>
              <!--a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/modificar/proyectos-gestor/<?php echo $filaData['id']; ?>">Editar</a-->
              <?php } ?>
              <a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/eliminar/<?php echo $filaData['id']; ?>/proyectos-gestor">Eliminar</a>
              <?php if (($this->session->userdata('user')== 'usuario') || ($this->session->userdata('user')== 'admin')){ ?>
              <a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/generarPDF/<?php echo $filaData['id']; ?>" target="_blank">Descargar PDF</a>
              <?php } ?>

              <!--a class="dropdown-item" href="<?php echo base_url(); ?>index.php/menu/generarPDF/<?php echo $filaData['id']; ?>">Descargar PDF</a-->
              <!--a class="dropdown-item" href="#">Publicar</a-->
            </div>
          </div>
          </div>
           
          <hr>
          <div class="row">
           <div class="col-md-6 col-sm-12">
              <input type="hidden" name="idper" value="<?php echo $filaData['id'];?>">              
          
              <p><label for="Objetivos" class="font-weight-bold">Unidad académica:</label>
              <?php echo $filaData['unidadAcademica']; ?></p>
              <p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;  display:inline-block;">
                 <i class="fas fa-exclamation-circle"></i> Estado del proyecto: <?php echo $filaData['estado']; ?>
              </p>
              </div>

              <div class="card-deck col-6 mb-2">                
                  <div class="card">
                    <a href="<?php echo base_url(); ?>index.php/menu/ped/integrantes/<?php echo $filaData['id']; ?>">
                      <img class="card-img-top" src="<?php echo base_url(); ?>application/assets/iconos/seu/user2.png" alt="Card image cap">
                      <div class="card-body">
                        <p class="card-text text-center">Integrantes</p>
                      </div>
                    </a>
                  </div>                
                  <div class="card">
                    <a href="<?php echo base_url(); ?>index.php/menu/ped/instituciones/<?php echo $filaData['id']; ?>">
                      <img class="card-img-top" src="<?php echo base_url(); ?>application/assets/iconos/seu/institute2.png" alt="Card image cap">
                      <div class="card-body">
                        <p class="card-text text-center">Instituciones</p>
                      </div>
                    </a>
                  </div>                
                
                  <div class="card">
                    <a href="<?php echo base_url(); ?>index.php/menu/ped/presupuesto/<?php echo $filaData['id']; ?>">
                      <img class="card-img-top" src="<?php echo base_url(); ?>application/assets/iconos/seu/presupuesto2.png" alt="Card image cap">
                      <div class="card-body">
                        <p class="card-text text-center">Presupuesto</p>
                      </div>
                    </a>
                  </div>
                
                
              </div>
            
            <nav class="col-12">
              <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#carreras" role="tab" aria-controls="carreras" aria-selected="true">Carreras</a>
                <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#disciplinas" role="tab" aria-controls="disciplinas" aria-selected="false">Disciplinas</a>
                <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#problema" role="tab" aria-controls="problema" aria-selected="false">Problema</a>                
                <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#propositos" role="tab" aria-controls="propositos" aria-selected="false">Propósitos</a>
                <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#localizacion" role="tab" aria-controls="localizacion" aria-selected="false">Localización</a>
                <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#publico" role="tab" aria-controls="publico" aria-selected="false">Público</a>                
                <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#cronograma" role="tab" aria-controls="cronograma" aria-selected="false">Cronograma</a>                
                <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#analisis" role="tab" aria-controls="analisis" aria-selected="false">Análisis</a>
              </div>
            </nav>

            <div class="tab-content col-12" id="nav-tabContent">
              <div class="tab-pane fade show active" id="carreras" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="container pt-4">                
                  <h4 style="display: inline-block;">Carreras</h4>              
                  <a href="<?php echo base_url(); ?>index.php/menu/ped/carreras/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>
              
                  <div class="form-group">
                    <label for="Descripcion">Carrera/s y asignatura/s:</label>                 
                    <div class="card-body">
                      <?php 
                      if ($filaData['carreras'] != "") {
                        echo ('<div class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">');
                        echo $filaData['carreras'];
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

              <div class="tab-pane fade" id="disciplinas" role="tabpanel" aria-labelledby="nav-profile-tab">
                  <div class="container pt-4">
                   <h4 style="display: inline-block;">Disciplinas:</h4>              
                        <a href="<?php echo base_url(); ?>index.php/menu/ped/disciplinas/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>
                    <div class="form-group">
                      <label for="Descripcion">Principales disciplinas involucradas::</label>                
                      <div class="card-body">
                        <?php 
                        if ($filaData['disciplinas'] != "") {
                          echo $filaData['disciplinas'];
                        }else{
                          echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                            No existen datos en la base.</p>');
                        }
                         ?>
                      </div>
                    </div>                     
                  
                  </div>  
              </div>

              <div class="tab-pane fade" id="problema" role="tabpanel" aria-labelledby="nav-contact-tab">
                <div class="container pt-4">
                  <h4 style="display: inline-block;">Problemática</h4>              
                      <a href="<?php echo base_url(); ?>index.php/menu/ped/problema/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>
                  <div class="form-group">
                    <label for="Descripcion">Problemática que se abordará en el territorio.
                      <a class="" style="cursor: pointer;"  data-toggle="tooltip" data-placement="top" title="Indicar manzana/s y/o barrio/s, municipios o comuna a la que pertenece, adjuntar planos.">
                        <i class="fa fa-question-circle"></i>
                      </a>                                                 
                    </label>                
                    <div class="card-body">
                      <?php 
                      if ($filaData['problematica'] != "") {
                        echo $filaData['problematica'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>
                
                  <div class="form-group">
                    <label for="Descripcion">Justificación:</label>                
                    <div class="card-body">
                      <?php 
                      if ($filaData['justificacion'] != "") {
                        echo $filaData['justificacion'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>

                  <div class="form-group">
                    <label for="Descripcion">Situación que da origen a la propuesta:</label>                
                    <div class="card-body">
                      <?php 
                      if ($filaData['origen'] != "") {
                        echo $filaData['origen'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>

                </div>                
              </div>


              <div class="tab-pane fade" id="propositos" role="tabpanel" aria-labelledby="nav-contact-tab">
                <div class="container pt-4">
                  <h4 style="display: inline-block;">Propósitos de la propuesta</h4>              
                    <a href="<?php echo base_url(); ?>index.php/menu/ped/propositos/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>
                  <div class="form-group">
                    <label for="Descripcion">¿Qué se espera que aporte la Universidad a la comunidad con relación a esa situación?:</label>                
                    <div class="card-body">
                      <?php 
                      if ($filaData['aporteUniversidad'] != "") {
                        echo $filaData['aporteUniversidad'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>
                

                
                  <div class="form-group">
                    <label for="Descripcion">¿Qué objetivos de aprendizaje contempla la propuesta con relación a los estudiantes?:</label>                
                    <div class="card-body">
                      <?php 
                      if ($filaData['objetivoAprendizaje'] != "") {
                        echo $filaData['objetivoAprendizaje'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>                
                  
                </div>
              </div>

              <div class="tab-pane fade" id="localizacion" role="tabpanel" aria-labelledby="nav-contact-tab">
                <div class="container pt-4">
                  <h4 style="display: inline-block;">Localización:</h4>             
                    <a href="<?php echo base_url(); ?>index.php/menu/ped/localizacion/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>
                  <div class="form-group">
                    <label for="Descripcion">Localización:</label>                
                    <div class="card-body">
                      <?php 
                      if ($filaData['localizacion'] != "") {
                        echo $filaData['localizacion'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>
                </div>
              </div>

              <div class="tab-pane fade" id="publico" role="tabpanel" aria-labelledby="nav-contact-tab">
                <div class="container pt-4">
                  <h4 style="display: inline-block;">Público:</h4>             
                    <a href="<?php echo base_url(); ?>index.php/menu/ped/publico/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>
                  <div class="form-group">
                    <label for="Descripcion">¿A quiénes se dirige la propuesta?</label>                
                    <div class="card-body">
                      <?php 
                      if ($filaData['publico'] != "") {
                        echo $filaData['publico'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>
                </div>
              </div>

              
              <div class="tab-pane fade" id="cronograma" role="tabpanel" aria-labelledby="nav-contact-tab">
                <div class="container pt-4">
                  
                    <h4 style="display: inline-block;">Actividades previstas</h4>             
                      <a href="<?php echo base_url(); ?>index.php/menu/ped/cronograma/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>

                    <?php 
                     if ($dataBase3 != '') {
                      foreach($dataBase3 as $filaData3){ 
                    ?>           
                    <div class="form-group">  
                    <label for="Descripcion">Actividades previstas del proyecto:</label>                
                    <div class="card-body">
                      <?php 
                      if ($filaData3['cronograma-proyecto'] != "") {
                        echo $filaData3['cronograma-proyecto'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>
                
                  <div class="form-group">                
                    <label for="Descripcion">Actividades previstas de los estudiantes:</label>                
                    <div class="card-body">
                      <?php 
                      if ($filaData3['cronograma-estudiantes'] != "") {
                        echo $filaData3['cronograma-estudiantes'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>

                  <div class="form-group">                
                    <label for="Descripcion">Periodo de realización:</label>                
                    <div class="card-body">
                      <?php 
                      if ($filaData3['periodo'] != "") {
                        echo $filaData3['periodo'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>
                  <?php }}else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      } ?>
                </div>
              </div>
            

              <div class="tab-pane fade" id="analisis" role="tabpanel" aria-labelledby="nav-contact-tab">
                <div class="container pt-4">
                  <h4 style="display: inline-block;">Análisis</h4>             
                      <a href="<?php echo base_url(); ?>index.php/menu/ped/analisis/<?php echo $filaData['id'];?>" class="btn btn-secondary">Cargar datos</a><hr>
                  <div class="form-group">
                    <label for="Descripcion">¿Qué estrategias o modalidades de supervisión se proveen?:</label>                
                    <div class="card-body">
                      <?php 
                      if ($filaData['estrategiasSupervision'] != "") {
                        echo $filaData['estrategiasSupervision'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>
                  <div class="form-group">                
                    <label for="Descripcion">¿De qué manera se evaluará el aprendizaje de los estudiantes que participen?¿Con qué criterios e instrumentos?:</label>                
                    <div class="card-body">
                      <?php 
                      if ($filaData['evaluacionAprendizaje'] != "") {
                        echo $filaData['evaluacionAprendizaje'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
                      }
                       ?>
                    </div>
                  </div>
                  <div class="form-group">                
                    <label for="Descripcion">¿Cómo se evaluará el resultado de la puesta en marcha de la propuesta?:</label>                
                    <div class="card-body">
                      <?php 
                      if ($filaData['evaluacionResultado'] != "") {
                        echo $filaData['evaluacionResultado'];
                      }else{
                        echo('<p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">
                          No existen datos en la base.</p>');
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


