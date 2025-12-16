<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Common_model extends CI_Model {

    function insert_data($table, $data) 
    {
        $result = $this->db->insert($table, $data);
//print_r($this->db->last_query());
        return $this->db->insert_id();
    }

    function insert_batch_data($table, $data)
    {
        $result = $this->db->insert_batch($table, $data);

        return $result;
    }

    function get_data($table, $where, $select = '', $id = "", $limit = "", $type = 1) 
    {
        $this->db->select($select);
            
        $this->db->where($where);
        $this->db->order_by($id, 'ASC');
        $query = $this->db->get($table);
        
        if($query)
        {
            if($type == 1) 
            {
                return $query->result_array();
            } 
            else 
            {
                return $query->result();
            }
        }

        return null;
    }
   

    function get_value($table=null, $where = [], $column=null) 
    {
        $query = $this->db->get_where($table, $where);

        if($query)
        {
            $row = $query->row();
            

            if(isset($row))
            {
                return $row->$column;
                
            }
        }

        return null;
    }
function get_last_time_value($table=null, $where = [], $column=null) 
{
    // Add order by clause to the where condition
    $this->db->order_by($column, 'DESC');
    
    // Limiting the result to 1 row
    $this->db->limit(1);
    
    $query = $this->db->get_where($table, $where);

    if($query)
    {
        $row = $query->row();
        
        if(isset($row))
        {
            return $row->$column;
        }
    }

    return 0;
}

    function update_data($table, $data, $where = [])
    {
        $this->db->update($table, $data, $where);
        $res = $this->db->affected_rows();
        

        if($res != 0)
        {
            return 1;
        }
        else
        {
            return 0;
        }
    }

    public function delete_record($table = '', $where = array())
    {
        if($table != '')
        {
            if( !empty($where))
                $this->db->where($where);
            $this->db->delete($table);
            if($this->db->affected_rows() > 0)
                return TRUE;
        }
        return FALSE;
    }
}
