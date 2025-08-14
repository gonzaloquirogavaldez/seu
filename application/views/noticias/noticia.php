</main>

<?php
  
  if ($dataBase != '') {
            foreach($dataBase as $fila){
            switch ($fila['categoria']) {
              	case 'interesGeneral':
              		$categ='interés general';
              		break;
	              	case 'institucional':
	              	$categ='institucional';
	              	break;
	              	case 'agendaCultural':
	              	$categ='agenda cultural';
	              	break;
              	
              }  ?>
<div class="bg-white col-12 pl-4 pb-2 margen-superior-cuerpo-pagina">
<style type="text/css">
	.bg-blur {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-image: url("<?php echo base_url();?>application/assets/bd/noticia/<?php echo $fila['adjunto'] ?>");
  background-size: cover;
  background-position: center;
  filter: blur(8px);
  z-index: 1;
}

.bg-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5); /* Oscurece la imagen */
  z-index: 2;
}
</style>
	<nav aria-label="breadcrumb">
	  <ol class="breadcrumb mt-2 mt-lg-4">
	    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-danger">Inicio</a></li>
	    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>index.php/menu/noticias/principal" class="text-danger">Noticias</a></li>
	    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>index.php/menu/noticias/<?php echo $fila['categoria']?>" class="text-danger"><?php echo $categ ?></a></li>	    
	    <li class="breadcrumb-item active" aria-current="page"><?php echo $fila['titulo'] ?></li>	    
	  </ol>
	</nav>
	<div class="col-12">
		<div class="row">
			<div class="col-12 mt-3 container text-center" style="background-image: url('<?php echo base_url();?>application/assets/bd/noticia/<?php echo $fila['adjunto'] ?>');background-size: cover;  background-position: center;  overflow: hidden; background-blend-mode: ;">	
			<div class="bg-blur"></div>
  		<div class="bg-overlay"></div>			
				<img src="<?php echo base_url();?>application/assets/bd/noticia/<?php echo $fila['adjunto'] ?>" class="img-fluid" style="height: 100%;z-index: 3;position: relative;" alt="<?php echo $fila['titulo'] ?>">
				
						
			</div>		
		</div><br>
		<a href="<?php echo base_url(); ?>index.php/menu/noticias/<?php echo $fila['categoria']?>" class="badge badge-pill badge-danger"><?php echo $categ ?></a> - <?php echo $fila['fecha'] ?>
		<h1 class="display-4"><?php echo $fila['titulo'] ?></h1><hr>		
		<p><?php echo $fila['descripcion']?></p>	

		<hr>	

		<strong>Compartir en las redes sociales:</strong>
		
		
<div class="row align-self-center container">
 <div class="" style="margin-top: 0px;">
 <div id="fb-root"></div>

<!-- Facebook -->
<div class="fb-share-button carrerasImg" data-href="http://seu.unsl.edu.ar/index.php/menu/noticia/<?php echo $fila['id'] ?>" data-layout="button" data-size="large" title="World Health Organization"><a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=http%3A%2F%2Fseu.unsl.edu.ar%2Findex.php%2Fmenu%2Fnoticia%2F35&amp;src=sdkpreparse" class="fb-xfbml-parse-ignore">Compartir</a></div>
</div>
<!-- Twitter -->
<a href="http://twitter.com/share?url=http://seu.unsl.edu.ar/index.php/menu/noticia/<?php echo $fila['id'] ?>&text=<?php echo $fila['titulo'] ?>" target="_blank"><img src="<?php echo base_url();?>application/assets/iconos/redes-sociales/twShare.png" class="img-fluid carrerasImg"></a>

<!-- Whats App -->
<a href="https://api.whatsapp.com/send?&text=<?php echo $fila['titulo'] ?>%20https://seu.unsl.edu.ar/index.php/menu/noticia/<?php echo $fila['id'] ?>" target="_blank"><img src="<?php echo base_url();?>application/assets/iconos/redes-sociales/wspShare.png" class="img-fluid carrerasImg"></a>

<!-- Email -->
<a href="mailto:?Subject=<?php echo $fila['titulo'] ?>&Body=%20 http://seu.unsl.edu.ar/index.php/menu/noticia/<?php echo $fila['id'] ?>"><img src="<?php echo base_url();?>application/assets/iconos/redes-sociales/mailShare.png" class="img-fluid carrerasImg"></a>
            </div>
		<?php }
	            }else{
	            	echo("<tr><h2>No hay noticias en la base de datos</h2></tr>"); } 
	            ?>
		
	</div>	
				
</div>	

<script>(function(d, s, id) {
var js, fjs = d.getElementsByTagName(s)[0];
if (d.getElementById(id)) return;
js = d.createElement(s); js.id = id;
js.src = "https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v3.0";
fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>