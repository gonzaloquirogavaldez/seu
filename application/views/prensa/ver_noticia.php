<div id="main">
	<div id="content_noticias">
		<h5><?php echo $noticia->noticia_volanta ?></h5>
		<h2><?php echo $noticia->noticia_titulo ?></h2>
		<?php if($noticia->noticia_imagen1 != ''){?>
			<img src="<?php echo base_url(); ?>application/assets/img/noticias/<?php echo $noticia->noticia_imagen1?>" alt="" width="560" height="310" />
		<?php
		}
		?>
		<p><?php echo $noticia->noticia_contenido ?></p>
		<?php if($noticia->noticia_imagen2 != ''){?>		
			<img src="<?php echo base_url(); ?>application/assets/img/noticias/<?php echo $noticia->noticia_imagen2?>" alt="" width="560" height="310" />
		<?php
		}
		?>
	</div>
</div>
