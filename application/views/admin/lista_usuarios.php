<div id="main">
	<div id="content_noticias">
		<div id="lista">
		    <?php echo $this->session->flashdata('message'); ?>
			<table>
				<thead>
					<tr>
						<th>Nombre</th>
						<th>E-Mail</th>
						<th>Permisos</th>
						<th>Eliminar</th>
					</tr>
				</thead>
				<tbody>
				<?php if(isset($usuarios) && is_array($usuarios) && count($usuarios)>0):?>
					<?php foreach($usuarios as $usuario):?>
						<tr>
							<td><?php echo $usuario->usu_nombre?></td>
							<td><?php echo $usuario->usu_mail?></td>
							<?php 
								if($usuario->usu_permiso == 0){
									echo"<td>Super Administrador</td>";
								}
								elseif($usuario->usu_permiso == 1){
									echo"<td>Administrador</td>";
								}
								elseif($usuario->usu_permiso == 2){
									echo"<td>Publicador</td>";
								}
							?>
							<td><a href='<?php echo base_url()?>admin/usuario/eliminar_usuario/<?php echo $usuario->usu_id?>'>Eliminar</a></td>
						</tr>
					<?php endforeach ?>
				<?php else:?>
					<tr>
						<td colspan="5">No hay Noticias.</td>
					</tr>
				<?php endif?>
			</table>

			<?php if(isset($pagination)):?>
				<div class='pagination'>
					<?php echo $pagination?>
				</div>
			<?php endif?>
		</div>
	</div>
</div>