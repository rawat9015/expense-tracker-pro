<?php

function pre($data)
{
    echo "<pre>";
    print_r($data);
    die;
    echo "</pre>";

}

function active_user_data()
{
    $CI = &get_instance();
    $CI->db->select('*');
    $CI->db->from('users');
    $CI->db->where('email', $CI->session->userdata('email'));
    $result = $CI->db->get()->row_array();
    return $result;
    // pre($result);
}

?>