<?php

class Expense_model extends CI_Model
{
    public function __construct()
    {
        $this->load->database();
    }

    public function addExpData($data)
    {
        $this->db->insert('expense', $data);
        return ($this->db->affected_rows());
    }
    public function userExpList($id)
    {
        $this->db->select('*');
        $this->db->where('UserId', $id);
        $this->db->order_by('ExpenseDate', 'DESC');
        return $this->db->get('expense')->result_array();
    }

    public function editExp($id)
    {
        $this->db->select('*');
        $this->db->where('ID', $id);
        return $this->db->get('expense')->result_array();
    }
    public function editExpData($id, $data)
    {
        $userID = active_user_data()['id'];
        $this->db->where('ID', $id);
        $this->db->where('UserId', $userID);
        $this->db->update('expense', $data);
        return ($this->db->affected_rows());

    }

    public function delExp($id)
    {
        $this->db->where('ID', $id);
        $this->db->from('expense');
        $this->db->delete();
        pre($this->db->affected_rows());

        // return ($this->db->affected_rows());

    }
}


?>