      <div id="content-wrapper">

        <div class="container-fluid">
          <!-- Breadcrumbs-->
          <?php if (isset($dataBase3)) {
                  foreach($dataBase3 as $fila){  ?> 
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/administrador" class="text-danger">Inicio</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/adminPED" class="text-danger">Proyectos</a>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo base_url(); ?>index.php/menu/mostrarObjeto/proyectos-gestor/<?php echo $fila['id']; ?>" class="text-danger">PED</a>
            </li>
            <li class="breadcrumb-item active">
              <a>Cronograma</a>
            </li>
            
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php 
            $num = $fila['id'];
            echo form_open_multipart("menu/ped/cronograma/".$num); ?>  

          <input type="hidden" name="idproyecto" value="<?php echo $num;?>">
          <div class="form-group has-success">
          <alinieado class="row">

            <div class="col-12">
              <div class="form-group">
                <h4>Cronograma</h4><hr>
                <label for="Descripcion">Actividades previstas del proyecto:</label>                
                <textarea class="form-control" id="cronogramaProyecto" rows="3" name="cronogramaProyecto">
                  <?php if($fila['cronograma-proyecto'] == ""){
                    echo set_value('cronogramaProyecto');
                  }else{
                    echo $fila['cronograma-proyecto'];
                  }?></textarea>
                <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('cronogramaProyecto'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">                
                <label for="Descripcion">Actividades previstas de los estudiantes:</label>                
                <textarea class="form-control" id="cronogramaEstudiantes" rows="3" name="cronogramaEstudiantes">
                  <?php if($fila['cronograma-estudiantes'] == ""){
                    echo set_value('cronogramaEstudiantes');
                  }else{
                    echo $fila['cronograma-estudiantes'];
                  }?>                    
                  </textarea>
                <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('cronogramaEstudiantes'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">                
                <label for="Descripcion">Periodo de realización:</label>                
                <textarea class="form-control" id="periodo" rows="3" name="periodo">
                  <?php if($fila['periodo'] == ""){
                    echo set_value('periodo');
                  }else{
                    echo $fila['periodo'];
                  }?>                    
                  </textarea>
                <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('periodo'); ?></small>
              </div>
            </div>       


          <div class="col-12">
              <button type="submit" class="btn btn-warning" name="envio" value="envio">Siguiente <i class="fa fa-angle-double-right" aria-hidden="true"></i></button>          
              <button type="submit" class="btn btn-secondary" name="borrador" value="borrador" class="btn btn-secondary"><i class="fa fa-cloud"></i>  Guardar y salir</button>
          </div>


        </alinieado>
                  <?php }} ?>

                </span>
              </span>
            </span>
          </span>
        </div>
      </div>
    </div>
        </div>
  </form>
          </div>
        </div>
          </conteiner>
        