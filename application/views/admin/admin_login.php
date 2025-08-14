<html>
<head>
	<title>Universidad Nacional de San Luis</title>
	<link rel="stylesheet" href="<?php echo base_url(); ?>application/assets/css/login.css" type="text/css" media="screen" /> 
</head>
<body>	
	<div id="frame" class="outline">
		<img src="<?php echo base_url(); ?>application/assets/img/logo.jpg" alt="UNSL" align="middle" />
		<h1>Universidad Nacional<br /> de San Luis</h1>
		<p>Este Login es solo para Administradores<br /> Si ud. es de prensa dirijase al siguiente link.</p>
		<?php echo form_open('admin/admin_main/login')?>
			<fieldset class="input">
				<p id="form-login-username">
					<label for="usuario">Nombre de usuario</label><br />
					<?php echo form_input(array('name'=>'usuario', 'id'=>'usuario','class'=>'inputbox', 'size'=>'18'))?>
				</p>
				<p id="form-login-password">
					<label for="password">Contraseña</label><br />
					<?php echo form_input(array('name'=>'password', 'id'=>'password','class'=>'inputbox', 'type'=>'password', 'size'=>'18'))?>
				</p>
				<?php echo form_submit(array('value'=>'Iniciar sesion', 'name'=>'submit', 'id'=>'submit','class'=>'button'))?>
			</fieldset>
		<?php echo form_close()?>
	</div>
</body>
</html>
