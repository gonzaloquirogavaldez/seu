<main class="container margen-superior-cuerpo-pagina">
	<div class="row" id="content">
		<section class="card col-12" id="noticias">
			<div class="icons">
				<a href="javascript:window.print()"><img src="<?php echo base_url(); ?>application/assets/img/print.png" alt="Imprimir" border="0" /></a>
				<a href="<?php echo site_url() ?>/main/imprimir_pdf/<?php echo $noticia->noticia_id ?>"><img src="<?php echo base_url(); ?>application/assets/img/pdf.png" alt="Imprimir PDF" border="0"/></a>
			</div>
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
		</section>
	</div>
</main>