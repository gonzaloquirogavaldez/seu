<?php
class Mail_Model extends CI_Model
{

    function __construct()
    {

        parent::__construct();
    }
	
	function ObtenerMails($options = array())
	{
		if(isset($options['nombre']))
			$this->db->like('nombre', $options['nombre']);
			
		if(isset($options['limit']) && isset($options['offset']))
			$this->db->limit($options['limit'], $options['offset']);
		else if(isset($options['limit']))
			$this->db->limit($options['limit']);
			
		//sort
		if(isset($options['sortBy']) && isset($options['sortDirection']))
			$this->db->order_by($options['sortBy'], $options['sortDirection']);
		
		$query = $this->db->get('emails');
		
		if(isset($options['count'])) 
			return $query->num_rows;
			
		return $query->result();
	}
}
?>