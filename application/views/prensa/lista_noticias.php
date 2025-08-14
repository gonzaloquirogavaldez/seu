<div id="main">
	<div id="content_noticias">
		<div id="lista">
			<table>
				<thead>
					<tr>
						<th>Volanta</th>
						<th>Titulo</th>
						<th>Fecha</th>
						<th>Mas info</th>
						<th>Opciones</th>
					</tr>
				</thead>
				<tbody>
				<?php if(isset($noticias) && is_array($noticias) && count($noticias)>0):?>
					<?php foreach($noticias as $noticia):?>
						<tr>
							<td><?php echo $noticia->noticia_volanta?></td>
							<td><?php echo $noticia->noticia_titulo?></td>
							<td class="center"><?php echo $noticia->noticia_fecha?></td>
							<td class="center"><a href='<?php echo site_url()?>/prensa/noticias/ver_noticia/<?php echo $noticia->noticia_id?>'>Mas info...</a></td>
							<td class="center">
								<a href='<?php echo site_url()?>/prensa/noticias/editar_noticia/<?php echo $noticia->noticia_id?>'>Editar</a>
								<a href='<?php echo site_url()?>/prensa/noticias/eliminar_noticia/<?php echo $noticia->noticia_id?>'>Eliminar</a>
							</td>
						</tr>
					<?php endforeach ?>
				<?php else:?>
					<tr>
						<td colspan="5">No hay Noticias.</td>
					</tr>
				<?php endif?>
				</tbody>
			</table>

			<?php if(isset($pagination)):?>
				<div class='pagination'>
					<?php echo $pagination?>
				</div>
			<?php endif?>
		</div>
	</div>
</div>