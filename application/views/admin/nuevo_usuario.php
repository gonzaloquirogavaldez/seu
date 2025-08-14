<div id="main">
	<div id="content_noticias">
		<div id="form">
			<?php echo form_open('admin/usuarios/nuevo_usuario')?>
				<fieldset><legend>Nuevo Usuario</legend>
					<label for="nombre">Nombre</label><br />
					<?php echo form_error('nombre', '<div class="error">','</div>'); ?>			
					<?php echo form_input(array('name'=>'nombre', 'id'=>'nombre', 'value'=>set_value('nombre')))?>

					<label for="email">E-Mail</label><br />
					<?php echo form_error('email', '<div class="error">','</div>'); ?>			
					<?php echo form_input(array('name'=>'email', 'id'=>'email', 'value'=>set_value('email')))?>					

					<label for="password">Password</label><br />
					<?php echo form_error('password', '<div class="error">','</div>'); ?>
					<?php echo form_password(array('name'=>'password', 'id'=>'password'))?>

					<label for="permisos">Permisos</label><br />
					<?php echo form_error('permisos', '<div class="error">','</div>'); ?>
					<?php echo form_dropdown('permisos', array('0' => 'Super Administrador', '1' => 'Administrador', '2' => 'Publicador'), set_value('permisos'))?>

					<?php echo form_submit(array('value'=>'Guardar', 'name'=>'guardar', 'id'=>'guardar','class'=>'submit'))?>		
				</fieldset>
			<?php echo form_close()?>
		</div>
	</div>
</div>