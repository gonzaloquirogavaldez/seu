</main>
<div class="bg-white col-12 pl-4 pt-4">
	<nav aria-label="breadcrumb">
	  <ol class="breadcrumb mt-2 mt-lg-4">
	    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-danger">Inicio</a></li>	   
	    <li class="breadcrumb-item active" aria-current="page">Contacto</li>	    
	  </ol>
	</nav>
	<h4>Realizanos tu consulta:</h4><hr>
	<?php echo form_open("menu/contacto"); ?>
<div class="row">
	<div class="col-md-6 col-sm-12">

        <div class="form-group has-success">
        	<div class="form-group">
	            <label for="Nombre">Nombre Completo:*</label>
	            <input type="text" class="form-control" id="nombre" name ="nombre" placeholder="Nombre Completo">
	            <small id="nombreProyectoAyuda" class="form-text text-danger"><?php echo form_error('nombre'); ?></small>
	        </div>

	        <div class="form-group">
	            <label for="CorreoCon">Correo electrónico:*</label>
	            <input type="text" class="form-control" id="correoCon" name ="correoCon" placeholder="Correo electrónico">
	            <small id="correoAyuda" class="form-text text-danger"><?php echo form_error('correoCon'); ?></small>
	        </div>

	        <div class="form-group">
	            <label for="Telefono">Teléfono:*</label>
	            <input type="text" class="form-control" id="telefono" name ="telefono" placeholder="Teléfono">
	            <small id="telefonoAyuda" class="form-text text-danger"><?php echo form_error('telefono'); ?></small>
	        </div>
	    </div>
	</div>
	<div class="col-md-6 col-sm-12">
		<div class="form-group has-success">
	        <div class="form-group">
	            <label for="Tipo">Tipo de consulta:</label>
	            <select class="form-control" id="tipo" name="tipo">
	            	<option>Consulta general</option>
	            	<option>Gestión de usuario</option>
	            	<option>Gestión estrategia formativa</option>
	            	<option>Centro cultural</option>
	            	<option>Becas</option>
	            </select>	            
          	</div>

          	<div class="form-group">
	            <label for="Descripción">Descripción:</label>
	            <textarea class="form-control" id="Descripción" rows="5" name="descripcion"></textarea>
	            <small id="descripcionAyuda" class="form-text text-danger"><?php// echo form_error('objetivos'); ?></small>
          	</div>		
		</div>			
	</div>
</div>
<div class="g-recaptcha" data-sitekey="6LcTTfUZAAAAANBEjKgZtV8mzy4Cm2uyFu2y_6PT"></div> <br>
	<p><button type="submit" class="btn btn-danger btn-sig" name="envio" value="envio">Enviar consulta</button></p>
	<small>Al momento de enviar el formulario un asesor de la secretaría se pondrá en contacto con usted.</small> <br>
</form>
</div>

