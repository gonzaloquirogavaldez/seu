
<div class="bg-white col-12 margen-superior-cuerpo-pagina">
	<div class="row">
		<div class="col-12 mt-4 text-center">
			<img src="<?php echo base_url(); ?>application/assets/nomencladores/capacitaciones.jpg" class="img-fluid">	
		</div>		
	</div>

	<nav aria-label="breadcrumb">
	  <ol class="breadcrumb mt-2 mt-lg-4">
	    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-danger">Inicio</a></li>
	    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>index.php/menu/estrategiasFormativas" class="text-danger">Formación</a></li>
	    <li class="breadcrumb-item active" aria-current="page">Capacitaciones</li>	    
	  </ol>
	</nav>
	
	<div class="alert alert-secondary text-center" role="alert">		
		<strong>Convocatoria 2025 para presentar capacitaciones:</strong>
		<a href="<?php echo base_url(); ?>application/assets/doc/RR_2086-24_EXPE_22915-24 Capacitaciones 2025.pdf" target="_blank"><button type="button" class="btn btn-danger" >Ver normativa</button></a>
	</div>
	<br>	
	<div class="row mt-2 ml-1 ">
	<?php  if ($dataBase != '') {
        foreach($dataBase as $fila){  ?>			
		<div class="col-lg-12 col-md-12 pr-1 pl-2 col-sm-12 mb-2 row mb-4 ">			
			<div class="col-md-6 align-self-start">				
				<img onerror="this.src='<?php echo base_url();?>application/assets/iconos/seu/img2.png';" src="<?php echo base_url();?>application/assets/bd/taller/<?php echo $fila['adjunto'] ?>" class="img-fluid shadow">
			</div>
			<div class="col-md-6 align-self-center">
				<h2><?php echo $fila['nombre']?></h2>

				<strong>Objetivos:</strong> <?php echo $fila['objetivo'];?><br>

				<strong>Responsable:</strong> <?php echo $fila['responsable'];?><br>

				<strong>Sede:</strong> <?php echo $fila['lugar'];?><br>

				<strong>Destinatarios:</strong> <?php echo $fila['destinatario'];?><br>

				<?php $dia = date_create($fila['inicio']);?>
				<strong>Inicio:</strong> <?php echo date_format($dia, "d/m/y"); ?><br>				

				<strong>Arancel:</strong> <?php echo $fila['arancel'];?><br>

				<strong>Duración:</strong> <?php echo $fila['duracion'];?><br>

				<strong>Consultas:</strong> <a href="mailto:<?php echo $fila['contacto']; ?>"><?php echo $fila['contacto']; ?></a><br>

				<a href="<?php echo $fila['inscripcion']; ?>" class="btn btn-success btn-block mt-2" target="_blank">Inscribirse</a>
			</div>			
		</div>
		<?php }
        }else{
          	echo("<tr><h2>No hay noticias en la base de datos</h2></tr>"); } 
        ?>					
	</div>
	<!--div class="text-center mb-3">
		<p class="display-4">Resoluciones de Cursos y Talleres aprobados</p>
		<img src="../../../application/assets/iconos/seu/dot.png" class="img-fluid">
	</div-->	
	<!--div class="row ml-4 mr-4">
		<?php
            if ($dataBase2 != '') {            
                foreach($dataBase2 as $fila2){
        ?>			
		<div class="col-lg-4 col-md-4 pr-1 pl-1 col-sm-6 mb-2">
			<div class="card ">
				<div class="card-header ">
					<?php echo $fila2['nombre'];?>					
				</div>
				<div class="card-body">
					<div class="text-center">
						<img onerror="this.src='<?php echo base_url();?>application/assets/iconos/seu/img.png';" src="<?php echo base_url(); ?>application/assets/bd/resCurso/<?php echo $fila2['adjunto']?>" class="img-fluid">					
					</div>									
					<div class="">
						<p>Descripción: 
						<?php echo $fila2['descripcion'];?> </p>
						<p>Contacto: <?php echo $fila2['contacto'];?></p>
						<a href="<?php echo $fila2['resolucion'];?>" target="_blank"><button type="button" class="btn btn-danger btn-block">Ver resolución</button></a>

					</div>			
				</div>
			</div>
		</div>
		<?php }
        	}else{
          	echo("<tr><h2>Ha ocurrido un error...</h2></tr>"); } 
      	?>
		
		
	</div-->	
</div>