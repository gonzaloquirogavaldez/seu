<?php echo form_open('main/enviar_noticia')?>
	<div align="center"> 
		<a href="javascript: void window.close()">Cerrar esta ventana</a> 
	</div> 
	<fieldset><legend>Enviar este enlace a un amigo por e-mail</legend>
		<label for="volanta">Enviar e-mail a:</label><br />
		<?php echo form_error('dest_mail', '<div class="error">','</div>'); ?>
		<?php echo form_input(array('name'=>'dest_mail', 'id'=>'dest_mail', 'value'=>set_value('dest_mail')))?><br />
		
		<label for="titulo">Remitente:</label><br />
		<?php echo form_error('remitente', '<div class="error">','</div>'); ?>
		<?php echo form_input(array('name'=>'rem_nombre', 'id'=>'rem_nombre', 'value'=>set_value('rem_nombre')))?><br />
		
		<label for="fecha">Su dirección de e-mail:</label><br />
		<?php echo form_error('rem_mail', '<div class="error">','</div>'); ?>
		<?php echo form_input(array('name'=>'rem_mail', 'id'=>'rem_mail', 'value'=>set_value('rem_mail')))?><br />
		
		<label for="resumen">Tema:</label><br />
		<?php echo form_error('tema', '<div class="error">','</div>'); ?>
		<?php echo form_input(array('name'=>'tema', 'id'=>'tema', 'value'=>set_value('tema')))?><br />

		<input type="hidden" name="link" id="link" value="http://linux5.unsl.edu.ar/main/ver_noticia/<?php echo $noticia->noticia_id ?>" /> 
		
		<?php echo form_submit(array('value'=>'Enviar', 'name'=>'enviar', 'id'=>'enviar','class'=>'submit','onClick'=>'window.close()'))?>
	</fieldset>
<?php echo form_close()?>
