      <div id="content-wrapper">

        <div class="container-fluid">
          <!-- Breadcrumbs-->
          <?php if (isset($dataBase)) {
                  foreach($dataBase as $fila){  ?> 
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
              <a>Análisis</a>
            </li>
            
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php 
            $num = $fila['id'];
            echo form_open_multipart("menu/ped/analisis/".$num); ?>  

          <input type="hidden" name="idproyecto" value="<?php echo $num;?>">
          <div class="form-group has-success">
          <alinieado class="row">             

            <div class="col-12">
              <h4>Análisis</h4><hr>
              <div class="form-group">
                <label for="Descripcion">¿Qué estrategias o modalidades de supervisión se proveen?:</label>                
                <textarea class="form-control" id="estrategiasSupervision" rows="3" name="estrategiasSupervision">
                  <?php if($fila['estrategiasSupervision'] == ""){
                    echo set_value('estrategiasSupervision');
                  }else{
                    echo $fila['estrategiasSupervision'];
                  }?></textarea>
                <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('estrategiasSupervision'); ?></small>
              </div>

              <div class="form-group">
                <label for="Descripcion">¿De qué manera se evaluará el aprendizaje de los estudiantes que participen?¿Con qué criterios e instrumentos?:</label>                
                <textarea class="form-control" id="evaluacionAprendizaje" rows="3" name="evaluacionAprendizaje">
                  <?php if($fila['evaluacionAprendizaje'] == ""){
                    echo set_value('evaluacionAprendizaje');
                  }else{
                    echo $fila['evaluacionAprendizaje'];
                  }?></textarea>
                <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('evaluacionAprendizaje'); ?></small>
              </div>

              <div class="form-group">
                <label for="Descripcion">¿Cómo se evaluará el resultado de la puesta en marcha de la propuesta?:</label>                
                <textarea class="form-control" id="evaluacionResultado" rows="3" name="evaluacionResultado">
                  <?php if($fila['evaluacionResultado'] == ""){
                    echo set_value('evaluacionResultado');
                  }else{
                    echo $fila['evaluacionResultado'];
                  }?></textarea>
                <small id="duracionAyuda" class="form-text text-danger"><?php echo form_error('evaluacionResultado'); ?></small>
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
