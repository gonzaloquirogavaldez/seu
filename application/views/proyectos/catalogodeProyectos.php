            <div class="card mb-2">
            <div class="card-header">
              <i class="fas fa-table"></i>
              Todos los proyectos</div>

<table class="table table-striped table-bordered table-responsive" style="width: 100%;position: relative;">
  <thead class="thead-danger">
    <tr>
      <th scope="col">Nombre</th>
      <!--th scope="col">Descripción</th-->
      <th scope="col">Director</th>
      <th scope="col">Unidad Académica</th>
      <!--th scope="col">Locación</th-->
      <th scope="col">Tipo</th>
      <th scope="col">Eje</th>
      <!--th scope="col">Duración</th>
      <th scope="col">Financiamiento</th-->      
      <th scope="col">Contacto</th>
      <th scope="col">Catálogo</th>
    </tr>
  </thead>
  <tbody>
  	
      <?php  if ($dataBase != '') {
                      foreach($dataBase as $fila){  ?> 
                        <tr>
                        <th><?php echo $fila['nombre'] ?></a></th>
                        <!--th><?php echo $fila['descripcion'] ?></a></th--> 
                        <th><?php echo $fila['director'] ?></a></th>                       
                        <th><?php echo $fila['unidadAcademica']; ?></th>
                        <!--th><?php echo $fila['locacion'];?></th-->
                        <th><?php echo $fila['tipo'];?></th>
                        <th><?php echo $fila['clasificacion'];?></th>
                        <!--th><?php echo $fila['duracion'];?> días</th>
                        <th>$ <?php echo $fila['financiamiento'];?></th-->
                        <th><?php echo $fila['contacto'];?></th>
                        <th><a href="<?php echo base_url();?>application/assets/bd/proyecto/<?php echo $fila['adjunto'] ?>" target="_blank"><button class="btn btn-secondary">Ver adjunto</button></a></th>                        
                      </tr>                         
                  <?php }
                    }else{
                      echo "No se encontraron proyectos en está categoría";
                    }

                       ?>      
  </tbody>
</table>
</div>
</div>