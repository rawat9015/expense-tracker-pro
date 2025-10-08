<?php

class Reports_model extends CI_Model
{
    public function __construct()
    {
        $this->load->database();
    }

    public function datewiseReport($id, $daywiseReportDetailes)
    {
        $this->db->select('*');
        $this->db->where('UserId', $id);
        $this->db->where($daywiseReportDetailes);
        //pre($this->db->get('expense')->result_array());
        return $this->db->get('expense')->result_array();
        //pre($this->db->last_query());
    }

    public function totalOfCost($id, $daywiseReportDetailes)
    {
        $this->db->select_sum('ExpenseCost');
        $this->db->where('UserId', $id);
        $this->db->where($daywiseReportDetailes);
        return $this->db->get('expense')->row_array();
    }

    public function monthwiseReport($id, $monthwiseReportDetailes)
    {

        $this->db->select('MONTH(ExpenseDate) as month, YEAR(ExpenseDate) as year, SUM(ExpenseCost) as totalCost');
        $this->db->where('UserId', $id);
        $this->db->where($monthwiseReportDetailes);
        $this->db->group_by('MONTH(ExpenseDate), YEAR(ExpenseDate)');
        return ($this->db->get('expense')->result_array());

        //  pre($this->db->last_query());

    }
    public function yearwiseReport($id, $yearwiseReportDetailes)
    {
        $this->db->select('YEAR(ExpenseDate) as year, SUM(ExpenseCost) as totalCost');
        $this->db->where('UserId', $id);
        $this->db->where($yearwiseReportDetailes);
        $this->db->group_by('YEAR(ExpenseDate)');
        //pre($this->db->get('expense')->result_array());
        return ($this->db->get('expense')->result_array());
    }


}


?>