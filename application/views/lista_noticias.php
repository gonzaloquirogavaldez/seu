<main class="container margen-superior-cuerpo-pagina">
	<div class="row" id="content_noticias">
		<section class="card col-12" id="lista">
			<table>
				<thead>
					<tr>
						<th>Titulo</th>
						<th>Fecha</th>
						<th>Mas info</th>
					</tr>
				</thead>
				<tbody>
				<?php if(isset($noticias) && is_array($noticias) && count($noticias)>0):?>
					<?php foreach($noticias as $noticia):?>
						<tr>
							
							<td><?php echo $noticia->noticia_titulo?></td>
							<td class="center"><?php echo date('d-m-Y', strtotime($noticia->noticia_fecha));?></td>
							<td class="center"><a href='<?php echo site_url()?>/main/ver_noticia/<?php echo $noticia->noticia_id?>'>Mas info...</a></td>
						</tr>
					<?php endforeach ?>
				<?php else:?>
					<tr>
						<td colspan="3">No hay Noticias.</td>
					</tr>
				<?php endif?>
				</tbody>
			</table>

			<?php if(isset($pagination)):?>
				<div class='pagination'>
					<?php echo $pagination?>
				</div>
			<?php endif?>
		</section>
	</div>
</main>