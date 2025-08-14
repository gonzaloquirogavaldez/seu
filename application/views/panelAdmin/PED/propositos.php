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
              <a>Politicas públicas y ODS</a>
            </li>
            
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php 
            $num = $fila['id'];
            echo form_open_multipart("menu/ped/propositos/".$num); ?>  

          <input type="hidden" name="idproyecto" value="<?php echo $num;?>">
          <div class="form-group has-success">
          <alinieado class="row">
             
            <div class="col-12">
              <h4>Propósitos de la propuesta</h4><hr>
              <div class="form-group">
                <label for="Descripcion">¿Qué se espera que aporte la Universidad a la comunidad con relación a esa situación?:</label>                
                <textarea class="form-control" id="aporteUniversidad" rows="3" name="aporteUniversidad">
                  <?php if($fila['aporteUniversidad'] == ""){
                    echo set_value('aporteUniversidad');
                  }else{
                    echo $fila['aporteUniversidad'];
                  }?>                    
                  </textarea>
                <small id="aporteUniversidadAyuda" class="form-text text-danger"><?php echo form_error('aporteUniversidad'); ?></small>
              </div>
            </div>

            <div class="col-12">
              <div class="form-group">
                <label for="Descripcion">¿Qué objetivos de aprendizaje contempla la propuesta con relación a los estudiantes?:</label>                
                <textarea class="form-control" id="objetivoAprendizaje" rows="3" name="objetivoAprendizaje">
                  <?php if($fila['objetivoAprendizaje'] == ""){
                    echo set_value('objetivoAprendizaje');
                  }else{
                    echo $fila['objetivoAprendizaje'];
                  }?>
                    
                  </textarea>
                <small id="objetivoAprendizajeAyuda" class="form-text text-danger"><?php echo form_error('objetivoAprendizaje'); ?></small>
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
