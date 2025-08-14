<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu extends CI_Controller{

//funciones del gestor de reservas

	public function ver_editor()
{
    $this->load->view('editor');
}
	public function ver_reservas()
{
    $this->load->view('reservas');
}

	public function guardar_reservas() {
    $datos = json_decode(file_get_contents("php://input"), true);
    foreach ($datos as $item) {
        $cond = array(
            'sala' => $item['sala'],
            'fecha' => $item['fecha'],
            'hora' => $item['hora']
        );
        $existe = $this->modelos->getWhere('reservas', $cond);
        if ($existe) {
            $this->modelos->updateWhere('reservas', $cond, array('estado' => $item['estado']));
        } else {
            $this->modelos->insertar('reservas', $item);
        }
    }
    echo json_encode(array("status" => "ok"));
	}

	public function obtener_reservas() {
    $sala = $this->input->get('sala');
    $fecha = $this->input->get('fecha');

    $cond = array('sala' => $sala, 'fecha' => $fecha);
    $datos = $this->modelos->getWhere('reservas', $cond);

    // 🔧 Solución clave:
    header('Content-Type: application/json');

    echo json_encode($datos);
}

//--------------------------------------------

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
			$this->form_validation->set_rules('correo', 'Correo electrónico','trim|required');
		 	$this->form_validation->set_rules('pass', 'Contraseña','trim|required');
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
		if (set_value('registrarse')=='registrarse') {
			$this->form_validation->set_rules('correoReg', 'Correo electrónico','trim|required|is_unique[usuario.nombre]');
		 	$this->form_validation->set_rules('passReg', 'Contraseña','trim|required');
		 	$this->form_validation->set_rules('passReg2', 'Confirmar contraseña', 'required|matches[passReg]');

		 	if($this->form_validation->run()==FALSE){
		 		
		 	}else{
		 		$this->load->helper('cookie');
		 		if (!empty($this->input->post('recordar'))) {
		 			$cookie = array(
                        'name'   => 'Seu',
                        'value'  => $this->input->post('correoReg'),                                                  
                        'expire' => '30000',
                        'domain' => 'http://seu.unsl.edu.ar/',                                                                               
                        'secure' => TRUE
                        );
               $this->input->set_cookie($cookie);
		 		}
		 		$id=array('nombre', set_value('correoReg'));
		 		$contras = password_hash($this->input->post('passReg'), PASSWORD_DEFAULT);
				$dataper = array(
        			'nombre' => $this->input->post('correoReg'),
                    'clave' => $contras,
                    'rol' => 'usuario',
        		);        		
				$this->modelos->insertar("usuario", $dataper);
				$ultimoID = $this->db


				->insert_id();
			?><script type="text/javascript">
								alert("Usuario creeado exitosamente");
        						</script><?php
        						$this->session->set_userdata('usuario',$ultimoID);    						
				 				$this->session->set_userdata('user','usuario');
				 				$this->session->set_userdata('nombre',$this->input->post('correoReg'));
				 				$this->session->set_userdata('acceso', 'admin');											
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
			$config['attributes'] = array('class' => 'page-link');
		    $config['full_tag_open'] = '<ul class="pagination">';
		    $config['full_tag_close'] = '</ul>';
		    $config['cur_tag_open'] ='<li class="page-item disabled"><a class="page-link" href="#" tabindex="-1">';
		    $config['num_tag_open'] =
		    $config['first_tag_open'] =
		    $config['last_tag_open'] =
		    $config['next_tag_open'] =
		    $config['prev_tag_open'] = '<li class="page-item">';
		    $config['cur_tag_close'] = '</a></li>';
		    $config['num_tag_close'] =
		    $config['first_tag_close'] =
		    $config['last_tag_close'] =
		    $config['next_tag_close'] =
		    $config['prev_tag_close'] = '</li>';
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
	public function Capacitaciones($view = 'capacitaciones'){
		$this->load->view('header_view');		
		$data=array();
		/*if ($view == 'cursosytalleres') {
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
					}*/	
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
		$data=array();		
			if($dataBase=$this->modelos->mostrar('elenco')){				
					$data=$data + array('dataBase'=>$dataBase);
				}else{
					$data=$data + array('dataBase'=>'');
				}				
		$this->load->view('centroCultural/gestionCultural',$data);
		$this->load->view('footer_view');		
	}

	public function gestionElencos(){
		$this->load->view('header_view');
		$data=array();		
			if($dataBase=$this->modelos->mostrar('elenco')){				
					$data=$data + array('dataBase'=>$dataBase);
				}else{
					$data=$data + array('dataBase'=>'');
				}				
		$this->load->view('centroCultural/elencos',$data);
		$this->load->view('footer_view');		
	}

	public function diplomaturas(){
		$this->load->view('header_view');
		$data=array();		
			if($dataBase=$this->modelos->mostrar('diplomatura')){				
					$data=$data + array('dataBase'=>$dataBase);
				}else{
					$data=$data + array('dataBase'=>'');
				}				
		$this->load->view('estrategiasFormativas/DiplomaturasDeExtension',$data);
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
			$config['attributes'] = array('class' => 'page-link');
		    $config['full_tag_open'] = '<ul class="pagination">';
		    $config['full_tag_close'] = '</ul>';
		    $config['cur_tag_open'] ='<li class="page-item disabled"><a class="page-link" href="#" tabindex="-1">';
		    $config['num_tag_open'] =
		    $config['first_tag_open'] =
		    $config['last_tag_open'] =
		    $config['next_tag_open'] =
		    $config['prev_tag_open'] = '<li class="page-item">';
		    $config['cur_tag_close'] = '</a></li>';
		    $config['num_tag_close'] =
		    $config['first_tag_close'] =
		    $config['last_tag_close'] =
		    $config['next_tag_close'] =
		    $config['prev_tag_close'] = '</li>';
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
		

			$objetoFinal[0]='id';
			$objetoFinal[1]=$objeto;
			if($dataBase=$this->modelos->get('noticia', $objetoFinal)){				
				$data=array('dataBase'=>$dataBase);				
			}else {
				$data=array('dataBase'=>'');
			}
			$this->load->view('header_view',$data);			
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
			$config['attributes'] = array('class' => 'page-link');
		    $config['full_tag_open'] = '<ul class="pagination">';
		    $config['full_tag_close'] = '</ul>';
		    $config['cur_tag_open'] ='<li class="page-item disabled"><a class="page-link" href="#" tabindex="-1">';
		    $config['num_tag_open'] =
		    $config['first_tag_open'] =
		    $config['last_tag_open'] =
		    $config['next_tag_open'] =
		    $config['prev_tag_open'] = '<li class="page-item">';
		    $config['cur_tag_close'] = '</a></li>';
		    $config['num_tag_close'] =
		    $config['first_tag_close'] =
		    $config['last_tag_close'] =
		    $config['next_tag_close'] =
		    $config['prev_tag_close'] = '</li>';
                    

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
		if ($this->session->userdata('acceso') == 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);
			$clasificacion=array('clasificacion'=>$tipo);

			if($dataBase=$this->modelos->filtrar('proyecto',$clasificacion, $idusuario)){
				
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

	//------------------------------------------- SECCION PROYECTOS ------------------------------------------------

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

	public function adminPEIS(){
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
				if($dataBase=$this->modelos->getPro('proyectos-gestor',$iduser, 'peis')){
					
					$data=array('dataBase'=>$dataBase);
				}else {
					$data=array('dataBase'=>'');
				}
			}else{
				if($dataBase=$this->modelos->mostrarProyecto('peis')){
					
					$data=array('dataBase'=>$dataBase);
				}else {
					$data=array('dataBase'=>'');
				}				
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/PEIS/proyectosPEIS', $data);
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

	public function adminPED(){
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
				if($dataBase=$this->modelos->getPro('proyectos-gestor',$iduser, 'ped')){
					
					$data=array('dataBase'=>$dataBase);
				}else {
					$data=array('dataBase'=>'');
				}
			}else{
				if($dataBase=$this->modelos->mostrarProyecto('ped')){
					
					$data=array('dataBase'=>$dataBase);
				}else {
					$data=array('dataBase'=>'');
				}				
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/PED/proyectosPED', $data);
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

	public function ideaProyecto(){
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
				if($dataBase=$this->modelos->get('ideaproyecto',$iduser)){
					
					$data=array('dataBase'=>$dataBase);
				}else {
					$data=array('dataBase'=>'');
				}
			}else{
				if($dataBase=$this->modelos->mostrar('ideaproyecto')){
					
					$data=array('dataBase'=>$dataBase);
				}else {
					$data=array('dataBase'=>'');
				}				
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/ideaProyecto/ideaProyectos', $data);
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
	public function nuevaIdeaProyecto(){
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
			$this->load->view('panelAdmin/crearIdeaProyecto', $dataCon);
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
	public function nuevaIdeaProyectoIntegrantes(){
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

			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearIdeaProyectoIntegrantes', $dataCon);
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

	//--------------------- Proyecto PEIS sólo visualización--------------------------------

	public function nuevoProyectoPEIS(){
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

			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearProyectoPEIS', $dataCon);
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

	//--------------------- Proyecto PEIS solo visualización 2 --------------------------------

	public function nuevoProyectoPEIS2(){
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

			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearProyectoPEIS2', $dataCon);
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
//---------------------------------- creación proyecto PED FINAL ------------------------------------------
	public function crearPedTemp(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			if (set_value('envio')=='envio') {							 					
			 	$this->form_validation->set_rules('nombreProyecto', 'Título del proyecto','trim|required|is_unique[proyectos-gestor.titulo]');			 	
			 	$this->form_validation->set_rules('unidadAcademica', 'Unidad académica','trim|required');			 	

			 	if ($this->form_validation->run() == TRUE) {
			 		
			 			$dataProyecto = array(
	        			'titulo' => mb_strtoupper($this->input->post('nombreProyecto')),	        			
	                    'unidadAcademica' => $this->input->post('unidadAcademica'),	
	                    'proyecto-tipo' => 'ped',                    
	                    'estado' => 'Pendiente a revisión',
	                    'idusuario' => $this->input->post('idper'),
	        			);

						$this->modelos->insertar("proyectos-gestor", $dataProyecto);?>
						<script type="text/javascript">
								alert("Proyecto creado exitosamente");
        						window.location.href="adminPED"	</script><?php
						//falta conseguir el id insertado para el location			 							
				}
			}

			/*if (set_value('borrador')=='borrador') {							 					
			 	$this->form_validation->set_rules('nombreProyecto', 'Título del proyecto','trim|required|is_unique[ped.titulo]');			 	
			 	$this->form_validation->set_rules('unidadAcademica', 'Unidad académica','trim|required');			 	

			 	if ($this->form_validation->run() == TRUE) {
			 		
			 			$dataProyecto = array(
	        			'titulo' => mb_strtoupper($this->input->post('nombreProyecto')),	        			
	                    'unidadAcademica' => $this->input->post('unidadAcademica'),	                    
	                    'estado' => 'Pendiente a revisión',
	                    'idusuario' => $this->input->post('idper'),
	        			);

						$this->modelos->insertar("ped", $dataProyecto);?><script type="text/javascript">
								alert("Proyecto almacenado exitosamente");
        						window.location.href="adminPED"	</script><?php			 							
				}
			}*/

			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/PED/temporal', $dataCon);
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

	public function ped($ubicacion, $objeto){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;					
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);		

			$objetoFinal[0]='id';
			$objetoFinal[1]=$objeto;
			if($dataBase=$this->modelos->get('proyectos-gestor', $objetoFinal)){				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			

			switch($ubicacion) {				
				case 'carreras':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('carreras', 'Carreras y asignaturas','trim|required');				 	

					 	if ($this->form_validation->run() == TRUE) {		 		           
					 			$dataProyecto = array(	        			
			        			'carreras' => $this->input->post('carreras')			                    
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../integrantes/"+<?php echo $objeto; ?>;
		        			</script><?php			 							
						}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	$this->form_validation->set_rules('carreras', 'Carreras y asignaturas','trim|required');
					 	if ($this->form_validation->run() == TRUE) {		 		           
					 			$dataProyecto = array(	        			
			        			'carreras' => $this->input->post('carreras')			                    
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>;
		        			</script><?php			 							
						}
					}

					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PED/carreras', $data);
					$this->load->view('footer');
				break;
				case 'disciplinas':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('disciplinas', 'Principales disciplinas','trim|required');	 	 	

					 	if ($this->form_validation->run() == TRUE) {		 		           
					 			$dataProyecto = array(	        			
			        			'disciplinas' => $this->input->post('disciplinas')			                    
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");								
		        				window.location.href="../carreras/"+<?php echo $objeto; ?>;
		        			</script><?php			 							
						}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	$this->form_validation->set_rules('disciplinas', 'Principales disciplinas','trim|required');	

					 	if ($this->form_validation->run() == TRUE) {		 		           
					 			$dataProyecto = array(	        			
			        			'disciplinas' => $this->input->post('disciplinas')			                    
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos guardados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>;
		        			</script><?php			 							
						}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PED/disciplinas', $data);
					$this->load->view('panelAdmin/PED/prefooter');
					$this->load->view('footer');
				break;
				case 'problema':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('problematica', 'Problemática','trim|required');
					 	$this->form_validation->set_rules('justificacion', 'Justificación','trim|required'); 	
					 	$this->form_validation->set_rules('origen', 'Origen de la propuesta','trim|required'); 	

					 	if ($this->form_validation->run() == TRUE) {		 		           
					 			$dataProyecto = array(	        			
			        			'problematica' => $this->input->post('problematica'),     	                    
			                    'justificacion' => $this->input->post('justificacion'),
			                    'origen' => $this->input->post('origen'),
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../propositos/"+<?php echo $objeto; ?>
		        			</script><?php			 							
						}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	$this->form_validation->set_rules('problematica', 'Problemática','trim|required');
					 	$this->form_validation->set_rules('justificacion', 'Justificación','trim|required'); 	
					 	$this->form_validation->set_rules('origen', 'Origen de la propuesta','trim|required'); 	

					 	if ($this->form_validation->run() == TRUE) {		 		           
					 			$dataProyecto = array(	        			
			        			'problematica' => $this->input->post('problematica'),     	                    
			                    'justificacion' => $this->input->post('justificacion'),
			                    'origen' => $this->input->post('origen'),
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>
		        			</script><?php			 							
						}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PED/problema', $data);
					$this->load->view('panelAdmin/PED/prefooter');
					$this->load->view('footer');
				break;
				case 'propositos':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('aporteUniversidad', 'Aporte de la Universidad a la comunidad','trim|required');
					 	$this->form_validation->set_rules('objetivoAprendizaje', 'Objetivos de aprendizaje','trim|required');
					 	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'aporteUniversidad' => $this->input->post('aporteUniversidad'),                    	                    
			                    'objetivoAprendizaje' => $this->input->post('objetivoAprendizaje')
			                                         
			        			);

						$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
						<script type="text/javascript">
							alert("Sección completada exitosamente");
		        			window.location.href="../localizacion/"+<?php echo $objeto; ?>
		       			</script><?php			 							
						}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	$this->form_validation->set_rules('aporteUniversidad', 'Aporte de la Universidad a la comunidad','trim|required');
					 	$this->form_validation->set_rules('objetivoAprendizaje', 'Objetivos de aprendizaje','trim|required');					 	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'aporteUniversidad' => $this->input->post('aporteUniversidad'),                    	                    
			                    'objetivoAprendizaje' => $this->input->post('objetivoAprendizaje')
			                    
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>
		        			</script><?php			 							
						}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PED/propositos', $data);
					$this->load->view('panelAdmin/PED/prefooter');
					$this->load->view('footer');
				break;
				case 'localizacion':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('localizacion', 'Localización','trim|required'); 	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'localizacion' => $this->input->post('localizacion'),                    	                    			                    	                                      
			        			);

						$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
						<script type="text/javascript">
							alert("Sección cargada exitosamente");
		        			window.location.href="../publico/"+<?php echo $objeto; ?>
		        		</script><?php			 							
						}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	$this->form_validation->set_rules('localizacion', 'Localización','trim|required');					 	 

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'localizacion' => $this->input->post('localizacion')	                                      
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>
		        			</script><?php			 							
						}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PED/localizacion', $data);
					$this->load->view('panelAdmin/PED/prefooter');
					$this->load->view('footer');
				break;
				case 'publico':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('publico', 'Público destinado','trim|required'); 	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'publico' => $this->input->post('publico'),                    	                    			                    	                                      
			        			);

						$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
						<script type="text/javascript">
							alert("Sección cargada exitosamente");
		        			window.location.href="../cronograma/"+<?php echo $objeto; ?>
		        		</script><?php			 							
						}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	$this->form_validation->set_rules('publico', 'Público destinado','trim|required');					 	 

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'publico' => $this->input->post('publico')	                                      
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>
		        			</script><?php			 							
						}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PED/publico', $data);
					$this->load->view('panelAdmin/PED/prefooter');
					$this->load->view('footer');
				break;
				case 'cronograma':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('cronogramaProyecto', 'Actividades del proyecto','trim|required');
					 	$this->form_validation->set_rules('cronogramaEstudiantes', 'Actividades de los estudiantes','trim|required');
					 	$this->form_validation->set_rules('periodo', 'Periodo de realización','trim|required');

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'cronogramaProyecto' => $this->input->post('cronogramaProyecto'),                    
			                    'cronogramaEstudiantes' => $this->input->post('cronogramaEstudiantes'),	
			                    'periodo' => $this->input->post('periodo')                                     
			        			);

						$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
						<script type="text/javascript">
							alert("Sección cargada exitosamente");
		        			window.location.href="../analisis/"+<?php echo $objeto; ?>		        				
		        			</script><?php			 							
						}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	$this->form_validation->set_rules('cronogramaProyecto', 'Actividades del proyecto','trim|required');
					 	$this->form_validation->set_rules('cronogramaEstudiantes', 'Actividades de los estudiantes','trim|required');
					 	$this->form_validation->set_rules('periodo', 'Periodo de realización','trim|required');

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'cronogramaProyecto' => $this->input->post('cronogramaProyecto'),                    
			                    'cronogramaEstudiantes' => $this->input->post('cronogramaEstudiantes'),	
			                    'periodo' => $this->input->post('periodo')                                      
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>
		        			</script><?php			 							
						}
					}
					$this->load->view('panelAdmin/sidebar');					
					$this->load->view('panelAdmin/PED/cronograma', $data);
					$this->load->view('panelAdmin/PED/prefooter');
					$this->load->view('footer');
				break;
				case 'analisis':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('estrategiasSupervision', 'Estrategias de supervisión','trim|required'); 	
					 	$this->form_validation->set_rules('evaluacionAprendizaje', 'Evaluación del aprendizaje de los estudiantes','trim|required'); 	
					 	$this->form_validation->set_rules('evaluacionResultado', 'Evaluación del resultado','trim|required'); 	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'estrategiasSupervision' => $this->input->post('estrategiasSupervision'),                    	
			        			'evaluacionAprendizaje' => $this->input->post('evaluacionAprendizaje'),                    	
			        			'evaluacionResultado' => $this->input->post('evaluacionResultado')
			        			);

						$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
						<script type="text/javascript">
							alert("Sección cargada exitosamente");
		        			window.location.href="../presupuesto/"+<?php echo $objeto; ?>
		        		</script><?php			 							
						}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	$this->form_validation->set_rules('estrategiasSupervision', 'Estrategias de supervisión','trim|required');
					 	$this->form_validation->set_rules('evaluacionAprendizaje', 'Evaluación del aprendizaje de los estudiantes','trim|required'); 	
					 	$this->form_validation->set_rules('evaluacionResultado', 'Evaluación del resultado','trim|required'); 	 

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'estrategiasSupervision' => $this->input->post('estrategiasSupervision'),                    	
			        			'evaluacionAprendizaje' => $this->input->post('evaluacionAprendizaje'),                    	
			        			'evaluacionResultado' => $this->input->post('evaluacionResultado')
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>
		        			</script><?php			 							
						}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PED/analisis', $data);
					$this->load->view('panelAdmin/PED/prefooter', $data);
					$this->load->view('footer');
				break;
				case 'integrantes':
					$objetoSecundario[0]='idProyecto';
					$objetoSecundario[1]=$objeto;
					if($dataBase=$this->modelos->get('persona', $objetoSecundario)){				
						$data=$data+array('dataBase2'=>$dataBase);
					}else {
						$data=$data+array('dataBase2'=>'');
					}										
					
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('nombreDirector', 'Nombre completo','trim|required');
					 	$this->form_validation->set_rules('dniDirector', 'Documento nacional de identidad','trim|required');
					 	$this->form_validation->set_rules('correoDirector', 'Correo electrónico','trim|required'); 	
					 	$this->form_validation->set_rules('tituloDirector', 'Teléfono','trim|required');
					 	$this->form_validation->set_rules('cargoDirector', 'Cargo','trim|required'); 					 	
					 	$this->form_validation->set_rules('domicilioDirector', 'Domicilio','trim|required');
					 	$this->form_validation->set_rules('telefonoDirector', 'Telefóno','trim|required');
					 	$this->form_validation->set_rules('responsabilidadAsignatura', 'Responsabilidad en las asignaturas','trim|required');
					 	$this->form_validation->set_rules('responsabilidadProyecto', 'Responsabilidad en el proyecto','trim|required');
					 	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('nombreDirector'),
								'dni' => $this->input->post('dniDirector'),                    
			                    'correo' => $this->input->post('correoDirector'),			                    
			                    'titulo' => $this->input->post('tituloDirector'),
			                    'cargo' => $this->input->post('cargoDirector'),			                    
			                    'domicilio' => $this->input->post('domicilioDirector'),
			                    'telefono' => $this->input->post('telefonoDirector'),
			                    'responsabilidadAsignatura' => $this->input->post('responsabilidadAsignatura'),
			                    'responsabilidadProyecto' => $this->input->post('responsabilidadProyecto'),
			                    'idproyecto' => $this->input->post('idProyecto')			                    
			        			);

						$this->modelos->insertar("persona", $dataProyecto);?><script type="text/javascript">
							alert("Añadido exitosamente");
		        			window.location.href="../integrantes/"+<?php echo $objeto; ?></script><?php			 							
						}?><script type="text/javascript">
							alert("Error al cargar los datos del formulario, por favor vuelva a revisar los campos para identificar el problema");
		        		</script><?php
					}
					if (set_value('modificarDoc')=='modificarDoc') {							 					
					 	$this->form_validation->set_rules('nombreDirector', 'Nombre completo','trim|required');
					 	$this->form_validation->set_rules('dniDirector', 'Documento nacional de identidad','trim|required');
					 	$this->form_validation->set_rules('correoDirector', 'Correo electrónico','trim|required'); 	
					 	$this->form_validation->set_rules('tituloDirector', 'Teléfono','trim|required');
					 	$this->form_validation->set_rules('cargoDirector', 'Cargo','trim|required'); 					 	
					 	$this->form_validation->set_rules('domicilioDirector', 'Domicilio','trim|required');
					 	$this->form_validation->set_rules('telefonoDirector', 'Telefóno','trim|required');
					 	$this->form_validation->set_rules('responsabilidadAsignatura', 'Responsabilidad en las asignaturas','trim|required');
					 	$this->form_validation->set_rules('responsabilidadProyecto', 'Responsabilidad en el proyecto','trim|required');					 	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('nombreDirector'),
								'dni' => $this->input->post('dniDirector'),                    
			                    'correo' => $this->input->post('correoDirector'),			                    
			                    'titulo' => $this->input->post('tituloDirector'),
			                    'cargo' => $this->input->post('cargoDirector'),			                    
			                    'domicilio' => $this->input->post('domicilioDirector'),
			                    'telefono' => $this->input->post('telefonoDirector'),
			                    'responsabilidadAsignatura' => $this->input->post('responsabilidadAsignatura'),
			                    'responsabilidadProyecto' => $this->input->post('responsabilidadProyecto')                   
			        			);
					 	$persona = $this->input->post('idObjeto');
						$this->modelos->update("persona", $persona, $dataProyecto);?><script type="text/javascript">
							alert("Modificado exitosamente");
		        			window.location.href="../integrantes/"+<?php echo $objeto; ?></script><?php			 				
						}?><script type="text/javascript">
							alert("Error al cargar los datos del formulario, por favor vuelva a revisar los campos para identificar el problema");
		        		</script><?php
					}					
					if (set_value('envioInt')=='envioInt') {							 					
					 	$this->form_validation->set_rules('nombre', 'Nombre completo','trim|required');
					 	$this->form_validation->set_rules('dni', 'Documento nacional de identidad','trim|required');
					 	$this->form_validation->set_rules('correo', 'Correo electrónico','trim|required'); 	
					 	$this->form_validation->set_rules('titulo', 'Teléfono','trim|required');
					 	$this->form_validation->set_rules('cargo', 'Cargo','trim|required'); 
					 	$this->form_validation->set_rules('unidadAcademica', 'Unidad académica','trim|required');
					 	$this->form_validation->set_rules('domicilio', 'Domicilio','trim|required');
					 	$this->form_validation->set_rules('telefono', 'Telefóno','trim|required');
					 	$this->form_validation->set_rules('funcion', 'Función','trim|required');	
					 	$this->form_validation->set_rules('profesion', 'Función','trim|required');
					 	$this->form_validation->set_rules('actividades', 'Actividades a cargo','trim|required');

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('nombre'),
								'dni' => $this->input->post('dni'),                    
			                    'correo' => $this->input->post('correo'),			                    
			                    'titulo' => $this->input->post('titulo'),
			                    'cargo' => $this->input->post('cargo'),
			                    'unidadAcademica' => $this->input->post('unidadAcademica'),
			                    'domicilio' => $this->input->post('domicilio'),
			                    'telefono' => $this->input->post('telefono'),
			                    'funcion' => $this->input->post('funcion'),
			                    'profesion' => $this->input->post('profesion'),
			                    'actividadesACargo' => $this->input->post('actividades'),
			                    'idproyecto' => $this->input->post('idProyecto')			                    
			        			);

						$this->modelos->insertar("persona", $dataProyecto);?><script type="text/javascript">
							alert("Añadido exitosamente");
		        			window.location.href="../integrantes/"+<?php echo $objeto; ?></script><?php			 							
						}?><script type="text/javascript">
							alert("Error al cargar los datos del formulario, por favor vuelva a revisar los campos para identificar el problema");
		        		</script><?php
					}
					if (set_value('modificarInt')=='modificarInt') {							 					
					 	
					 	$this->form_validation->set_rules('nombre', 'Nombre completo','trim|required');
					 	$this->form_validation->set_rules('dni', 'Documento nacional de identidad','trim|required');
					 	$this->form_validation->set_rules('correo', 'Correo electrónico','trim|required'); 	
					 	$this->form_validation->set_rules('titulo', 'Teléfono','trim|required');
					 	$this->form_validation->set_rules('cargo', 'Cargo','trim|required'); 
					 	$this->form_validation->set_rules('unidadAcademica', 'Unidad académica','trim|required');
					 	$this->form_validation->set_rules('domicilio', 'Domicilio','trim|required');
					 	$this->form_validation->set_rules('telefono', 'Telefóno','trim|required');
					 	$this->form_validation->set_rules('funcion', 'Función','trim|required');	
					 	$this->form_validation->set_rules('profesion', 'Función','trim|required');
					 	$this->form_validation->set_rules('actividades', 'Actividades a cargo','trim|required');

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('nombre'),
								'dni' => $this->input->post('dni'),                    
			                    'correo' => $this->input->post('correo'),			                    
			                    'titulo' => $this->input->post('titulo'),
			                    'cargo' => $this->input->post('cargo'),
			                    'unidadAcademica' => $this->input->post('unidadAcademica'),
			                    'domicilio' => $this->input->post('domicilio'),
			                    'telefono' => $this->input->post('telefono'),
			                    'funcion' => $this->input->post('funcion'),
			                    'profesion' => $this->input->post('profesion'),
			                    'actividadesACargo' => $this->input->post('actividades'),			                    
			        			);

					 	$persona = $this->input->post('idObjeto');
						$this->modelos->update("persona", $persona, $dataProyecto);?><script type="text/javascript">
							alert("Modificado exitosamente");
		        			window.location.href="../integrantes/"+<?php echo $objeto; ?></script><?php			 				
						}?><script type="text/javascript">
							alert("Error al cargar los datos del formulario, por favor vuelva a revisar los campos para identificar el problema");
		        		</script><?php
					}					
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PED/integrantes', $data);
					$this->load->view('footer');
				break;
				case 'instituciones':
					//busqueda de oinstituciones con el idproyecto
					$objetoSecundario[0]='idProyecto';
					$objetoSecundario[1]=$objeto;
					if($dataBase=$this->modelos->get('institucion', $objetoSecundario)){				
						$data=$data+array('dataBase2'=>$dataBase);
					}else {
						$data=$data+array('dataBase2'=>'');
					}					
					if($dataBase3=$this->modelos->get('aval', $objetoSecundario)){				
						$data=$data+array('dataBase3'=>$dataBase3);
					}else {
						$data=$data+array('dataBase3'=>'');
					}
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('denominacion', 'Denominación de la Institución','trim|required');
					 	$this->form_validation->set_rules('correoDirector', 'Correo electrónico del director','trim|required'); 	
					 	$this->form_validation->set_rules('telefonoInstitucion', 'Teléfono de la Institución','trim|required');
					 	$this->form_validation->set_rules('domicilioInstitucion', 'Domicilio de la Institución','trim|required'); 
					 	$this->form_validation->set_rules('antecedentes', 'Antecedentes','trim|required');
					 	$this->form_validation->set_rules('nombreAutoridad', 'Nombre de la Autoridad','trim|required');
					 	$this->form_validation->set_rules('dniAutoridad', 'Dni de la Autoridad','trim|required');
					 	$this->form_validation->set_rules('correoAutoridad', 'Correo electrónico de la Autoridad','trim|required');
					 	$this->form_validation->set_rules('nombreResponsable', 'Nombre del Responsable','trim|required');
					 	$this->form_validation->set_rules('dniResponsable', 'Dni del Responsable','trim|required');
					 	$this->form_validation->set_rules('correoResponsable', 'Correo electrónico del Responsable','trim|required');

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'denominacion' => $this->input->post('denominacion'),                    	                    
			                    'correo' => $this->input->post('correoDirector'),
			                    'domicilio' => $this->input->post('domicilioInstitucion'),
			                    'telefono' => $this->input->post('telefonoInstitucion'),
			                    'antecedentes' => $this->input->post('antecedentes'),
			                    'nombreAutoridad' => $this->input->post('nombreAutoridad'),
			                    'dniAutoridad' => $this->input->post('dniAutoridad'),
			                    'correoAutoridad' => $this->input->post('correoAutoridad'),
			                    'nombreResponsable' => $this->input->post('nombreResponsable'),
			                    'dniResponsable' => $this->input->post('dniResponsable'),
			                    'correoResponsable' => $this->input->post('correoResponsable'),
			                    'idProyecto' => $this->input->post('idproyecto')
			        			);

						$this->modelos->insertar("institucion", $dataProyecto);?>
						<script type="text/javascript">
							alert("Institución añadida exitosamente");
							window.location.href="../instituciones/"+<?php echo $objeto; ?>
		        		</script><?php			 							
						}?><script type="text/javascript">
							alert("Error al cargar los datos del formulario, por favor vuelva a revisar los campos para identificar el problema");
		        		</script><?php
					}
					if (set_value('modificar')=='modificar') {							 					
					 	$this->form_validation->set_rules('denominacion', 'Denominación de la Institución','trim|required');
					 	$this->form_validation->set_rules('correoDirector', 'Correo electrónico del director','trim|required'); 	
					 	$this->form_validation->set_rules('telefonoInstitucion', 'Teléfono de la Institución','trim|required');
					 	$this->form_validation->set_rules('domicilioInstitucion', 'Domicilio de la Institución','trim|required'); 
					 	$this->form_validation->set_rules('antecedentes', 'Antecedentes','trim|required');
					 	$this->form_validation->set_rules('nombreAutoridad', 'Nombre de la Autoridad','trim|required');
					 	$this->form_validation->set_rules('dniAutoridad', 'Dni de la Autoridad','trim|required');
					 	$this->form_validation->set_rules('correoAutoridad', 'Correo electrónico de la Autoridad','trim|required');
					 	$this->form_validation->set_rules('nombreResponsable', 'Nombre del Responsable','trim|required');
					 	$this->form_validation->set_rules('dniResponsable', 'Dni del Responsable','trim|required');
					 	$this->form_validation->set_rules('correoResponsable', 'Correo electrónico del Responsable','trim|required');

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'denominacion' => $this->input->post('denominacion'),                    	                    
			                    'correo' => $this->input->post('correoDirector'),
			                    'domicilio' => $this->input->post('domicilioInstitucion'),
			                    'telefono' => $this->input->post('telefonoInstitucion'),
			                    'antecedentes' => $this->input->post('antecedentes'),
			                    'nombreAutoridad' => $this->input->post('nombreAutoridad'),
			                    'dniAutoridad' => $this->input->post('dniAutoridad'),
			                    'correoAutoridad' => $this->input->post('correoAutoridad'),
			                    'nombreResponsable' => $this->input->post('nombreResponsable'),
			                    'dniResponsable' => $this->input->post('dniResponsable'),
			                    'correoResponsable' => $this->input->post('correoResponsable'),			                    
			        			);
					 	$institucion = $this->input->post('idObjeto');
						$this->modelos->update("institucion",$institucion, $dataProyecto);?>
						<script type="text/javascript">
							alert("Institución modificada exitosamente");
							window.location.href="../instituciones/"+<?php echo $objeto; ?>
		        		</script><?php			 							
						}?><script type="text/javascript">
							alert("Error al cargar los datos del formulario, por favor vuelva a revisar los campos para identificar el problema");
		        		</script><?php
					}
					if (set_value('envioAval')=='envioAval') {							 					
					 	$this->form_validation->set_rules('nombreAval', 'Nombre del Aval','trim|required');
					 	$this->form_validation->set_rules('cargoAval', 'Cargo del Aval','trim|required'); 	
					 	$this->form_validation->set_rules('correoAval', 'Correo del Aval','trim|required');
					 	$this->form_validation->set_rules('telefonoAval', 'Teléfono del Aval','trim|required'); 

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('nombreAval'),                    	                    
			                    'cargo' => $this->input->post('cargoAval'),
			                    'correo' => $this->input->post('correoAval'),
			                    'telefono' => $this->input->post('telefonoAval'),			                    
			                    'idProyecto' => $this->input->post('idproyecto')
			        			);

						$this->modelos->insertar("aval", $dataProyecto);?>
						<script type="text/javascript">
							alert("Aval añadida exitosamente");
							window.location.href="../instituciones/"+<?php echo $objeto; ?>
		        		</script><?php			 							
						}?><script type="text/javascript">
							alert("Error al cargar los datos del formulario, por favor vuelva a revisar los campos para identificar el problema");
		        		</script><?php
					}
					if (set_value('modificarAval')=='modificarAval') {							 					
					 	$this->form_validation->set_rules('nombreAval', 'Nombre del Aval','trim|required');
					 	$this->form_validation->set_rules('cargoAval', 'Cargo del Aval','trim|required'); 	
					 	$this->form_validation->set_rules('correoAval', 'Correo del Aval','trim|required');
					 	$this->form_validation->set_rules('telefonoAval', 'Teléfono del Aval','trim|required'); 

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('nombreAval'),                    	                    
			                    'cargo' => $this->input->post('cargoAval'),
			                    'correo' => $this->input->post('correoAval'),
			                    'telefono' => $this->input->post('telefonoAval'),                    
			        			);

						$aval = $this->input->post('idObjeto');
						$this->modelos->update("aval",$aval, $dataProyecto);?>
						<script type="text/javascript">
							alert("Aval modificada exitosamente");
							window.location.href="../instituciones/"+<?php echo $objeto; ?>
		        		</script><?php			 							
						}?><script type="text/javascript">
							alert("Error al cargar los datos del formulario, por favor vuelva a revisar los campos para identificar el problema");
		        		</script><?php
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PED/instituciones', $data);
					$this->load->view('footer');
				break;
				case 'presupuesto':					
					$objetoSecundario[0]='idProyecto';
					$objetoSecundario[1]=$objeto;
					if($dataBase=$this->modelos->get('presupuesto', $objetoSecundario)){				
						$data=$data+array('dataBase2'=>$dataBase);
					}else {
						$data=$data+array('dataBase2'=>'');
					}	
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('rubroitem', 'Rubro','trim|required');
					 	$this->form_validation->set_rules('actividadeItem', 'Actividades','trim|required'); 	
					 	$this->form_validation->set_rules('montoItem', 'Monto','trim|required');

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('rubroitem'),                    	                    
			                    'actividades' => $this->input->post('actividadeItem'),                                     
			                    'monto' => $this->input->post('montoItem'),
			                    'idProyecto' => $this->input->post('idproyecto')
			        			);

						$this->modelos->insertar("presupuesto", $dataProyecto);?><script type="text/javascript">
							alert("Item añadido exitosamente");
		        			window.location.href="../presupuesto/"+<?php echo $objeto; ?></script><?php			 							
						}else{
						?><script type="text/javascript">
							alert("Error al cargar los datos del formulario, por favor vuelva a revisar los campos para identificar el problema");
		        		</script><?php	
					}
					}
					if (set_value('modificarPresupuesto')=='modificarPresupuesto') {							 					
					 	$this->form_validation->set_rules('rubroitem', 'Rubro','trim|required');
					 	$this->form_validation->set_rules('actividadeItem', 'Actividades','trim|required'); 	
					 	$this->form_validation->set_rules('montoItem', 'Monto','trim|required');

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('rubroitem'),                    	                    
			                    'actividades' => $this->input->post('actividadeItem'),                                     
			                    'monto' => $this->input->post('montoItem'),			                    
			        			);
			        			$objetoPresupuesto = $this->input->post('idObjeto');			                    

						$this->modelos->update("presupuesto", $objetoPresupuesto, $dataProyecto);?><script type="text/javascript">
							alert("Item añadido exitosamente");
		        			window.location.href="../presupuesto/"+<?php echo $objeto; ?></script><?php			 							
						}?><script type="text/javascript">
							alert("Error al cargar los datos del formulario, por favor vuelva a revisar los campos para identificar el problema");
		        		</script><?php
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PED/presupuesto', $data);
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




//---------------------------------- creación proyecto PEIS FINAL ------------------------------------------

	public function crearPeisTemp(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			if (set_value('envio')=='envio') {							 					
			 	$this->form_validation->set_rules('nombreProyecto', 'Título del proyecto','trim|required|is_unique[proyectos-gestor.titulo]');
			 	$this->form_validation->set_rules('duracion', 'Duración','trim|required');
			 	$this->form_validation->set_rules('unidadAcademica', 'Unidad académica','trim|required');			 	

			 	if ($this->form_validation->run() == TRUE) {
			 		
			 			$dataProyecto = array(
	        			'titulo' => mb_strtoupper($this->input->post('nombreProyecto')),
	        			'duracion' => $this->input->post('duracion'),                    	                    
	                    'unidadAcademica' => $this->input->post('unidadAcademica'),
	                    'proyecto-tipo' => 'peis',                  
	                    'estado' => 'Pendiente a revisión',
	                    'idusuario' => $this->input->post('idper'),
	        			);

						$this->modelos->insertar("proyectos-gestor", $dataProyecto);?>
						<script type="text/javascript">
								alert("Proyecto creado exitosamente");
        						window.location.href="adminPEIS"	</script><?php
						//falta conseguir el id insertado para el location			 							
				}
			}

			/*if (set_value('borrador')=='borrador') {							 					
			 	$this->form_validation->set_rules('nombreProyecto', 'Título del proyecto','trim|required|is_unique[proyecto.nombre]');
			 	$this->form_validation->set_rules('duracion', 'Duración','trim|required');
			 	$this->form_validation->set_rules('unidadAcademica', 'Unidad académica','trim|required');			 	

			 	if ($this->form_validation->run() == TRUE) {
			 		
			 			$dataProyecto = array(
	        			'titulo' => mb_strtoupper($this->input->post('nombreProyecto')),
	        			'duracion' => $this->input->post('duracion'),                    	                    
	                    'unidadAcademica' => $this->input->post('unidadAcademica'),	                    
	                    'estado' => 'Pendiente a revisión',
	                    'idusuario' => $this->input->post('idper'),
	        			);

						$this->modelos->insertar("peis", $dataProyecto);?><script type="text/javascript">
								alert("Proyecto almacenado exitosamente");
        						window.location.href="adminPEIS"	</script><?php			 							
				}
			}*/

			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/PEIS/temporal', $dataCon);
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

	public function peis($ubicacion, $objeto){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;					
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);		

			$objetoFinal[0]='id';
			$objetoFinal[1]=$objeto;
			if($dataBase=$this->modelos->get('proyectos-gestor', $objetoFinal)){				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			

			switch($ubicacion) {				
				case 'objetivos':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('objetivosGenerales', 'Objetivos Generales','trim|required');
					 	$this->form_validation->set_rules('objetivosEspecificos', 'Objetivos Específicos','trim|required'); 	

					 	if ($this->form_validation->run() == TRUE) {		 		           
					 			$dataProyecto = array(	        			
			        			'objetivosGenerales' => $this->input->post('objetivosGenerales'),     	                    
			                    'objetivosEspecificos' => $this->input->post('objetivosEspecificos'),
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../integrantes/"+<?php echo $objeto; ?>;
		        			</script><?php			 							
						}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	$this->form_validation->set_rules('objetivosGenerales', 'Objetivos Generales','trim|required');
					 	$this->form_validation->set_rules('objetivosEspecificos', 'Objetivos Específicos','trim|required'); 	

					 	if ($this->form_validation->run() == TRUE) {		 		           
					 			$dataProyecto = array(	        			
			        			'objetivosGenerales' => $this->input->post('objetivosGenerales'),     	                    
			                    'objetivosEspecificos' => $this->input->post('objetivosEspecificos'),
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>;
		        			</script><?php			 							
						}
					}

					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PEIS/objetivos', $data);
					$this->load->view('footer');
				break;
				case 'problema':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('conceptualizacionProblema', 'Conceptulización del problema','trim|required');
					 	$this->form_validation->set_rules('situacionContextual', 'Situación problemática contextual','trim|required');
					 	$this->form_validation->set_rules('marcoTeorico', 'Marco teórico','trim|required'); 	
					 	$this->form_validation->set_rules('proyectosEjecutados', 'Proyectos ejecutados','trim|required'); 	
					 	$this->form_validation->set_rules('integracionDisciplinar', 'Integración disciplinar','trim|required'); 	

					 	if ($this->form_validation->run() == TRUE) {		 		           
					 			$dataProyecto = array(	        			
			        			'conceptualizacionProblema' => $this->input->post('conceptualizacionProblema'),     	                    
			                    'situacionProblematicaContextual' => $this->input->post('situacionContextual'),
			                    'marcoTeorico' => $this->input->post('marcoTeorico'),
			                    'proyectosEjecutados' => $this->input->post('proyectosEjecutados'),
			                    'integracionDisciplinar' => $this->input->post('integracionDisciplinar'),
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");								
		        				window.location.href="../contexto-situacional/"+<?php echo $objeto; ?>;
		        			</script><?php			 							
						}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	$this->form_validation->set_rules('conceptualizacionProblema', 'Conceptulización del problema','trim|required');
					 	$this->form_validation->set_rules('situacionContextual', 'Situación problemática contextual','trim|required');
					 	$this->form_validation->set_rules('marcoTeorico', 'Marco teórico','trim|required'); 	
					 	$this->form_validation->set_rules('proyectosEjecutados', 'Proyectos ejecutados','trim|required'); 	
					 	$this->form_validation->set_rules('integracionDisciplinar', 'Integración disciplinar','trim|required'); 	

					 	if ($this->form_validation->run() == TRUE) {		 		           
					 			$dataProyecto = array(	        			
			        			'conceptualizacionProblema' => $this->input->post('conceptualizacionProblema'),     	                    
			                    'situacionProblematicaContextual' => $this->input->post('situacionContextual'),
			                    'marcoTeorico' => $this->input->post('marcoTeorico'),
			                    'proyectosEjecutados' => $this->input->post('proyectosEjecutados'),
			                    'integracionDisciplinar' => $this->input->post('integracionDisciplinar'),
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos guardados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>;
		        			</script><?php			 							
						}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PEIS/problema', $data);
					$this->load->view('footer');
				break;
				case 'contexto-situacional':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('locacionTerritorial', 'Locación territorial','trim|required');
					 	$this->form_validation->set_rules('adjunto', 'Archivo adjunto','trim'); 	
					 	$this->form_validation->set_rules('caracterizacionSomera', 'Caracterización Somera','trim|required');

					 	if ($this->form_validation->run() == TRUE) {		 		           

					 		//configuracion del upload	
						 	$config['upload_path']          = "./application/assets/bd/peis/";
			                $config['allowed_types']        = "jpg|jpeg|pdf";
			                $config['max_size']             = 40000;		                	
		                	$this->load->library('upload', $config);

		 		            if ( ! $this->upload->do_upload('adjunto')){
		                        $error = array('error' => $this->upload->display_errors());
		                        $this->load->view('footer', $error);
		                    }else{

					 			$dataProyecto = array(	        			
			        			'locacionTerritorial' => $this->input->post('locacionTerritorial'),
			        			'adjunto' => $this->upload->data('file_name'),     	                    
			                    'caracterizacionSomera' => $this->input->post('caracterizacionSomera'),
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../politicas-publicas-ods/"+<?php echo $objeto; ?>
		        			</script><?php			 							
						}}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	//configuracion del upload	
						 	$config['upload_path']          = "./application/assets/bd/peis/";
			                $config['allowed_types']        = "jpg|jpeg|pdf";
			                $config['max_size']             = 40000;		                	
		                	$this->load->library('upload', $config);

		 		            if ( ! $this->upload->do_upload('adjunto')){
		                        $error = array('error' => $this->upload->display_errors());
		                        $this->load->view('footer', $error);
		                    }else{

					 			$dataProyecto = array(	        			
			        			'locacionTerritorial' => $this->input->post('locacionTerritorial'),
			        			'adjunto' => $this->upload->data('file_name'),     	                    
			                    'caracterizacionSomera' => $this->input->post('caracterizacionSomera'),
			        			);
			        								 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>
		        			</script><?php			 							
						}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PEIS/contexto-situacional', $data);
					$this->load->view('footer');
				break;
				case 'politicas-publicas-ods':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('politicasPublicasExistentes', 'Politicas públicas existentes','trim|required');
					 	$this->form_validation->set_rules('politicasPublicasConOrg', 'Politicas públicas con organizaciones','trim|required');
					 	$this->form_validation->set_rules('ods', 'ODS','trim|required'); 

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'politicasPublicasExistentes' => $this->input->post('politicasPublicasExistentes'),                    	                    
			                    'politicasPublicasConOrg' => $this->input->post('politicasPublicasConOrg'),
			                    'ods' => $this->input->post('ods'),	                                      
			        			);

						$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
						<script type="text/javascript">
							alert("Sección completada exitosamente");
		        			window.location.href="../plan-cronograma/"+<?php echo $objeto; ?>
		       			</script><?php			 							
						}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	$this->form_validation->set_rules('politicasPublicasExistentes', 'Politicas públicas existentes','trim|required');
					 	$this->form_validation->set_rules('politicasPublicasConOrg', 'Politicas públicas con organizaciones','trim|required');
					 	$this->form_validation->set_rules('ods', 'ODS','trim|required'); 

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'politicasPublicasExistentes' => $this->input->post('politicasPublicasExistentes'),                    	                    
			                    'politicasPublicasConOrg' => $this->input->post('politicasPublicasConOrg'),
			                    'ods' => $this->input->post('ods'),	                                      
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>
		        			</script><?php			 							
						}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PEIS/politicas-publicas-ods', $data);
					$this->load->view('footer');
				break;
				case 'plan-cronograma':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('cronograma', 'Plan y cronograma de actividades','trim|required'); 	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'cronograma' => $this->input->post('cronograma'),                    	                    			                    	                                      
			        			);

						$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
						<script type="text/javascript">
							alert("Objetivo creado exitosamente");
		        			window.location.href="../coherencia-interna/"+<?php echo $objeto; ?>
		        		</script><?php			 							
						}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	$this->form_validation->set_rules('cronograma', 'Plan y cronograma de actividades','trim|required');					 	 

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'cronograma' => $this->input->post('cronograma')	                                      
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>
		        			</script><?php			 							
						}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PEIS/plan-cronograma', $data);
					$this->load->view('footer');
				break;
				case 'coherencia-interna':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('coherenciaInterna', 'Coherencia interna','trim|required'); 	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'coherenciaInterna' => $this->input->post('coherenciaInterna'),                    	                    			                    	                                      
			        			);

						$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
						<script type="text/javascript">
							alert("Sección cargada exitosamente");
		        			window.location.href="../integracion-extension-docencia-investigacion/"+<?php echo $objeto; ?>
		        		</script><?php			 							
						}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	$this->form_validation->set_rules('coherenciaInterna', 'Coherencia interna','trim|required');					 	 

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'coherenciaInterna' => $this->input->post('coherenciaInterna')	                                      
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>
		        			</script><?php			 							
						}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PEIS/coherencia-interna', $data);
					$this->load->view('footer');
				break;
				case 'integracion-extension-docencia-investigacion':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('propuestasEquipoExt', 'Propuestas del equipo extensionistas','trim|required');
					 	$this->form_validation->set_rules('propuestasCursos', 'Propuestas de capacitación de cursos','trim|required'); 	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'propuestasEquipoExt' => $this->input->post('propuestasEquipoExt'),                    	                    
			                    'propuestasCursos' => $this->input->post('propuestasCursos'),	                                      
			        			);

						$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
						<script type="text/javascript">
							alert("Sección cargada exitosamente");
		        			window.location.href="../estrategias/"+<?php echo $objeto; ?>		        				
		        			</script><?php			 							
						}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	$this->form_validation->set_rules('propuestasEquipoExt', 'Propuestas del equipo extensionistas','trim|required');
					 	$this->form_validation->set_rules('propuestasCursos', 'Propuestas de capacitación de cursos','trim|required'); 	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'propuestasEquipoExt' => $this->input->post('propuestasEquipoExt'),                    
			                    'propuestasCursos' => $this->input->post('propuestasCursos'),	                                      
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>
		        			</script><?php			 							
						}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PEIS/integracion-extension-docencia-investigacion', $data);
					$this->load->view('footer');
				break;
				case 'estrategias':
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('sostenimiento', 'Estrategias de sostenimiento','trim|required'); 	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'sostenimiento' => $this->input->post('sostenimiento'),                    	                    			                    	                                      
			        			);

						$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
						<script type="text/javascript">
							alert("Sección cargada exitosamente");
		        			window.location.href="../presupuesto/"+<?php echo $objeto; ?>
		        		</script><?php			 							
						}
					}
					if (set_value('borrador')=='borrador') {							 					
					 	$this->form_validation->set_rules('sostenimiento', 'Estrategias de sostenimiento','trim|required');					 	 

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'sostenimiento' => $this->input->post('sostenimiento')	                                      
			        			);
					 		
							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?>
							<script type="text/javascript">					
								alert("Datos cargados exitosamente");
		        				window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto; ?>
		        			</script><?php			 							
						}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PEIS/estrategias', $data);
					$this->load->view('footer');
				break;
				case 'integrantes':
					$objetoSecundario[0]='idProyecto';
					$objetoSecundario[1]=$objeto;
					if($dataBase=$this->modelos->get('persona', $objetoSecundario)){				
						$data=$data+array('dataBase2'=>$dataBase);
					}else {
						$data=$data+array('dataBase2'=>'');
					}
					if($dataBase3=$this->modelos->get('participantedirecto', $objetoSecundario)){				
						$data=$data+array('dataBase3'=>$dataBase3);
					}else {
						$data=$data+array('dataBase3'=>'');
					}
					if($dataBase4=$this->modelos->get('palabraclave', $objetoSecundario)){				
						$data=$data+array('dataBase4'=>$dataBase4);
					}else {
						$data=$data+array('dataBase4'=>'');
					}
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('nombreDirector', 'Nombre completo','trim|required');
					 	$this->form_validation->set_rules('dniDirector', 'Documento nacional de identidad','trim|required');
					 	$this->form_validation->set_rules('correoDirector', 'Correo electrónico','trim|required'); 	
					 	$this->form_validation->set_rules('tituloDirector', 'Teléfono','trim|required');
					 	$this->form_validation->set_rules('cargoDirector', 'Cargo','trim|required'); 
					 	$this->form_validation->set_rules('unidadAcademicaDirector', 'Unidad académica','trim|required');
					 	$this->form_validation->set_rules('domicilioDirector', 'Domicilio','trim|required');
					 	$this->form_validation->set_rules('telefonoDirector', 'Telefóno','trim|required');
					 	$this->form_validation->set_rules('clasDirector', 'Clasificación','trim|required');	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('nombreDirector'),
								'dni' => $this->input->post('dniDirector'),                    
			                    'correo' => $this->input->post('correoDirector'),			                    
			                    'titulo' => $this->input->post('tituloDirector'),
			                    'cargo' => $this->input->post('cargoDirector'),
			                    'unidadAcademica' => $this->input->post('unidadAcademicaDirector'),
			                    'domicilio' => $this->input->post('domicilioDirector'),
			                    'telefono' => $this->input->post('telefonoDirector'),
			                    'clasificacion' => $this->input->post('clasDirector'),
			                    'idproyecto' => $this->input->post('idProyecto')			                    
			        			);

						$this->modelos->insertar("persona", $dataProyecto);?><script type="text/javascript">
							alert("Añadido exitosamente");
		        			window.location.href="../integrantes/"+<?php echo $objeto; ?></script><?php			 							
						}
					}
					if (set_value('envioMod')=='envioMod') {							 					
					 	$this->form_validation->set_rules('nombreDirector', 'Nombre completo','trim|required');
					 	$this->form_validation->set_rules('dniDirector', 'Documento nacional de identidad','trim|required');
					 	$this->form_validation->set_rules('correoDirector', 'Correo electrónico','trim|required'); 	
					 	$this->form_validation->set_rules('tituloDirector', 'Teléfono','trim|required');
					 	$this->form_validation->set_rules('cargoDirector', 'Cargo','trim|required'); 
					 	$this->form_validation->set_rules('unidadAcademicaDirector', 'Unidad académica','trim|required');
					 	$this->form_validation->set_rules('domicilioDirector', 'Domicilio','trim|required');
					 	$this->form_validation->set_rules('telefonoDirector', 'Telefóno','trim|required');
					 	$this->form_validation->set_rules('clasDirector', 'Clasificación','trim|required');	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('nombreDirector'),
								'dni' => $this->input->post('dniDirector'),                    
			                    'correo' => $this->input->post('correoDirector'),			                    
			                    'titulo' => $this->input->post('tituloDirector'),
			                    'cargo' => $this->input->post('cargoDirector'),
			                    'unidadAcademica' => $this->input->post('unidadAcademicaDirector'),
			                    'domicilio' => $this->input->post('domicilioDirector'),
			                    'telefono' => $this->input->post('telefonoDirector'),
			                    'clasificacion' => $this->input->post('clasDirector'),                    
			        			);
					 			$idmod = $this->input->post('idObjeto');
						$this->modelos->update("persona", $idmod, $dataProyecto);?><script type="text/javascript">
							alert("Modificado exitosamente");
		        			window.location.href="../integrantes/"+<?php echo $objeto; ?></script><?php			 							
						}
					}
					if (set_value('envioEsp')=='envioEsp') {							 					
					 	$this->form_validation->set_rules('nombreEspecialista', 'Nombre completo','trim|required');
					 	$this->form_validation->set_rules('dniEspecialista', 'Documento nacional de identidad','trim|required');
					 	$this->form_validation->set_rules('correoEspecialista', 'Correo electrónico','trim|required'); 	
					 	$this->form_validation->set_rules('tituloEspecialista', 'Teléfono','trim|required');
					 	$this->form_validation->set_rules('cargoEspecialista', 'Cargo','trim|required'); 					 	
					 	$this->form_validation->set_rules('domicilioEspecialista', 'Domicilio','trim|required');
					 	$this->form_validation->set_rules('telefonoEspecialista', 'Telefóno','trim|required');
					 	$this->form_validation->set_rules('funcionEspecialista', 'Función','trim|required');	
					 	$this->form_validation->set_rules('pertenenciaInstitucional', 'Función','trim|required');	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('nombreEspecialista'),
								'dni' => $this->input->post('dniEspecialista'),                    
			                    'correo' => $this->input->post('correoEspecialista'),			                    
			                    'titulo' => $this->input->post('tituloEspecialista'),
			                    'cargo' => $this->input->post('cargoEspecialista'),			                    
			                    'domicilio' => $this->input->post('domicilioEspecialista'),
			                    'telefono' => $this->input->post('telefonoEspecialista'),
			                    'funcion' => $this->input->post('funcionEspecialista'),
			                    'pertenenciaInstitucional' => $this->input->post('pertenenciaInstitucional'),
			                    'idproyecto' => $this->input->post('idProyecto')			                    
			        			);

						$this->modelos->insertar("persona", $dataProyecto);?><script type="text/javascript">
							alert("Añadido exitosamente");
		        			window.location.href="../integrantes/"+<?php echo $objeto; ?></script><?php			 							
						}
					}
					if (set_value('envioEspMod')=='envioEspMod') {							 					
					 	$this->form_validation->set_rules('nombreEspecialista', 'Nombre completo','trim|required');
					 	$this->form_validation->set_rules('dniEspecialista', 'Documento nacional de identidad','trim|required');
					 	$this->form_validation->set_rules('correoEspecialista', 'Correo electrónico','trim|required'); 	
					 	$this->form_validation->set_rules('tituloEspecialista', 'Teléfono','trim|required');
					 	$this->form_validation->set_rules('cargoEspecialista', 'Cargo','trim|required'); 					 	
					 	$this->form_validation->set_rules('domicilioEspecialista', 'Domicilio','trim|required');
					 	$this->form_validation->set_rules('telefonoEspecialista', 'Telefóno','trim|required');
					 	$this->form_validation->set_rules('funcionEspecialista', 'Función','trim|required');	
					 	$this->form_validation->set_rules('pertenenciaInstitucional', 'Función','trim|required');	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('nombreEspecialista'),
								'dni' => $this->input->post('dniEspecialista'),                    
			                    'correo' => $this->input->post('correoEspecialista'),			                    
			                    'titulo' => $this->input->post('tituloEspecialista'),
			                    'cargo' => $this->input->post('cargoEspecialista'),			                    
			                    'domicilio' => $this->input->post('domicilioEspecialista'),
			                    'telefono' => $this->input->post('telefonoEspecialista'),
			                    'funcion' => $this->input->post('funcionEspecialista'),
			                    'pertenenciaInstitucional' => $this->input->post('pertenenciaInstitucional'),
			                    
			        			);

						$idmod = $this->input->post('idObjeto');
						$this->modelos->update("persona", $idmod, $dataProyecto);?><script type="text/javascript">
							alert("Modificado exitosamente");
		        			window.location.href="../integrantes/"+<?php echo $objeto; ?></script><?php			 							
						}
					}
					if (set_value('envioInt')=='envioInt') {							 					
					 	$this->form_validation->set_rules('nombre', 'Nombre completo','trim|required');
					 	$this->form_validation->set_rules('dni', 'Documento nacional de identidad','trim|required');
					 	$this->form_validation->set_rules('correo', 'Correo electrónico','trim|required'); 	
					 	$this->form_validation->set_rules('titulo', 'Teléfono','trim|required');
					 	$this->form_validation->set_rules('cargo', 'Cargo','trim|required'); 
					 	$this->form_validation->set_rules('unidadAcademica', 'Unidad académica','trim|required');
					 	$this->form_validation->set_rules('domicilio', 'Domicilio','trim|required');
					 	$this->form_validation->set_rules('telefono', 'Telefóno','trim|required');
					 	$this->form_validation->set_rules('funcion', 'Función','trim|required');	
					 	$this->form_validation->set_rules('profesion', 'Función','trim|required');
					 	$this->form_validation->set_rules('actividades', 'Actividades a cargo','trim|required');

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('nombre'),
								'dni' => $this->input->post('dni'),                    
			                    'correo' => $this->input->post('correo'),			                    
			                    'titulo' => $this->input->post('titulo'),
			                    'cargo' => $this->input->post('cargo'),
			                    'unidadAcademica' => $this->input->post('unidadAcademica'),
			                    'domicilio' => $this->input->post('domicilio'),
			                    'telefono' => $this->input->post('telefono'),
			                    'funcion' => $this->input->post('funcion'),
			                    'profesion' => $this->input->post('profesion'),
			                    'actividadesACargo' => $this->input->post('actividades'),
			                    'idproyecto' => $this->input->post('idProyecto')			                    
			        			);

						$this->modelos->insertar("persona", $dataProyecto);?><script type="text/javascript">
							alert("Añadido exitosamente");
		        			window.location.href="../integrantes/"+<?php echo $objeto; ?></script><?php			 							
						}
					}
					if (set_value('envioIntMod')=='envioIntMod') {							 					
					 	$this->form_validation->set_rules('nombre', 'Nombre completo','trim|required');
					 	$this->form_validation->set_rules('dni', 'Documento nacional de identidad','trim|required');
					 	$this->form_validation->set_rules('correo', 'Correo electrónico','trim|required'); 	
					 	$this->form_validation->set_rules('titulo', 'Teléfono','trim|required');
					 	$this->form_validation->set_rules('cargo', 'Cargo','trim|required'); 
					 	$this->form_validation->set_rules('unidadAcademica', 'Unidad académica','trim|required');
					 	$this->form_validation->set_rules('domicilio', 'Domicilio','trim|required');
					 	$this->form_validation->set_rules('telefono', 'Telefóno','trim|required');
					 	$this->form_validation->set_rules('funcion', 'Función','trim|required');	
					 	$this->form_validation->set_rules('profesion', 'Función','trim|required');
					 	$this->form_validation->set_rules('actividades', 'Actividades a cargo','trim|required');

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('nombre'),
								'dni' => $this->input->post('dni'),                    
			                    'correo' => $this->input->post('correo'),			                    
			                    'titulo' => $this->input->post('titulo'),
			                    'cargo' => $this->input->post('cargo'),
			                    'unidadAcademica' => $this->input->post('unidadAcademica'),
			                    'domicilio' => $this->input->post('domicilio'),
			                    'telefono' => $this->input->post('telefono'),
			                    'funcion' => $this->input->post('funcion'),
			                    'profesion' => $this->input->post('profesion'),
			                    'actividadesACargo' => $this->input->post('actividades'),			                    
			        			);

						$idmod = $this->input->post('idObjeto');
						$this->modelos->update("persona", $idmod, $dataProyecto);?><script type="text/javascript">
							alert("Modificado exitosamente");
		        			window.location.href="../integrantes/"+<?php echo $objeto; ?></script><?php			 							
						}
					}
					if (set_value('envioVol')=='envioVol') {							 					
					 	$this->form_validation->set_rules('voluntario', 'Descripción de los voluntarios','trim|required');	 	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'voluntario' => $this->input->post('voluntario'),								
			                    'idProyecto' => $this->input->post('idProyecto')			                    
			        			);

						$this->modelos->insertar("persona", $dataProyecto);?><script type="text/javascript">
							alert("Añadido exitosamente");
		        			window.location.href="../integrantes/"+<?php echo $objeto; ?></script><?php			 							
						}
					}
					if (set_value('envioVolMod')=='envioVolMod') {							 					
					 	$this->form_validation->set_rules('voluntario', 'Descripción de los voluntarios','trim|required');	 	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'voluntario' => $this->input->post('voluntario'),											                    			                    
			        			);

						$idmod = $this->input->post('idObjeto');
						$this->modelos->update("persona", $idmod, $dataProyecto);?><script type="text/javascript">
							alert("Modificado exitosamente");
		        			window.location.href="../integrantes/"+<?php echo $objeto; ?></script><?php			 							
						}
					}
					if (set_value('envioPC')=='envioPC') {							 					
					 	$this->form_validation->set_rules('nombre', 'Palabra clave','trim|required');	 	

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('nombre'),								
			                    'idProyecto' => $this->input->post('idProyecto')			                    
			        			);

						$this->modelos->insertar("palabraclave", $dataProyecto);?><script type="text/javascript">
							alert("Añadido exitosamente");
		        			window.location.href="../integrantes/"+<?php echo $objeto; ?></script><?php			 							
						}
					}
					if (set_value('envioPar')=='envioPar') {							 					
					 	$this->form_validation->set_rules('destinatario', 'Destinatario','trim|required');
					 	$this->form_validation->set_rules('actividades', 'Actividades','trim|required');			

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'destinatario' => $this->input->post('destinatario'),								
			                    'actividades' => $this->input->post('actividades'),
			                    'idProyecto' => $this->input->post('idProyecto')			                    
			        			);

						$this->modelos->insertar("participantedirecto", $dataProyecto);?><script type="text/javascript">
							alert("Añadido exitosamente");
		        			window.location.href="../integrantes/"+<?php echo $objeto; ?></script><?php			 							
						}
					}
					if (set_value('envioParMod')=='envioParMod') {							 					
					 	$this->form_validation->set_rules('destinatario', 'Destinatario','trim|required');
					 	$this->form_validation->set_rules('actividades', 'Actividades','trim|required');			

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'destinatario' => $this->input->post('destinatario'),								
			                    'actividades' => $this->input->post('actividades'),
			                    			                    
			        			);

						$idmod = $this->input->post('idObjeto');
						$this->modelos->update("participantedirecto", $idmod, $dataProyecto);?><script type="text/javascript">
							alert("Modificado exitosamente");
		        			window.location.href="../integrantes/"+<?php echo $objeto; ?></script><?php			 							
						}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PEIS/integrantes', $data);
					$this->load->view('footer');
				break;
				case 'instituciones':
					//busqueda de oinstituciones con el idproyecto
					$objetoSecundario[0]='idProyecto';
					$objetoSecundario[1]=$objeto;
					if($dataBase=$this->modelos->get('institucion', $objetoSecundario)){				
						$data=$data+array('dataBase2'=>$dataBase);
					}else {
						$data=$data+array('dataBase2'=>'');
					}					
					if($dataBase3=$this->modelos->get('aval', $objetoSecundario)){				
						$data=$data+array('dataBase3'=>$dataBase3);
					}else {
						$data=$data+array('dataBase3'=>'');
					}
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('denominacion', 'Denominación de la Institución','trim|required');
					 	$this->form_validation->set_rules('correoDirector', 'Correo electrónico del director','trim|required'); 	
					 	$this->form_validation->set_rules('telefonoInstitucion', 'Teléfono de la Institución','trim|required');
					 	$this->form_validation->set_rules('domicilioInstitucion', 'Domicilio de la Institución','trim|required'); 
					 	$this->form_validation->set_rules('antecedentes', 'Antecedentes','trim|required');
					 	$this->form_validation->set_rules('nombreAutoridad', 'Nombre de la Autoridad','trim|required');
					 	$this->form_validation->set_rules('dniAutoridad', 'Dni de la Autoridad','trim|required');
					 	$this->form_validation->set_rules('correoAutoridad', 'Correo electrónico de la Autoridad','trim|required');
					 	$this->form_validation->set_rules('nombreResponsable', 'Nombre del Responsable','trim|required');
					 	$this->form_validation->set_rules('dniResponsable', 'Dni del Responsable','trim|required');
					 	$this->form_validation->set_rules('correoResponsable', 'Correo electrónico del Responsable','trim|required');

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'denominacion' => $this->input->post('denominacion'),                    	                    
			                    'correo' => $this->input->post('correoDirector'),
			                    'domicilio' => $this->input->post('domicilioInstitucion'),
			                    'telefono' => $this->input->post('telefonoInstitucion'),
			                    'antecedentes' => $this->input->post('antecedentes'),
			                    'nombreAutoridad' => $this->input->post('nombreAutoridad'),
			                    'dniAutoridad' => $this->input->post('dniAutoridad'),
			                    'correoAutoridad' => $this->input->post('correoAutoridad'),
			                    'nombreResponsable' => $this->input->post('nombreResponsable'),
			                    'dniResponsable' => $this->input->post('dniResponsable'),
			                    'correoResponsable' => $this->input->post('correoResponsable'),
			                    'idProyecto' => $this->input->post('idproyecto')
			        			);

						$this->modelos->insertar("institucion", $dataProyecto);?>
						<script type="text/javascript">
							alert("Institución añadida exitosamente");
							window.location.href="../instituciones/"+<?php echo $objeto; ?>
		        		</script><?php			 							
						}
					}
					if (set_value('modificar')=='modificar') {							 					
					 	$this->form_validation->set_rules('denominacion', 'Denominación de la Institución','trim|required');
					 	$this->form_validation->set_rules('correoDirector', 'Correo electrónico del director','trim|required'); 	
					 	$this->form_validation->set_rules('telefonoInstitucion', 'Teléfono de la Institución','trim|required');
					 	$this->form_validation->set_rules('domicilioInstitucion', 'Domicilio de la Institución','trim|required'); 
					 	$this->form_validation->set_rules('antecedentes', 'Antecedentes','trim|required');
					 	$this->form_validation->set_rules('nombreAutoridad', 'Nombre de la Autoridad','trim|required');
					 	$this->form_validation->set_rules('dniAutoridad', 'Dni de la Autoridad','trim|required');
					 	$this->form_validation->set_rules('correoAutoridad', 'Correo electrónico de la Autoridad','trim|required');
					 	$this->form_validation->set_rules('nombreResponsable', 'Nombre del Responsable','trim|required');
					 	$this->form_validation->set_rules('dniResponsable', 'Dni del Responsable','trim|required');
					 	$this->form_validation->set_rules('correoResponsable', 'Correo electrónico del Responsable','trim|required');

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'denominacion' => $this->input->post('denominacion'),                    	                    
			                    'correo' => $this->input->post('correoDirector'),
			                    'domicilio' => $this->input->post('domicilioInstitucion'),
			                    'telefono' => $this->input->post('telefonoInstitucion'),
			                    'antecedentes' => $this->input->post('antecedentes'),
			                    'nombreAutoridad' => $this->input->post('nombreAutoridad'),
			                    'dniAutoridad' => $this->input->post('dniAutoridad'),
			                    'correoAutoridad' => $this->input->post('correoAutoridad'),
			                    'nombreResponsable' => $this->input->post('nombreResponsable'),
			                    'dniResponsable' => $this->input->post('dniResponsable'),
			                    'correoResponsable' => $this->input->post('correoResponsable'),			                    
			        			);
					 	$institucion = $this->input->post('idObjeto');
						$this->modelos->update("institucion",$institucion, $dataProyecto);?>
						<script type="text/javascript">
							alert("Institución modificada exitosamente");
							window.location.href="../../instituciones/"+<?php echo $objeto; ?>
		        		</script><?php			 							
						}
					}
					if (set_value('envioAval')=='envioAval') {							 					
					 	$this->form_validation->set_rules('nombreAval', 'Nombre del Aval','trim|required');
					 	$this->form_validation->set_rules('cargoAval', 'Cargo del Aval','trim|required'); 	
					 	$this->form_validation->set_rules('correoAval', 'Correo del Aval','trim|required');
					 	$this->form_validation->set_rules('telefonoAval', 'Teléfono del Aval','trim|required'); 

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('nombreAval'),                    	                    
			                    'cargo' => $this->input->post('cargoAval'),
			                    'correo' => $this->input->post('correoAval'),
			                    'telefono' => $this->input->post('telefonoAval'),			                    
			                    'idProyecto' => $this->input->post('idproyecto')
			        			);

						$this->modelos->insertar("aval", $dataProyecto);?>
						<script type="text/javascript">
							alert("Aval añadida exitosamente");
							window.location.href="../instituciones/"+<?php echo $objeto; ?>
		        		</script><?php			 							
						}
					}
					if (set_value('modificarAval')=='modificarAval') {							 					
					 	$this->form_validation->set_rules('nombreAval', 'Nombre del Aval','trim|required');
					 	$this->form_validation->set_rules('cargoAval', 'Cargo del Aval','trim|required'); 	
					 	$this->form_validation->set_rules('correoAval', 'Correo del Aval','trim|required');
					 	$this->form_validation->set_rules('telefonoAval', 'Teléfono del Aval','trim|required'); 

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('nombreAval'),                    	                    
			                    'cargo' => $this->input->post('cargoAval'),
			                    'correo' => $this->input->post('correoAval'),
			                    'telefono' => $this->input->post('telefonoAval'),                    
			        			);

						$aval = $this->input->post('idObjeto');
						$this->modelos->update("aval",$aval, $dataProyecto);?>
						<script type="text/javascript">
							alert("Aval modificada exitosamente");
							window.location.href="../instituciones/"+<?php echo $objeto; ?>
		        		</script><?php			 							
						}
					}					
					if (set_value('envioAdj') == 'envioAdj') {							 					
					 	$this->form_validation->set_rules('adjunto', 'Archivo adjunto','trim');						 	

					 	if ($this->form_validation->run() == TRUE) {		 		           

					 		//configuracion del upload	
						 	$config['upload_path']          = "./application/assets/bd/peis/aval";
			                $config['allowed_types']        = "jpg|jpeg|pdf";
			                $config['max_size']             = 40000;		                	
		                	$this->load->library('upload', $config);
							
		 		            if ( ! $this->upload->do_upload('adjunto')){
		                        $error = array('error' => $this->upload->display_errors());
		                        $this->load->view('footer', $error);
		 		           	}else{
					 			$dataProyecto = array(
			        			'avalAdjunto' => $this->upload->data('file_name')			        			
			        			);

							$this->modelos->update("proyectos-gestor", $objeto, $dataProyecto);?><script type="text/javascript">
							alert("Añadido exitosamente");
		        			window.location.href="../instituciones/"+<?php echo $objeto; ?></script><?php			 							
							}
						}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PEIS/instituciones', $data);
					$this->load->view('footer');
				break;
				case 'presupuesto':
					$objetoSecundario[0]='idProyecto';
					$objetoSecundario[1]=$objeto;
					if($dataBase=$this->modelos->get('presupuesto', $objetoSecundario)){				
						$data=$data+array('dataBase2'=>$dataBase);
					}else {
						$data=$data+array('dataBase2'=>'');
					}	
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('rubroitem', 'Rubro','trim|required');
					 	$this->form_validation->set_rules('actividadeItem', 'Actividades','trim|required'); 	
					 	$this->form_validation->set_rules('montoItem', 'Monto','trim|required');

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('rubroitem'),                    	                    
			                    'actividades' => $this->input->post('actividadeItem'),                                     
			                    'monto' => $this->input->post('montoItem'),
			                    'idProyecto' => $this->input->post('idproyecto')
			        			);

						$this->modelos->insertar("presupuesto", $dataProyecto);?><script type="text/javascript">
							alert("Item añadido exitosamente");
		        			window.location.href="../presupuesto/"+<?php echo $objeto; ?></script><?php			 							
						}
					}
					if (set_value('modificarPresupuesto')=='modificarPresupuesto') {							 					
					 	$this->form_validation->set_rules('rubroitem', 'Rubro','trim|required');
					 	$this->form_validation->set_rules('actividadeItem', 'Actividades','trim|required'); 	
					 	$this->form_validation->set_rules('montoItem', 'Monto','trim|required');

					 	if ($this->form_validation->run() == TRUE) {
		 		           
					 			$dataProyecto = array(	        			
			        			'nombre' => $this->input->post('rubroitem'),                    	                    
			                    'actividades' => $this->input->post('actividadeItem'),                                     
			                    'monto' => $this->input->post('montoItem'),			                    
			        			);
			        			$objetoPresupuesto = $this->input->post('idObjeto');			                    

						$this->modelos->update("presupuesto", $objetoPresupuesto, $dataProyecto);?><script type="text/javascript">
							alert("Item modificado exitosamente");
		        			window.location.href="../presupuesto/"+<?php echo $objeto; ?></script><?php			 							
						}
						
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PEIS/presupuesto', $data);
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





	public function nuevoProyectoPED(){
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

			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearProyectoPED', $dataCon);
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

	public function nuevoProyectoPED2(){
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

			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearProyectoPED2', $dataCon);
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

	public function nuevoProyectoPEII(){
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

			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearProyectoPEII', $dataCon);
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
	public function nuevoProyectoPEII2(){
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

			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearProyectoPEII2', $dataCon);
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

	public function nuevoProyectoPEII3(){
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

			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearProyectoPEII3', $dataCon);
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

	public function resolucionesDiplomaturas(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			if($dataBase=$this->modelos->mostrar('diplomatura')){
				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/diplomas', $data);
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
	public function crearDiplomaturas(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);
						
			if (set_value('envio')=='envio') {							 	
			 	$this->form_validation->set_rules('nombrediplomatura', 'Nombre de la diplomatura','trim|required');
			 	$this->form_validation->set_rules('resolucion', 'Enlance de la resolución','trim|required');
			 	$this->form_validation->set_rules('descripcion', 'Descripción','trim|required');			 	
			 	$this->form_validation->set_rules('adjunto', 'Archivo adjunto','trim');
			 	if ($this->form_validation->run() == TRUE) {
			 		
				 	//configuracion del upload	
				 	$config['upload_path']          = "./application/assets/bd/diplomatura/";
	                $config['allowed_types']        = "gif|jpg|png|jpeg";
	                $config['max_size']             = 3000;
                	$config['max_width']            = 4000;
                	$config['max_height']           = 4000;	                
                	$this->load->library('upload', $config);

 		            if ( ! $this->upload->do_upload('adjunto')){
                        $error = array('error' => $this->upload->display_errors());
                        $this->load->view('footer', $error);
                    }else{
                    	$dataDiplomatura = array(
	        			'titulo' => $this->input->post('nombrediplomatura'),	        			
	        			'descripcion' => $this->input->post('descripcion'),
	        			'resolucion' => $this->input->post('resolucion'),                    
	                    'adjunto' => $this->upload->data('file_name'),                                 
	        			);                        
                        $this->modelos->insertar("diplomatura", $dataDiplomatura);?><script type="text/javascript">
								alert("Resolución de diplmatura creada exitosamente");
        						window.location.href="../menu/resolucionesDiplomaturas"	</script><?php
                	}
            	}
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/crearDiplomas', $dataCon);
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
	public function diplomaturas_admin(){
		if ($this->session->userdata('acceso')== 'admin') {
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);

			if($dataBase=$this->modelos->mostrar('diplomatura')){
				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			$this->load->view('panelAdmin/sidebar');
			$this->load->view('panelAdmin/diplomaturas', $data);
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
				case 'peis':
					$objetoSecundario[0] = 'id';
					$objetoSecundario[1] = $dataBase[0]['idusuario'];
					if($dataBaseUser=$this->modelos->get('usuario', $objetoSecundario)){
						$data = $data + array('dataBaseUser'=>$dataBaseUser);
					}else{
						$data = $data + array('dataBaseUser'=>'');
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PEIS/proyecto', $data);
					$this->load->view('footer');
					break;
				case 'proyectos-gestor':
					$objetoSecundario[0] = 'id';
					$objetoSecundario[1] = $dataBase[0]['idusuario'];
					if($dataBaseUser=$this->modelos->get('usuario', $objetoSecundario)){
						$data = $data + array('dataBaseUser'=>$dataBaseUser);
					}else{
						$data = $data + array('dataBaseUser'=>'');
					}
					if ($dataBase[0]['proyecto-tipo']=="peis") {
						$this->load->view('panelAdmin/sidebar');
						$this->load->view('panelAdmin/PEIS/proyecto', $data);
						$this->load->view('footer');
					}elseif($dataBase[0]['proyecto-tipo']=="ped"){
						$this->load->view('panelAdmin/sidebar');
						$this->load->view('panelAdmin/PED/proyecto', $data);
						$this->load->view('footer');
					}elseif($dataBase[0]['proyecto-tipo']=="peii"){
						$this->load->view('panelAdmin/sidebar');
						$this->load->view('panelAdmin/PEII/proyecto', $data);
						$this->load->view('footer');
					}
					
					break;
				case 'ped':
					$objetoSecundario[0] = 'id';
					$objetoSecundario[1] = $dataBase[0]['idusuario'];
					if($dataBaseUser=$this->modelos->get('usuario', $objetoSecundario)){
						$data = $data + array('dataBaseUser'=>$dataBaseUser);
					}else{
						$data = $data + array('dataBaseUser'=>'');
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/PED/proyecto', $data);
					$this->load->view('footer');
					break;
				case 'curso':
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/resCurso', $data);
					$this->load->view('footer');
					break;
				case 'diplomatura':
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/diploma', $data);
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
			 case 'proyectos-gestor':
			 	if($dataBase[0]['proyecto-tipo'] == "ped"){	
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('nombreProyecto', 'Nombre del proyecto','trim|required');			 						 	
					 	$this->form_validation->set_rules('unidadAcademica', 'Unidad académica','trim|required');
					 	if ($this->form_validation->run() == TRUE) {

					 			$data = array(
			        			'nombre' => mb_strtoupper($this->input->post('nombreProyecto')),                	                    
			                    'unidadAcademica' => $this->input->post('unidadAcademica'),                                        
			        			);
					 			//$idMod=$this->input->post('idproyecto');
								$this->modelos->update("proyectos-gestor", $objeto, $data);?><script type="text/javascript">
								alert("Proyecto modificado exitosamente");
        						window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto ?>	</script><?php
					 		#}					 							
						}
					}			
				
				$this->load->view('panelAdmin/sidebar');
				$this->load->view('panelAdmin/PED/temporal', $data);
				$this->load->view('footer');
				}else{
					if (set_value('envio')=='envio') {							 					
					 	$this->form_validation->set_rules('nombreProyecto', 'Nombre del proyecto','trim|required');			 						 	
					 	$this->form_validation->set_rules('unidadAcademica', 'Unidad académica','trim|required');
					 	$this->form_validation->set_rules('duracion', 'Duración','trim|required');
					 	if ($this->form_validation->run() == TRUE) {

					 			$data = array(
			        			'nombre' => mb_strtoupper($this->input->post('nombreProyecto')),
			                    'unidadAcademica' => $this->input->post('unidadAcademica'),
			                    'duracion' => $this->input->post('duracion'),
			        			);
					 			//$idMod=$this->input->post('idproyecto');
								$this->modelos->update("proyectos-gestor", $objeto, $data);?><script type="text/javascript">
								alert("Proyecto modificado exitosamente");
        						window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $objeto ?>	</script><?php
					 		#}					 							
						}
					}			
				
				$this->load->view('panelAdmin/sidebar');
				$this->load->view('panelAdmin/PEIS/temporal', $data);
				$this->load->view('footer');

				}
				break;		 	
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
				case 'diplomatura':
					if (set_value('envio')=='envio') {							 	
				 	$this->form_validation->set_rules('nombrediplomatura', 'Nombre del la diplomatura','trim|required');
				 	$this->form_validation->set_rules('resolucion', 'Enlance de la resolución','trim|required');
				 	$this->form_validation->set_rules('descripcion', 'Descripción','trim|required');				 	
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
		        			'titulo' => $this->input->post('nombrediplomatura'),	        			
		        			'descripcion' => $this->input->post('descripcion'),
		        			'resolucion' => $this->input->post('resolucion'),                    
		                    
		                    #'adjunto' => $this->upload->data('file_name'),                                 
		        			);                        
	                        $idMod=$this->input->post('idRes');
							$this->modelos->update("diplomatura", $idMod, $data);?><script type="text/javascript">
								alert("Diplomatura modificado exitosamente");
        						window.location.href="../../resolucionesDiplomaturas"	</script><?php
	                	#}
	            	}
				}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/diplomaModificar', $data);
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
					 	$this->form_validation->set_rules('inscripcion', 'Link de Inscripción','trim|required');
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
			                    'inscripcion' => $this->input->post('inscripcion'),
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
        						window.location.href="../resolucionesDiplomaturas"	</script><?php
	                	
	            		}
					}
					$this->load->view('panelAdmin/sidebar');
					$this->load->view('panelAdmin/Objeto/modificarAdjunto', $data);
					$this->load->view('footer');
					break;
				case 'diplomatura':
					if (set_value('envio')=='envio') {					 		
					 	//configuracion del upload	
					 	$config['upload_path']          = "./application/assets/bd/diplomatura/";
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
								alert("Diplomatura modificado exitosamente");
        						window.location.href="../resolucionesDiplomaturas"	</script><?php
	                	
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
			 	case 'proyectos-gestor':		
					if (set_value('envio')=='envio') {					 	
					 		$data = array(
			        			'estado' => $this->input->post('estado'),			        			                    
			        			);
					 			$idMod=$this->input->post('idproyecto');
								$this->modelos->update("proyectos-gestor", $idMod, $data);?><script type="text/javascript">
								alert("Estado modificado exitosamente");
        						window.location.href="../../mostrarObjeto/proyectos-gestor/"+<?php echo $idMod; ?></script><?php							
					 		}					 																	
				$this->load->view('panelAdmin/sidebar');
				$this->load->view('panelAdmin/Objeto/proyectoModificarEstadoGestor', $data);
				$this->load->view('footer');
				break;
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
				case 'peis':		
					if (set_value('envio')=='envio') {					 	
					 		$data = array(
			        			'estado' => $this->input->post('estado'),			        			                    
			        			);
					 			$idMod=$this->input->post('idproyecto');
								$this->modelos->update("peis", $idMod, $data);?><script type="text/javascript">
								alert("Estado modificado exitosamente");
        						window.location.href="../../proyectosAdmin"	</script><?php							
					 		}					 																	
				$this->load->view('panelAdmin/sidebar');
				$this->load->view('panelAdmin/PEIS/proyectoModificarEstadoPeis', $data);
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
			 	$this->form_validation->set_rules('inscripcion', 'Link de Inscripción','trim|required');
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
	                    'inscripcion' => $this->input->post('inscripcion'),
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
			$config['attributes'] = array('class' => 'page-link');
		    $config['full_tag_open'] = '<ul class="pagination">';
		    $config['full_tag_close'] = '</ul>';
		    $config['cur_tag_open'] ='<li class="page-item disabled"><a class="page-link" href="#" tabindex="-1">';
		    $config['num_tag_open'] =
		    $config['first_tag_open'] =
		    $config['last_tag_open'] =
		    $config['next_tag_open'] =
		    $config['prev_tag_open'] = '<li class="page-item">';
		    $config['cur_tag_close'] = '</a></li>';
		    $config['num_tag_close'] =
		    $config['first_tag_close'] =
		    $config['last_tag_close'] =
		    $config['next_tag_close'] =
		    $config['prev_tag_close'] = '</li>';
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

	public function generarPDF($objeto='PED'){
		if ($this->session->userdata('acceso')== 'admin'){
			$this->load->view('head');
			$idusuario=$this->session->userdata('usuario');		
					$id[0]='id';
					$id[1]=$idusuario;					
					$resultadoCon=$this->modelos->get('usuario',$id);
						$dataCon=array('usuario'=>$resultadoCon);		
			//PROYECTO
			$objetoFinal[0]='id';
			$objetoFinal[1]=$objeto;
			if($dataBase=$this->modelos->get('proyectos-gestor', $objetoFinal)){				
				$data=array('dataBase'=>$dataBase);
			}else {
				$data=array('dataBase'=>'');
			}
			//INTEGRANTE
			$objetoSecundario[0]='idproyecto';
			$objetoSecundario[1]=$objeto;
			if($dataBase2=$this->modelos->get('persona', $objetoSecundario)){				
						$data=$data+array('dataBase2'=>$dataBase2);
					}else {
						$data=$data+array('dataBase2'=>'');
					}
			$objetoSecundario[0]='idProyecto';
			$objetoSecundario[1]=$objeto;
					if($dataBase3=$this->modelos->get('participantedirecto', $objetoSecundario)){				
						$data=$data+array('dataBase3'=>$dataBase3);
					}else {
						$data=$data+array('dataBase3'=>'');
					}
					if($dataBase4=$this->modelos->get('palabraclave', $objetoSecundario)){				
						$data=$data+array('dataBase4'=>$dataBase4);
					}else {
						$data=$data+array('dataBase4'=>'');
					}
			//INTITUCION
			if($dataBase5=$this->modelos->get('institucion', $objetoSecundario)){				
						$data=$data+array('dataBase5'=>$dataBase5);
					}else {
						$data=$data+array('dataBase5'=>'');
					}					
					if($dataBase6=$this->modelos->get('aval', $objetoSecundario)){				
						$data=$data+array('dataBase6'=>$dataBase6);
					}else {
						$data=$data+array('dataBase6'=>'');
					}
			//PRESUPUESTO
					if($dataBase7=$this->modelos->get('presupuesto', $objetoSecundario)){				
						$data=$data+array('dataBase7'=>$dataBase7);
					}else {
						$data=$data+array('dataBase7'=>'');
					}	

			

		#carga de datos Proyeto
		  $titulo = ($dataBase[0]['titulo']);
		  $duracion = ($dataBase[0]['duracion']);
		  $unidadAcademica = ($dataBase[0]['unidadAcademica']);
		  $objetivosGenerales = utf8_decode($dataBase[0]['objetivosGenerales']);
		  $objetivosEspecificos = ($dataBase[0]['objetivosEspecificos']);
		  $conceptualizacionProblema = "a : ".($dataBase[0]['conceptualizacionProblema']);
		  $situacionProblematicaContextual = ($dataBase[0]['situacionProblematicaContextual']);
		  $marcoTeorico = ($dataBase[0]['marcoTeorico']);
		  $proyectosEjecutados = ($dataBase[0]['proyectosEjecutados']);
		  $integracionDisciplinar = ($dataBase[0]['integracionDisciplinar']);
		  $locacionTerritorial = ($dataBase[0]['locacionTerritorial']);
		  $caracterizacionSomera = ($dataBase[0]['caracterizacionSomera']);
		  $politicasPublicasExistentes = ($dataBase[0]['politicasPublicasExistentes']);
		  $politicasPublicasConOrg = ($dataBase[0]['politicasPublicasConOrg']);
		  $ods = ($dataBase[0]['ods']);
		  $cronograma = ($dataBase[0]['cronograma']);
		  $coherenciaInterna = ($dataBase[0]['coherenciaInterna']);
		  $propuestasEquipoExt = ($dataBase[0]['propuestasEquipoExt']);
		  $propuestasCursos = ($dataBase[0]['propuestasCursos']);
		  $sostenimiento = ($dataBase[0]['sostenimiento']);


		  /*

		  $char='';
		  if(is_string(($this->session->titular['planesEspeciales']))){
		  	 $char = ($this->session->titular['planesEspeciales']);
		  }else{
			  if(($this->session->titular['planesEspeciales'] == "no") || ($this->session->titular['planesEspeciales'] == "")){
			    $char = ('No poseé planes especiales');		    
			  }else{
			      	foreach ($this->session->titular['planesEspeciales'] as $planes){
			        ($char = $char.$planes.", ");
			      	}
			  }
		  }
		  	$char = str_replace("_", " ", $char);
		  	$char = trim($char, ', '); 
		  	$planesespeciales = "Planes especiales : ".$char;
		      	      
		    
		     
		  $dependencia = "Dependencia de trabajo : ".($this->session->titular['dependencia']);
		  $dependencia = str_replace("_", " ", $dependencia);
		  $relacion = "Relación con la institución : ".($this->session->titular['relacionInstitucion']);
		  $relacion = str_replace("_", " ", $relacion);
		  $domicilio = "Domicilio actual : ".($this->session->titular['domicilio']); 
		  $localidad = "Localidad : ".($this->session->titular['localidad']); 
		  $provincia = "Provincia : ".($this->session->titular['provincia']); 
		  $codigo = "Código postal : ".($this->session->titular['codigoPostal']);
		  $celular = "Celular : ".($this->session->titular['celular']);  
		  $telefono = "Teléfono particular : ".($this->session->titular['telefonoParticular']);
		  $domicilioLaboral = "Domicilio laboral : ".($this->session->titular['domicilioLaboral']); 
		  $telefonoLaboral = "Teléfono laboral : ".($this->session->titular['telefonoLaboral']); 
		  $interno = "Interno : ".($this->session->titular['internoLaboral']);
		  $fami =  ($this->session->titular['familiarACargo']);
		  if ($dataBase != '') {
		  	$familiar = "Poseé familiar a cargo : Si";
		  }else{
		  	$familiar = "Poseé familiar a cargo : No";
		  }   
		  */
		  //$cantidadFamiliares = "Cantidad de familiares a cargo : ".($this->session->titular['cantidadFami']); 
		  //para consultar
		  

		  
		 


			
		  	//Carga la librería PDF
			//require('home/fpdf/fpdf.php');
			require('home/fpdf/html2pdf.php');

			


			// create document
			$pdf = new PDF_HTML();
			$pdf->AddPage();
			
			
			// add image
			$pdf->Image('application/assets/logos/logoSeuPie.png', null, null, 30);
			// config document
			$pdf->SetTitle(utf8_decode('Formulario Proyecto de Extensión de Interés Social'));
			$pdf->SetAuthor('Secretaría de extensión - UNSL');
			$pdf->SetCreator('Gestor Online - SEU');

			// add title
			$pdf->SetFont('Arial', 'B', 16);
			//$pdf->MultiCell(0, 10, utf8_decode('Formulario proyecto de extensión de interés social'), 0, 1,);
			

			$pdf->SetFont('Arial', 'B', 12);	
			$pdf->MultiCell(0, 7, utf8_decode('Datos principales del Proyecto'), 0, 1);

			$pdf->SetFont('Arial', '', 12);			
			$pdf->MultiCell(0, 7, utf8_decode('Título del proyecto:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode($titulo), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode('Unidad académica:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode($unidadAcademica), 0, 1);

			$pdf->SetFont('Arial', 'B', 12);	
			$pdf->MultiCell(0, 7, utf8_decode('1. DENOMINACIÓN'), 0, 1);

			$pdf->SetFont('Arial', '', 12);			
			$pdf->MultiCell(0, 7, utf8_decode('Palabra clave:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode('Denominación:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode($duracion), 0, 1);
			

			$pdf->SetFont('Arial', 'B', 12);	
			$pdf->MultiCell(0, 7, utf8_decode('2. EQUIPO DE EXTENSIÓN'), 0, 1);

			$pdf->SetFont('Arial', 'B', 12);	
			$pdf->MultiCell(0, 7, utf8_decode('3. OBJETIVOS'), 0, 1);

			$pdf->SetFont('Arial', '', 12);
			$pdf->MultiCell(0, 7, utf8_decode('3.a Objetivos generales:'), 0, 1);			
			$texto = $pdf->WriteHTML(utf8_decode($objetivosGenerales));
			$pdf->MultiCell(0, 7, ($texto), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode('3.b Objetivos específicos:'), 0, 1);
			$pdf->WriteHTML(utf8_decode($objetivosEspecificos));

			$pdf->SetFont('Arial', 'B', 12);	
			$pdf->MultiCell(0, 7, utf8_decode('4. PROBLEMA QUE SE ABORDARÁ'), 0, 1);

			$pdf->SetFont('Arial', '', 12);
			$pdf->MultiCell(0, 7, utf8_decode('4.a Conceptulización del problema:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode($conceptualizacionProblema), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode('4.b Situación problemática contextual:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode($situacionProblematicaContextual), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode('4.c Marco teórico:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode($marcoTeorico), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode('4.d Identificar proyectos ejecutados o en ejecución relacionados al tema:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode($proyectosEjecutados), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode('4.e Integración disciplinar:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode($integracionDisciplinar), 0, 1);

			$pdf->SetFont('Arial', 'B', 12);	
			$pdf->MultiCell(0, 7, utf8_decode('5. CONTEXTO SITUACIONAL'), 0, 1);

			$pdf->SetFont('Arial', '', 12);
			$pdf->MultiCell(0, 7, utf8_decode('5.a Localización territorial:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode($locacionTerritorial), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode('5.b Caracterización somera del medio social:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode($caracterizacionSomera), 0, 1);

			$pdf->SetFont('Arial', 'B', 12);	
			$pdf->MultiCell(0, 7, utf8_decode('6. VINCULACIÓN CON POLITICAS PUBLICAS Y ODS'), 0, 1);

			$pdf->SetFont('Arial', '', 12);			
			$pdf->MultiCell(0, 7, utf8_decode('6.a Politicas publicas existentes:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode($politicasPublicasExistentes), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode('6.b Politicas publicas implementadas en el territorio:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode($politicasPublicasConOrg), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode('6.c ODS con el/los proyecto se relaciona:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode($ods), 0, 1);

			$pdf->SetFont('Arial', 'B', 12);	
			$pdf->MultiCell(0, 7, utf8_decode('7. PLAN Y CRONOGRAMA DE ACTIVIDADES'), 0, 1);

			$pdf->SetFont('Arial', '', 12);
			$pdf->MultiCell(0, 7, utf8_decode($cronograma), 0, 1);

			$pdf->SetFont('Arial', 'B', 12);	
			$pdf->MultiCell(0, 7, utf8_decode('8. COHERENCIA INTERNA'), 0, 1);

			$pdf->SetFont('Arial', '', 12);			
			$pdf->MultiCell(0, 7, utf8_decode($coherenciaInterna), 0, 1);

			$pdf->SetFont('Arial', 'B', 12);	
			$pdf->MultiCell(0, 7, utf8_decode('9. INTEGRACIÓN EXTENSIÓN - DOCENCIA - INVESTIGACIÓN'), 0, 1);

			$pdf->SetFont('Arial', '', 12);			
			$pdf->MultiCell(0, 7, utf8_decode('9.a Propuesta del equipo extensionista en torno a la integración entre enxtensión-docencia-investigación:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode($propuestasEquipoExt), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode('9.b Propuesta de capacitación/cursos neceserios para la implentación del proyecto:'), 0, 1);
			$pdf->MultiCell(0, 7, utf8_decode($propuestasCursos), 0, 1);

			$pdf->SetFont('Arial', 'B', 12);	
			$pdf->MultiCell(0, 7, utf8_decode('10. ESTRATEGIA DE SOSTENIMIENTO DE LAS ACCIONES'), 0, 1);

			$pdf->SetFont('Arial', '', 12);
			$pdf->MultiCell(0, 7, utf8_decode($sostenimiento), 0, 1);

			$pdf->SetFont('Arial', 'B', 12);	
			$pdf->MultiCell(0, 7, utf8_decode('11. PRESUPUESTO'), 0, 1);

			$pdf->SetFont('Arial', '', 12);			

			$pdf->SetFont('Arial', 'B', 12);	
			$pdf->MultiCell(0, 7, utf8_decode('12. AVALES'), 0, 1);

			$pdf->SetFont('Arial', '', 12);			

				
			// add text
			
			
			
			
			
			
			
			
					
			//$pdf->MultiCell(0, 7, utf8_decode($cantidadFamiliares), 0, 1);
			$pdf->Ln();
			/*
			if ($fami == "si") {
				if ($dataBase != '') {
				$pdf->SetFont('Arial', 'B', 14);	
				$pdf->MultiCell(0, 7, utf8_decode('Datos de los familiares a cargo'), 0, 1);
				$pdf->SetFont('Arial', '', 12);	

				
				foreach ($dataBase as $familiar) { 
				$apellidoF = ("Apellidos: ".$familiar['apellido']);
			    $nombreF = ("Nombres: ".$familiar['nombre']);
			    $dniF = ("DNI: ".$familiar['dni']);
			    $cuilF = ("CUIL: ".$familiar['cuil']);
			    $vinculoF = ("Vínculo con el titular: ".$familiar['vinculo']);
			    $lugardenacimientoF = ("Lugar de nacimiento: ".$familiar['lugarNacimiento']);
			    $fechadenacimientoF = ("Fecha de nacimiento: ".$familiar['fechaNacimiento']);
			    $edadF = ("Edad: ".$familiar['edad']);
			    $estadoCivilF = ("Estado civil: ".$familiar['estadoCivil']);
			    $generoF = ("Género: ".$familiar['genero']);    
			    $otraobrasocialF = ("Poseé otra obra social: ".$familiar['oSDistinta']);
			    $nombreobrasocialF = ("Nombre de la obra social: ".$familiar['nombreOS']);			    
			    $planesespecialesF = ("Planes especiles: ".$familiar['planesEspeciales']);
			    
			    $pdf->MultiCell(0, 7, utf8_decode($apellidoF), 0, 1);
			    $pdf->MultiCell(0, 7, utf8_decode($nombreF), 0, 1);
			    $pdf->MultiCell(0, 7, utf8_decode($dniF), 0, 1);
			    $pdf->MultiCell(0, 7, utf8_decode($cuilF), 0, 1);
			    $pdf->MultiCell(0, 7, utf8_decode($vinculoF), 0, 1);
			    $pdf->MultiCell(0, 7, utf8_decode($lugardenacimientoF), 0, 1);
			    $pdf->MultiCell(0, 7, utf8_decode($fechadenacimientoF), 0, 1);
			    $pdf->MultiCell(0, 7, utf8_decode($edadF), 0, 1);
			    $pdf->MultiCell(0, 7, utf8_decode($estadoCivilF), 0, 1);
			    $pdf->MultiCell(0, 7, utf8_decode($generoF), 0, 1);
			    $pdf->MultiCell(0, 7, utf8_decode($otraobrasocialF), 0, 1);
			    $pdf->MultiCell(0, 7, utf8_decode($nombreobrasocialF), 0, 1);
			    $pdf->MultiCell(0, 7, utf8_decode($planesespecialesF), 0, 1);
			    $pdf->Ln();
			  }
			}
			}
			$pdf->SetFont('Arial', 'B', 8);
			$pdf->MultiCell(0, 5, utf8_decode('La firma debe estamparla ante las autoridades de la DOSPU al momento de entregar este formulario o podrá remitir el formulario con firma certificada ante autoridad de la U.N.S.L. (Decano, Secretario, Jefe de Personal) o certificada por escribano público nacional u otra autoridad pública policial o judicial.'), 0, 1);
			
			$pdf->SetFont('Arial', '', 12);	
			$pdf->Cell(175, 10, utf8_decode('Firma del titular'), 0, 1,'R');
			$pdf->Cell(0, 7, utf8_decode('________________________'), 0, 0,'R');
			$pdf->Ln();

			$pdf->SetFont('Arial', 'B', 8);
			$pdf->Cell(0, 5, utf8_decode('Autoridad pertinente'), 0, 1);
			$pdf->SetFont('Arial', '', 12);
			$pdf->MultiCell(0, 10, utf8_decode('Certifico que la firma que antecede pertenece a: _______________________________________________________________________________'), 0, 1);
			$pdf->MultiCell(0, 10, utf8_decode('con DNI: __________________________________ y que fué puesta en mi presencia.'), 0, 1);
			$pdf->Ln();

			$pdf->SetFont('Arial', '', 12);	
			$pdf->Cell(190, 10, utf8_decode('Lugar y fecha:                 	    Firma de la autoridad: 	   		          Aclaración y sello de la autoridad:'), 0, 1, 'R');
			$pdf->Cell(0, 7, utf8_decode('______________________             ______________________              ______________________'), 0, 0,'R');
			$pdf->Ln();

			*/
			// output file
			$pdf->Output('', 'Formulario_proyecto_de_extension_de_interes_social.pdf');
			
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