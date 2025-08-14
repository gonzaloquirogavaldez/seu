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
              <a>Problema</a>
            </li>
            
          </ol>

          <!-- Page Content -->        
           
          <div class="col-md-12">
            <?php 
            $num = $fila['id'];
            echo form_open_multipart("menu/ped/problema/".$num); ?>  

          <input type="hidden" name="idproyecto" value="<?php echo $num;?>">
          <div class="form-group has-success">
          <alinieado class="row">                   

            <div class="col-12">
              <h4>Problema</h4><hr>
              <div class="form-group">
                <label for="Descripcion">Problemática que se abordará en el territorio.                                                                  
                </label>                
                <textarea class="form-control" id="problematica" rows="3" name="problematica">
                  <?php if($fila['problematica'] == ""){
                    echo set_value('problematica');
                  }else{
                    echo $fila['problematica'];
                  }?>
                </textarea>
                <small class="form-text text-danger"><?php echo form_error('problematica'); ?></small>
              </div>
            </div>            

            <div class="col-12">
              <div class="form-group">
                <label for="Descripcion">Justificación:</label>                
                <textarea class="form-control" id="justificacion" rows="3" name="justificacion">
                  <?php if($fila['justificacion'] == ""){
                    echo set_value('justificacion');
                  }else{
                    echo $fila['justificacion'];
                  }?>                    
                </textarea>
                <small class="form-text text-danger"><?php echo form_error('justificacion'); ?></small>
              </div>
            </div>           

            <div class="col-12">
              <div class="form-group">
                <label for="Descripcion">Situación que da origen a la propuesta:</label>                
                <textarea class="form-control" id="origen" rows="3" name="origen">
                  <?php if($fila['origen'] == ""){
                    echo set_value('origen');
                  }else{
                    echo $fila['origen'];
                  }?>                    
                </textarea>
                <small class="form-text text-danger"><?php echo form_error('origen'); ?></small>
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
