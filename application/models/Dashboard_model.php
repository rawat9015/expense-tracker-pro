<?php

class Dashboard_model extends CI_Model
{
    public function __construct()
    {
        $this->load->database();
    }

    public function todaysexpenses($data)
    {
        $this->db->select('*');
        $this->db->where($data);
        return $this->db->get('expense')->result_array();


    }
    public function totalOfCost($data)
    {
        $this->db->select_sum('ExpenseCost');
        $this->db->where($data);
        return $this->db->get('expense')->row_array();
        // pre($this->db->last_query());

    }

}


?>