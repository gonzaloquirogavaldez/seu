<?php
class Noticia_Model extends CI_Model
{
    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }
	
	function _required($required, $data)
	{
		foreach($required as $field)
			if(!isset($data[$field])) return false;
		
		return true;
	}
	
	function _default($defaults, $options)
	{
		return array_merge($defaults, $options);
	}	
	
	function AgregarNoticia($options = array())
	{
		if(!$this->_required(
			array('volanta', 'titulo', 'fecha', 'contenido'),
			$options)
		) return false;

		$fecha = $options['fecha'];
		$fechaPartes = explode('/', $fecha);
	
		$data = array(
			'noticia_volanta'=>$options['volanta'],
			'noticia_titulo'=>$options['titulo'],
			'noticia_fecha'=>$fechaPartes[2]."-".$fechaPartes[1]."-".$fechaPartes[0],
			'noticia_resumen'=>$options['resumen'],
			'noticia_contenido'=>$options['contenido'],
			'noticia_imagen1'=>$_FILES['imagen1']['name'],
			'noticia_imagen2'=>$_FILES['imagen2']['name'],
			'noticia_tipo'=>$options['tipo'],
            );
		
		$this->db->insert('noticias', $data);
		
		return $this->db->insert_id();
	}
	
	function EditarNoticia($options = array())
	{
		if(!$this->_required(
			array('volanta', 'titulo', 'fecha', 'contenido'),
			$options)
		) return false;

		$fecha = $options['fecha'];
		$fechaPartes = explode('/', $fecha);
	
		$data = array(
			'noticia_volanta'=>$options['volanta'],
			'noticia_titulo'=>$options['titulo'],
			'noticia_fecha'=>$fechaPartes[2]."-".$fechaPartes[1]."-".$fechaPartes[0],
			'noticia_resumen'=>$options['resumen'],
			'noticia_contenido'=>$options['contenido'],
			'noticia_imagen1'=>$_FILES['imagen1']['name'],
			'noticia_imagen2'=>$_FILES['imagen2']['name'],
			'noticia_tipo'=>$options['tipo'],
            );
			
		$this->db->where('noticia_id', $options['id']);
		$this->db->update('noticias', $data);
		
		return $this->db->insert_id();
	}	
	
	function ObtenerNoticias($options = array())
	{
		if(isset($options['noticia_id']))
			$this->db->where('noticia_id', $options['noticia_id']);
		if(isset($options['noticia_tipo']))
			$this->db->where('noticia_tipo', $options['noticia_tipo']);
			
		//limit / offset
		if(isset($options['limit']) && isset($options['offset']))
			$this->db->limit($options['limit'], $options['offset']);
		else if(isset($options['limit']))
			$this->db->limit($options['limit']);
			
		//sort
		if(isset($options['sortBy']) && isset($options['sortDirection']))
			$this->db->order_by($options['sortBy'], $options['sortDirection']);
		
		$query = $this->db->get('noticias');
		
		if(isset($options['noticia_id']))
			return $query->row(0);
		
		if(isset($options['count'])) 
			return $query->num_rows;
			
		return $query->result();
	}
	
	function EliminarNoticias($noticia_id)
	{
		$this->db->delete('noticias', array('noticia_id' => $noticia_id)); 
	}

	public function ColectorNoticias(){
		$rss = new DOMDocument();
		$rss->load('http://localhost:8080/noticiasUNSL/feed');
		$feed = array();
		foreach ($rss->getElementsByTagName('item') as $node){
		  $item = array ( 
		    'title' => $node->getElementsByTagName('title')->item(0)->nodeValue,
		    'desc' => $node->getElementsByTagName('description')->item(0)->nodeValue,
		    'link' => $node->getElementsByTagName('link')->item(0)->nodeValue,
		    'category' => $node->getElementsByTagName('category')->item(0)->nodeValue,

		    'thumbnail' => $node->getElementsByTagName('thumnail')->item(0)->nodeValue,
		    );
		  array_push($feed, $item);
		}
		return $feed;		
	}

	public function enviarCorreo($correo){
		
      /*
       * Cuando cargamos una librería
       * es similar a hacer en PHP puro esto:
       * require_once("libreria.php");
       * $lib=new Libreria();
       */
        
       //Cargamos la librería email
       $this->load->library('email');
        
       /*
        * Configuramos los parámetros para enviar el email,
        * las siguientes configuraciones es recomendable
        * hacerlas en el fichero email.php dentro del directorio config,
        * en este caso para hacer un ejemplo rápido lo hacemos
        * en el propio controlador
        */
        
       //Indicamos el protocolo a utilizar
        $config['protocol'] = 'smtp';
         
       //El servidor de correo que utilizaremos
        $config["smtp_host"] = 'smtp.gmail.com';
         
       //Nuestro usuario
        $config["smtp_user"] = 'gonqui_19@hotmail.com';
         
       //Nuestra contraseña
        $config["smtp_pass"] = '3010910';   
         
       //El puerto que utilizará el servidor smtp
        $config["smtp_port"] = '587';
        
       //El juego de caracteres a utilizar
        $config['charset'] = 'utf-8';
 
       //Permitimos que se puedan cortar palabras
        $config['wordwrap'] = TRUE;
         
       //El email debe ser valido 
       $config['validate'] = true;
       
        
      //Establecemos esta configuración
        $this->email->initialize($config);
 
      //Ponemos la dirección de correo que enviará el email y un nombre
        $this->email->from('gonqui19@gmail.com', 'Gonzalo Quiroga');
         
      /*
       * Ponemos el o los destinatarios para los que va el email
       * en este caso al ser un formulario de contacto te lo enviarás a ti
       * mismo
       */
        $this->email->to('gonqui19@gmail.com', 'Consulta web UNSL');
         
      //Definimos el asunto del mensaje
        $this->email->subject($this->input->post("Consulta realizada a través de www.unsl.edu.ar"));
         
      //Definimos el mensaje a enviar
        $this->email->message(
                "Email: ".$this->input->post("email").
                " Mensaje: ".$this->input->post("este es el mensaje")
                );
         
        //Enviamos el email y si se produce bien o mal que avise con una flasdata
        if($this->email->send()){
            $this->session->set_flashdata('envio', 'Email enviado correctamente');
        }else{
            $this->session->set_flashdata('envio', 'No se a enviado el email');
        }
         
        
   }   

	
}
?>