<?php
class Usuario_Model extends CI_Model
{

    function __construct()
    {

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

	function AgregarUsuario($options = array())
	{
		if(!$this->_required(
			array('nombre', 'email', 'password', 'permisos'),
			$options)
		) return false;
		
		$data = array(
			'usu_nombre' => $options['nombre'],
			'usu_password' => md5($options['password']),
			'usu_mail' => $options['email'],
			'usu_permiso' => $options['permisos'],
		);
		
		$this->db->insert('usuarios', $data);
		
		return $this->db->insert_id();
	}
	
	function ObtenerUsuarios($options = array())
	{
		if(isset($options['usu_id']))
			$this->db->where('usu_id', $options['usu_id']);
		if(isset($options['usu_nombre']))
			$this->db->where('usu_nombre', $options['usu_nombre']);
		if(isset($options['usu_mail']))
			$this->db->where('usu_mail', $options['usu_mail']);
		if(isset($options['usu_password']))
			$this->db->where('usu_password', $options['usu_password']);
		if(isset($options['usu_permiso']))
			$this->db->where('usu_permiso', $options['usu_permiso']);
			
		if(isset($options['limit']) && isset($options['offset']))
			$this->db->limit($options['limit'], $options['offset']);
		else if(isset($options['limit']))
			$this->db->limit($options['limit']);
			
		if(isset($options['sortBy']) && isset($options['sortDirection']))
			$this->db->order_by($options['sortBy'], $options['sortDirection']);
		
		$query = $this->db->get('usuarios');
		
		if(isset($options['usu_id']) || isset($options['usu_mail']) || isset($options['usu_nombre']))
			return $query->row(0);
		
		if(isset($options['count'])) 
			return $query->num_rows;
			
		return $query->result();
	}

	function Login($options = array())
	{
		if(!$this->_required(array('usu_nombre', 'usu_password'),$options)) 
			return false;
		
		$usuario = $this->ObtenerUsuarios(array('usu_nombre' => $options['usu_nombre'], 'usu_password' => md5($options['usu_password'])));
		if(!$usuario) return false;
		
		$data = array(
			'unombre' => $usuario->usu_nombre,
			'uid'=> $usuario->usu_id,
            'logged_in'  => TRUE
		);

		$this->session->set_userdata($data);
				
		return true;
	}
	
	/*
	function ActualizarUsuario($options = array())
	{
		if(!$this->_required(array('usu_id'), $options)) return false;
		if(isset($options['userEmail']))
			$this->db->set('userEmail', $options['userEmail']);
		if(isset($options['userPassword'])){
			$options['userPassword']=md5($options['userPassword']);
			$this->db->set('userPassword', $options['userPassword']);
		}
		if(isset($options['userStatus']))
			$this->db->set('userStatus', $options['userStatus']);
		$this->db->where('userId', $options['userId']);
		$this->db->update('users', $options);
		return $this->db->affected_rows();
	}
	*/	
}
?>