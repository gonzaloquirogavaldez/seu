<!-- Contenido Principal -->
  <main class="container" >
    
     <!-- Banner Promocional>
      <section class="row margen-superior-cuerpo-pagina">
        <div class="card">
          <a href="http://programahistoriaymemoria.unsl.edu.ar/?p=1136" title="Día de la memoria, verdad y justicia" target="_blank">
              <img src="<?php echo base_url(); ?>application/assets/banners/banners2.jpg" alt="Día de la memoria, verdad y justicia" style="width:100%">
            </a> 
        </div>
      </section-->
    <section class="row margen-superior-cuerpo-pagina">
      <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel" data-interval="5000">        
        <div class="carousel-inner">
          <ol class="carousel-indicators">
            <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>          
          </ol>
          <div class="carousel-item active">
            <a href="http://www.noticias.unsl.edu.ar/20/03/2020/agilizan-la-entrega-de-titulos-a-profesionales-de-la-salud/" title="Entrga de titulos a profesionales de la salud"  target="_blank">
              <img src="<?php echo base_url(); ?>application/assets/banners/bannersTitulos.jpg" alt="Entrega de titulos a profesionales de la salud" style="width:100%">
            </a>
          </div>
          <div class="carousel-item">
            <a href="<?php echo base_url(); ?>index.php/menu/institucional/campus-virtual" title="acceso a todas nuestras aulas virutales">
              <img src="<?php echo base_url(); ?>application/assets/banners/banneraulasvirtuales.jpg" alt="acceso a todas nuestras aulas virtuales" style="width:100%">
            </a> 
          </div>
          <div class="carousel-item">
            <a href="<?php echo base_url(); ?>index.php/menu/coronavirus" title="Coronavirus covid-19">
              <img src="<?php echo base_url(); ?>application/assets/banners/bannercovid.jpg" alt="Coronavirus covid-19" style="width:100%">
            </a>
          </div>                   
        </div>
        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="sr-only">Next</span>
        </a>
        <!--div class="progress">
          <div class="progress-bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" style="width: 100%;">
            <span class="sr-only"></span>
          </div>
        </div-->        
      </div>
    </section>
    
    
<?php 
//Colector de Noticias ESTO DEBERIA IR EN EL MODELO PERO TIENE ERROR AL CONECTARSE
function llamarFeed($categoria){
$rss = new DOMDocument();
$rss->load('http://www.noticias.unsl.edu.ar/feed/');
$feed = array();
$arregloFinal = array();
foreach ($rss->getElementsByTagName('item') as $node){ 
  $categorias = $node->getElementsByTagName("category");
  foreach ($categorias as $categoriaPadre) {
     foreach ($categoriaPadre->childNodes as $cat) {
        if ($cat->nodeType == XML_CDATA_SECTION_NODE) {            
            if($cat->textContent == $categoria) {
              $item = array ( 
              'title' => $node->getElementsByTagName('title')->item(0)->nodeValue,    
              'link' => $node->getElementsByTagName('link')->item(0)->nodeValue,
              'imagenDestacada' => $node->getElementsByTagName('url')->item(0)->nodeValue    
              );  
            array_push($feed, $item); 
            }  
        }

     }

  }
  
  

  
}
        if($categoria=="Destacado"){
          $limit = 2;
        }else{
          $limit = 1;
        }
        $i=0;
        for($x=0;$x<$limit;$i++) {
          $title = str_replace(' & ', ' &amp; ', $feed[$i]['title']);
          $link = $feed[$i]['link'];          
          $imgDes = $feed[$i]['imagenDestacada'];         
           
            $arregloUnidad = array ('titulo' => $title,                                    
                                    'link' => $link,
                                    'img' => $imgDes);            
            
            array_push($arregloFinal, $arregloUnidad);
            $x++;      
        }
        return $arregloFinal; 
} 
?>


       <!-- Noticias UNSL -->
      <section class="row mt-2 ">
        <div class="col-12 pl-0 pr-0">
          <div class="card col-lg-12 mr-lg-1">            
            <a href="<?php echo base_url(); ?>index.php/menu/institucional/medios" alt="Conocé todos los medios de comunicación de la Universidad ">
              <h1 class="card-title pt-2">MEDIOS</h1>
             </a>
              <hr class="col-11 mt-0">              
              <div class="row">                                          
                <div class="flex-lg-column flex-xl-column border-light text-white col-xl-2 col-lg-2 col-md-12 col-sm-12 col-12 text-center d-sm-inline-flex d-inline-flex  altura-btn">
                  <div class="card border-white text-center col-md-3 col-sm-3 col-3 col-lg-12 col-xl-12" style="max-height: 100px;">
                   <div class="card-body pt-0 pb-0 pl-1 pr-1">
                      <a href="http://www.noticias.unsl.edu.ar/" title="Noticias UNSL" target="_blank">
                        <img class="img-fluid" src="./assets/iconos/medios/noticias.png" width="50px" alt="Icono Noticias UNSL">
                      </a>            
                      <a href="http://www.noticias.unsl.edu.ar/" title="Noticias UNSL" target="_blank">
                        <p class="mb-0 ml-1">Noticias UNSL</p>
                      </a>                    
                    </div>
                  </div>
                 <div class="card border-white text-center col-md-3 col-sm-3 col-3 col-lg-12 col-xl-12" style="max-height: 100px;">
                    <div class="card-body pt-0 pb-0 pl-1 pr-1">
                      <a href="http://tv.unsl.edu.ar/#/" title="Canal Web UNSLTV" target="_blank">
                        <img class="img-fluid" src="./assets/iconos/medios/unsltv.png" width="50px" alt="Icono UNSLTV">
                      </a>
                      <a href="http://tv.unsl.edu.ar/#/" title="Canal Web UNSLTV" target="_blank">
                        <p class="mb-0 ml-1"><small>UNSLTV</small></p>
                      </a>                   
                    </div>
                  </div>
                  <div class="card border-white text-center col-md-3 col-sm-3 col-3 col-lg-12 col-xl-12" style="max-height: 100px;">
                    <div class="card-body pt-0 pb-0 pl-1 pr-1">
                      <a href="http://radiounsl.com.ar/" title="Radio Universidad San Luis" target="_blank">
                        <img class="img-fluid" src="./assets/iconos/medios/radio-universidad-san-luis.png" width="50px" alt="Icono Radio Universidad San Luis">
                      </a>
                      <a href="http://radiounsl.com.ar/" title="Radio Universidad San Luis" target="_blank">
                        <p class="mb-0" style="line-height : 14px;"><small>Radio Universidad</small></p>
                       <p class="mb-0" style="line-height : 14px;"><small>San Luis</small></p>
                       </a>        
                    </div>  
                  </div>                
                  
                  <div class="card border-white text-center col-md-3 col-sm-3 col-3 col-lg-12 col-xl-12" style="max-height: 100px;">
                   <div class="card-body pt-0 pb-0 pl-1 pr-1">
                      <a href="http://radio.fica.unsl.edu.ar/" title="Radio Universidad Villa Mercedes" target="_blank">
                      <img class="img-fluid" src="./assets/iconos/medios/radio-universidad-villa-mercedes.png" width="50px" alt="Icono Radio Universidad Radio Universidad Villa Mercedes">
                      </a>
                      <a href="http://radio.fica.unsl.edu.ar/" title="Radio Universidad Villa Mercedes" target="_blank">
                      <p class="mb-0" style="line-height : 14px;"><small>Radio Universidad</small></p>
                      <p class="mb-0" style="line-height : 14px;"><small>Villa Mercedes</small></p>
                      </a>
                    </div>
                  </div>                  
                </div>

                <div class="card border-0 text-white col-md-12 col-xl-6 col-lg-6 text-right">                    
                      <div class="embed-responsive embed-responsive-4by3">
                        <iframe width="560" height="315" src="https://www.youtube.com/embed/jNOiAs9K_9M" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                      </div>


                          <?php  
                          $arregloCompleto = llamarFeed("Principal");
                          foreach ($arregloCompleto as $arreglito) {
                          $FotoPrincipal = trim($arreglito['img'], '-150x150.jpeg');                            
                          ?>
                      <!--img src="<?php echo $FotoPrincipal.".jpeg";?>"  class="thumbnailNoti"> 
                                      
                    <div class="backgroundNoti trans container">                    
                        <div class="col-lg-12 mb-4">                          
                          <a href="<?php echo $arreglito['link'] ?>" target="_blank" style="text-decoration: none">
                            <h1 class="card-title textoNoticia" style="color: white">
                              <div class="tit"><?php echo $arreglito['titulo'];?></div></h1> 
                          </a>
                          <a href="<?php echo $arreglito['link'] ?>" target="_blank" style="text-decoration: none">
                            <h3 class="card-subtitle text-muted textoNoticia"><div class="subt"><?php }?>El rector de la Universidad Nacional de San Luis, C.P.N Victor Moriñigo y el Gobernador de la provincia, Dr Alberto Rodríguez Saá acordaron hoy medidas conjuntas para enfrentar la...</div></h3>                       
                          </a>                        
                        </div>
                      </div-->                                       
                </div>

                <div class="card border-light col-md-12 col-xl-4 col-lg-4">
                  <div class="card-body">
                    <a href="http://noticias.unsl.edu.ar" title="Sitio de Noticias UNSL" alt="Sitio de noticias UNSL" target="_blank">
                  Más noticias...
                  </a><hr>
                  <?php 
                  $arregloCompleto = llamarFeed("Destacado");
                  foreach ($arregloCompleto as $arreglito){                                     
                    ?>
                    <div class="media">
                      <div class="media-left" style="padding-right: 10px;">                         
                        <a href="<?php echo $arreglito['link'] ?>" style="text-decoration:none" target="_blank">
                          <img src="<?php echo $arreglito['img'];?>" class="media-object" style="width:60px;">
                        </a>
                      </div>
                      <div class="media-body">
                        <h6 class="media-heading text-muted">Destacado</h6>
                        <a href="<?php echo $arreglito['link'] ?>" style="text-decoration:none" target="_blank">
                          <p class="card-subtitle"><?php echo $arreglito['titulo'] ?></p>
                        </a>
                      </div>
                    </div>
                    <hr>
                    <?php } ?>
                    
                    <div class="media">
                      <div class="media-left" style="padding-right: 10px;">
                        <?php
                        $arregloCompleto = llamarFeed("Institucional");
                        foreach ($arregloCompleto as $arreglito) {                                     
                        ?>
                        <a href="<?php echo $arreglito['link']; ?>" style="text-decoration:none" target="_blank">
                          <img src="<?php echo $arreglito['img'];?>" class="media-object" style="width:60px;">
                        </a>
                      </div>
                      <div class="media-body">
                        <h6 class="media-heading text-muted">Institucional</h6>
                        <a href="<?php echo $arreglito['link']; ?>" style="text-decoration:none" target="_blank">
                          <p class="card-subtitle"><?php echo $arreglito['titulo']; }?></p>
                        </a>
                      </div>
                    </div>                                      
                  </div>
                </div>               
            </div>
          </div>
        </div>
      </section>
 
      <!-- Información y Medios -->    
        <!-- Medios >
        <div class="card col-12 col-lg-12 mr-lg-1 mb-2">
          <div class="row pb-4">
            <a href="<?php echo base_url(); ?>index.php/menu/institucional/medios" title="Medios de Comunicación de la UNSL" class="col-12 mt-1 pl-2">
              <h6 class="col-12 mt-1 pl-2">MEDIOS</h6>
            </a>
            <hr class="col-11 mt-0">
            <div class="card border-white text-center col-6 col-sm-3 pl-0 pr-0">
              <div class="card-body pt-0 pb-0 pl-1 pr-1">
                <a href="http://www.noticias.unsl.edu.ar/" title="Noticias UNSL" target="_blank">
                  <img class="img-fluid" src="./assets/iconos/medios/noticias.png" width="50px" alt="Icono Noticias UNSL">
                </a>
                <a href="http://www.noticias.unsl.edu.ar/" title="Noticias UNSL" target="_blank">
                  <p class="mb-0 ml-1"><small>Noticias UNSL</small></p>
                </a>
              </div>
            </div>
            <div class="card border-white text-center col-6 col-sm-3 pl-0 pr-0">
              <div class="card-body pt-0 pb-0 pl-1 pr-1">
                <a href="http://tv.unsl.edu.ar/#/" title="Canal Web UNSLTV" target="_blank">
                  <img class="img-fluid" src="./assets/iconos/medios/unsltv.png" width="50px" alt="Icono UNSLTV">
                </a>
                <a href="http://tv.unsl.edu.ar/#/" title="Canal Web UNSLTV" target="_blank">
                  <p class="mb-0"><small>UNSLTV</small></p>
                </a>
              </div>
            </div>
            <div class="card border-white text-center col-6 col-sm-3 pl-0 pr-0 mt-3 mt-sm-0">
              <div class="card-body pt-0 pb-0 pl-1 pr-2">
                <a href="http://radiounsl.com.ar/" title="Radio Universidad San Luis" target="_blank">
                  <img class="img-fluid" src="./assets/iconos/medios/radio-universidad-san-luis.png" width="50px" alt="Icono Radio Universidad San Luis">
                </a>
                <a href="http://radiounsl.com.ar/" title="Radio Universidad San Luis" target="_blank">
                  <p class="mb-0"><small>Radio Universidad San Luis</small></p>
                </a>
              </div>
            </div>
            <div class="card border-white text-center col-6 col-sm-3 pl-0 pr-0 mt-3 mt-sm-0">
              <div class="card-body pt-0 pb-0 pl-1 pr-2">
                <a href="http://radio.fica.unsl.edu.ar/" title="Radio Universidad Villa Mercedes" target="_blank">
                  <img class="img-fluid" src="./assets/iconos/medios/radio-universidad-villa-mercedes.png" width="50px" alt="Icono Radio Universidad Radio Universidad Villa Mercedes">
                </a>
                <a href="http://radio.fica.unsl.edu.ar/" title="Radio Universidad Villa Mercedes" target="_blank">
                  <p class="mb-0"><small>Radio Universidad Villa Mercedes</small></p>
                </a>
              </div>
            </div>
          </div>
        </div>
        <!-- Agenda Universitaria >
        <div class="card text-center col-12 col-sm-6 col-lg-4 pl-0 pr-0 mr-1">
          <div class="card-body">
            <a href="http://www.noticias.unsl.edu.ar/#cta" title="Consultar Agenda Universitaria de la UNSL" target="_blank">
              <img class="img-fluid" src="<?php //echo base_url(); ?>application/assets/iconos/medios/agenda-universitaria-azul.png" width="70px" alt="Icono Agenda Universitaria">
            </a>
            <a href="http://www.noticias.unsl.edu.ar/#cta" title="Consultar Agenda Universitaria de la UNSL" target="_blank">
              <h5 class="mt-2">AGENDA UNIVERSITARIA</h5>
            </a>
            <p class="text-secondary mb-0"><small>Eventos, convocatorias y fechas importantes de la UNSL</small></p>
          </div>
        </div--> 

        

        <!-- Calendario Académico -->
      <section class="row mt-2">
        <!--div class="row"-->
          <div class="card text-center col-12 col-lg-4">
            <div class="card-body">
              <a href="<?php echo base_url(); ?>application/assets/img/calendario2020.jpg" title="Consultar Calendario Académico de la UNSL" target="_blank">
                <img class="img-fluid mt-2" src="./assets/iconos/medios/calendario-2020.png" width="90px" alt="Icono Calendario Académico 2020">
              </a>
              <a href="<?php echo base_url(); ?>application/assets/img/calendario2020.jpg" title="Consultar Calendario Académico de la UNSL" target="_blank">
                <h6 class="mt-2 encabezado-6">CALENDARIO ACADÉMICO UNSL</h6>
              </a>
               <p class="text-secondary mb-0" style="line-height: 15px;"><small>Calendario con fechas laborables, feriados, turnos de examenes, etc.</small></p>
            </div>
          </div>

          <div class="card text-center col-12 col-lg-4">
            <div class="card-body">
              <a href="http://www.noticias.unsl.edu.ar/#cta" title="Consultar Agenda Universitaria de la UNSL" target="_blank">
                <img class="img-fluid" src="<?php echo base_url(); ?>application/assets/iconos/medios/agenda-universitaria-azul.png" width="50px" alt="Icono Agenda Universitaria">
              </a>
              <a href="http://www.noticias.unsl.edu.ar/#cta" title="Consultar Agenda Universitaria de la UNSL" target="_blank">
                <h6 class="mt-2 encabezado-6">AGENDA UNIVERSITARIA</h6>
              </a>
              <p class="text-secondary mb-0" style="line-height: 15px;"><small>Eventos, convocatorias y fechas importantes de la UNSL</small></p>
            </div>
          </div>

          <!-- Secretaría de Extensión Universitaria -->
          <div class="card text-center col-12 pl-0 pr-0 mt-lg-0 col-md-4">
            <div class="ml-0 mr-0">
              <div class="card-body">
                <a href="http://seuunsl.com.ar/" title="Consultar sitio web de la Secretaría de Extensión Universitaria" target="_blank">
                  <img class="img-fluid" src="./application/assets/iconos/medios/cultura.png" width="50px" alt="Icono Secretaría de Extensión Universitaria">
                </a>
                <a href="http://seuunsl.com.ar/" title="Consultar sitio web de la Secretaría de Extensión Universitaria" target="_blank">
                  <h6 class="mt-2 encabezado-6">AGENDA CULTURAL</h6>
                </a>
                <p class="text-secondary mb-0" style="line-height: 15px;"><small>Extensión Universitaria</small></p>
              </div>
            </div>
          </div>
        <!--/div-->
      </section>

      <!-- Institucional -->
      <section class="row mt-2 mb-2">
        <div class="card text-center col-12 col-sm-6 bg-dark mr-sm-1">
          <div class="card-body">
            <a href="<?php echo base_url(); ?>index.php/menu/institucional/rectorado" title="Organigrama de la UNSL">
              <img class="img-fluid" src="<?php echo base_url(); ?>application/assets/logos/logo-unsl-negativo.png" width="45" alt="Escudo UNSL">
            </a>
            <a href="<?php echo base_url(); ?>index.php/menu/institucional/rectorado" title="Organigrama de la UNSL" class="text-white">
              <h5 class="card-title text-white mt-2 mb-2">RECTORADO</h5>
            </a>
            <a href="<?php echo base_url(); ?>index.php/menu/institucional/rectorado" title="Organigrama de la UNSL" class="text-white">
              <p class="card-text text-light"><small>Autoridades, Consejo Superior y Secretarías de la UNSL</small></p>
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
            <a href="<?php echo base_url(); ?>index.php/menu/institucional/unidades-academicas" title="Unidades Académicas de la UNSL" class="text-white">
              <h5 class="card-title text-white mt-4 mb-2">UNIDADES ACADÉMICAS</h5>
            </a>
            <a href="<?php echo base_url(); ?>index.php/menu/institucional/unidades-academicas" title="Unidades Académicas de la UNSL" class="text-white">
              <p class="card-text text-light">
                <small>Facultades, Institutos, Centros Universitarios, Escuela Normal Juan Pascual Pringles y Jardín Maternal</small>
              </p>
            </a>
          </div>
        </div>
      </section>
</main>
     <!-- Oferta Académica Carreras 2020 -->
     <section>      
        <div class="carreras2020-fondo">
          <div class="container" style="align-content: center;">
            <div class="row col-12 pt-2 pb-4 justify-content-around" style="margin: 0;">
              <div class="col-3" style="padding: 0 0 0 0">
                <a href="http://www.carreras.unsl.edu.ar/#/guia/facultades" target="_blank" title="Vinculo a las oferta académica carreras 2020">
                  <img src="<?php echo base_url(); ?>application/assets/img/carreras2020/logo.png" class="img-fluid imag" title="Conocé toda la oferta académica que ofrece la UNSL">
                </a>
              </div>
              <div class="col-8" style="padding: 0 0 0 0;">
                <table>
                  <td>
                    <a href="<?php echo base_url(); ?>index.php/menu/institucional/carreras-pregrado" title="Oferta Académica de Pregrado y Grado">
                      <img src="<?php echo base_url(); ?>application/assets/img/carreras2020/boxPre2.png" class="img-fluid carrerasImg" title="Oferta Académica de Pregrado y Grado" >
                    </a>
                  </td><td>
                    <a href="<?php echo base_url(); ?>index.php/menu/institucional/carreras-grado" title="Oferta Académica de Grado">
                      <img src="<?php echo base_url(); ?>application/assets/img/carreras2020/boxGrado2.png" class="img-fluid carrerasImg" title="Oferta Académica de Grado">
                    </a>
                  </td><td>
                    <a href="http://posgrado.unsl.edu.ar/index.php" target="_blank" title="Oferta Académica de Posgrado">
                      <img src="<?php echo base_url(); ?>application/assets/img/carreras2020/boxPos2.png" class="img-fluid carrerasImg"  title="Oferta Académica de Posgrado">
                    </a>
                  </td>
                </table>
              </div>
             <!--
              <div class="col-md-12 d-flex justify-content-center mt-2">              
                <div class="media bg-white p-3 align-middle rounded ">
                  <i class="fas fa-exclamation-circle" alt="alerta" style="font-size: 28px; color: red;"></i>
                  <div class="media-body justify-content-around">
                    <strong> Si tenés una duda/consulta te podemos ayudar haciendo </strong>
                    <button type="button" class="btn btn-primary" href="<?php echo base_url(); ?>index.php/menu/institucional/carreras-pregrado" title="Ventana emergente consulta oferta académica" data-toggle="modal" data-target="#myModal">Click Acá</button>
                   </div>
                 </div>              
              </div>             
              <!-- The Modal >
                <div class="modal fade" id="myModal">
                  <div class="modal-dialog">
                    <div class="modal-content">

                      <!-- Modal Header >
                      <div class="modal-header">
                        <h4 class="modal-title">Hacenos tu consulta</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                      </div>

                      <!-- Modal body >
                      <div class="modal-body">
                       <form id="formularioCarreras" action="<?php// echo base_url(); ?>index.php/" method="post" >
                        <div class="form-group">
                          <div class="form-label-group">
                            <input type="text" name="name" id="name" class="form-control" placeholder="Nombre completo" required="required" autofocus="autofocus" value="<?php// echo set_value('name')?>">
                            <label for="correo">Nombre completo</label>                            
                          </div>
                        </div> 
                        <div class="form-group">
                          <div class="form-label-group">
                            <input type="email" name="correo" id="correo" class="form-control" placeholder="Correo Electrónico" required="required" autofocus="autofocus" value="<?php// echo set_value('correo')?>">
                            <label for="correo">Correo electrónico</label>                            
                          </div>                          
                        </div>     
                       
                        <p>Descripción del mensaje:
                          <TEXTAREA type="text" name="areadetexto" placeholder="Descripción de la consulta" style="width:100%"></TEXTAREA> </p> 
                           <input type="submit" class="btn btn-primary" data-dismiss="modal" style="width:100%" value="Enviar">                        
                      
                      <!-- Modal footer >
                      <div class="modal-footer">
                                                                     
                      </div>
                      </form> 
                     </div>
                  </div>
                  </div>
                </div-->

              </div>              
            </div>
          </div>
        
     </section>
<main class="container">
      <!-- Oferta Académica >
      <section class="row mt-4">
        <div class="col-12 pl-0 pr-0">
          <div class="card bg-light col-lg-12">
            <div class="card-body pt-2 pb-2">
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/carreras" title="Conocé toda la oferta académica que ofrece la UNSL">
                <h5 class="card-title">OFERTA ACADÉMICA</h5>
              </a>
              <h6 class="card-subtitle mb-2 text-muted">Carreras presenciales y virtuales</h6>
              <div class="row">
                <div class="card border-light text-white col-md-4 text-center color-fondo-pregrado">
                  <div class="card-body">
                    <a href="<?php echo base_url(); ?>index.php/menu/institucional/carreras-pregrado" title="Oferta Académica de Pregrado y Grado" class="text-white">
                      <h5 class="card-title">PREGRADO</h5>
                    </a>
                  </div>
                </div>
                <div class="card border-light text-white col-md-4 text-center color-fondo-grado">
                  <div class="card-body">
                    <a href="<?php echo base_url(); ?>index.php/menu/institucional/carreras-grado" title="Oferta Académica de Grado" class="text-white">
                      <h5 class="card-title">GRADO</h5>
                    </a>
                  </div>
                </div>
                <div class="card border-light text-white col text-center color-fondo-posgrado">
                  <div class="card-body">
                    <a href="http://posgrado.unsl.edu.ar/p/seleccionar.php" title="Oferta Académica de Posgrado" class="text-white" target="_blank">
                      <h5 class="card-title">POSGRADO</h5>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section-->

      <!-- Secciones promocionadas -->
      <section class="row mt-4">
        <h4 class="col-12">Accesos Frecuentes</h4>
        <div class="card text-center col-6 col-lg-3 pr-0 pl-0">
          <div class=" contenedorAcc">
          <a href="http://dospu.unsl.edu.ar/" title="Dirección Obra Social para el Personal Universitario" target="_blank">
            <img src="<?php echo base_url(); ?>application/assets/img/carreras2020/dospu.jpg" class="img-fluid" alt="Puerta de entrada DOSPU">
          </a> 
          <div class="centered">                   
            <a href="http://dospu.unsl.edu.ar/" title="Dirección Obra Social para el Personal Universitario" target="_blank">
              <img src="<?php echo base_url(); ?>application/assets/iconos/destacado/dospu-azul.png" width="90px" class="img-fluid">
            </a>
            <a href="http://dospu.unsl.edu.ar/" title="Dirección Obra Social para el Personal Universitario" target="_blank">
              <h4 class="card-title mt-2 mb-0 text-white">Dospu</h4>
            </a>
            </div>
          </div>
        </div>
        <div class="card text-center col-6 col-lg-3 pr-0 pl-0">
          <div class="contenedorAcc">
            <a href="http://centrodesaludunsl.com.ar/" title="Centro de Salud Estudiantil" target="_blank">
              <img src="<?php echo base_url(); ?>application/assets/img/carreras2020/saludestudiantil.jpg" class="card-img-top" alt="Fachada Centro de Salud Estudiantil Sede San Luis">
            </a>
            <div class="centered">       
              <a href="http://centrodesaludunsl.com.ar/" title="Centro de Salud Estudiantil" target="_blank">
                <img src="<?php echo base_url(); ?>application/assets/iconos/destacado/salud-estudiantil-azul.png" width="90px" class="img-fluid">
              </a>              
              <a href="http://centrodesaludunsl.com.ar/" title="Centro de Salud Estudiantil" target="_blank">
                <h4 class="card-title mt-2 mb-0 text-white">Salud Estudiantil</h4>
              </a>
            </div>
          </div>
        </div>
        <div class="card text-center col-6 col-lg-3 pr-0 pl-0">
          <div class=" contenedorAcc">
            <img src="<?php echo base_url(); ?>application/assets/img/carreras2020/comedor560x580.jpg" class="card-img-top" alt="Estudiantes almorzando en el comedor de la unsl"> 
            <div class="centered">         
              <a href="http://saebu.unsl.edu.ar/" title="Comedores de la UNSL" target="_blank">
                <img src="<?php echo base_url(); ?>application/assets/iconos/destacado/comedor-azul.png" width="90px" class="img-fluid">
              </a>
              <a href="http://saebu.unsl.edu.ar/" title="Comedores de la UNSL" target="_blank">
                <h4 class="card-title mt-2 mb-0 text-white">Comedor</h4>
              </a>
            </div>
          </div>
        </div>
        <div class="card text-center col pr-0 pl-0">
          <div class="contenedorAcc">
            <a href="http://relint.unsl.edu.ar/" title="Consultar sitio web de la Subsecretaría de Relaciones Interinstitucionales" target="_blank">
              <img src="<?php echo base_url(); ?>application/assets/img/carreras2020/movilidad.jpg" class="card-img-top" alt="Estudiantes de intercambio en la unsl">
            </a>
            <div class="centered">         
              <a href="http://relint.unsl.edu.ar/" title="Consultar sitio web de la Subsecretaría de Relaciones Interinstitucionales" target="_blank">
                <img src="<?php echo base_url(); ?>application/assets/iconos/destacado/movilidad-estudiantil-azul.png" width="90px" class="img-fluid">
              </a>
              <a href="http://relint.unsl.edu.ar/" title="Consultar sitio web de la Subsecretaría de Relaciones Interinstitucionales" target="_blank">
                <h4 class="card-title mt-2 mb-0 text-white">Internacionalización</h4>
              </a>
            </div>
          </div>
        </div>
      </section>

      <!-- Grilla Accesos Directos -->
      <section>
        <!-- 1ra Fila -->
        <div class="row mt-4">
          <div class="card text-center col-6 col-md-3 pl-0 pr-0 mr-2">
            <div class="card-body p-0 pt-3">
              <a href="<?php echo base_url(); ?>index.php/menu/centros/becas" title="Consultar información sobre becas">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/becas.png" width="50px" alt="Icono Becas">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/centros/becas" title="Consultar información sobre becas">
                <h6 class="mt-3 card-title">BECAS</h6>
              </a>
              <p class="text-secondary d-none d-sm-block">
                <small>Becas UNSL y Nacionales</small>
              </p>
            </div>
          </div>

          <div class="card text-center col pl-0 pr-0">
            <div class="card-body p-0 pt-3">
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/campus-virtual" title="Consultar Aulas virtuales">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/campus-virtual.png" width="50px" alt="Icono Campus Virtual">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/campus-virtual" title="Consultar Aulas Virtuales">
                <h6 class="mt-3 card-title">CAMPUS VIRTUAL</h6>
              </a>
              <p class="text-secondary d-none d-sm-block"><small>Aulas Virtuales de la UNSL</small></p>
            </div>
          </div>

          <div class="card text-center col-6 col-md-3 pl-0 pr-0 ml-md-2 mt-2 mt-md-0 mr-2">
            <div class="card-body p-0 pt-3">
              <a href="http://alumnos.unsl.edu.ar/portada_alumnos/" title="Consultar Sistema de Alumnos" target="_blank">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/siu-guarani.png" width="50px" alt="Icono Sistema de Alumnos">
              </a>
              <a href="http://alumnos.unsl.edu.ar/portada_alumnos/" title="Consultar Sistema de Alumnos" target="_blank">
                <h6 class="mt-3 card-title">SISTEMA DE ALUMNOS</h6>
              </a>
              <p class="text-secondary d-none d-sm-block"><small>SIU Guaraní</small></p>
            </div>
          </div>

          <div class="card text-center col pl-0 pr-0 mt-2 mt-md-0">
            <div class="card-body p-0 pt-3">
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/consultas-tramites" title="Consultas y Tramites">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/sistemas-de-consulta-y-tramites.png" width="50px" alt="Icono Sistemas de Consultas y Tramites">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/consultas-tramites" title="Consultas y Tramites">
                <h6 class="mt-3 card-title">CONSULTAS Y TRÁMITES</h6>
              </a>
              <p class="text-secondary d-none d-sm-block"><small>Expedientes, Formularios y Certificados</small></p>
            </div>
          </div>
        </div>

        <!-- 2da Fila -->
        <div class="row mt-2">
          <div class="card text-center col-6 col-md-3 pl-0 pr-0 mr-2">
            <div class="card-body">
              <a href="http://scyt.unsl.edu.ar/" title="Consultar información sobre ciencia y tecnología" target="_blank">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/ciencia-y-tecnica.png" width="50px" alt="Icono Investigación">
              </a>
              <a href="http://scyt.unsl.edu.ar/" title="Consultar información sobre ciencia y tecnología" target="_blank">
                <h6 class="mt-3 card-title">INVESTIGACIÓN</h6>
              </a>
              <p class="text-secondary d-none d-sm-block mb-0"><small>Ciencia y Tecnología</small></p>
            </div>
          </div>

          <div class="card text-center col pl-0 pr-0">
            <div class="card-body">
              <a href="http://svts.unsl.edu.ar/" title="Consultar información sobre Vinculación Tecnológica y Social" target="_blank">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/svts.png" width="50px" alt="Icono Secretaría Vinculación Tecnológica y Social">
              </a>
              <a href="http://svts.unsl.edu.ar/" title="Consultar información sobre Vinculación Tecnológica y Social" target="_blank">
                <h6 class="mt-3 card-title">VINCULACIÓN TECNOLÓGICA Y SOCIAL</h6>
              </a>
            </div>
          </div>

          <div class="card text-center col-6 col-md-3 pl-0 pr-0 ml-md-2 mt-2 mt-md-0 mr-2">
            <div class="card-body">
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/extension-servicios-transferencia" title="Consultar información sobre Extensión, Servicios y Transferencia">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/extension-servicios-y-transferencia.png" width="50px" alt="Icono Extensión, Servicios y Transferencia">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/extension-servicios-transferencia" title="Consultar información sobre Extensión, Servicios y Transferencia">
                <h6 class="mt-3 card-title">EXTENSIÓN, SERVICIOS Y TRANSFERENCIA</h6>
              </a>
            </div>
          </div>

          <div class="card text-center col pl-0 pr-0 mt-2 mt-md-0">
            <div class="card-body">
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/gestion-transparente" title="Consultar información sobre compras y licitaciones">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/gestion-transparente.png" width="50px" alt="Icono Gestión Transparente">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/gestion-transparente" title="Consultar información sobre compras y licitaciones">
                <h6 class="mt-3 card-title">GESTIÓN TRANSPARENTE</h6>
              </a>
              <p class="text-secondary d-none d-sm-block mb-0"><small>Compras, Contrataciones y Licitaciones</small></p>
            </div>
          </div>
        </div>

        <!-- 3ra Fila -->
        <div class="row mt-2">
          <div class="card text-center col-6 col-md-3 pl-0 pr-0 mr-2">
            <div class="card-body">
              <a href="http://programahistoriaymemoria.unsl.edu.ar/" title="Consultar Programa Historia y Memoria" target="_blank">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/historia.png" width="50px" alt="Icono Programa Historia y Memoria">
              </a>
              <a href="http://programahistoriaymemoria.unsl.edu.ar/" title="Consultar Programa Historia y Memoria" target="_blank">
                <h6 class="mt-3 card-title">HISTORIA DE LA UNSL</h6>
              </a>
              <p class="text-secondary d-none d-sm-block mb-0"><small>Programa Historia y Memoria</small></p>
            </div>
          </div>

          <div class="card text-center col pl-0 pr-0">
            <div class="card-body">
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/pdi" title="Consultar información sobre Plan de Desarrollo Institucional">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/pdi.png" width="50px" alt="Icono PDI">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/pdi" title="Consultar información sobre Plan de Desarrollo Institucional">
                <h6 class="mt-3 card-title">PLAN DE DESARROLLO INSTITUCIONAL</h6>
              </a>
            </div>
          </div>

          <div class="card text-center col-6 col-md-3 pl-0 pr-0 ml-md-2 mt-2 mt-md-0 mr-2">
            <div class="card-body">
              <a href="<?php echo base_url(); ?>index.php/menu/secretaria/subcominst" title="Consultar Información sobre el Plan de Desarrollo Comunicacional">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/comunicacion.png" width="50px" alt="Icono PDC">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/secretaria/subcominst" title="Consultar Información sobre el Plan de Desarrollo Comunicacional">
                <h6 class="mt-3 card-title">COMUNICACIÓN INSTITUCIONAL</h6>
              </a>
            </div>
          </div>

          <div class="card text-center col pl-0 pr-0 mt-2 mt-md-0">
            <div class="card-body">
              <a href="http://www.secgral.unsl.edu.ar/" title="Consultar Información Institucional" target="_blank">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/informacion-institucional.png" width="50px" alt="Icono Información Institucional">
              </a>
              <a href="http://www.secgral.unsl.edu.ar/" title="Consultar Información Institucional" target="_blank">
                <h6 class="mt-3 card-title">INFORMACIÓN INSTITUCIONAL</h6>
              </a>
              <p class="text-secondary d-none d-sm-block mb-0"><small>Reglamentaciones, formularios, concursos y consejo superior</small></p>
            </div>
          </div>
        </div>

        <!-- 4ta Fila -->
        <div class="row mt-2">
          <div class="card text-center col-6 col-md-3 pl-0 pr-0 mr-2">
            <div class="card-body">
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/biblioteca" title="Bibliotecas de la UNSL">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/biblioteca.png" width="50px" alt="Icono Biblioteca">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/biblioteca" title="Bibliotecas de la UNSL">
                <h6 class="mt-3 card-title">BIBLIOTECAS</h6>
              </a>
            </div>
          </div>

          <div class="card text-center col pl-0 pr-0">
            <div class="card-body">
              <a href="http://www.neu.unsl.edu.ar/" title="Consultar información sobre la Nueva Editorial Universitaria" target="_blank">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/editorial.png" width="50px" alt="Icono Nueva Editorial Universitaria">
              </a>
              <a href="http://www.neu.unsl.edu.ar/" title="Consultar información sobre la Nueva Editorial Universitaria" target="_blank">
                <h6 class="mt-3 card-title">EDITORIAL</h6>
              </a>
            </div>
          </div>

          <div class="card text-center col-6 col-md-3 pl-0 pr-0 ml-md-2 mt-2 mt-md-0 mr-2">
            <div class="card-body">
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/obras-unsl" title="Consultar información sobre Construcciones en la UNSL">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/obras.png" width="50px" alt="Icono Obras">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/obras-unsl" title="Consultar información sobre Construcciones en la UNSL">
                <h6 class="mt-3 card-title">OBRAS EN LA UNSL</h6>
              </a>
            </div>
          </div>

          <div class="card text-center col pl-0 pr-0 mt-2 mt-md-0">
            <div class="card-body">
              <a href="http://fundacion.unsl.edu.ar/index.php?action=hm-inicio" title="Consultar información sobre Fundación UNSL" target="_blank">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/fundacion.png" width="50px" alt="Icono Fundación UNSL">
              </a>
              <a href="http://fundacion.unsl.edu.ar/index.php?action=hm-inicio" title="Consultar información sobre Fundación UNSL" target="_blank">
                <h6 class="mt-3 card-title">FUNDACIÓN UNSL</h6>
              </a>
            </div>
          </div>
        </div>

        <!-- 5ta Fila -->
        <div class="row mt-2">
          <div class="card text-center col-6 col-md-3 pl-0 pr-0 mr-2">
            <div class="card-body">
              <a href="http://www.noticias.unsl.edu.ar/tag/deporte-universitario/" title="Consultar información sobre deporte en la UNSL" target="_blank">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/deporte.png" width="50px" alt="Icono Deporte UNSL">
              </a>
              <a href="http://www.noticias.unsl.edu.ar/tag/deporte-universitario/" title="Consultar información sobre deporte en la UNSL" target="_blank">
                <h6 class="mt-3 card-title">DEPORTE</h6>
              </a>
            </div>
          </div>

          <div class="card text-center col pl-0 pr-0">
            <div class="card-body">
              <a href="http://saebu.unsl.edu.ar/" title="Consultar información sobre camping unsl" target="_blank">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/camping.png" width="50px" alt="Icono Camping La Florida UNSL">
              </a>
              <a href="http://saebu.unsl.edu.ar/" title="Consultar información sobre camping unsl" target="_blank">
                <h6 class="mt-3 card-title">CAMPING LA FLORIDA</h6>
              </a>
            </div>
          </div>

          <div class="card text-center col-6 col-md-3 pl-0 pr-0 ml-md-2 mt-2 mt-md-0 mr-2">
            <div class="card-body">
              <a href="https://sanluis.conicet.gov.ar/" title="Consultar información sobre CCT CONICET San Luis" target="_blank">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/conicet.png" width="50px" alt="Icono CONICET">
              </a>
              <a href="https://sanluis.conicet.gov.ar/" title="Consultar información sobre CCT CONICET San Luis" target="_blank">
                <h6 class="mt-3 card-title">CCT CONICET SAN LUIS</h6>
              </a>
              <p class="text-secondary d-none d-sm-block mb-0"><small>Centro Científico Tecnológico CONICET San Luis</small></p>
            </div>
          </div>

          <div class="card text-center col pl-0 pr-0 mt-2 mt-md-0">
            <div class="card-body">
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/gremios" title="Consultar información sobre los gremios de la UNSL">
                <img class="img-fluid" src="./assets/iconos/grilla-azul/gremios.png" width="50px" alt="Icono Gremios">
              </a>
              <a href="<?php echo base_url(); ?>index.php/menu/institucional/gremios" title="Consultar información sobre los gremios de la UNSL">
                <h6 class="mt-3 card-title">GREMIOS</h6>
              </a>
                <p class="text-secondary d-none d-sm-block mb-0"><small>FUSL - ADU - SIDIU - APUNSL - FEDUN</small></p>
            </div>
          </div>
        </div>
      </section>

      <!-- Contacto -->
      <section class="row pt-2 mt-5">
        <div class="col-6 col-sm-4 col-md-3 col-lg-2 offset-lg-1 pr-sm-5 pl-sm-5 text-center">
          <a href="http://www.unsl.edu.ar/P/web%20guia%20ubicacion/guia.html" title="Guía de Ubicación de Personas">
            <img src="./application/assets/iconos/contacto/ubicacion-personas-azul-40px.png" class="img-fluid" alt="Icono Persona">
            <h6 class="mt-2">Ubicación de Personas</h6>
          </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-lg-2 pr-sm-5 pl-sm-5 text-center">
          <a href="http://www.unsl.edu.ar/P/web%20guia%20ubicacion/guia01.html" title="Guía de Ubicación de Oficinas">
            <img src="./application/assets/iconos/contacto/ubicacion-oficina-azul-40px.png" class="img-fluid" alt="Icono Ubicación">
            <h6 class="mt-2">Ubicación de Oficinas</h6>
          </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-lg-2 pr-sm-5 pl-sm-5 mt-3 mt-sm-0 text-center">
          <a href="<?php echo base_url(); ?>index.php/menu/institucional/email" title="Correos Electrónicos de la UNSL">
            <img src="./application/assets/iconos/contacto/email-azul-40px.png" class="img-fluid" alt="Icono Email">
            <h6 class="mt-2">Correos Electrónicos de la UNSL</h6>
          </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-lg-2 pr-sm-5 pl-sm-5 mt-3 mt-md-0 text-center">
          <a href="http://dgti.unsl.edu.ar/guia-telefono/" title="Buscador de Números Telefónicos de la UNSL" target="_blank">
            <img src="./application/assets/iconos/contacto/telefono-azul-40px.png" class="img-fluid" alt="Icono Telefóno">
            <h6 class="mt-2">Guía Telefónica de la UNSL</h6>
          </a>
        </div>
        <div class="col-6 col-sm-4 col-md-3 col-lg-2 pr-sm-5 pl-sm-5 mt-3 mt-lg-0 text-center">
          <a href="./assets/doc/mapa-sede-san-luis.pdf" title="Descargar Mapa de la UNSL Sede San Luis en formato PDF">
            <img src="./application/assets/iconos/contacto/ubicacion-mapa-azul-40px.png" class="img-fluid" alt="Icono Telefóno">
            <h6 class="mt-2">Mapa de la UNSL</h6>
          </a>
        </div>
      </section>
    </main>