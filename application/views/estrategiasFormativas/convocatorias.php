
<div class="bg-white col-12 margen-superior-cuerpo-pagina">
	<div class="row">
		<div class="col-12 mt-4 text-center">
			<img src="<?php echo base_url(); ?>application/assets/nomencladores/convocatoriasExternas.jpg" class="img-fluid">	
		</div>		
	</div>

	<nav aria-label="breadcrumb">
	  <ol class="breadcrumb mt-2 mt-lg-4">
	    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-danger">Inicio</a></li>
	    <li class="breadcrumb-item active" aria-current="page">Convocatorias</li>	    
	  </ol>
	</nav>
	
	
	<div class="text-center mb-3">
		<p class="display-4">Convocatorias</p>
		<img src="<?php echo base_url(); ?>application/assets/iconos/seu/dot.png" class="img-fluid">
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
						<img onerror="this.src='<?php echo base_url();?>application/assets/iconos/seu/img.png';" src="<?php echo base_url(); ?>application/assets/bd/convocatoria/<?php echo $fila2['adjunto']?>" class="img-fluid">					
					</div>									
					<div class="">
						<p> 
						<?php echo $fila2['descripcion'];?> </p>
						<p>Fecha de cierre:
						<?php $dia = date_create($fila2['cierre']);?>
						<?php echo date_format($dia, "d/m/y");?> </p>
						
						<a href="<?php echo $fila2['enlace'];?>" target="_blank"><button type="button" class="btn btn-danger btn-block">Ir a enlace</button></a>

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