      <div id="content-wrapper">

        <div class="container-fluid">
          <!-- Breadcrumbs-->
          <?php if (isset($usuario)) { 
                  foreach($usuario as $fila){ ?> 
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/administrador" class="text-danger">Inicio</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/proyectosAdmin" class="text-danger">Proyectos</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/proyectosAdmin" class="text-danger">Idea de proyecto</a>
            </li>
            <li class="breadcrumb-item active">
              <a>Crear</a>
            </li>
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php echo form_open_multipart("menu/nuevoProyecto"); ?>

          <h4>Crear idea de proyecto PEIS:</h4>
          <hr>
          <p class="card container pt-2 pb-2" style="background-color: ghostwhite; font-size: 14px;">

            <strong>Tiene como objetivo identificar con claridad la articulación del problema planteado con los destinatarios considerando la categoría de proyecto de extensión en la que se enmarca la IP.</strong>
            Los Proyectos de Extensión de Interés Social (PEIS) se orientan al abordaje de problemáticas socio-económicas, socio-ambientales y/o socio-culturales en forma interdisciplinaria y conjunta con las organizaciones destinatarias del medio. Se busca  contribuir a la promoción de la expansión de las capacidades humanas de la población objetivo, con una meta clara en relación con el mejoramiento de la calidad de vida y asegurando el impacto de sus acciones. Las organizaciones e instituciones involucradas deberán participar activamente en todas las instancias del proyecto, es decir, desde su formulación, desarrollo, monitoreo y evaluación de impacto.
          </p>
          <input type="hidden" name="idper" value="<?php echo $fila['id'];?>">
          <div class="form-group has-success">
          <alinieado class="row"> 
            <div class="col-12">
              <div class="form-group">
                <label for="Nombre">Título del proyecto:<rojo class="text-danger">*</rojo></label>
                <a class="" style="cursor: pointer; " data-toggle="tooltip" data-placement="top" title="El título debe ser conciso, claro y pertinente a la temática (problemática) del proyecto">
                 <i class="fa fa-question-circle"></i>
                </a>              
                <input type="text" class="form-control" id="nombreProyecto" name ="nombreProyecto" placeholder="Posible título del proyecto" style="text-transform:uppercase" value="<?php echo set_value('nombreProyecto') ?>">
                <small id="nombreProyectoAyuda" class="form-text text-danger"><?php echo form_error('nombreProyecto'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                  <label for="Nombre">Campo temático:<rojo class="text-danger">*</rojo></label>
                  <a class="" style="cursor: pointer;" data-toggle="tooltip" data-placement="top" title="Describir el campo temático de interés más relevante en el que se enmarca la IP. Mencionar si  el equipo ya ha realizado algún otro proyecto de extensión que se vincule con la temática.">
                    <i class="fa fa-question-circle"></i>
                  </a>                                  
                  <input type="text" class="form-control" id="nombreProyecto" name ="nombreProyecto" placeholder="Posible título del proyecto" value="<?php echo set_value('nombreProyecto') ?>">
                  <small id="nombreProyectoAyuda" class="form-text text-danger"><?php echo form_error('nombreProyecto'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="Descripcion">Identificar el o los problemas que se pretenden abordar:</label>
                <a class="" style="cursor: pointer;" data-toggle="tooltip" data-placement="top" title="Explicitar de manera clara y concreta el o los problemas que el proyecto abordará en el espacio social en el que se intervendrá. ¿Cuáles son los problemas en ese espacio territorial? ¿Cómo se manifiestan? ¿A quiénes afectan centralmente? ¿Es un problema significativo para esa comunidad?  ¿Cuáles son sus causas y  sus consecuencias? ¿Disponen de datos, estudios, resultados, antecedentes que permitan dimensionar el o los problemas? Estas son algunas de las preguntas que se sugieren como orientadoras para la identificación del problema.">
                    <i class="fa fa-question-circle"></i>
                  </a>                                  
                <textarea class="form-control" id="descripcion" rows="3" name="descripcion"><?php echo set_value('descripcion') ?></textarea>
                <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('descripcion'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="Descripcion">Identificar las políticas públicas vigentes que se vinculan con la temática planteada:</label>
                <a class="" style="cursor: pointer;"  data-toggle="tooltip" data-placement="top" title="Se solicita que se vincule la temática/problemática con alguna/s políticas públicas vigentes. En el caso  de considerar que no existe al momento ninguna política pública, se debe dejar constancia también.">
                    <i class="fa fa-question-circle"></i>
                  </a>                                                 
                <textarea class="form-control" id="descripcion" rows="3" name="descripcion"><?php echo set_value('descripcion') ?></textarea>
                <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('descripcion'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="ods">Expresar con cuál de los Objetivos de Desarrollo Sostenible (ODS) se relaciona principalmente la propuesta:<rojo class="text-danger">*</rojo></label>
                <select class="form-control" id="ods" name="ods" value="<?php echo set_select('ods') ?>">
                  <option value="1" selected>Fin de la pobreza</option>
                  <option value="2">Hambre cero</option>
                  <option value="3">Salud y bienestar</option>
                  <option value="4">Educación de calidad</option>
                  <option value="5">Igualdad de género</option>
                  <option value="6">Agua limpia y saneamiento</option>
                  <option value="7">Energía asequible y no contaminante</option>
                  <option value="8">Trabajo decente y crecimiento económico</option>
                  <option value="9">Industria, innovación e infraestructura</option>
                  <option value="10">Reducción de las desigualdades</option>
                  <option value="11">Ciudades y comunidades sostenibles</option>
                  <option value="12">Producción y consumo responsable</option>
                  <option value="13">Acción por el clima</option>
                  <option value="14">Vida Submarina</option>
                  <option value="15">Vida de ecosistemas terrestres</option>
                  <option value="16">Paz, justicia e instituciones sólidas</option>
                  <option value="17">Alianzas para lograr objetivos</option>                
                </select>            
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="contextosituacional">Identificar el espacio territorial de intervención y presentar un breve análisis del contexto situacional:</label>
                <a class="" style="cursor: pointer;"  data-toggle="tooltip" data-placement="top" title="Por espacio territorial se entiende tanto el espacio físico como el espacio social de la intervención que se pretende abordar con el potencial proyecto. Se sugiere tener en cuenta la categoría en que se enmarca la IP (PEIS) ya que cada categoría tiene objetivos particulares y éstos influyen de manera directa en el espacio social de intervención.">
                    <i class="fa fa-question-circle"></i>
                  </a>                                                 
                <textarea class="form-control" id="contextosituacional" rows="3" name="contextosituacional"><?php echo set_value('contextosituacional') ?></textarea>
                <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('contextosituacional'); ?></small>
              </div>
            </div>

             <div class="col-12">
              <a href="#" class="btn btn-danger" data-toggle="modal" data-target="#directorModal">Guardar y continuar</a>
              <a href="#" class="btn btn-secondary" data-toggle="modal" data-target="#directorModal">Guardar como borrador</a>
            </div>


            <!--div class="col-12">
              <a href="#" class="btn btn-danger" data-toggle="modal" data-target="#directorModal">+ Añadir Director/Co-Director</a>
              <a href="#" class="btn btn-danger" data-toggle="modal" data-target="#logoutModal">+ Añadir integrante</a>
              <a href="#" class="btn btn-danger" data-toggle="modal" data-target="#logoutModal">+ Añadir actor social</a>
            </div>
                        
          <div class="col-12">
            <div class="form-group">
              <label for="Director">Nombre del director:<rojo class="text-danger">*</rojo></label>
              <input type="text" class="form-control" id="director" name="director" placeholder="Nombre del director" value="<?php echo set_value('director') ?>">
              <small id="directorAyuda" class="form-text text-danger"><?php echo form_error('director'); ?></small>
            </div>
          </div>
          
          <div class="col-4">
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
          <div class="col-4">
            <div class="form-group">
              <label for="Contacto">Correo de contacto:<rojo class="text-danger">*</rojo></label>
              <input type="text" class="form-control" id="contacto" name="contacto" placeholder="ejemplo@seu.unsl.edu.ar" value="<?php echo set_value('contacto') ?>">
              <small id="contactoAyuda" class="form-text text-danger"><?php echo form_error('contacto'); ?></small>
            </div>
          </div>
          <div class="col-4">
            <div class="form-group">
              <label for="Adjunto">Adjunto <small>(pdf/docx/jpg)</small>:<rojo class="text-danger">*</rojo></label>
              <input type="file" class="form-control-file" id="adjunto" name="adjunto" placeholder="Seleccine un archivo" value="<?php echo set_value('adjunto') ?>">
              <small id="adjuntoAyuda" class="form-text text-danger"><?php if(isset($error)){echo $error;}?></small>
            </div>
          </div>
          <div class="col-6">
            <div class="form-group">
              <label for="Locacion">Lugar de locación:<rojo class="text-danger">*</rojo></label>
              <input type="text" class="form-control" id="locacion" name="locacion" placeholder="San Luis, Argentina" value="<?php echo set_value('locacion') ?>">
              <small id="locacionAyuda" class="form-text text-danger"><?php echo form_error('locacion'); ?></small>
            </div>
          </div>
          <div class="col-6">
            <div class="form-group">
              <label for="Participantes">Participantes <small>(Opcional)</small>:</label>
              <input type="text" class="form-control" id="participantes" name="participantes" placeholder="Nombre de los participantes" value="<?php echo set_value('participantes') ?>">
              <small id="participantesAyuda" class="form-text text-danger"><?php echo form_error('participantes'); ?></small>
            </div>
          </div>
          <div class="col-3">
            <div class="form-group">
              <label for="Duracion">Duración en días:<rojo class="text-danger">*</rojo></label>
              <input type="number" class="form-control" id="duracion" name="duracion" placeholder="365"value="<?php echo set_value('duracion') ?>">
              <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('duracion'); ?></small>
            </div>
          </div>
          <div class="col-3">
            <div class="form-group">
              <label for="Financiamiento">Monto de financiamiento <small>(Opcional)</small>:</label>
              <input type="number" class="form-control" id="financiamiento" name="financiamiento" placeholder="1500000" value="<?php echo set_value('financiamiento') ?>">
              <small id="financiamientoAyuda" class="form-text text-danger"><?php echo form_error('financiamiento'); ?></small>
            </div>
          </div>
          <div class="col-6">
            <div class="form-group">
              <label for="tipo">Tipo de proyecto:<rojo class="text-danger">*</rojo></label>
              <select class="form-control" id="tipo" name="tipo" placeholder="<?php echo $fila['tipo']; ?>" value="<?php echo set_select('tipo') ?>">
                <option value="PEII" selected>Proyectos de Extensión de Interés Institucional (PEII)</option>
                <option value="PEIS">Proyectos de Extensión de Interés Social (PEIS)</option>
                <option value="PED">Proyectos de Extensión y Docencia (PED)</option>                           
              </select>  
            </div>
          </div>
          <div class="col-12">
            <div class="form-group">
              <label for="Descripcion">Descripción <small>(Opcional)</small></label>
              <textarea class="form-control" id="descripcion" rows="3" name="descripcion"><?php echo set_value('descripcion') ?></textarea>
              <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('descripcion'); ?></small>
            </div>
          </div>
          <div class="col-6">
            <div class="form-group">
              <label for="clasificacion">Clasificacion de proyecto:<rojo class="text-danger">*</rojo></label>
              <select class="form-control" id="clasificacion" name="clasificacion" placeholder="<?php echo $fila['clasificacion']; ?>" value="<?php echo set_select('clasificacion') ?>">
                <option value="educacion">Educación</option>
                <option value="habitat">Habitat</option>
                <option value="salud">Salud</option>
                <option value="derechosHumanos">Derechos Humanos</option>
                <option value="sistemaProductivo">Sistema Productivo</option>
                <option value="sistemaSocialySolidario">Sistema Social y Solidario</option>
                <option value="genero">Género</option>
                <option value="ambiente">Cuidado del Medio Ambiente</option>
                <option value="energiasRenovables">Energías renovables</option>
              </select>  
            </div>
          </div>
          <div class="container">
          <p><button type="submit" class="btn btn-danger btn-sig" name="envio" value="envio">Enviar</button> 
          </p>
          </div-->
        </alinieado>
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


    <!-- Añadir director/integrante/actor Social -->
    <div class="modal fade" id="directorModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Añadir Director/Co-Director</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">
            <?php echo form_open_multipart("menu/nuevodirector"); ?>          
          
          <input type="hidden" name="idper" value="<?php echo $fila['id'];?>">
          <div class="form-group has-success">
          <alinieado class="row"> 
            <div class="col-12">
              <div class="form-group">
                <label for="NombreDirector">Nombre completo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="nombreDirector" name ="nombreDirector" placeholder="Nombre completo del director"  value="<?php echo set_value('nombreDirector') ?>">
                <small id="nombreDirectorAyuda" class="form-text text-danger"><?php echo form_error('nombreDirector'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="dniDirector">DNI:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="dniDirector" name ="dniDirector" placeholder="DNI del director"  value="<?php echo set_value('dniDirector') ?>">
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
                <input type="text" class="form-control" id="tituloDirector" name ="tituloDirector" placeholder="tituloDirector@seu.unsl.edu.ar"  value="<?php echo set_value('tituloDirector') ?>">
                <small id="tituloDirectorAyuda" class="form-text text-danger"><?php echo form_error('tituloDirector'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="cargoDirector">Cargo:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="cargoDirector" name ="cargoDirector" placeholder=""  value="<?php echo set_value('cargoDirector') ?>">
                <small id="cargoDirectorAyuda" class="form-text text-danger"><?php echo form_error('cargoDirector'); ?></small>
              </div>
            </div>

            <div class="col-12">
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
          </div>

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
                <label for="clasDirector">Clasificación:<rojo class="text-danger">*</rojo></label>
                <select class="form-control" id="clasDirector" name="clasDirector" value="<?php echo set_select('clasDirector') ?>">
                  <option value="Director" selected>Director</option>
                  <option value="Co-Director">Co-Director</option>                
                </select>            
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="funcion">Función:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="funcion" name ="funcion" value="<?php echo set_value('funcion') ?>">
                <small id="funcionAyuda" class="form-text text-danger"><?php echo form_error('funcion'); ?></small>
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
                <label for="organizacion">Organización de referencia:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="organizacion" name ="organizacion" placeholder=""  value="<?php echo set_value('organizacion') ?>">
                <small id="organizacionAyuda" class="form-text text-danger"><?php echo form_error('organizacion'); ?></small>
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
          </form>
        </div>
        
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <a class="btn btn-danger" href="#">Añadir</a>
          </div>
        </div>
      </div>
    </div>


<!-- Añadir item a Presupuesto -->
    <div class="modal fade" id="presupuestoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Añadir item a presupuesto</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">
            <?php echo form_open_multipart("menu/nuevoItemPresupuesto"); ?>          
          
          <input type="hidden" name="idper" value="<?php echo $fila['id'];?>">
          <div class="form-group has-success">
          <alinieado class="row"> 
            <div class="col-12">
              <div class="form-group">
                <label for="NombreItem">Nombre del item:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="nombreItem" name ="nombreItem" placeholder="Nombre del Item"  value="<?php echo set_value('nombreItem') ?>">
                <small id="nombreItemAyuda" class="form-text text-danger"><?php echo form_error('nombreItem'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="descripcionItem">Descripción del item:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="descripcionItem" name ="descripcionItem" placeholder="DNI del director"  value="<?php echo set_value('descripcionItem') ?>">
                <small id="descripcionItemAyuda" class="form-text text-danger"><?php echo form_error('descripcionItem'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="montoItem">Monto:<rojo class="text-danger">*</rojo></label>
                <div class="input-group-prepend">
                  <span class="input-group-text">$</span>
                </div>
                <input type="text" class="form-control" id="montoItem" name ="montoItem" value="<?php echo set_value('montoItem') ?>">
                <small id="montoItemAyuda" class="form-text text-danger"><?php echo form_error('montoItem'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="actividadeItem">Actividades:<rojo class="text-danger">*</rojo></label>
                <input type="text" class="form-control" id="actividadeItem" name ="actividadeItem"  value="<?php echo set_value('actividadeItem') ?>">
                <small id="actividadeItemAyuda" class="form-text text-danger"><?php echo form_error('actividadeItem'); ?></small>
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
