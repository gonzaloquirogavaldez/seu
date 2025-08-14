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
  for($x=0;$x<$limit;$i++){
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