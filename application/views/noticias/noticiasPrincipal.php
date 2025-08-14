
<div class="bg-white col-12 margen-superior-cuerpo-pagina">
	<div class="row">
		<div class="col-12 mt-4 text-center">
			<img src="<?php echo base_url(); ?>application/assets/nomencladores/noticias.jpg" class="img-fluid">	
		</div>		
	</div>

	<nav aria-label="breadcrumb">
	  <ol class="breadcrumb mt-2 mt-lg-4">
	    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-danger">Inicio</a></li>
	    <li class="breadcrumb-item active" aria-current="page">Noticias</li>	    
	  </ol>
	</nav>		
	<div class="row mt-2 ml-1 ">			
		<div class="col-lg-12 col-md-12 pr-1 pl-2 col-sm-12 row mb-4">	
		 <?php
		 	$categ='';
		   if ($dataBase != '') {
            foreach($dataBase as $fila){
            switch ($fila['categoria']) {
              	case 'interesGeneral':
              		$categ='interés general';
              		break;
	            case 'institucional':
	              	$categ='institucional';
	              	break;
	            case 'agendaCultural':
	              	$categ='agenda cultural';
	              	break;
              	
              }   ?>            
			<div class=" col-sm-12 col-md-4 containerMin mb-2">
				<img onerror="this.src='<?php echo base_url();?>application/assets/iconos/seu/img2.png';" src="<?php echo base_url();?>application/assets/bd/noticia/<?php echo $fila['miniatura'] ?>" class="thumbnail crop imagenNoticia shadow img-responsive">
			</div>
			<div class="col-md-8 align-self-center col-sm-12 pb-4">
				<h5 class="display-3"style="font-size: 25px;"><a href="<?php echo base_url();?>index.php/menu/noticia/<?php echo $fila['id'];?>" class="text-danger"><?php echo $fila['titulo']; ?></a></h5>				
					<a href="<?php echo base_url(); ?>index.php/menu/noticias/<?php echo $fila['categoria']?>" class="badge badge-pSill badge-secondary text-uppercase"><?php echo $categ ?></a>
					<small>- <?php echo $fila['fecha'] ?> </small>				
				<p>
					<?php
					$descripcionCorta = strip_tags($fila['descripcion']);
					$desc = substr($descripcionCorta, 0,300);
					
					echo ($desc); ?>...
				</p>

				<a href="<?php echo base_url();?>index.php/menu/noticia/<?php echo $fila['id'];?>"><button type="button" class="btn btn-danger">Ampliar artículo</button>
				</a>

			</div>
			
			<?php }
            }else{
            	echo("<tr><h2>No hay noticias en la base de datos</h2></tr>"); } 
            ?>
                  		
		</div>
			<div class="col-12">
                <div class="container d-flex justify-content-center">
                	<h3><?php echo $this->pagination->create_links(); ?></h3>
                  
                </div>
            </div>
        
		<!--nav aria-label="...">
		  <ul class="pagination">
		    <li class="page-item disabled">
		      <a class="page-link" href="#" tabindex="-1">Anterior</a>
		    </li>
		    <li class="page-item"><a class="page-link" href="#">1</a></li>
		    <li class="page-item active">
		      <a class="page-link" href="#">2 <span class="sr-only">(current)</span></a>
		    </li>
		    <li class="page-item"><a class="page-link" href="#">3</a></li>
		    <li class="page-item">
		      <a class="page-link" href="#">Siguiente</a>
		    </li>
		  </ul>
		</nav-->
	</div>
</div>
