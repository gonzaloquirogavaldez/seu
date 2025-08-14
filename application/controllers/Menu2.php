<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu extends CI_Controller{

	public function index(){
			
		$this->load->view('header_view');		
		$data=array();
			if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}

		$this->load->view('main_view',$data);
		$this->load->view('footer_view');

	}
	
	public function administrador( $offset=0){
		if (set_value('envio')=='envio') {
			$this->form_validation->set_rules('correo', 'correo','trim|required');
		 	$this->form_validation->set_rules('pass', 'pass','trim|required');
		 	if($this->form_validation->run()==FALSE){
		 		
		 	}else{
		 		$this->load->helper('cookie');
		 		if (!empty($this->input->post('recordar'))) {
		 			$cookie = array(
                        'name'   => 'Seu',
                        'value'  => $this->input->post('correo'),                                                  
                        'expire' => '30000',
                        'domain' => 'http://seu.unsl.edu.ar/',                                                                               
                        'secure' => TRUE
                        );
               $this->input->set_cookie($cookie);
		 		}
		 		$id=array('nombre', set_value('correo'));
		 		$row = $this->modelos->get('usuario',$id);		 		
		 		if ($row){
		 			if(password_verify(set_value('pass'), $row[0]['clave'])){		 							 			
			 				$this->session->set_userdata('usuario',$row[0]['id']);
			 				$this->session->set_userdata('user',$row[0]['rol']);
			 				$this->session->set_userdata('nombre',$row[0]['nombre']);
			 				$this->session->set_userdata('acceso', 'admin');
			 							 			
			 		}else {			 			
			 			?>
			 			<script>alert('Contraseña incorrecta')</script>	<?php
			 		}
			 	}else {
			 		
			 			?>
			 			<script>alert('Correo inexistente')</script>	<?php
			 	}
		 	}	
		}
		if ($this->session->userdata('user') == 'admin') {
						
 			$this->load->view('head');		
			//$data=array('reclamos'=>'');
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('administrador');
			$this->load->view('footer');	

		}elseif($this->session->userdata('user') == 'usuario'){
			$this->load->view('head');					
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('administrador');
			$this->load->view('footer');
		}elseif($this->session->userdata('user') == 'prensa'){
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			$this->load->library('pagination');
			$config['base_url'] = base_url().'index.php/menu/noticiasAdmin';
			$config['total_rows'] = $this->modelos->contador();
			$config['per_page'] = 8;

			$this->pagination->initialize($config);	

			if($dataBase=$this->modelos->mostrar2('noticia',$config['per_page'], $offset)){
				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/noticias', $data);
			$this->load->view('footer');		
		}else{
			$this->load->view('header_view');	
		$data=array();
			if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
		$this->load->view('main_view',$data);
		$this->load->view('footer_view');
		
			}//$this->load->view('footer');	
	
	}
	public function estrategiasFormativas($view = 'estrategiasFormativas'){
		$this->load->view('header_view');		
		$data=array();
		if ($view == 'cursosytalleres') {
			if($dataBase2=$this->modelos->mostrar('curso')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			if($dataBase=$this->modelos->mostrar('taller')){				
				$data= $data + array('dataBase'=>$dataBase);
			}else{
				$data= $data + array('dataBase'=>'');
			}			
			$this->load->view('estrategiasFormativas/cursosytalleres',$data);
			$this->load->view('footer_view');
		}
		elseif($view == 'estrategiasFormativas'){
			$this->load->view('estrategiasFormativas/estrategiasFormativas');
			$this->load->view('footer_view');
					}
		elseif($view == 'programasDeCapacitacionDeExtension'){
			$this->load->view('estrategiasFormativas/programasDeCapacitacionDeExtension');
			$this->load->view('footer_view');
					}
		elseif($view == 'DiplomaturasDeExtension'){
			$this->load->view('estrategiasFormativas/DiplomaturasDeExtension');
			$this->load->view('footer_view');
					}
		elseif($view == 'resoluciondecursos'){
			if($dataBase2=$this->modelos->mostrar('curso')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$this->load->view('estrategiasFormativas/cursosytalleres2',$data);
			$this->load->view('footer_view');
					}		
	}
	public function convocatoriasPrincipal(){
		$this->load->view('header_view');
		$data=array();		
			if($dataBase2=$this->modelos->mostrar('convocatoria')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}						
			$this->load->view('estrategiasFormativas/convocatorias',$data);
			$this->load->view('footer_view');				
	}

	public function extension(){
		$this->load->view('header_view');		
		$this->load->view('proyectos/extensionUniversitaria');
		$this->load->view('footer_view');	
	}
	public function becas(){
		$this->load->view('header_view');		
		$this->load->view('becas');
		$this->load->view('footer_view');	
	}
	public function premios(){
		$this->load->view('header_view');		
		$this->load->view('premios');
		$this->load->view('footer_view');	
	}

	public function programasSPU(){
		$this->load->view('header_view');		
		$this->load->view('proyectos/programasSPU');
		$this->load->view('footer_view');	
	}
	
	public function rendicionDeSubsidios(){
		$this->load->view('header_view');		
		$this->load->view('proyectos/rendicionDeSubsidios');
		$this->load->view('footer_view');	
	}
	public function gestionCultural(){
		$this->load->view('header_view');		
		$this->load->view('centroCultural/gestionCultural');
		$this->load->view('footer_view');		
	}

	public function proyectos($view){
		$this->load->view('header_view');
		$clasificacion=array('clasificacion'=>$view);
		if($dataBase=$this->modelos->filtrarProyecto('proyecto',$clasificacion)){				
				$data=array('dataBase'=>$dataBase, 'clasificacion' =>$clasificacion);
			}else {
				$data=array('dataBase'=>'', 'clasificacion' =>$clasificacion);
			}

		if ($view == 'catalogodeProyectos') {
				$this->load->view('proyectos/proyectosPrincipal');
				$this->load->view('footer_view');
		}elseif ($view == 'PEIS') {
				$tipo=array('tipo'=>$view);
				if($dataBase=$this->modelos->filtrarProyecto('proyecto',$tipo)){
					
					$data=array('dataBase'=>$dataBase, 'tipo' =>$view);
				}else {
					$data=array('dataBase'=>'', 'tipo' =>$view);
				}
				$this->load->view('proyectos/PEIS');
				$this->load->view('proyectos/catalogodeProyectos',$data);
				$this->load->view('footer_view');
		}elseif ($view == 'PEII') {
				$tipo=array('tipo'=>$view);
				if($dataBase=$this->modelos->filtrarProyecto('proyecto',$tipo)){					
					$data=array('dataBase'=>$dataBase, 'tipo' =>$view);
				}else {
					$data=array('dataBase'=>'', 'tipo' =>$view);
				}
				$this->load->view('proyectos/PEII');
				$this->load->view('proyectos/catalogodeProyectos',$data);
				$this->load->view('footer_view');
		}elseif ($view == 'PED') {
				$tipo=array('tipo'=>$view);
				if($dataBase=$this->modelos->filtrarProyecto('proyecto',$tipo)){					
					$data=array('dataBase'=>$dataBase, 'tipo' =>$view);
				}else {
					$data=array('dataBase'=>'', 'tipo' =>$view);
				}
				$this->load->view('proyectos/PED');
				$this->load->view('proyectos/catalogodeProyectos',$data);
				$this->load->view('footer_view');
		}elseif ($view == 'proyectosAnteriores') {
				$this->load->view('proyectos/proyectosAnteriores');
				$this->load->view('footer_view');
		}elseif ($view == 'sitiosDeInteres') {
				$this->load->view('proyectos/SitiosDeInteres');
				$this->load->view('footer_view');
		}elseif ($view == 'educacion') {
				$this->load->view('proyectos/sangria');
				$this->load->view('proyectos/catalogodeProyectos',$data);
				$this->load->view('footer_view');
		}elseif ($view == 'habitat') {
				$this->load->view('proyectos/sangria');
				$this->load->view('proyectos/catalogodeProyectos',$data);
				$this->load->view('footer_view');
		}elseif ($view == 'salud') {
				$this->load->view('proyectos/sangria');
				$this->load->view('proyectos/catalogodeProyectos',$data);
				$this->load->view('footer_view');
		}elseif ($view == 'derechosHumanos') {
				$this->load->view('proyectos/sangria');
				$this->load->view('proyectos/catalogodeProyectos',$data);
				$this->load->view('footer_view');
		}elseif ($view == 'sistemaProductivo') {
				$this->load->view('proyectos/sangria');
				$this->load->view('proyectos/catalogodeProyectos',$data);
				$this->load->view('footer_view');
		}elseif ($view == 'sistemaSocialySolidario') {
				$this->load->view('proyectos/sangria');
				$this->load->view('proyectos/catalogodeProyectos',$data);
				$this->load->view('footer_view');
		}elseif ($view == 'genero') {
				$this->load->view('proyectos/sangria');
				$this->load->view('proyectos/catalogodeProyectos',$data);
				$this->load->view('footer_view');
		}elseif ($view == 'ambiente') {
				$this->load->view('proyectos/sangria');
				$this->load->view('proyectos/catalogodeProyectos',$data);
				$this->load->view('footer_view');
		}elseif ($view == 'energiasRenovables') {
				$this->load->view('proyectos/sangria');
				$this->load->view('proyectos/catalogodeProyectos',$data);
				$this->load->view('footer_view');
		}

		else{
			$this->load->view('proyectos/proyectosPrincipal');
			$this->load->view('footer_view');
					}			
		
	}

	public function noticias($categoria, $offset=0){
			$this->load->view('header_view');			
			$this->load->library('pagination');
			$config['base_url'] = base_url().'index.php/menu/noticias/principal';
			$config['total_rows'] = $this->modelos->contador();
			$config['per_page'] = 8;
			$this->pagination->initialize($config);			

			switch ($categoria) {
				case 'principal':
					if($dataBase=$this->modelos->mostrarPublicada('noticia',$config['per_page'], $offset)){				
						$data=array('dataBase'=>$dataBase);
						//$config['data'] = array('dataBase'=>$dataBase);
					}else{
						$data=array('dataBase'=>'');
						//$config[$data] = array('dataBase'=>'');
					}									
					$this->load->view('noticias/noticiasPrincipal',$data);					
					$this->load->view('footer_view');	
					break;
				case 'Institucional':					
					if($dataBase=$this->modelos->filtarCategoria($categoria)){
						$data=array('dataBase'=>$dataBase);
					}else{
						$data=array('dataBase'=>'');
					}				
					$this->load->view('noticias/noticiasPrincipal',$data);
					$this->load->view('footer_view');	
					break;				
				case 'Interés':					
					if($dataBase=$this->modelos->filtarCategoria($categoria)){
						$data=array('dataBase'=>$dataBase);
					}else{
						$data=array('dataBase'=>'');
					}				
					$this->load->view('noticias/noticiasPrincipal',$data);
					$this->load->view('footer_view');	
					break;				
				default:
					if($dataBase=$this->modelos->filtarCategoria($categoria)){				
						$data=array('dataBase'=>$dataBase);
					}else{
						$data=array('dataBase'=>'');
					}				
					$this->load->view('noticias/noticiasPrincipal',$data);
					$this->load->view('footer_view');	
					break;				
			}			
	}

	public function noticia($objeto){
		$this->load->view('header_view');

			$objetoFinal[0]='id';
			$objetoFinal[1]=$objeto;
			if($dataBase=$this->modelos->get('noticia', $objetoFinal)){				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			$this->load->view('noticias/noticia',$data);
			$this->load->view('footer_view');
				
	}

	public function contacto(){		
		if (set_value('envio')=='envio') {								 	
		 	$this->form_validation->set_rules('nombre', 'Nombre','trim|required');
		 	$this->form_validation->set_rules('correoCon', 'Correo','trim|required|valid_email');
		 	$this->form_validation->set_rules('telefono', 'Telefono','trim|required');	

		 	if ($this->form_validation->run() == TRUE) {
		 		$fecha = date('d/m/Y');
		 		$datacontacto = array(
        			'nombre' => $this->input->post('nombre'),
        			'descripcion' => $this->input->post('descripcion'),                    
                    'correo' => $this->input->post('correoCon'),
                    'telefono' => $this->input->post('telefono'),
                    'tipo' => $this->input->post('tipo'),
                    'fecha' => $fecha,                
        		); 
        		#inserción en base       		
				$this->modelos->insertar("contacto", $datacontacto);

				$this->load->library('email');
				$nombre= $datacontacto['nombre'];
				$descripcion= $datacontacto['descripcion'];
				$correo = $datacontacto['correo'];
				$telefono = $datacontacto['telefono'];
				$tipo = $datacontacto['tipo'];
				$fecha = $datacontacto['fecha'];

				// Create the email and send the message
				$this->email->to('webseu20@unsl.edu.ar');
				$this->email->subject("Contacto desde formulario web:  $nombre | $tipo");
				$this->email->message("Este es un correo recibido desde la Web de seu.unsl.edu.ar.\n\n"."Detalles:\n\nNombre: $nombre\n\nCorreo: $correo\n\Teléfono: $telefono\n\nMensaje:\n$descripcion\n\nFecha: $fecha\n\nTipo de consulta: $tipo");
				$this->email->from('webseu20@unsl.edu.ar', 'SEU Unsl');				
				$this->email->send();				
				
				?><script>alert('Su consulta se envió satisfactoriamente, en breve un asesor se pondrá en conacto con usted.')</script><?php 
			}
			$this->load->view('header_view');
			$this->load->view('institucionales/contacto');
			$this->load->view('footer_view');	
		}else{
		$this->load->view('header_view');
		$this->load->view('institucionales/contacto');
		$this->load->view('footer_view');	
		}	
	}

	/*---------------------- Interfaz del administrador -----------------------------*/
	public function mensajes($offset=0){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);
	//Carga de modula de paginación
			$this->load->library('pagination');
			$config['base_url'] = base_url().'index.php/menu/mensajes';
			$config['total_rows'] = $this->modelos->contador();
			$config['per_page'] = 10;
			$this->pagination->initialize($config);
			if($dataMensajes=$this->modelos->mostrar2('contacto',$config['per_page'],$offset)){
				
				$data=array('dataMensajes'=>$dataMensajes);
			}else {
				$data=array('dataMensajes'=>'');
			}			
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/mensajes', $data);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
			if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
		$this->load->view('main_view',$data);
		$this->load->view('footer_view');
		}
	}

	public function clasificacion($tipo){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);
			$clasificacion=array('clasificacion'=>$tipo);

			if($dataBase=$this->modelos->filtrar('proyecto',$clasificacion)){
				
				$data=array('dataBase'=>$dataBase, 'tipo' =>$tipo);
			}else {
				$data=array('dataBase'=>'', 'tipo' =>$tipo);
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/clasificacion', $data);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}

	public function busqueda(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			$nombre = $this->input->get('busqueda');
						

				if($dataBase=$this->modelos->busqueda('proyecto',$nombre)){
					
					$data=array('dataBase'=>$dataBase, 'nombre' =>$nombre);
				}else {
					$data=array('dataBase'=>'', 'nombre' =>'No se encontraron coincidencias de búsqueda');
				}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/busqueda', $data);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}
	public function busquedaNoticia(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			$nombre = $this->input->get('busqueda');
			

			if($dataBase=$this->modelos->busquedaNoticia('noticia',$nombre)){
				
				$data=array('dataBase'=>$dataBase, 'nombre' =>$nombre);
			}else {
				$data=array('dataBase'=>'', 'nombre' =>'No se encontraron coincidencias de búsqueda');
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/busquedaNoticia', $data);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}

	public function proyectosAdmin(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
						$id[0]='id';
						$id[1]=$idusuario;
						$resultadoCon=$this->modelos->get('usuario',$id);
							$dataCon=array('usuario'=>$resultadoCon);

			if($this->session->userdata('user') == 'usuario'){
				$iduser[0]='idusuario';
				$iduser[1]=$idusuario;
				if($dataBase=$this->modelos->get('proyecto',$iduser)){
					
					$data=array('dataBase'=>$dataBase);
				}else {
					$data=array('dataBase'=>'');
				}
			}else{
				if($dataBase=$this->modelos->mostrar('proyecto')){
					
					$data=array('dataBase'=>$dataBase);
				}else {
					$data=array('dataBase'=>'');
				}				
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/proyectos', $data);
			$this->load->view('footer');	
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}

	public function nuevoProyecto(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			if (set_value('envio')=='envio') {							 					
			 	$this->form_validation->set_rules('nombreProyecto', 'Nombre del proyecto','trim|required|is_unique[proyecto.nombre]');
			 	

			 	$this->form_validation->set_rules('director', 'Nombre del director','trim|required');
			 	$this->form_validation->set_rules('unidadAcademica', 'Unidad académica','trim|required');
			 	$this->form_validation->set_rules('contacto', 'Contacto','trim|required');
			 	$this->form_validation->set_rules('locacion', 'Locacion','trim|required');
			 	$this->form_validation->set_rules('participantes', 'Participantes','trim');
			 	$this->form_validation->set_rules('duracion', 'Duración','trim|required');
			 	$this->form_validation->set_rules('financiamiento', 'Financiamiento','trim');
			 	$this->form_validation->set_rules('descripcion', 'Descripcion','trim');
			 	$this->form_validation->set_rules('tipo', 'Tipo de proyecto','trim|required');
			 	$this->form_validation->set_rules('clasificacion', 'Clasificación del proyecto','trim');			 	

			 	if ($this->form_validation->run() == TRUE) {

			 		$config['upload_path']          = "./application/assets/bd/proyecto/";
	                $config['allowed_types']        = "pdf|jpg|jpeg|doc|docx";
	                $config['max_size']             = 3000;
                	$config['max_width']            = 4000;
                	$config['max_height']           = 4000;	                
                	$this->load->library('upload', $config);

 		            if ( ! $this->upload->do_upload('adjunto')){
                        $error = array('error' => $this->upload->display_errors());
                        $this->load->view('footer', $error);
                    }else{
			 			$dataProyecto = array(
	        			'nombre' => mb_strtoupper($this->input->post('nombreProyecto')),
	        			'director' => $this->input->post('director'),                    	                    
	                    'unidadAcademica' => $this->input->post('unidadAcademica'),
	                    'contacto' => $this->input->post('contacto'),
	                    'adjunto' => $this->upload->data('file_name'),	                    
	                    'locacion' => $this->input->post('locacion'),
	                    'participantes' => $this->input->post('participantes'),
	                    'duracion' => $this->input->post('duracion'),
	                    'financiamiento' => $this->input->post('financiamiento'),
	                    'descripcion' => $this->input->post('descripcion'),
	                    'tipo' => $this->input->post('tipo'),
	                    'clasificacion' => $this->input->post('clasificacion'),
	                    'estado' => 'Pendiente a revisión',
	                    'idUsuario' => $this->input->post('idper'),
	        			);

						$this->modelos->insertar("proyecto", $dataProyecto);?><script type="text/javascript">
								alert("Proyecto creado exitosamente");
        						window.location.href="proyectosAdmin"	</script><?php
						/*?><script type="text/javascript">$('#logoutModal').modal('show');</script><?php*/
			 		}
			 							
				}
			}

			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearProyecto', $dataCon);
			$this->load->view('footer');
		}else{			
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}

	public function resolucionesCursos(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			if($dataBase=$this->modelos->mostrar('curso')){
				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/resCursos', $data);
			$this->load->view('footer');
		}else{			
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}
	public function nuevoResCurso(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);
						
			if (set_value('envio')=='envio') {							 	
			 	$this->form_validation->set_rules('nombreCurso', 'Nombre del Curso','trim|required');
			 	$this->form_validation->set_rules('resolucion', 'Enlance de la resolución','trim|required');
			 	$this->form_validation->set_rules('descripcion', 'Descripción','trim|required');
			 	$this->form_validation->set_rules('contacto', 'Contacto','trim|required');
			 	$this->form_validation->set_rules('adjunto', 'Archivo adjunto','trim');
			 	if ($this->form_validation->run() == TRUE) {
			 		
				 	//configuracion del upload	
				 	$config['upload_path']          = "./application/assets/bd/resCurso/";
	                $config['allowed_types']        = "gif|jpg|png|jpeg";
	                $config['max_size']             = 3000;
                	$config['max_width']            = 4000;
                	$config['max_height']           = 4000;	                
                	$this->load->library('upload', $config);

 		            if ( ! $this->upload->do_upload('adjunto')){
                        $error = array('error' => $this->upload->display_errors());
                        $this->load->view('footer', $error);
                    }else{
                    	$dataResCurso = array(
	        			'nombre' => $this->input->post('nombreCurso'),	        			
	        			'descripcion' => $this->input->post('descripcion'),
	        			'resolucion' => $this->input->post('resolucion'),                    
	                    'contacto' => $this->input->post('contacto'),
	                    'adjunto' => $this->upload->data('file_name'),                                 
	        			);                        
                        $this->modelos->insertar("curso", $dataResCurso);?><script type="text/javascript">
								alert("Resolución de curso creado exitosamente");
        						window.location.href="ResolucionesCursos"	</script><?php
                	}
            	}
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearResCurso', $dataCon);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}

	public function elencos(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			if($dataElencos=$this->modelos->mostrar('elenco')){
				
				$data=array('dataElencos'=>$dataElencos);
			}else {
				$data=array('dataElencos'=>'');
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/elencos', $data,array('error' => ' ' )); //sacar error si no funca
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}

	public function nuevoElenco(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			if (set_value('envio')=='envio') {							 	
			 	$this->form_validation->set_rules('nombreElenco', 'Nombre del Elenco','trim|required');
			 	$this->form_validation->set_rules('descripcion', 'Correo Electónico','trim|required');
			 	$this->form_validation->set_rules('contacto', 'Contacto','trim|required');
			 	$this->form_validation->set_rules('adjunto', 'Archivo adjunto','trim');
			 	if ($this->form_validation->run() == TRUE) {
			 		
				 	//configuracion del upload	
				 	$config['upload_path']          = "./application/assets/bd/elenco/";
	                $config['allowed_types']        = "gif|jpg|png|jpeg";
	                $config['max_size']             = 3000;
                	$config['max_width']            = 4000;
                	$config['max_height']           = 4000;	                
                	$this->load->library('upload', $config);

 		            if ( ! $this->upload->do_upload('adjunto')){
                        $error = array('error' => $this->upload->display_errors());
                        $this->load->view('footer', $error);
                    }else{
                    	$dataElenco = array(
	        			'nombre' => $this->input->post('nombreElenco'),
	        			'descripcion' => $this->input->post('descripcion'),                    
	                    'contacto' => $this->input->post('contacto'),
	                    'adjunto' => $this->upload->data('file_name'),                                 
	        			);                        
                        $this->modelos->insertar("elenco", $dataElenco);?><script type="text/javascript">
								alert("Elenco creado exitosamente");
        						window.location.href="../../elencos"	</script><?php
                	}
            	}
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearElenco', $dataCon);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}

	public function cursoTaller(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			if($dataBase=$this->modelos->mostrar('taller')){
				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/talleres', $data);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}

	public function mostrarObjeto($tabla, $objeto){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idUser=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idUser;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			$objetoFinal[0]='id';
			$objetoFinal[1]=$objeto;
			if($dataBase=$this->modelos->get($tabla, $objetoFinal)){
				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			switch ($tabla) {
				case 'proyecto':
					$objetoSecundario[0] = 'id';
					$objetoSecundario[1] = $dataBase[0]['idusuario'];
					if($dataBaseUser=$this->modelos->get('usuario', $objetoSecundario)){
						$data = $data + array('dataBaseUser'=>$dataBaseUser);
					}else{
						$data = $data + array('dataBaseUser'=>'');
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/proyecto', $data);
					$this->load->view('footer');
					break;
				case 'curso':
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/resCurso', $data);
					$this->load->view('footer');
					break;
				case 'taller':
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/mostrarObjeto', $data);
					$this->load->view('footer');
					break;
				case 'contacto':
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/mensaje', $data);
					$this->load->view('footer');
					break;
				case 'convocatoria':
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/convocatoria', $data);
					$this->load->view('footer');
					break;
				case 'elenco':					
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/elenco', $data);
					$this->load->view('footer');
					break;
				case 'noticia':
					$objetoSecundario[0] = 'id';
					$objetoSecundario[1] = $dataBase[0]['idusuario'];
					if($dataBaseUser=$this->modelos->get('usuario', $objetoSecundario)){
						$data = $data + array('dataBaseUser'=>$dataBaseUser);
					}else{
						$data = $data + array('dataBaseUser'=>'');
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/noticia', $data);
					$this->load->view('footer');
					break;
				default:
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/mostrarObjeto', $data);
					$this->load->view('footer');
					break;
			}
			
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}

	public function modificar($tabla, $objeto){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$iduser=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$iduser;
					$resultadoCon=$this->modelos->get('usuario',$id);
					$dataCon=array('usuario'=>$resultadoCon);

			$objetoFinal[0]='id';
			$objetoFinal[1]=$objeto;
			if($dataBase=$this->modelos->get($tabla, $objetoFinal)){				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			 switch ($tabla) {
				case 'proyecto':		
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('nombreProyecto', 'Nombre del proyecto','trim|required');			 	
					 	$this->form_validation->set_rules('director', 'Nombre del director','trim|required');
					 	$this->form_validation->set_rules('unidadAcademica', 'Unidad académica','trim|required');
					 	$this->form_validation->set_rules('contacto', 'Contacto','trim|required');
					 	$this->form_validation->set_rules('locacion', 'Locacion','trim|required');
					 	$this->form_validation->set_rules('participantes', 'Participantes','trim');
					 	$this->form_validation->set_rules('duracion', 'Duración','trim|required');
					 	$this->form_validation->set_rules('financiamiento', 'Financiamiento','trim');
					 	$this->form_validation->set_rules('descripcion', 'Descripcion','trim');
					 	$this->form_validation->set_rules('tipo', 'Tipo de proyecto','trim|required');
					 	$this->form_validation->set_rules('clasificacion', 'Clasificación del proyecto','trim');			 	

					 	if ($this->form_validation->run() == TRUE) {

					 		/*$config['upload_path']          = "./application/assets/bd/proyecto/";
			                $config['allowed_types']        = "pdf|jpg|png|jpeg";
			                $config['max_size']             = 3000;
		                	$config['max_width']            = 4000;
		                	$config['max_height']           = 25000;	                
		                	$this->load->library('upload', $config);

		 		            if ( ! $this->upload->do_upload('adjunto')){
		                        $error = array('error' => $this->upload->display_errors());
		                        $this->load->view('footer', $error);
		                    }else{*/
					 			$data = array(
			        			'nombre' => mb_strtoupper($this->input->post('nombreProyecto')),
			        			'director' => $this->input->post('director'),                    	                    
			                    'unidadAcademica' => $this->input->post('unidadAcademica'),
			                    'contacto' => $this->input->post('contacto'),
			                    #'adjunto' => $this->upload->data('file_name'),	                    
			                    'locacion' => $this->input->post('locacion'),
			                    'participantes' => $this->input->post('participantes'),
			                    'duracion' => $this->input->post('duracion'),
			                    'financiamiento' => $this->input->post('financiamiento'),
			                    'descripcion' => $this->input->post('descripcion'),
			                    'tipo' => $this->input->post('tipo'),
			                    'clasificacion' => $this->input->post('clasificacion'),                    
			        			);
					 			$idMod=$this->input->post('idproyecto');
								$this->modelos->update("proyecto", $idMod, $data);?><script type="text/javascript">
								alert("Proyecto modificado exitosamente");
        						window.location.href="../../proyectosAdmin"	</script><?php
					 		#}					 							
						}
					}			
				
				$this->load->view('panelAdmin/sidebar');
				$this->load->view('panelAdmin/Objeto/proyectoModificar', $data);
				$this->load->view('footer');
				break;

				case 'noticia':
							if (set_value('envio')=='envio') {							 	
							 	$this->form_validation->set_rules('titulo', 'Título de la noticia','trim|required');
							 	$this->form_validation->set_rules('categoria', 'Categoría','trim|required');
							 	$this->form_validation->set_rules('descripcion', 'Descripción','trim|required');			 	
							 	$this->form_validation->set_rules('destacado', 'Destacado','trim|required');
							 	#$this->form_validation->set_rules('adjunto', 'Archivo adjunto','trim');

							 	if ($this->form_validation->run() == TRUE) {							 		
								 	//configuracion del upload	
								 	/*$config['upload_path']          = "./application/assets/bd/noticia/";
					                $config['allowed_types']        = "jpg|png|jpeg";
					                $config['max_size']             = 3000;
				                	$config['max_width']            = 4000;
				                	$config['max_height']           = 4000;	                
				                	$this->load->library('upload', $config);

				                	

				 		            if ( ! $this->upload->do_upload('adjunto')){
				                        $error = array('error' => $this->upload->display_errors());
				                        $this->load->view('footer', $error);
				                    }else{*/
				                    	$data = array(
					        			'titulo' => $this->input->post('titulo'),	        			
					        			'descripcion' => $this->input->post('descripcion'),
					        			'categoria' => $this->input->post('categoria'),
					        			'destacado' => $this->input->post('destacado'),
					        			'estado' => $this->input->post('estado'),							        			
					        			//'adjunto' => $this->upload->data('file_name'),                    
					                    #'miniatura' => $this->upload->data('file_name'),
					                    'idusuario' => $this->input->post('idUsuario'),
					                                                     
					        			);                        
				                        $idMod=$this->input->post('id');
										$this->modelos->update("noticia", $idMod, $data);?><script type="text/javascript">
								alert("Noticia modificado exitosamente");
        						window.location.href="../../noticiasAdmin"	</script><?php
				                	#}
				            	}
							}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/noticiaModificar', $data);
					$this->load->view('footer');
					break;

				case 'curso':
					if (set_value('envio')=='envio') {							 	
				 	$this->form_validation->set_rules('nombreCurso', 'Nombre del Curso','trim|required');
				 	$this->form_validation->set_rules('resolucion', 'Enlance de la resolución','trim|required');
				 	$this->form_validation->set_rules('descripcion', 'Descripción','trim|required');
				 	$this->form_validation->set_rules('contacto', 'Contacto','trim|required');
				 	#$this->form_validation->set_rules('adjunto', 'Archivo adjunto','trim');
				 	if ($this->form_validation->run() == TRUE) {
				 		
					 	//configuracion del upload	
					 	/*$config['upload_path']          = "./application/assets/bd/resCurso/";
		                $config['allowed_types']        = "gif|jpg|png|jpeg";
		                $config['max_size']             = 3000;
	                	$config['max_width']            = 4000;
	                	$config['max_height']           = 4000;	                
	                	$this->load->library('upload', $config);

	 		            if ( ! $this->upload->do_upload('adjunto')){
	                        $error = array('error' => $this->upload->display_errors());
	                        $this->load->view('footer', $error);
	                    }else{*/
	                    	$data = array(
		        			'nombre' => $this->input->post('nombreCurso'),	        			
		        			'descripcion' => $this->input->post('descripcion'),
		        			'resolucion' => $this->input->post('resolucion'),                    
		                    'contacto' => $this->input->post('contacto'),
		                    #'adjunto' => $this->upload->data('file_name'),                                 
		        			);                        
	                        $idMod=$this->input->post('idRes');
							$this->modelos->update("curso", $idMod, $data);?><script type="text/javascript">
								alert("Curso modificado exitosamente");
        						window.location.href="../../ResolucionesCursos"	</script><?php
	                	#}
	            	}
				}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/resCursoModificar', $data);
					$this->load->view('footer');
					break;

				case 'taller':
					if (set_value('envio')=='envio') {							 	
						$this->form_validation->set_rules('clase', 'Clasificación','trim|required');
					 	$this->form_validation->set_rules('nombreTaller', 'Nombre','trim|required');			 	
					 	$this->form_validation->set_rules('objetivos', 'Objetivos','trim');
					 	$this->form_validation->set_rules('responsable', 'Responsable','trim|required');
					 	$this->form_validation->set_rules('inicio', 'Inicio','trim|required');
					 	$this->form_validation->set_rules('lugar', 'Lugar','trim|required');
					 	$this->form_validation->set_rules('destinatario', 'Destinatarios','trim');
					 	$this->form_validation->set_rules('duracion', 'Duración','trim|required');
					 	$this->form_validation->set_rules('arancel', 'Arancel','trim');
					 	$this->form_validation->set_rules('contacto', 'Contacto','trim|required');
					 	#$this->form_validation->set_rules('adjunto', 'Adjunto','trim');

					 	if ($this->form_validation->run() == TRUE) {

					 		/*$config['upload_path']          = "./application/assets/bd/taller/";
			                $config['allowed_types']        = "gif|jpg|png|jpeg";
			                $config['max_size']             = 3000;
		                	$config['max_width']            = 4000;
		                	$config['max_height']           = 4000;	                
		                	$this->load->library('upload', $config);

		 		            if ( ! $this->upload->do_upload('adjunto')){
		                        $error = array('error' => $this->upload->display_errors());
		                        $this->load->view('footer', $error);
		                    }else{*/
					 			$data = array(
			        			'nombre' => $this->input->post('nombreTaller'),
			        			'clase' => $this->input->post('clase'),                    
			                    'objetivo' => $this->input->post('objetivos'),
			                    'responsable' => $this->input->post('responsable'),
			                    'inicio' => $this->input->post('inicio'),
			                    'lugar' => $this->input->post('lugar'),
			                    'destinatario' => $this->input->post('destinatario'),
			                    'duracion' => $this->input->post('duracion'),
			                    'arancel' => $this->input->post('arancel'),
			                    'contacto' => $this->input->post('contacto'),
			                    #'adjunto' => $this->upload->data('file_name'),
			        			);
								$idMod=$this->input->post('id');
								$this->modelos->update("taller", $idMod, $data);?><script type="text/javascript">
								alert("Taller modificado exitosamente");
        						window.location.href="../../cursoTaller"	</script><?php
					 		#}					 							
						}
					}

					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/tallerModificar', $data);
					$this->load->view('footer');
					break;

				case 'convocatoria':
				if (set_value('envio')=='envio') {							 	
						$this->form_validation->set_rules('nombreConvocatoria', 'Nombre de la convocatoria','trim|required');
					 	$this->form_validation->set_rules('descripcion', 'Descripción','trim|required');
					 	$this->form_validation->set_rules('enlace', 'Enlace del sitio','trim|required');
					 	$this->form_validation->set_rules('fechaCierre', 'Fecha de cierre','trim|required');
					 	#$this->form_validation->set_rules('adjunto', 'Archivo adjunto','trim');
					 	if ($this->form_validation->run() == TRUE) {
					 		
						 	//configuracion del upload	
						 	/*$config['upload_path']          = "./application/assets/bd/convocatoria/";
			                $config['allowed_types']        = "jpg|png|jpeg";
			                $config['max_size']             = 3000;
		                	$config['max_width']            = 4000;
		                	$config['max_height']           = 4000;	                
		                	$this->load->library('upload', $config);

		 		            if ( ! $this->upload->do_upload('adjunto')){
		                        $error = array('error' => $this->upload->display_errors());
		                        $this->load->view('footer', $error);
		                    }else{*/
		                    	$data = array(
			        			'nombre' => $this->input->post('nombreConvocatoria'),	        			
			        			'descripcion' => $this->input->post('descripcion'),
			        			'enlace' => $this->input->post('enlace'),
			        			#'adjunto' => $this->upload->data('file_name'),                    
			                    'cierre' => $this->input->post('fechaCierre'),
			                                                     
			        			);                        
		                        $idMod=$this->input->post('idCon');
								$this->modelos->update("convocatoria", $idMod, $data);?><script type="text/javascript">
								alert("Convocatoria modificado exitosamente");
        						window.location.href="../../convocatorias"	</script><?php
		                	#}
		            	}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/convocatoriaModificar', $data);
					$this->load->view('footer');
					break;

				case 'elenco':
					if (set_value('envio')=='envio') {							 	
				 	$this->form_validation->set_rules('nombreElenco', 'Nombre del elenco','trim|required');				 	
				 	$this->form_validation->set_rules('descripcion', 'Descripción','trim|required');
				 	$this->form_validation->set_rules('contacto', 'Contacto','trim|required');
				 	#$this->form_validation->set_rules('adjunto', 'Archivo adjunto','trim');
				 	if ($this->form_validation->run() == TRUE) {
				 		
					 	//configuracion del upload	
					 	/*$config['upload_path']          = "./application/assets/bd/elenco/";
		                $config['allowed_types']        = "gif|jpg|png|jpeg";
		                $config['max_size']             = 3000;
	                	$config['max_width']            = 4000;
	                	$config['max_height']           = 4000;	                
	                	$this->load->library('upload', $config);

	 		            if ( ! $this->upload->do_upload('adjunto')){
	                        $error = array('error' => $this->upload->display_errors());
	                        $this->load->view('footer', $error);
	                    }else{*/
	                    	$data = array(
		        			'nombre' => $this->input->post('nombreElenco'),	        			
		        			'descripcion' => $this->input->post('descripcion'),		                    
		                    #'adjunto' => $this->upload->data('file_name'),
		                    'contacto' => $this->input->post('contacto')                                
		        			);                        
	                        $idMod=$this->input->post('idElenco');
							$this->modelos->update("elenco", $idMod, $data);?><script type="text/javascript">
								alert("Elenco modificado exitosamente");
        						window.location.href="../../elencos"	</script><?php
	                	#}
	            	}
				}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/elencoModificar', $data);
					$this->load->view('footer');
					break;
				case 'portada':
					if (set_value('envio')=='envio') {							 	
				 	$this->form_validation->set_rules('nombreBanner', 'Nombre del Banner','trim|required');				 	
				 	$this->form_validation->set_rules('posicion', 'Lugar de posición','trim|required');
				 	$this->form_validation->set_rules('textoOpcional', 'Texto Opcional','trim');
				 	$this->form_validation->set_rules('enlaceOpcional', 'Enlace Opcional','trim');
				 	if ($this->form_validation->run() == TRUE) {
				 	/*	$pos= $this->input->post('posicion');
				 		$idp= $this->input->post('idPortada');
				 		$resultado= $this->modelos->repetido($pos,$idp);

				 			if($resultado){
				 				?><script type="text/javascript">
									alert("entro");<?php
				 				
				 			}	
				 			?><script type="text/javascript">
									alert("salio");<?php
	 		          */
	                    	$data = array(
		        			'nombre' => $this->input->post('nombreBanner'),		        				        			
		        			'posicion' => $this->input->post('posicion'),
		        			'textoOpcional' => $this->input->post('textoOpcional'),                    
		                    'enlaceOpcional' => $this->input->post('enlaceOpcional'),                                                 
		        			);           
		        			$idMod=$this->input->post('idPortada');             
	                        $this->modelos->update("portada", $idMod, $data);?><script type="text/javascript">
									alert("Banner modificado exitosamente");
	        						window.location.href="../../bannerPrincipal"	</script><?php		                	
		            	}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/portadaModificar', $data);
					$this->load->view('footer');	            
					break;	
				}

			
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}

	public function modificarAdjunto($tabla, $objeto){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$iduser=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$iduser;
					$resultadoCon=$this->modelos->get('usuario',$id);
					$dataCon=array('usuario'=>$resultadoCon);

			$objetoFinal[0]='id';
			$objetoFinal[1]=$objeto;
			if($dataBase=$this->modelos->get($tabla, $objetoFinal)){				
				$data=array('dataBase'=>$dataBase, 'tabla'=>$tabla);
			}else {
				$data=array('dataBase'=>'');
			}
			 switch ($tabla){
				case 'proyecto':		
					if (set_value('envio')=='envio') {	
					 		$config['upload_path']          = "./application/assets/bd/proyecto/";
			                $config['allowed_types']        = "pdf|jpg|png|jpeg";
			                $config['max_size']             = 3000;
		                	$config['max_width']            = 4000;
		                	$config['max_height']           = 25000;	                
		                	$this->load->library('upload', $config);

		 		            if ( ! $this->upload->do_upload('adjunto')){
		                        $error = array('error' => $this->upload->display_errors());
		                        $this->load->view('footer', $error);
		                    }else{
					 			$data = array(			        		
			                    'adjunto' => $this->upload->data('file_name'),	                    			                    
			        			);
					 			$idMod=$this->input->post('idper');
								$this->modelos->update("proyecto", $idMod, $data);?><script type="text/javascript">
								alert("Proyecto modificado exitosamente");
        						window.location.href="../../proyectosAdmin"	</script><?php
					 							 							
							}
						}			
				
				$this->load->view('panelAdmin/sidebar');
				$this->load->view('panelAdmin/Objeto/modificarAdjunto', $data);
				$this->load->view('footer');
				break;

				case 'noticia':
							if (set_value('envio')=='envio') {							 	
							 								 		
								 	//configuracion del upload	
								 	$config['upload_path']          = "./application/assets/bd/noticia/";
					                $config['allowed_types']        = "jpg|png|jpeg";
					                $config['max_size']             = 3000;
				                	$config['max_width']            = 4000;
				                	$config['max_height']           = 4000;	                
				                	$this->load->library('upload', $config);				                	

				 		            if ( ! $this->upload->do_upload('adjunto')){
				                        $error = array('error' => $this->upload->display_errors());
				                        $this->load->view('footer', $error);
				                    }else{
				                    	$data = array(					        			
					        			'adjunto' => $this->upload->data('file_name'),                    
					                    'miniatura' => $this->upload->data('file_name'),	                                                     
					        			);                        
				                        $idMod=$this->input->post('idper');
										$this->modelos->update("noticia", $idMod, $data);?><script type="text/javascript">
								alert("Noticia modificado exitosamente");
        						window.location.href="../../noticiasAdmin"	</script><?php
				                	
				            		}
								}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/modificarAdjunto', $data);
					$this->load->view('footer');
					break;

				case 'curso':
					if (set_value('envio')=='envio') {					 		
					 	//configuracion del upload	
					 	$config['upload_path']          = "./application/assets/bd/resCurso/";
		                $config['allowed_types']        = "gif|jpg|png|jpeg";
		                $config['max_size']             = 3000;
	                	$config['max_width']            = 4000;
	                	$config['max_height']           = 4000;	                
	                	$this->load->library('upload', $config);

	 		            if ( ! $this->upload->do_upload('adjunto')){
	                        $error = array('error' => $this->upload->display_errors());
	                        $this->load->view('footer', $error);
	                    }else{
	                    	$data = array(		        			
		                    'adjunto' => $this->upload->data('file_name'),                                 
		        			);                        
	                        $idMod=$this->input->post('idper');
							$this->modelos->update("curso", $idMod, $data);?><script type="text/javascript">
								alert("Curso modificado exitosamente");
        						window.location.href="../../ResolucionesCursos"	</script><?php
	                	
	            		}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/modificarAdjunto', $data);
					$this->load->view('footer');
					break;

				case 'taller':
					if (set_value('envio')=='envio') {							 							
					 		$config['upload_path']          = "./application/assets/bd/taller/";
			                $config['allowed_types']        = "gif|jpg|png|jpeg";
			                $config['max_size']             = 3000;
		                	$config['max_width']            = 4000;
		                	$config['max_height']           = 4000;	                
		                	$this->load->library('upload', $config);

		 		            if ( ! $this->upload->do_upload('adjunto')){
		                        $error = array('error' => $this->upload->display_errors());
		                        $this->load->view('footer', $error);
		                    }else{
					 			$data = array(			        			
			                    'adjunto' => $this->upload->data('file_name'),
			        			);
								$idMod=$this->input->post('idper');
								$this->modelos->update("taller", $idMod, $data);?><script type="text/javascript">
								alert("Taller modificado exitosamente");
        						window.location.href="../../cursoTaller"	</script><?php
					 						 							
							}
						}

					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/modificarAdjunto', $data);
					$this->load->view('footer');
					break;

				case 'convocatoria':
				if (set_value('envio')=='envio') {				 	
					 		
						 	//configuracion del upload	
						 	$config['upload_path']          = "./application/assets/bd/convocatoria/";
			                $config['allowed_types']        = "jpg|png|jpeg";
			                $config['max_size']             = 3000;
		                	$config['max_width']            = 4000;
		                	$config['max_height']           = 4000;	                
		                	$this->load->library('upload', $config);

		 		            if ( ! $this->upload->do_upload('adjunto')){
		 		            	?><script>alert("Error con la imágen ingresada");</script><?php 
		                        $error = array('error' => $this->upload->display_errors());
		                        $this->load->view('footer', $error);
		                    }else{
		                    	$data = array(		        	
			        			'adjunto' => $this->upload->data('file_name'),                  			            
			        			);                        
		                        $idMod = $this->input->post('idper');		                        
								$this->modelos->updateImg("convocatoria", $idMod, $data);?><script type="text/javascript">
								alert("Convocatoria modificado exitosamente");
        						window.location.href="../../convocatorias"	</script><?php														
		                	
		            		}
						}					
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/modificarAdjunto', $data);
					$this->load->view('footer');
					break;

				case 'elenco':
					if (set_value('envio')=='envio') {					 	
				 		
					 	//configuracion del upload
					 	$config['upload_path']          = "./application/assets/bd/elenco/";
		                $config['allowed_types']        = "jpg|png|jpeg";
		                $config['max_size']             = 3000;
	                	$config['max_width']            = 4000;
	                	$config['max_height']           = 4000;	                
	                	$this->load->library('upload', $config);

	 		            if ( ! $this->upload->do_upload('adjunto')){
	                        $error = array('error' => $this->upload->display_errors());
	                        $this->load->view('footer', $error);
	                    }else{
	                    	$data = array(		        	
		                    'adjunto' => $this->upload->data('file_name'),
		            
		        			);                        
	                        $idMod=$this->input->post('idper');
							$this->modelos->update("elenco", $idMod, $data);?><script type="text/javascript">
								alert("Elenco modificado exitosamente");
        						window.location.href="../../elencos"	</script><?php
	                	}	            	
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/modificarAdjunto', $data);
					$this->load->view('footer');
					break;	
			}

			
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}

	public function estado($tabla, $objeto){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$iduser=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$iduser;
					$resultadoCon=$this->modelos->get('usuario',$id);
					$dataCon=array('usuario'=>$resultadoCon);

			$objetoFinal[0]='id';
			$objetoFinal[1]=$objeto;
			if($dataBase=$this->modelos->get($tabla, $objetoFinal)){				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			 switch ($tabla) {
				case 'proyecto':		
					if (set_value('envio')=='envio') {					 	
					 		$data = array(
			        			'estado' => $this->input->post('estado'),			        			                    
			        			);
					 			$idMod=$this->input->post('idproyecto');
								$this->modelos->update("proyecto", $idMod, $data);?><script type="text/javascript">
								alert("Estado modificado exitosamente");
        						window.location.href="../../proyectosAdmin"	</script><?php							
					 		}					 																	
				$this->load->view('panelAdmin/sidebar');
				$this->load->view('panelAdmin/Objeto/proyectoModificarEstado', $data);
				$this->load->view('footer');
				break;
			}			
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}


	public function nuevoCursoTaller(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			if (set_value('envio')=='envio') {							 	
				$this->form_validation->set_rules('clase', 'Clasificación','trim|required');
			 	$this->form_validation->set_rules('nombreTaller', 'Nombre','trim|required');			 	
			 	$this->form_validation->set_rules('objetivos', 'Objetivos','trim');
			 	$this->form_validation->set_rules('responsable', 'Responsable','trim|required');
			 	$this->form_validation->set_rules('inicio', 'Inicio','trim|required');
			 	$this->form_validation->set_rules('lugar', 'Lugar','trim|required');
			 	$this->form_validation->set_rules('destinatario', 'Destinatarios','trim');
			 	$this->form_validation->set_rules('duracion', 'Duración','trim|required');
			 	$this->form_validation->set_rules('arancel', 'Arancel','trim');
			 	$this->form_validation->set_rules('contacto', 'Contacto','trim|required');
			 	$this->form_validation->set_rules('adjunto', 'Adjunto','trim');

			 	if ($this->form_validation->run() == TRUE) {

			 		$config['upload_path']          = "./application/assets/bd/taller/";
	                $config['allowed_types']        = "gif|jpg|png|jpeg";
	                $config['max_size']             = 3000;
                	$config['max_width']            = 4000;
                	$config['max_height']           = 4000;	                
                	$this->load->library('upload', $config);

 		            if ( ! $this->upload->do_upload('adjunto')){
                        $error = array('error' => $this->upload->display_errors());
                        $this->load->view('footer', $error);
                    }else{
			 			$dataTaller = array(
	        			'nombre' => $this->input->post('nombreTaller'),
	        			'clase' => $this->input->post('clase'),                    
	                    'objetivo' => $this->input->post('objetivos'),
	                    'responsable' => $this->input->post('responsable'),
	                    'inicio' => $this->input->post('inicio'),
	                    'lugar' => $this->input->post('lugar'),
	                    'destinatario' => $this->input->post('destinatario'),
	                    'duracion' => $this->input->post('duracion'),
	                    'arancel' => $this->input->post('arancel'),
	                    'contacto' => $this->input->post('contacto'),
	                    'adjunto' => $this->upload->data('file_name'),
	        			);

						$this->modelos->insertar("taller", $dataTaller);?><script type="text/javascript">
								alert("Taller creado exitosamente");
        						window.location.href="../cursoTaller"	</script><?php
			 		}
			 							
				}
			}

			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearCursoTaller', $dataCon);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}

//----------------------------------------------------------------------------------- Banner de portada
	public function bannerPrincipal(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			if($dataBase=$this->modelos->mostrar('portada')){
				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/bannerPrincipal', $data);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}

	public function nuevoBannerPrincipal(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);
						
			if (set_value('envio')=='envio') {							 	
			 	$this->form_validation->set_rules('nombreBanner', 'Nombre del Banner','trim|required');
			 	$this->form_validation->set_rules('adjunto', 'Archivo adjunto','trim');
			 	$this->form_validation->set_rules('posicion', 'Lugar de posición','trim|required|is_unique[portada.posicion]');
			 	$this->form_validation->set_rules('textoOpcional', 'Texto Opcional','trim');
			 	$this->form_validation->set_rules('enlaceOpcional', 'Enlace Opcional','trim');
			 	if ($this->form_validation->run() == TRUE) {
			 		
				 	//configuracion del upload	
				 	$config['upload_path']          = "./application/assets/bd/banner/";
	                $config['allowed_types']        = "jpg|png|jpeg";
	                $config['overwrite']			= TRUE;
	                $config['max_size']             = 3000;
                	$config['max_width']            = 4000;
                	$config['max_height']           = 4000;	                
                	$this->load->library('upload', $config);

 		            if ( ! $this->upload->do_upload('adjunto')){
                        $error = array('error' => $this->upload->display_errors());
                        $this->load->view('footer', $error);
                    }else{
                    	$dataBanner = array(
	        			'nombre' => $this->input->post('nombreBanner'),
	        			'ubicacion' => $this->upload->data('file_name'),	        			
	        			'posicion' => $this->input->post('posicion'),
	        			'textoOpcional' => $this->input->post('textoOpcional'),                    
	                    'enlaceOpcional' => $this->input->post('enlaceOpcional'),	                                                  
	        			);                        
                        $this->modelos->insertar("portada", $dataBanner);?><script type="text/javascript">
								alert("Banner creado exitosamente");
        						window.location.href="bannerPrincipal"	</script><?php
                	}
            	}
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearBannerPrincipal', $dataCon);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}
	public function convocatorias(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			if($dataBase=$this->modelos->mostrar('convocatoria')){
				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/convocatorias', $data);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}
	public function nuevaConvocatoria(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			date_default_timezone_set('America/Argentina/Cordoba');

			if (set_value('envio')=='envio') {							 	
			 	$this->form_validation->set_rules('nombreConvocatoria', 'Nombre de la convocatoria','trim|required');
			 	$this->form_validation->set_rules('descripcion', 'Descripción','trim|required');
			 	$this->form_validation->set_rules('enlace', 'Enlace del sitio','trim|required');
			 	$this->form_validation->set_rules('fechaCierre', 'Fecha de cierre','trim|required');
			 	$this->form_validation->set_rules('adjunto', 'Archivo adjunto','trim');
			 	if ($this->form_validation->run() == TRUE) {
			 		
				 	//configuracion del upload	
				 	$config['upload_path']          = "./application/assets/bd/convocatoria/";
	                $config['allowed_types']        = "jpg|png|jpeg";
	                $config['max_size']             = 3000;
                	$config['max_width']            = 4000;
                	$config['max_height']           = 4000;	                
                	$this->load->library('upload', $config);

 		            if ( ! $this->upload->do_upload('adjunto')){
                        $error = array('error' => $this->upload->display_errors());
                        $this->load->view('footer', $error);
                    }else{
                    	$dataArray = array(
	        			'nombre' => $this->input->post('nombreConvocatoria'),	        			
	        			'descripcion' => $this->input->post('descripcion'),
	        			'enlace' => $this->input->post('enlace'),
	        			'adjunto' => $this->upload->data('file_name'),                    
	                    'cierre' => $this->input->post('fechaCierre'),
	                                                     
	        			);                        
                        $this->modelos->insertar("convocatoria", $dataArray);?><script type="text/javascript">
								alert("Convocatoria creada exitosamente");
        						window.location.href="convocatorias"	</script><?php
                	}
            	}
			}

			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearConvocatoria', $dataCon);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}
	public function usuarios(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			if($dataBase=$this->modelos->mostrar('usuario')){
				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/usuarios', $data);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}

	public function crearUsuario(){
		if ($this->session->userdata('acceso')== 'admin') {
		$this->load->view('head');
					$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

		if (set_value('envio')=='envio') {									 	
		 	$this->form_validation->set_rules('nombreCorreo', 'Correo electrónico','trim|required|is_unique[usuario.nombre]|valid_email');
		 	$this->form_validation->set_rules('clave', 'Contraseña','trim|required|min_length[4]');
		 	$this->form_validation->set_rules('rol', 'Rol del usuario','trim|required');
			

		if ($this->form_validation->run() == TRUE) {
			$contras = password_hash($this->input->post('clave'), PASSWORD_DEFAULT);
				$dataper = array(
        			'nombre' => $this->input->post('nombreCorreo'),
                    'clave' => $contras,
                    'rol' => $this->input->post('rol'),
        		);        		
				$this->modelos->insertar("usuario", $dataper);?><script type="text/javascript">
								alert("Usuario creeado exitosamente");
        						window.location.href="usuarios"	</script><?php											
			}	
		}					
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearUsuario');
			$this->load->view('footer');	

		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
			}		
	}

	public function eliminarUsuario($usuario){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
					$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			$objetoFinal[0]='id';
			$objetoFinal[1]=$usuario;
			if($dataBase=$this->modelos->get('usuario', $objetoFinal)){
				if($dataBase[0]['rol']=='admin'){
					?><script>alert('No puede eliminar administradores, para llevar a cabo dicha acción contactese con el desarrollador')</script><?php
				}else{
					$id=array('id'=>$usuario);
					$this->modelos->delete('usuario',$id);?><script type="text/javascript">
								alert("Usuario eliminado exitosamente");
        						window.location.href="../usuarios"	</script><?php							
				}
			}
			if($dataBase=$this->modelos->mostrar('usuario')){				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}			
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/usuarios', $data);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
			

	}


	//Modificar Usuario externo
	public function modificarUsuario($usuario){
		if ($this->session->userdata('acceso')== 'admin') {
		$this->load->view('head');
					$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

					$idUser[0]='id';
		$idUser[1]=$usuario;
		if($dataBase=$this->modelos->get('usuario',$idUser)){				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
		if (set_value('envio')=='envio') {									 	
		 	$this->form_validation->set_rules('nombre', 'Correo electrónico','trim|required|is_unique[usuario.nombre]|valid_email');
		 	$this->form_validation->set_rules('clave', 'Contraseña','trim');
		 	$this->form_validation->set_rules('rol', 'Rol del usuario','trim|required');
			

		if ($this->form_validation->run() == TRUE) {
			if ($this->input->post('clave')!=''){
					$contras = password_hash($this->input->post('clave'), PASSWORD_DEFAULT);
			}else{
				$contras = $dataBase[0]['clave'];
			}
				$data = array(
        			'nombre' => $this->input->post('nombre'),
                    'clave' => $contras,
                    'rol' => $this->input->post('rol'),
        		);        		
				$idMod=$this->input->post('idper');
				$this->modelos->update("usuario", $idMod, $data);?><script type="text/javascript">
								alert("Usuario modificado exitosamente");
        						window.location.href="../usuarios"	</script><?php

			}	
		}					
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/modificarUsuario', $data);
			$this->load->view('footer');

		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}		
	}

	public function noticiasAdmin($offset=0){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			$this->load->library('pagination');
			$config['base_url'] = base_url().'index.php/menu/noticiasAdmin';
			$config['total_rows'] = $this->modelos->contador();
			$config['per_page'] = 8;
						       


			$this->pagination->initialize($config);	

			if($dataBase=$this->modelos->mostrar2('noticia',$config['per_page'], $offset)){
				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/noticias', $data);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}

	public function crearNoticia(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			if (set_value('envio')=='envio') {							 	
			 	$this->form_validation->set_rules('titulo', 'Título de la noticia','trim|required');
			 	$this->form_validation->set_rules('categoria', 'Categoría','trim|required');
			 	$this->form_validation->set_rules('descripcion', 'Descripción','trim|required');			 	
			 	$this->form_validation->set_rules('destacado', 'Destacado','trim|required');
			 	$this->form_validation->set_rules('adjunto', 'Archivo adjunto','trim');
			 	if ($this->form_validation->run() == TRUE) {
			 		
				 	//configuracion del upload	
				 	$config['upload_path']          = "./application/assets/bd/noticia/";
	                $config['allowed_types']        = "jpg|png|jpeg";
	                $config['max_size']             = 5000;
                	$config['max_width']            = 4000;
                	$config['max_height']           = 4000;	                
                	$this->load->library('upload', $config);

                	date_default_timezone_set('America/Argentina/Cordoba');

                	$fecha = date('d/m/Y');

 		            if ( ! $this->upload->do_upload('adjunto')){
                        $error = array('error' => $this->upload->display_errors());
                        $this->load->view('footer', $error);
                    }else{
                    	$dataArray = array(
	        			'titulo' => $this->input->post('titulo'),	        			
	        			'descripcion' => $this->input->post('descripcion'),
	        			'categoria' => $this->input->post('categoria'),
	        			'estado' => $this->input->post('estado'),
	        			'destacado' => $this->input->post('destacado'),
	        			'fecha' => $fecha,
	        			'etiqueta' => '',
	        			'adjunto' => $this->upload->data('file_name'),                    
	                    'miniatura' => $this->upload->data('file_name'),
	                    'idusuario' => $this->input->post('idper'),
	                                                     
	        			);                        
                        $this->modelos->insertar("noticia", $dataArray);?><script type="text/javascript">
								alert("Noticia creada exitosamente");
        						window.location.href="noticiasAdmin"	</script><?php
                	}
            	}
			}

			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearNoticia', $dataCon);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
	}


	public function editarInfo(){
		if ($this->session->userdata('acceso')== 'admin') {

		$this->load->view('head');
					$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);				
						

		if (set_value('envio')=='envio') {
			$conservar=false;							 	
		 	//$this->form_validation->set_rules('nombre', 'Correo electrónico','trim|required|is_unique[usuario.nombre]');
		 	$this->form_validation->set_rules('clave', 'Contraseña','trim|required|min_length[4]');
		 														
		}else {
			$conservar=true;
		}			

		$contras = password_hash($this->input->post('clave'), PASSWORD_DEFAULT);
		if ($this->form_validation->run() == TRUE) {
				$dataper = array(
        			
                    'clave' => $contras
        		);

        		$id=$this->input->post('idper');
				$this->modelos->updateP($dataper, $id);?><script type="text/javascript">
								alert("Información modificada exitosamente");
        						window.location.href="administrador"</script><?php				
											
			}
		$this->load->view('panelAdmin/sidebar');
		$this->load->view('panelAdmin/editarinformacion', $dataCon);
		$this->load->view('footer');

		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
			}		
	}

	public function eliminar($objeto,$tabla){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
					$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			$objetoFinal[0]='id';
			$objetoFinal[1]=$objeto;
			if($dataBase=$this->modelos->get($tabla, $objetoFinal)){				
				$id=array('id'=>$objeto);
				$this->modelos->delete($tabla,$id);?><script type="text/javascript">
								alert("Se eliminó correctamente");</script><?php											
			}
			if($dataBase=$this->modelos->mostrar('usuario')){				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}			
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('administrador', $data);
			$this->load->view('footer');
		}else{
			$this->load->view('header_view');
			$data=array();
				if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
			$this->load->view('main_view',$data);
			$this->load->view('footer_view');
		}
			

	}

	public function destroy(){
		$this->session->sess_destroy();		
		$this->load->view('header_view');	
		$data=array();
			if($dataBase2=$this->modelos->mostrarPortada('portada')){				
					$data=$data + array('dataBase2'=>$dataBase2);
				}else{
					$data=$data + array('dataBase2'=>'');
				}
			$objetoFinal="si";						
			if($dataBase1=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase1'=>$dataBase1);
				}else{
					$data= $data + array('dataBase1'=>'');
				}		
			$objetoFinal="no";						
			if($dataBase=$this->modelos->mostrarNoticia($objetoFinal)){				
					$data= $data + array('dataBase'=>$dataBase);
				}else{
					$data= $data + array('dataBase'=>'');
				}							
		$this->load->view('main_view',$data);
		$this->load->view('footer_view');
		$this->load->view('footer');	
	}
	//--------------------------------------------- Fin funciones del administrador--------------------------------
	
	public function fechaMayorActual($fecha1, $fecha2){

		$ffecha1 = new DateTime($fecha1);
		$ffecha2 = new DateTime($fecha2);		
		$fecha_entrada = strtotime($ffecha1->format('d-m-Y'));
		$fecha_entrada2 = strtotime($ffecha2->format('d-m-Y'));

	    if ($fecha_entrada <= $fecha_entrada2) {
	    	return true;
	    }else {
	    	return false;
	    }
	}

	
	public function institucional($view){			
		$this->load->view('header_view');
		if($view == 'caex')
			$content_data['view'] = "caex.php";		
		else if($view == 'autoridades')
			$content_data['view'] = "autoridades.php";
		else if($view == 'secretarias')
			$content_data['view'] = "secretarias.php";		
		else if($view == 'institucional')
			$content_data['view'] = "institucional.php";		
		else if($view == 'calendarioAcademico')
			$content_data['view'] = "calendarioAcademico.php";	

		$content_data['action'] = site_url('institucional');
			
		$this->load->view('institucional', $content_data);
		$this->load->view('footer_view');
	}

	public function secretaria($view){		
		
		$this->load->view('header_view');	
		//Secretarias
		if($view == 'sec_academica')
			$content_data['view'] = "academica.php";
		else if($view == 'sec_cyt')
			$content_data['view'] = "ciencia_y_tecnologia.php";
		else if($view == 'sec_hacienda')
			$content_data['view'] = "hacienda.php";
		else if($view == 'sec_infraestructura')
			$content_data['view'] = "infraestructura.php";
		else if($view == 'sec_extension')
			$content_data['view'] = "extension.php";
		else if($view == 'sec_posgrado')
			$content_data['view'] = "posgrado.php";
		else if($view == 'sec_general')
			$content_data['view'] = "general.php";
		else if($view == 'sec_planeamiento')
			$content_data['view'] = "planeamiento.php";
		else if($view == 'sec_interinstitucionales')
			$content_data['view'] = "interinstitucionales.php";
		else if($view == 'sec_tecnologica')
			$content_data['view'] = "tecnologica.php";
		else if($view == 'sec_estudiantiles')
			$content_data['view'] = "estudiantiles.php";
		else if($view == 'nueva_editorial')
			$content_data['view'] = "nueva_editorial.php";
		else if($view == 'subcominst')
			$content_data['view'] = "subcominst.php";
		else if($view == 'sci-aporte-vision-unsl')
			$content_data['view'] = "sci-aporte-vision-unsl.php";
		else if($view == 'sci-diagnostico')
			$content_data['view'] = "sci-diagnostico.php";
		else if($view == 'sci-objetivos-estrategicos')
			$content_data['view'] = "sci-objetivos-estrategicos.php";
		else if($view == 'sci-objetivos-especificos')
			$content_data['view'] = "sci-objetivos-especificos.php";
		else if($view == 'sci-lineas-accion')
			$content_data['view'] = "sci-lineas-accion.php";
			
		$content_data['action'] = site_url('secretaria');

		$this->load->view('secretaria', $content_data);
			
		$this->load->view('footer_view');
	}

			
	public function construccion()	{
		
		
		$this->load->view('header_view');
		$this->load->view('construccion');
		$this->load->view('footer_view');
	}
	/*public function eti(){					
		$this->load->view('header_view');
		$this->load->helper(array('form', 'url'));
		$this->load->library('form_validation');	
		if(set_value('envio') == 'envio'){		
			$this->form_validation->set_rules('nombre', 'Nombre','trim|required|min_length[1]|max_length[30]');			
			$this->form_validation->set_rules('correo', 'Correo electrónico','trim|required');					 	
		 	$this->form_validation->set_rules('descripcion', 'Descripción','trim|required');

		 	if($this->form_validation->run()==TRUE){	

			 
		 		$consultaEti = array(
        			'nombre' => $this->input->post('nombre'),
        			'claustro' => $this->input->post('claustro'),
        			'correo' => $this->input->post('correo'),
                    'telefono' => $this->input->post('telefono'),                    
                    'descripcion' => $this->input->post('descripcion')                                        
        		);				
							
        		$to = "gonqui19@gmail.com";
				$subject = "Asunto del email";
				$message = "Este es mi primer envío de email con PHP";
				$headers = "From: mi@gmail.com" . "\r\n" . "CC: destinatarioencopia@gmail.com";
				/*mail($to, $subject, $message, $headers);
				$this->email->from('gonqui19@gmail.com', 'Sitio web UNSL');
				$this->email->to($to);
				$this->email->subject($subject);
				$this->email->message($message);
				$this->email->send();
				
				$this->email->print_debugger();*/				
			/*	$this->load->library('email');
		        $this->email->from('gonqui19@gmail.com', 'Gonzalo Quiroga');
		        $this->email->to('gonqui19@gmail.com', 'Consulta web UNSL');
		        $this->email->subject("Consulta realizada a través de www.unsl.edu.ar");
		        $this->email->message("Email");
		        if($this->email->send()){
		        	echo "si";
		            var_dump($this->email->print_debugger());
		        }else{
		        	echo "no";
		            var_dump($this->email->print_debugger());
		        }
					
	        }
	    }
	       	$content_data['view'] = "eti.php";
			$content_data['action'] = site_url('institucional');			
			$this->load->view('institucional', $content_data);	       					
			$this->load->view('footer_view');
	}

	#public function enviarCorreo($correo){
		
      /*
       * Cuando cargamos una librería
       * es similar a hacer en PHP puro esto:
       * require_once("libreria.php");
       * $lib=new Libreria();
       */
        
       //Cargamos la librería email
       #$this->load->library('email');
        
       /*
        * Configuramos los parámetros para enviar el email,
        * las siguientes configuraciones es recomendable
        * hacerlas en el fichero email.php dentro del directorio config,
        * en este caso para hacer un ejemplo rápido lo hacemos
        * en el propio controlador
        */
        
       //Indicamos el protocolo a utilizar
       # $config['protocol'] = 'smtp';
         
       //El servidor de correo que utilizaremos
        #$config["smtp_host"] = 'smtp.gmail.com';
         
       //Nuestro usuario
       # $config["smtp_user"] = 'gonqui_19@hotmail.com';
         
       //Nuestra contraseña
       # $config["smtp_pass"] = '3010910';   
         
       //El puerto que utilizará el servidor smtp
       # $config["smtp_port"] = '587';
        
       //El juego de caracteres a utilizar
       # $config['charset'] = 'utf-8';
 
       //Permitimos que se puedan cortar palabras
       # $config['wordwrap'] = TRUE;
         
       //El email debe ser valido 
       #$config['validate'] = true;
       
        
      //Establecemos esta configuración
       # $this->email->initialize($config);
 
      //Ponemos la dirección de correo que enviará el email y un nombre
       # $this->email->from('gonqui19@gmail.com', 'Gonzalo Quiroga');
         
      /*
       * Ponemos el o los destinatarios para los que va el email
       * en este caso al ser un formulario de contacto te lo enviarás a ti
       * mismo
       */
       # $this->email->to('gonqui19@gmail.com', 'Consulta web UNSL');
         
      //Definimos el asunto del mensaje
       # $this->email->subject($this->input->post("Consulta realizada a través de www.unsl.edu.ar"));
         
      //Definimos el mensaje a enviar
       /* $this->email->message(
                "Email: ".$this->input->post("email").
                " Mensaje: ".$this->input->post("este es el mensaje")
                );
         
        //Enviamos el email y si se produce bien o mal que avise con una flasdata
        if($this->email->send()){
            $this->session->set_flashdata('envio', 'Email enviado correctamente');
        }else{
            $this->session->set_flashdata('envio', 'No se a enviado el email');
        }
         
        
   }/*
   public function enviarCorreo(){
		$this->load->library('email');

		$nombre = $this->input->post('name');
		$correo = $this->input->post('correo');
		$telefono = $this->input->post('telefono');
		$mensaje = $this->input->post('mensaje');

		// Create the email and send the message
		$this->email->to('ventas@carranzadesarrollos.com.ar');
		$this->email->subject("Contacto desde Carranza:  $nombre");
		$this->email->message("Este es un correo recibido desde la Web de Carranza.\n\n"."Detalles:\n\nNombre: $nombre\n\nEmail: $correo\n\Teléfono: $telefono\n\nMensaje:\n$mensaje");

		$this->email->from('ventas@carranzadesarrollos.com.ar', 'Carranza');
		
		$this->email->send();

	}*/
}
?>