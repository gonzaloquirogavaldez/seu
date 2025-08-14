</main>
<div class="card col-12 pl-4" style="padding-top: 100px;">
	
		<div class="text-center">
		<p class="display-4">DIPLOMATURAS DE EXTENSIÓN</p>
		<img src="<?php  echo base_url(); ?>application/assets/iconos/seu/dot.png" class="img-fluid">
		</div>	

	<nav aria-label="breadcrumb">
	  <ol class="breadcrumb mt-2 mt-lg-4">
	    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-danger">Inicio</a></li>	    
	    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>index.php/menu/estrategiasFormativas" class="text-danger">Formación</a></li>	    
	    <li class="breadcrumb-item active" aria-current="page">Diplomaturas de extensión</li>	    
	  </ol>
	</nav>		
	<div>			
	</div>
	<div class="alert alert-secondary text-center" role="alert">		
		<strong>Diplomaturas de extnesión:</strong>
		<a href="<?php echo base_url(); ?>application/assets/doc/diplomas/Ord CS 21-2020 Diplomaturas de Extensión.pdf" target="_blank"><button type="button" class="btn btn-danger" >Ver Ordenanza CS 21-2020</button></a>
	</div>
	<br>	
	<div class="row mt-2 ml-1 ">
	<?php  if ($dataBase != '') {
        foreach($dataBase as $fila){  ?>			
		<div class="col-lg-12 col-md-12 pr-1 pl-2 col-sm-12 mb-2 row mb-4 ">			
			<div class="col-md-4 align-self-start">				
				<img onerror="this.src='<?php echo base_url();?>application/assets/iconos/seu/img2.png';" src="<?php echo base_url();?>application/assets/bd/diplomatura/<?php echo $fila['adjunto'] ?>" class="img-fluid shadow">
			</div>
			<div class="col-md-8 align-self-center">
				<h2><?php echo $fila['titulo']?></h2>

				<strong>Descripción:</strong> <?php echo $fila['descripcion'];?><br>

				<strong>Categoría:</strong> <?php echo $fila['categoria'];?><br>
						

				<a href="<?php echo $fila['resolucion']; ?>" class="btn btn-success btn-block mt-2" target="_blank" style="width: 200px">Resolución</a>
			</div>			
		</div>
		<?php }
        }else{
          	echo("<tr><h2>No hay noticias en la base de datos</h2></tr>"); } 
        ?>					
	</div>

</div>

