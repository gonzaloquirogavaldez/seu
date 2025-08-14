</main>
<div class="card col-12 pl-4" style="padding-top: 100px;">
	
		<div class="text-center">
		<p class="display-4">CURSOS Y TALLERES</p>
		<img src="<?php  echo base_url(); ?>application/assets/iconos/seu/dot.png" class="img-fluid">
		</div>	

	<nav aria-label="breadcrumb">
	  <ol class="breadcrumb mt-2 mt-lg-4">
	    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-danger">Inicio</a></li>
	    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>index.php/menu/estrategiasFormativas" class="text-danger">Formación</a></li>	    
	    <li class="breadcrumb-item active" aria-current="page">Cursos y talleres</li>	    
	  </ol>
	</nav>		
	<div>			
	</div>

<div class="row pb-2 d-flex justify-content-center">
	
		<div class="text-center mb-3">
		<p class="display-4">Resoluciones de Cursos y Talleres aprobados</p>
		<img src="../../../application/assets/iconos/seu/dot.png" class="img-fluid">
	</div>	
	<div class="row ml-4 mr-4">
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
		
		
	</div>	
	
	
</div>

</div>

