<!-- Contenido Principal -->
  <main class="pb-2 contenedor" >
    <section class="margen-superior-cuerpo-pagina">
      <div id="carouselExampleIndicators" class="carousel slide portada" data-ride="carousel" data-interval="5000">        
        <div class="carousel-inner">          
          <?php
            $i=1;
            if ($dataBase2 != '') {            
                foreach($dataBase2 as $fila2){
                  if ($i==1){?>
                    <div class="carousel-item active">
                  <?php  $i=2;}else{ ?>
                    <div class="carousel-item">
                  <?php  } ?>
              <a href="<?php echo $fila2['enlaceOpcional'];?>">            
                <img src="<?php echo base_url();?>application/assets/bd/banner/<?php echo $fila2['ubicacion'];?>" alt="<?php echo $fila2['nombre'];?>" class="img-fluid portada">                          
                <div class="carousel-caption">
                  <div class="trans container rounded mt-2 ml-2 mr-2 pt-2" style="">
                  <?php if($fila2['textoOpcional']!= ''){ ?>
                          <h1 class="textoSlider" style="text-shadow: 0 0 3px #000000, 0 0 5px #000000;"><?php  echo $fila2['textoOpcional']; ?></h1>                
                          <p class="pb-2 mb-2"><a class="btn btn-danger opacidadAnulada" href="<?php echo $fila2['enlaceOpcional'];?>" role="button">Ver más</a></p>                    
                  <?php } ?>                              
                  </div>
                </div>
              </a>
              </div>            
        <?php }
        }else{
          echo("<tr><h2>Ha ocurrido un error...</h2></tr>"); } 
      ?>
        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="sr-only">Next</span>
        </a>               
      </div>
      <div class="col-12 pb-2" style="background-image: url('<?php base_url() ?>application/assets/iconos/seu/guiones.jpg');background-repeat: repeat-x;">      
      </div>      
    </section>
      <?php  if ($dataBase1 != '') {
            //foreach($dataBase as $fila){  ?>

       <!-- Noticias SEU -->
      <section class="mt-md-2 mr-md-2">
        <div class="pl-0 pr-0 ml-md-2" style="padding: 0 0 0 0 ;">
          <div class="card col-12" style="padding: 0 0 0 0 ;">                       
              <div class="row" style="margin-left: 0px;margin-right: 0px">
                <?php $imgurl =  $dataBase1[0]['adjunto']; ?>
                <div class="card text-white col-md-12 col-xl-8 col-lg-8 col-sm-12 noticiamovil" style="background-image: url('<?php echo base_url();?>application/assets/bd/noticia/<?php echo $imgurl ?>'); background-repeat: no-repeat; background-attachment: relative;background-position: 50%; background-size: cover;">
                  <!--div class="card text-white col-md-12 col-xl-8 col-lg-8 col-sm-12"-->
                  
                  <a href="" target="_blank" style="text-decoration: none" >                                              
                      <!-- img src="<?php echo base_url();?>application/assets/bd/noticia/<?php echo $dataBase1[0]['adjunto'];?>"  class="thumbnailNotiPrincipal img-fluid" --> 
                    </a>                                    
                    <div class="pb-sm-4 backgroundNoti trans">                    
                        <div class="col-lg-12 mb-4">                          
                          <a href="<?php echo base_url();?>index.php/menu/noticia/<?php echo $dataBase1[0]['id'];?>" target="_blank" style="text-decoration: none">
                            <h2 class="card-title textoNoticia" style="color: white">
                              <div class="tit"><?php echo $dataBase1[0]['titulo'];?></div></h2> 
                          </a>
                          <a href="<?php echo base_url();?>index.php/menu/noticia/<?php echo $dataBase1[0]['id'];?>" target="_blank" style="text-decoration: none">
                            <h3 class="card-subtitle text-muted textoNoticia">
                              <?php $descripcionCorta = strip_tags($dataBase1[0]['descripcion']);
                                      $descCorta = substr($descripcionCorta, 0,350);
                                    echo ($descCorta); ?>...</h3>                       
                          </a>                        
                        </div>
                      </div>
                </div>
                <?php } if ($dataBase != '') {
            //foreach($dataBase as $fila){  ?> 
                <div class="border-light col-md-12 col-xl-4 col-lg-4">
                  <div class="card-body">
                    <a href="<?php echo base_url(); ?>index.php/menu/noticias/principal" title="Más noticias SEU" alt="Más noticias SEU"  class="text-danger" target="_blank">
                  Más noticias...
                  </a><hr>                  
                   <div class="media">
                      <div class="media-left containerInicio" style="padding-right: 10px; margin-right: 10px;">                        
                        <a href="<?php echo base_url();?>index.php/menu/noticia/<?php echo $dataBase[0]['id'];?>" style="text-decoration:none" target="_blank">
                          <img src="<?php echo base_url();?>application/assets/bd/noticia/<?php echo $dataBase[0]['adjunto'];?>" class="media-object thumbnailNoti crop">
                        </a>
                      </div>
                      <div class="media-body">
                        <h6 class="media-heading text-muted">
                          <?php 
                          switch ($dataBase[0]['categoria']) {
                            case 'interesGeneral':
                              $categoriaView = 'Interés general';
                              break;
                              case 'institucional':
                              $categoriaView = 'Institucional';
                              break;
                              case 'agendaCultural':
                              $categoriaView = 'Agenda cultural';
                              break;
                            
                            default:
                              $categoriaView = 'Interés general';
                              break;
                          }
                          echo $categoriaView; ?>                            
                        </h6>
                        <a href="<?php echo base_url();?>index.php/menu/noticia/<?php echo $dataBase[0]['id'];?>" class="text-danger" style="text-decoration:none" target="_blank">
                          <p class="card-subtitle"><?php echo $dataBase[0]['titulo'];?></p>
                        </a>
                      </div>
                    </div>
                    <hr>
                    <div class="media">
                      <div class="media-left containerInicio" style="padding-right: 10px; margin-right: 10px;">                         
                        <a href="<?php echo base_url();?>index.php/menu/noticia/<?php echo $dataBase[1]['id'];?>" style="text-decoration:none" target="_blank">
                          <img src="<?php echo base_url();?>application/assets/bd/noticia/<?php echo $dataBase[1]['adjunto'];?>" class="media-object thumbnailNoti crop">
                        </a>
                      </div>
                      <div class="media-body">
                        <h6 class="media-heading text-muted">
                           <?php 
                          switch ($dataBase[1]['categoria']) {
                            case 'interesGeneral':
                              $categoriaView = 'Interés general';
                              break;
                              case 'institucional':
                              $categoriaView = 'Institucional';
                              break;
                              case 'agendaCultural':
                              $categoriaView = 'Agenda cultural';
                              break;
                            
                            default:
                              $categoriaView = 'Interés general';
                              break;
                          }
                          echo $categoriaView; ?>
                            
                          </h6>
                        <a href="<?php echo base_url();?>index.php/menu/noticia/<?php echo $dataBase[1]['id'];?>" class="text-danger" style="text-decoration:none" target="_blank">
                          <p class="card-subtitle"><?php echo $dataBase[1]['titulo'];?></p>
                        </a>
                      </div>
                    </div>
                    <hr>                    
                    <div class="media">
                      <div class="media-left containerInicio" style="padding-right: 10px; margin-right: 10px;">                        
                        <a href="<?php echo base_url();?>index.php/menu/noticia/<?php echo $dataBase[2]['id'];?>" style="text-decoration:none" target="_blank">
                          <img src="<?php echo base_url();?>application/assets/bd/noticia/<?php echo $dataBase[2]['adjunto'];?>" class="media-object thumbnailNoti crop">
                        </a>
                      </div>
                      <div class="media-body">
                        <h6 class="media-heading text-muted">
                           <?php 
                          switch ($dataBase[2]['categoria']) {
                            case 'interesGeneral':
                              $categoriaView = 'Interés general';
                              break;
                              case 'institucional':
                              $categoriaView = 'Institucional';
                              break;
                              case 'agendaCultural':
                              $categoriaView = 'Agenda cultural';
                              break;
                            
                            default:
                              $categoriaView = 'Interés general';
                              break;
                          }
                          echo $categoriaView; ?>
                            
                          </h6>
                        <a href="<?php echo base_url();?>index.php/menu/noticia/<?php echo $dataBase[2]['id'];?>"  class="text-danger" style="text-decoration:none" target="_blank">
                          <p class="card-subtitle"><?php echo $dataBase[2]['titulo'];?></p>
                        </a>
                      </div>
                    </div>                                      
                  </div>
                </div>               
            </div>
          </div>
        </div>
      </section>             
      <?php //}
        }else{
          echo("<tr><h2>No hay noticias en la base de datos</h2></tr>"); } 
      ?>
      <!-- Institucional -->
      <section class=" mt-2 mb-2">
        <div class="row  ml-md-2 mr-md-2">
        <div class="card text-center col-12 col-sm-6 bg-dark">
          <div class="card-body">
            <a href="<?php echo base_url(); ?>index.php/menu/institucional/secretarias" title="Organigrama de la SEU">
              <img class="img-fluid" src="<?php echo base_url(); ?>application/assets/logos/seuIsoLogo.png" width="50" alt="Escudo SEU">
            </a>
            <a href="<?php echo base_url(); ?>index.php/menu/institucional/secretarias" title="Organigrama de la SEU" class="text-white">
              <h5 class="card-title text-white mt-2 mb-2">INSTITUCIONAL</h5>
            </a>
            <a href="<?php echo base_url(); ?>index.php/menu/institucional/secretarias" title="Organigrama de la SEU" class="text-white">
              <p class="card-text text-light"><small>Función, misión y equipo de gestión extensionista</small></p>
            </a>
          </div>
        </div>

        <div class="card text-center col bg-dark ml-sm-1 mt-2 mt-sm-0">
          <div class="card-body">
            <!-- Guarda de colores de las dependencias de la universidad -->
            <div class="row">
              <div class="col pl-0 pr-0">
                <div class="card sin-borde color-unsl pt-3"></div>
              </div>
              <div class="col pl-0 pr-0">
                <div class="card sin-borde color-fqbyf pt-3"></div>
              </div>
              <div class="col pl-0 pr-0">
                <div class="card sin-borde color-fcs pt-3"></div>
              </div>
              <div class="col pl-0 pr-0">
                <div class="card sin-borde color-fapsi pt-3"></div>
              </div>
              <div class="col pl-0 pr-0">
                <div class="card sin-borde color-fch pt-3"></div>
              </div>
              <div class="col pl-0 pr-0">
                <div class="card sin-borde color-fcfmyn pt-3"></div>
              </div>
              <div class="col pl-0 pr-0">
                <div class="card sin-borde color-ipau pt-3"></div>
              </div>
              <div class="col pl-0 pr-0">
                <div class="card sin-borde color-fcejs pt-3"></div>
              </div>
              <div class="col pl-0 pr-0">
                <div class="card sin-borde color-fica pt-3"></div>
              </div>
              <div class="col pl-0 pr-0">
                <div class="card sin-borde color-ftu pt-3"></div>
              </div>
            </div>
            <a href="<?php echo base_url(); ?>index.php/menu/institucional/caex" title="Comisión asesora de extensión universitaria" class="text-white">
              <h5 class="card-title text-white mt-4 mb-2">CAEX</h5>
            </a>
            <a href="<?php echo base_url(); ?>index.php/menu/institucional/caex" title="Comisión asesora de extensión universitaria" class="text-white">
              <p class="card-text text-light">
                <small>Comisión asesora de extensión universitaria</small>
              </p>
            </a>
          </div>
        </div>
      </div>
      </section>


<!-- Accesos prioritarios -->
      <section class="">
      <div class="">  
      <div class="row mr-md-0 ml-md-0 d-flex align-items-stretch">
        <div class="col-sm-12 col-md-4 col-lg-4 pr-md-0 pl-2 mb-2">
          <div class="card text-center bg-warning">
            <div class="card-body">
              <a href="<?php echo base_url(); ?>index.php/menu/proyectos/proyectosPrincipal" title="Consultar Calendario Académico de la UNSL">
                <img class="img-fluid" src="<?php echo base_url() ?>application/assets/logos/proyectologo.png" width="80px" alt="Icono Calendario Académico 2020">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/proyectos/proyectosPrincipal" title="Consultar Calendario Académico de la UNSL">
                <h3 class="mt-2 text-white">PROYECTOS</h3>
              </a> <hr>
              <p class="text-white mb-0" style="line-height: 15px;"><small>Proyectos PED, PEII y PEIS que orientan a la promoción del desarrollo regional y a la mejora de la calidad de vida de la población, clasificados en diferentes temáticas. </small></p>
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-4 col-lg-4 pr-md-0 pl-1  mb-2"> 
          <div class="card text-center bg-success">
            <div class="card-body">
              <a href="<?php echo base_url(); ?>index.php/menu/programasSPU" title="Programas UNSL">
                <img class="img-fluid" src="<?php echo base_url() ?>application/assets/logos/prologo.png" width="80px" alt="Icono Programas UNSL">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/programasSPU" title="Programas UNSL">
                <h3 class="mt-2 text-white">PROGRAMAS</h3>
              </a> <hr>
              <p class="text-white mb-0" style="line-height: 15px;"><small>Formulación de políticas universitarias nacionales que lograron y logran una educación superior de excelencia, articulada y comprometida con la justicia social.</small></p>
            </div>
          </div>
          </div> 

        <div class="col-sm-12 col-md-4 col-lg-4 pr-sm-2 pl-sm-0 pl-md-1 mb-2">
          <div class="card text-center bg-info">            
            <div class="card-body">
                <a href="<?php echo base_url(); ?>index.php/menu/estrategiasFormativas/cursosytalleres" title="Todo sobre cursos y talleres que brinda la UNSL" >
                  <img class="img-fluid" src="<?php echo base_url() ?>application/assets/logos/rslogo.png" width="80px" alt="icono sobre estrategias formativas">
                </a>
                <a href="<?php echo base_url(); ?>index.php/menu/estrategiasFormativas/cursosytalleres" title="Todo sobre cursos y talleres que brinda la UNSL" >
                  <h6 class="mt-2 text-white">ESTRATEGIAS FORMATIVAS</h6>
                </a> <hr>
                <p class="text-white mb-0" style="line-height: 15px;"><small>Inscripción y postulación a los cursos y talleres que se brindan a través de la Secretaría de Extensión Universitara, además la publicación de resoluciones aprobadas.</small></p>
              </div>
            </div>
          </div>
        </div>       
      </div> 
      </section>
   
      <!-- Secciones promocionadas -->
      <section class="row mt-4 ml-md-2 mr-md-2">
        <h3 class="col-12">Accesos Frecuentes</h4>
        <div class="card text-center col-6 col-lg-3 pr-0 pl-0 imagenNoticia">
          <div class=" contenedorAcc">
          <a href="<?php echo base_url(); ?>index.php/menu/proyectos/PEII" title="Normativa orden de mérito PEII 2019">
            <img src="<?php echo base_url(); ?>application/assets/iconos/seu/peii.jpg" class="img-fluid imagenNoticia" alt="Proyectos de Extensión de Interés Institucional">
          </a> 
          <div class="centered">                   
            <a href="<?php echo base_url(); ?>index.php/menu/proyectos/PEII" title="Proyectos de Extensión de Interés Institucional">
              <img src="<?php echo base_url(); ?>application/assets/iconos/seu/proyectos.png" width="90px" class="img-fluid d-none d-sm-block mx-auto">
            </a>
            <a href="<?php echo base_url(); ?>index.php/menu/proyectos/PEII" title="Normativa orden de mérito PEII 2019">
              <h2 class=" mt-2 mb-0 text-white">Proyectos de Extensión de Interés Institucional</h2>
            </a>
            </div>
          </div>
        </div>
        <div class="card text-center col-6 col-lg-3 pr-0 pl-0 imagenNoticia">
          <div class=" contenedorAcc">
          <a href="<?php echo base_url(); ?>index.php/menu/proyectos/PEIS" title="Proyectos de Extensión de Interés Social">
            <img src="<?php echo base_url(); ?>application/assets/iconos/seu/peis.jpg" class="img-fluid imagenNoticia" alt="Puerta de entrada DOSPU">
          </a> 
          <div class="centered">                   
            <a href="<?php echo base_url(); ?>index.php/menu/proyectos/PEIS" title="Proyectos de Extensión de Interés Social">
              <img src="<?php echo base_url(); ?>application/assets/iconos/seu/proyectos.png" width="90px" class="img-fluid d-none d-sm-block mx-auto">
            </a>
            <a href="<?php echo base_url(); ?>index.php/menu/proyectos/PEIS" title="Proyectos de Extensión de Interés Social">
              <h2 class=" mt-2 mb-0 text-white">Proyectos de Extensión de Interés Social</h2>
            </a>
            </div>
          </div>
        </div>
        <div class="card text-center col-6 col-lg-3 pr-0 pl-0 imagenNoticia">
          <div class=" contenedorAcc">
          <a href="<?php echo base_url(); ?>index.php/menu/proyectos/PED" title="Ver proyectos de extensión y docencia" target="_blank">
            <img src="<?php echo base_url(); ?>application/assets/iconos/seu/ped.jpg" class="img-fluid imagenNoticia" alt="Representación de proyectos PED">
          </a> 
          <div class="centered">                   
            <a href="<?php echo base_url(); ?>index.php/menu/proyectos/PED" title="Ver proyectos de extensión y docencia" target="_blank">
              <img src="<?php echo base_url(); ?>application/assets/iconos/seu/proyectos.png" width="90px" class="img-fluid d-none d-sm-block mx-auto">
            </a>
            <a href="<?php echo base_url(); ?>index.php/menu/proyectos/PED" title="Ver proyectos de extensión y docencia" target="_blank">
              <h2 class=" mt-2 mb-0 text-white">Proyectos de Extensión y Docencia</h2>
            </a>
            </div>
          </div>
        </div>        
        <div class="col pr-0 pl-0">
          <div class=" contenedorAcc">
            <div class="card bg-dark mb-1 imagenNoticia">            
              <a href="<?php echo base_url(); ?>index.php/menu/proyectos/sitiosDeInteres" title="Sitios y redes de proyectos">
                <img src="<?php echo base_url(); ?>application/assets/iconos/seu/pa.jpg" class="img-fluid imagenNoticia">
              </a>
              <div class="centered">
              <a href="<?php echo base_url(); ?>index.php/menu/proyectos/sitiosDeInteres" title="Sitios y redes de proyectos">
                <h2 class=" mt-2 mb-0 text-white">
                  Sitios y redes&nbsp;de&nbsp;proyectos
                </h2>
              </a>
            </div>
          </div>

            <div class="card bg-dark imagenNoticia">
               <a href="<?php echo base_url(); ?>index.php/menu/proyectos/proyectosAnteriores" title="Proyectos anteriores">
                <img src="<?php echo base_url(); ?>application/assets/iconos/seu/sitiosinteres.jpg" class="img-fluid imagenNoticia">
              </a>
              <div class="centered">
                <a href="<?php echo base_url(); ?>index.php/menu/proyectos/proyectosAnteriores" title="Proyectos anteriores">
                  <h2 class=" mt-2 mb-0 text-white">
                    Proyectos&nbsp;Anteriores
                  </h2>
                </a>
              </div>
            </div>            
          </div>
        </div>      
      </section>

      <!-- Grilla Accesos Directos -->
      <section>
        <!-- 1ra Fila -->
        <div class="row mt-4 mr-md-2 ml-md-2">
          <div class="card text-center col-sm-6 col-md-2">
            <div class="card-body p-0 pt-3">
              <a href="<?php echo base_url(); ?>index.php/menu/becas" title="Consultar información sobre becas">
                <img class="img-fluid" style="color: red;" src="<?php echo base_url() ?>application/assets/iconos/grilla-azul/becasBlack.png" width="100px" alt="Icono Becas">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/becas" title="Consultar información sobre becas">
                <h6 class="mt-3 card-title text-danger">BECAS</h6>
              </a>              
            </div>
          </div>

          <div class="card text-center col-sm-6 col-md-2">
            <div class="card-body p-0 pt-3">
              <a href="<?php echo base_url(); ?>index.php/menu/gestionCultural" title="Visitá el centro cultural de la UNSL">
                <img class="img-fluid" src="<?php echo base_url() ?>application/assets/iconos/grilla-azul/sistemas-de-consulta-y-tramitesBlack.png" width="100px" alt="Icono Centro Cultural">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/gestionCultural" title="Visitá el centro cultural de la UNSL">
                <h6 class="mt-3 card-title text-danger">CENTRO CULTURAL</h6>
              </a>              
            </div>
          </div>

          <div class="card text-center  col-sm-6 col-md-2">
            <div class="card-body p-0 pt-3">
              <a href="<?php echo base_url(); ?>index.php/menu/convocatoriasPrincipal" title="Consultar convocatorias">
                <img class="img-fluid" src="<?php echo base_url() ?>application/assets/iconos/grilla-azul/extension-servicios-y-transferenciaBlack.png" width="100px" alt="Icono Convocatorias">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/convocatoriasPrincipal" title="Consultar convocatoriass">
                <h6 class="mt-3 card-title text-danger">CONVOCATORIAS</h6>
              </a>             
            </div>
          </div>

          <div class="card text-center col-sm-6 col-md-2 ">
            <div class="card-body p-0 pt-3">
              <a href="<?php echo base_url(); ?>index.php/menu/premios" title="Premios">
                <img class="img-fluid zoom" src="<?php echo base_url() ?>application/assets/iconos/grilla-azul/premio.png" width="100px" alt="Icono premios">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/premios" title="Premios">
                <h6 class="mt-3 card-title text-danger">PREMIOS</h6>
              </a>              
            </div>
          </div>
        

        <div class="card text-center col-sm-6 col-md-2">
            <div class="card-body p-0 pt-3">
              <a href="<?php echo base_url(); ?>index.php/menu/contacto" title="Culturas comunitarias">
                <img class="img-fluid zoom" src="<?php echo base_url() ?>application/assets/iconos/grilla-azul/informacion-institucionalBlack.png" width="100px" alt="Icono culturas comunitarias">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/contacto" title="Culturas comunitarias">
                <h6 class="mt-3 card-title text-danger">CULTURAS COMUNITARIAS</h6>
              </a>              
            </div>
          </div>
        

        <div class="card text-center col-sm-6 col-md-2 ">
            <div class="card-body p-0 pt-3">
              <a href="<?php echo base_url(); ?>index.php/menu/contacto" title="Consultas y Tramites">
                <img class="img-fluid zoom" src="<?php echo base_url() ?>application/assets/iconos/grilla-azul/comunicacionBlack.png" width="100px" alt="Icono Contactanos">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/contacto" title="Contacto con la SEU">
                <h6 class="mt-3 card-title text-danger">CONTACTANOS</h6>
              </a>              
            </div>
          </div>
        </div>

        
      </section>
      

      <!-- Contacto -->
      <section class="row pt-2 mt-5 ml-md-4 mr-md-4 ml-2 mr-2 wow slideInLeft" data-wow-duration="2s" data-wow-delay="5s">
        <div class="col-12 text-center mb-4"><h3>Sitios relacionados y/o de interés</h3>
          <img src="<?php echo base_url(); ?>application/assets/iconos/seu/dot.png" class="img-fluid">
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-lg-3 pr-sm-5 pl-sm-5 text-center">
          <a href="https://www.cultura.gob.ar/" title="Ir al sitio del ministerio de cultura argentina" target="_blank">
            <img src="<?php echo base_url() ?>application/assets/iconos/seu/ministerioCultura.png" class="img-fluid" alt="Icono ministerio de cultura argentina" style="max-width: 100px;">
            <h3 class="mt-2 text-secondary">Ministerio de Cultura Argentina</h3>
          </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-lg-3 pr-sm-5 pl-sm-5 text-center">
          <a href="https://www.argentina.gob.ar/educacion/secretaria-politicas-universitarias" title="Ir al sitio de la secretaría de politicas universitarias" target="_blank">
            <img src="<?php echo base_url() ?>application/assets/iconos/seu/spu.png" style="max-width: 100px;" class="img-fluid" alt="Icono SPU">
            <h3 class="mt-2 text-secondary">Secretaría de Politicas Universitarias</h3>
          </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-lg-3 pr-sm-5 pl-sm-5 mt-3 mt-sm-0 text-center">
          <a href="http://www.rexuni.edu.ar/" title="Ir al sitio de la red nacional de extensión universitaria" target="_blank">
            <img src="<?php echo base_url() ?>application/assets/iconos/seu/rexuni.png"  style="max-width: 100px;"class="img-fluid" alt="Icono rexuni">
            <h3 class="mt-2 text-secondary">Red Nacional de Extensión Universitaria</h3>
          </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-lg-3 pr-sm-5 pl-sm-5 mt-3 mt-md-0 text-center">
          <a href="https://www.bellasartes.gob.ar/" title="Ir al sitio del museo de buenos aires" target="_blank">
            <img src="<?php echo base_url() ?>application/assets/iconos/seu/museoba.png" style="max-width: 100px;" class="img-fluid" alt="Icono Museo BA">
            <h3 class="mt-2 text-secondary">Museo Bellas Artes</h3>
          </a>
        </div>        
        <div class="col-6 col-sm-4 col-md-3 col-lg-3 pr-sm-5 pl-sm-5 text-center">
          <a href="https://inamu.musica.ar/" title="Ir al sitio del instituto nacional de la musica" target="_blank">
            <img src="<?php echo base_url() ?>application/assets/iconos/seu/inamu.png" style="max-width: 100px;" class="img-fluid" alt="Icono inamu">
            <h3 class="mt-2 text-secondary">Instituto Nacional de la Música</h3>
          </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-lg-3 pr-sm-5 pl-sm-5 text-center">
          <a href="http://inteatro.gob.ar/" title="Ir al sitio del instituto nacional de teatro" target="_blank">
            <img src="<?php echo base_url() ?>application/assets/iconos/seu/int.png" style="max-width: 100px;"class="img-fluid" alt="Icono Int">
            <h3 class="mt-2 text-secondary">Instituto Nacional de Teatro</h3>
          </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-lg-3 pr-sm-5 pl-sm-5 text-center">
          <a href="http://grupomontevideo.org/sitio/" title="Ir al sitio asociación de universidades grupo Montevideo" target="_blank">
            <img src="<?php echo base_url() ?>application/assets/iconos/seu/AUGM.png" style="max-width: 100px;"class="img-fluid" alt="Icono Int">
            <h3 class="mt-2 text-secondary">AUGM</h3>
          </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-lg-3 pr-sm-5 pl-sm-5 text-center">
          <a href="https://fnartes.gob.ar/" title="Ir al sitio fondo nacional de artes" target="_blank">
            <img src="<?php echo base_url() ?>application/assets/iconos/seu/fna.png" style="max-width: 100px;"class="img-fluid" alt="Icono fondo nacional de artes">
            <h3 class="mt-2 text-secondary">Fondo Nacional de las Artes</h3>
          </a>
        </div>
      </section>
    </main>
