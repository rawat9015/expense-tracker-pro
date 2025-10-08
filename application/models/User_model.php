<?php

class User_model extends CI_Model
{
  public function __construct()
  {
    $this->load->database();
  }

  public function match_user($login_details)
  {

    $this->db->where($login_details);
    $this->db->get('users');
    return ($this->db->affected_rows());

  }

  public function userList()
  {
    $this->db->select('*');
    $this->db->where('role', 2);
    $this->db->from('tblusers');
    $result = $this->db->get()->result_array();
    return $result;

  }

  public function deleteUser($id)
  {
    $this->db->where('id', $id);
    $this->db->from('tblusers');
    $this->db->delete();
    redirect('Dashboard/index');
  }

  public function addUserData($data)
  {
    $this->db->insert('users', $data);
    return ($this->db->affected_rows());
  }

  public function editUser($id)
  {
    // pre($id);
    $this->db->select('*');
    $this->db->where('id', $id);
    $this->db->from('tblusers');
    $result = $this->db->get()->result_array();
    return $result;
  }

  public function editUserData($id, $data)
  {
    // pre($data);
    $this->db->where('id', $id);
    $this->db->update('users', $data);
    return ($this->db->affected_rows());

  }

  public function passwordReset($id, $finalPassword)
  {
    $this->db->where('id', $id);
    $this->db->update('users', $finalPassword);
    return ($this->db->affected_rows());
  }
  public function deactiveAccount($id, $status)
  {

    $this->db->where('id', $id);
    $this->db->update('users', $status);
    return ($this->db->affected_rows());
  }

}


?>