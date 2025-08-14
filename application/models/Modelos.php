<?php 
class modelos extends CI_Model {
    // id[0]=> nombre del campo
    // id[1]=> valor unico a buscar 
    // la funcion devuelve el registro de la $tabla segun el id o dni que se pase
    public function get ($tabla , $id){
        $query = $this->db->where($id[0],$id[1]);
        $query = $this->db->get($tabla);
        if($query->result_array()){
            return $query->result_array();
        }else{
            return false;
        }
    }
    public function getPro ($tabla , $id, $sub){
        $query = $this->db->where($id[0],$id[1]);
        $query = $this->db->where('proyecto-tipo',$sub);
        $query = $this->db->get($tabla);
        if($query->result_array()){
            return $query->result_array();
        }else{
            return false;
        }
    }

    public function mostrar ($tabla){   
            $this->db->select('*');
            $this->db->from($tabla);
            $this->db->order_by("id","desc");
            $query=$this->db->get();
            if($query->result_array()){
                return $query->result_array();
            }else{
                return false;
            }
    }
    public function mostrarProyecto($filtro){            
            $this->db->select("*");
            $this->db->from('proyectos-gestor');
            $this->db->where('proyecto-tipo', $filtro);
            //$this->db->where('estado', 'publicada');
            $this->db->order_by("id","desc");
            $query=$this->db->get();
            if($query->result_array()){
                return $query->result_array();
            }else{
                return false;
            }
    }
/*
    public function repetido ($posicion,$id){   
            $query = $this->db->where('posicion',$posicion);
            $query = $this->db->get('portada');
            foreach ($query->result_array() as $row){                      
            if($row['id']!=$id){
                return true;
            }else{
                return false;
            }
        }
    }
*/
    public function mostrar2 ($tabla,$limite, $offset){
            $this->db->limit($limite);
            $this->db->offset($offset);   
            //$this->db->select('*');
            $this->db->from($tabla);
            $this->db->order_by("id","desc");
            $query=$this->db->get();
            if($query->result_array()){
                return $query->result_array();
            }else{
                return false;
            }
    }
    public function mostrarPublicada ($tabla,$limite, $offset){
            $this->db->limit($limite);
            $this->db->offset($offset);   
            //$this->db->select('*');
            $this->db->from($tabla);
            $this->db->where('estado', 'publicada');
            $this->db->order_by("id","desc");
            $query=$this->db->get();
            if($query->result_array()){
                return $query->result_array();
            }else{
                return false;
            }
    }
    public function mostrarPortada ($tabla){   
            $this->db->select('*');
            $this->db->from($tabla);
            $this->db->order_by("posicion","asc");
            $query=$this->db->get();
            if($query->result_array()){
                return $query->result_array();
            }else{
                return false;
            }
    }
    
    public function mostrarNoticia($filtro){            
            $this->db->select("*");
            $this->db->from('noticia');
            $this->db->where('destacado', $filtro);
            $this->db->where('estado', 'publicada');
            $this->db->order_by("id","desc");
            $query=$this->db->get();
            if($query->result_array()){
                return $query->result_array();
            }else{
                return false;
            }
    }
    

    public function filtarCategoria($filtro){            
            $this->db->select("*");
            $this->db->from('noticia');
            $this->db->where('categoria', $filtro);            
            $this->db->order_by("id","desc");
            $query=$this->db->get();
            if($query->result_array()){
                return $query->result_array();
            }else{
                return false;
            }
    }   

    public function filtrar ($tabla,$tipo,$id){               
            $this->db->select('*');
            $this->db->where($tipo);
            $this->db->where('idusuario',$id);            
            $this->db->from($tabla);
            $this->db->order_by("id","desc");
            $query=$this->db->get();
            if($query->result_array()){
                return $query->result_array();
            }else{
                return false;
            }
    }
    public function filtrarProyecto ($tabla,$tipo){               
            $this->db->select('*');
            $this->db->where($tipo);
            $this->db->where('estado','aprobado');
            $this->db->from($tabla);
            $this->db->order_by("id","desc");
            $query=$this->db->get();
            if($query->result_array()){
                return $query->result_array();
            }else{
                return false;
            }
    }
    /*public function busqueda ($tabla,$tipo){               
            $this->db->select('*');
            $this->db->like($tipo);            
            $this->db->from($tabla);
            $this->db->order_by("id","desc");
            $query=$this->db->get();
            if($query->result_array()){
                return $query->result_array();
            }else{
                return false;
            }
    }*/
    public function cargarComentario ($data){
        $query = $this->db->insert('comentario',$data);
        $query = $this->db->affected_rows(); 
        if ($this->db->affected_rows()>0) {
            return true;
        }else{
            return false;
        }
    }
    public function update ($tabla, $id, $datos){
        $query =$this->db->where('id',$id);
        $query=$this->db->update($tabla, $datos);

    if ($this->db->affected_rows()>0) {
            return true;
        }else{
            return false;
        }
    }
    public function updateImg ($tabla, $id, $datos){
        $query =$this->db->where('id',$id);
        $query=$this->db->update($tabla, $datos);

    if ($this->db->affected_rows()>0) {
            return true;
        }else{
            return false;
        }
    }
    
    public function delete ($tabla, $id){        
        $query=$this->db->delete($tabla,$id);
    if ($this->db->affected_rows()>0) {
            return true;
        }else{
            return false;
        }
    }
    public function insertar ($tabla, $datos){       
        $query=$this->db->insert($tabla,$datos);
    if ($this->db->affected_rows()>0) {
            return true;
        }else{
            return false;
        }
    }

    public function contador(){
        return $this->db->get('noticia')->num_rows();
    }


    public function updateP($datos, $id){
    $query =$this->db->where('id',$id);
    $query=$this->db->update('usuario',$datos);

    if ($this->db->affected_rows()>0) {
            return true;
        }else{
            return false;
        }
    }
    public function busqueda ($tabla,$nombre){
    $this->db->select('*');
    $this->db->like('nombre', $nombre);
    $this->db->or_like('director', $nombre);
    $this->db->or_like('unidadAcademica', $nombre);
    $this->db->order_by("id","desc");
    $query = $this->db->get($tabla);
    if($query->result_array()){
        return $query->result_array();
    }else{
        return false;
    }
}

public function busquedaNoticia ($tabla,$nombre){
    $this->db->select('*');
    $this->db->like('titulo', $nombre);    
    $this->db->order_by("id","desc");
    $query = $this->db->get($tabla);
    if($query->result_array()){
        return $query->result_array();
    }else{
        return false;
    }
}
public function getWhere($tabla, $condicion) {
    $query = $this->db->get_where($tabla, $condicion);
    return $query->result_array();
}

public function updateWhere($tabla, $condicion, $datos) {
    $this->db->where($condicion);
    return $this->db->update($tabla, $datos);
}

public function share(){
    /*
    <!-- Share -->
    <script> $("#share").jsSocials({ shares: ["facebook", "twitter", "googleplus", "linkedin"], shareIn: "popup", showCount: false, showLabel: false }); </script>

    <script>
      (function(){
        var parallax = document.querySelectorAll(".imgFixed"),
            speed = 0.5;
        window.onscroll = function(){

          [].slice.call(parallax).forEach(function(el,i){
            var windowYOffset = window.pageYOffset, elBackgrounPos = "0 " + (windowYOffset * speed) + "px";
            el.style.backgroundPosition = elBackgrounPos;
          });

          var header = document.getElementById("navegacionSuperior");
          if (window.pageYOffset > 130) {
              document.getElementById("logoFixed").style.display = "block";
          } else {
              document.getElementById("logoFixed").style.display = "";
          }  
        };
      })();
    </script>
    */
}
}
 ?>