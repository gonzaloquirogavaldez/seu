<?php echo validation_errors(); ?>
<div id="main">
	<div id="content_noticias">
		<div id="form">
			<?php echo form_open_multipart('prensa/noticias/edita_noticia')?>
				<fieldset><legend>Editar Noticia</legend>
					<label for="volanta">Volanta</label>
					<?php echo form_error('volanta', '<div class="error">','</div>'); ?>
					<?php echo form_input(array('name'=>'volanta', 'id'=>'volanta', 'value'=>set_value('volanta', $noticia->noticia_volanta)))?>
					
					<label for="titulo">Titulo</label>
					<?php echo form_error('titulo', '<div class="error">','</div>'); ?>
					<?php echo form_input(array('name'=>'titulo', 'id'=>'titulo', 'value'=>set_value('titulo', $noticia->noticia_titulo)))?>
					
					<label for="fecha">Fecha</label>
					<?php echo form_input(array('name'=>'fecha', 'id'=>'fecha', 'value'=>set_value('fecha', $noticia->noticia_fecha)))?>
					
					<label for="resumen">Resumen (Maximo 140 caracteres)</label>
					<?php echo form_textarea(array('name'=>'resumen', 'id'=>'resumen', 'value'=>set_value('resumen', $noticia->noticia_resumen)))?>

					<label for="contenido">Contenido</label>
					<?php echo form_error('contenido', '<div class="error">','</div>'); ?>
					<?php echo form_textarea(array('name'=>'contenido', 'id'=>'contenido', 'class'=>'tinymce', 'value'=>set_value('contenido', $noticia->noticia_contenido)))?>
					
					<label for="imagen1">Imagen 1</label>
					<?php echo form_upload(array('name'=>'imagen1', 'id'=>'imagen1'))?>
					
					<?php if($noticia->noticia_imagen1 != ''){?>
						<img src="<?php echo base_url(); ?>application/assets/img/noticias/<?php echo $noticia->noticia_imagen1?>" alt="" width="560" height="310" />
					<?php
					}
					?>
		
					<label for="imagen2">Imagen 2 (Opcional)</label>
					<?php echo form_upload(array('name'=>'imagen2', 'id'=>'imagen2'))?>

					<?php if($noticia->noticia_imagen2 != ''){?>		
						<img src="<?php echo base_url(); ?>application/assets/img/noticias/<?php echo $noticia->noticia_imagen2?>" alt="" width="560" height="310" />
					<?php
					}
					?>
					
					<label for="imagen2">Tipo denoticia</label>
					<?php
					$options = array(
						'0' => 'Noticia Slider (La imagen 1 es obligatoria)',
						'1' => 'Noticia Flash (Los campos Imagen 1 e Imagen 2 no son obligatorios',
						);
					?>
					<?php echo form_dropdown('tipo', $options, $noticia->noticia_tipo)?><br />
					
					<input type="hidden" name="id" value="<?php echo $noticia->noticia_id ?>"/>
					
					<?php echo form_submit(array('value'=>'Guardar', 'name'=>'enviar', 'id'=>'enviar','class'=>'submit'))?>
				</fieldset>
			<?php echo form_close()?>
		</div>
	</div>
</div>