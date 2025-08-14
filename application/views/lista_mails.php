<div id="main">
	<div id="sec_nav">
		<div id="oferta">
			<a href="http://www.ingreso.unsl.edu.ar/oferta.htm"><img src="<?php echo base_url(); ?>application/assets/img/ads/of2011.jpg" /></a>
		</div>
		<div id="agenda">
			<a href="http://www.unsl.edu.ar/~webseu/index.htm"><img src="<?php echo base_url(); ?>application/assets/img/ads/agenda-cultural.jpg" /></a>
		</div>
		<div id="navigation">
			<?php include("inc/navigation.php") ?>
		</div>
		<div id="google">
			<?php include("inc/google_search.php") ?>		
		</div>
	</div>
	<div id="content">
		<div id="lista">
		<h3>Lista de Mails</h3>
		<table border="1" cellspacing="5">
			<thead>
				<tr>
					<th>Nombre</th>
					<th>E-mail</th>
					<th>Server</th>
				</tr>
			</thead>
			<tbody>
			<?if(isset($mails) && is_array($mails) && count($mails)>0):?>
				<?foreach($mails as $mail):?>
					<tr>
						<td><?php echo $mail->nombre?></td>
						<td><?php echo $mail->email?>@unsl.edu.ar</td>
						<td><?php echo $mail->server?></td>
					</tr>
				<?endforeach?>
			<?else:?>
				<tr>
					<td colspan="3">No hay Mails.</td>
				</tr>
			<?endif?>
			</tbody>
		</table>
		</div>
	</div>
</div>