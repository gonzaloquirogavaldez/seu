<div class="bg-white col-12 margen-superior-cuerpo-pagina">
	<div class="row">
		<div class="col-12 mt-4 text-center">
			<img src="<?php echo base_url(); ?>application/assets/nomencladores/gestionCultural.jpg" class="img-fluid">	
		</div>		
	</div>

	<nav aria-label="breadcrumb">
	  <ol class="breadcrumb mt-2 mt-lg-4">
	    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-danger">Inicio</a></li>
	    <li class="breadcrumb-item active" aria-current="page">Gestión Cultural</li>	    
	  </ol>
	</nav>

	<div class="text-center mb-3">
		<p class="display-4">Centro Cultural</p>
		<img src="<?php echo base_url(); ?>application/assets/iconos/seu/dot.png" class="img-fluid">
	</div>	

	<!--div class="alert alert-primary text-center" role="alert">
		<p>
		<strong>Aviso importante: </strong> El Rector de la Universidad Nacional de San Luis, CPN Víctor Moriñigo, resolvió establecer el <strong>cierre del auditorio “Mauricio Amílcar López” a partir del 9 de diciembre de 2022 y hasta el 30 de abril de 2023 inclusive </strong>, debido a las tareas de refacción que se llevarán a cabo en virtud de la puesta en valor del mismo, de cara a los 50 años de la Universidad Nacional de San Luis. (Resolución Rectoral N° 2057/22) <br>
		</p>
	</div-->
	<div class="alert alert-warning text-center mt-4 col-12 container mr-2" role="alert">		
		<strong>Calendario de Reservas</strong> 
		<a href="<?php echo base_url(); ?>index.php/menu/ver_reservas" alt="Calendario de Reservas"><button type="button" class="btn btn-danger"><i class="fa fa-calendar"></i> Ver Calendario</button></a>
	</div>
	<div class="row mt-2 ml-1 ">

		<div class="card-deck pr-4">
		  <div class="card">
		  	<a href="#" title="Auditorio Mauricio Lopez"  data-toggle="modal" data-target="#carousel-ml">
		    	<img src="<?php echo base_url(); ?>application/assets/img/gestionCultural/mauriciolopez.jpg" class="card-img-top" alt="Auditorio Mauricio Lopez">
			</a>
		    <div class="card-body">
		      <h5 class="card-title text-center">Auditorio Mauricio López</h5>		      
		    
			    <ul class="list-group"> 
				    <li class="list-group-item"><strong>Capacidad:</strong> 440 personas</li>
				    <li class="list-group-item"><strong>Escenario:</strong> 12m boca x 6m fondo y 5m altura</li>
				    <li class="list-group-item">Sistema de aro magnético</li>
				    <li class="list-group-item">Ambiente climatizado</li>
				    <li class="list-group-item">Audio e iluminación</li>
				    <li class="list-group-item">Camarines</li>
				    <li class="list-group-item">Pantalla gigante y proyector</li>
				    <li class="list-group-item">Equipo técnico</li>			    
				  </ul>
			</div>			
		  </div>
		  <div class="card">
		  	<a href="#" title="Auditorio Mauricio Lopez"  data-toggle="modal" data-target="#carousel-microcine">
		    	<img src="<?php echo base_url(); ?>application/assets/img/gestionCultural/microcine.jpg" class="card-img-top" alt="Microcine">
			</a>
		    <div class="card-body">
		      <h5 class="card-title text-center">Microcine</h5>		    
			    <ul class="list-group">
				    <li class="list-group-item"><strong>Capacidad:</strong> 100 personas</li>			    
				    <li class="list-group-item">Equipos de proyección</li>
				    <li class="list-group-item">Ambiente climatizado</li>			    
				    <li class="list-group-item">Equipo técnico</li>			    
				  </ul>
			  </div>			  
		  </div>
		  <div class="card">
		  	<a href="#" title="Auditorio Mauricio Lopez"  data-toggle="modal" data-target="#carousel-hall">
		    	<img src="<?php echo base_url(); ?>application/assets/img/gestionCultural/hall.jpg" class="card-img-top" alt="Hall de exposiciones">
		    </a>
		    <div class="card-body">
		      <h5 class="card-title text-center">Sala de Exposiciones</h5>		      
		    
		    <ul class="list-group">
			    <li class="list-group-item"><strong>Dimensiones:</strong> 14 x 21m</li>			    
			    <li class="list-group-item">Cinco módulos fijos de 6m</li>
			    <li class="list-group-item">Grilla de luces a los 3m</li>			    
			    <li class="list-group-item">Paneles movibles</li>			    
			  </ul>
			  </div>				    
		  </div>
		</div>
	</div>	
	<div class="alert alert-secondary text-center mt-4 col-12 container mr-2" role="alert">		
		<strong>Normativa:</strong> de uso del centro cultural
		<a href="<?php echo base_url(); ?>application/assets/doc/Ordenanza-USO-CENTRO-CULTURAL.pdf" target="_blank" alt="Ordenanza de uso del centro cultural"><button type="button" class="btn btn-danger"><i class="fa fa-file"></i> Ver Normativa</button></a>
	</div>
	<div class="alert alert-secondary text-center mt-4 col-12 container mr-2" role="alert">		
		<strong>Ordenanza:</strong> Contrato de sala
		<a href="<?php echo base_url(); ?>application/assets/doc/OR_7-22_EXP_6449-22.pdf" target="_blank" alt="Ordenanza de contrato del centro cultural"><button type="button" class="btn btn-danger"><i class="fa fa-file"></i> Ver Ordenanza 7/22</button></a>
	</div>
	
		<!--div class="alert alert-secondary col-6 mt-2 mr-2 row justify-content-center" role="alert">
			<h3 class="d-flex align-items-center justify-content-center">Para realizar una reserva contactate con nosotros &nbsp;</h3>
			<a href="<?php echo base_url(); ?>index.php/menu/contacto"><button type="button" class="btn btn-danger">Realizar consulta</button></a>
		</div-->
		
	


	<div class="text-center mb-3" id="elencos">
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

<div id="carousel-ml" class="modal fade" role="dialog">  
	<div class="modal-dialog modal-dialog-centered">
	    <div class="modal-content">	           	        	
	        	<div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
				  <div class="carousel-inner">
				    <div class="carousel-item active">
				      <img src="<?php echo base_url(); ?>application/assets/img/gestionCultural/AML3.jpg" class="img-fluid">
				    </div>
				    <div class="carousel-item">
				      <img src="<?php echo base_url(); ?>application/assets/img/gestionCultural/AML2.jpg" class="img-fluid">
				    </div>
				    <div class="carousel-item">
				      <img src="<?php echo base_url(); ?>application/assets/img/gestionCultural/AML1.jpg" class="img-fluid">
				    </div>
				    <div class="carousel-item">
				      <img src="<?php echo base_url(); ?>application/assets/img/gestionCultural/AML0.jpg" class="img-fluid">
				    </div>
				  </div>
				  <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
				    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
				    <span class="sr-only">Previous</span>
				  </a>
				  <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
				    <span class="carousel-control-next-icon" aria-hidden="true"></span>
				    <span class="sr-only">Next</span>
				  </a>				
			</div>	        
	    </div>  
	</div>
</div>

<div id="carousel-microcine" class="modal fade" role="dialog">  
	<div class="modal-dialog modal-dialog-centered">
	    <div class="modal-content">	 	        	
	        	<div id="carousel-micro" class="carousel slide" data-ride="carousel">
				  <div class="carousel-inner">
				    <div class="carousel-item active">
				      <img src="<?php echo base_url(); ?>application/assets/img/gestionCultural/microcine.jpg" class="img-fluid">
				    </div>
				    <div class="carousel-item">
				      <img src="<?php echo base_url(); ?>application/assets/img/gestionCultural/microcine.jpg" class="img-fluid">
				    </div>
				    <div class="carousel-item">
				      <img src="<?php echo base_url(); ?>application/assets/img/gestionCultural/microcine.jpg" class="img-fluid">
				    </div>
				  </div>
				  <a class="carousel-control-prev" href="#carousel-micro" role="button" data-slide="prev">
				    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
				    <span class="sr-only">Previous</span>
				  </a>
				  <a class="carousel-control-next" href="#carousel-micro" role="button" data-slide="next">
				    <span class="carousel-control-next-icon" aria-hidden="true"></span>
				    <span class="sr-only">Next</span>
				  </a>
				</div>
			</div>	        
	    </div>  
	</div>


<div id="carousel-hall" class="modal fade" role="dialog">  
	<div class="modal-dialog modal-dialog-centered">
	    <div class="modal-content">	 	        	
	        	<div id="carousel-halll" class="carousel slide" data-ride="carousel">
				  <div class="carousel-inner">
				    <div class="carousel-item active">
				      <img src="<?php echo base_url(); ?>application/assets/img/gestionCultural/hall.jpg" class="img-fluid">
				    </div>
				    <div class="carousel-item">
				      <img src="<?php echo base_url(); ?>application/assets/img/gestionCultural/hall.jpg" class="img-fluid">
				    </div>
				    <div class="carousel-item">
				      <img src="<?php echo base_url(); ?>application/assets/img/gestionCultural/hall.jpg" class="img-fluid">
				    </div>
				  </div>
				  <a class="carousel-control-prev" href="#carousel-halll" role="button" data-slide="prev">
				    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
				    <span class="sr-only">Previous</span>
				  </a>
				  <a class="carousel-control-next" href="#carousel-halll" role="button" data-slide="next">
				    <span class="carousel-control-next-icon" aria-hidden="true"></span>
				    <span class="sr-only">Next</span>
				  </a>
				</div>
			</div>	        
	    </div>  
	</div>




		