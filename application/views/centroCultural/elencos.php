<div class="bg-white col-12 margen-superior-cuerpo-pagina">
	<div class="row">
		<div class="col-12 mt-4 text-center">
			<img src="<?php echo base_url(); ?>application/assets/nomencladores/gestionCultural.jpg" class="img-fluid">	
		</div>		
	</div>

	<nav aria-label="breadcrumb">
	  <ol class="breadcrumb mt-2 mt-lg-4">
	    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-danger">Inicio</a></li>
	    <li class="breadcrumb-item active" aria-current="page">Elencos</li>	    
	  </ol>
	</nav>

	

	<div class="text-center mb-3">
		<p class="display-4">Elencos</p>
		<img src="<?php echo base_url(); ?>application/assets/iconos/seu/dot.png" class="img-fluid">
	</div>

		<div class="col-lg-12 col-md-12 mb-2 row mb-4 ">
			<?php
            if ($dataBase != '') {            
                foreach($dataBase as $fila2){
        	?>	
		<div class="col-12">
			<div class="row">
				<div class="col-md-4 align-self-start">
					<img onerror="this.src='<?php echo base_url();?>application/assets/iconos/seu/img.png';" src="<?php echo base_url(); ?>application/assets/bd/elenco/<?php echo $fila2['adjunto']?>" class="img-fluid">
				</div>
				<div class="col-md-8 align-self-center mb-3">
					<h5 style="font-size: 25px;"><?php echo $fila2['nombre'];?></h5>				
					
						<div class="alert alert-secondary" role="alert">
							<p><?php echo $fila2['descripcion'];?></p>	  
						</div>
						<a href="<?php echo $fila2['contacto'];?>" target="_blank"> <button type="button" class="btn btn-danger">Contactarse</button></a>		
				</div>
			</div>
			<hr>
		</div>
		<?php }} ?>
</div>





		