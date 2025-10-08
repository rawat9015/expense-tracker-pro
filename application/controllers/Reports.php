<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Reports extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // parent::__construct();
        if (empty($this->session->userdata('email'))) {
            redirect('Login/index');
        }
        if (active_user_data()['status'] == '0') {
            // session_destroy();
            $this->session->set_flashdata('deactiveUser', 'Currently you do not have any active account');
            redirect('Login/index');
        }
    }


    public function index()
    {
        $this->load->view('reports/daywise');
    }
    public function monthWiseReportView()
    {
        $this->load->view('reports/monthwise');
    }

    public function yearWiseReportView()
    {
        $this->load->view('reports/yearwise');
    }

    public function getDaywise()
    {
        $this->form_validation->set_default_rules_report();

        if ($this->form_validation->run() == false) {
            $data['errors'] = array(
                'fromDate' => form_error('fromDate'),
                'toDate' => form_error('toDate'),
            );

            $data['status'] = 'error';
        } else {
            if ($this->input->post('submit') == 'Submit') {

                $from_date = $this->input->post('fromDate');
                $to_date = $this->input->post('toDate');
                $id = active_user_data()['id'];

                $daywiseReportDetailes = array(
                    'ExpenseDate>' => $from_date,
                    'ExpenseDate<' => $to_date,
                );
                // pre($daywiseReportDetailes);
                $result['datewiseReport'] = $this->Reports_Model->datewiseReport($id, $daywiseReportDetailes);

                $result['totalCost'] = $this->Reports_Model->totalOfCost($id, $daywiseReportDetailes);
                // pre($result);
                if ($result) {
                    // $this->session->set_flashdata('success_msg', 'Successfully Added New Expense');
                    $data['data'] = $result;
                    $data['status'] = 'success_msg';

                } else {
                    $data['message'] = 'There was some error while storing your expense data';
                    $data['status'] = 'DB_Error';

                }
            }
        }
        echo json_encode($data);
    }

    public function getMonthwise()
    {
        $this->form_validation->set_default_rules_report();

        if ($this->form_validation->run() == false) {
            $data['errors'] = array(
                'fromDate' => form_error('fromDate'),
                'toDate' => form_error('toDate'),
            );

            $data['status'] = 'error';
        } else {
            if ($this->input->post('submit') == 'Submit') {

                $from_date = $this->input->post('fromDate');
                $to_date = $this->input->post('toDate');
                $id = active_user_data()['id'];

                $monthwiseReportDetailes = array(
                    'ExpenseDate>' => $from_date,
                    'ExpenseDate<' => $to_date,
                );
                // pre($daywiseReportDetailes);
                $result['monthwiseReport'] = $this->Reports_Model->monthwiseReport($id, $monthwiseReportDetailes);

                $result['totalCost'] = $this->Reports_Model->totalOfCost($id, $monthwiseReportDetailes);
                //pre($result);
                if ($result) {
                    // $this->session->set_flashdata('success_msg', 'Successfully Added New Expense');
                    $data['data'] = $result;
                    $data['status'] = 'success_msg';

                } else {
                    $data['message'] = 'There was some error while storing your expense data';
                    $data['status'] = 'DB_Error';

                }
            }
        }
        echo json_encode($data);
    }

    public function getYearwise()
    {
        $this->form_validation->set_default_rules_report();

        if ($this->form_validation->run() == false) {
            $data['errors'] = array(
                'fromDate' => form_error('fromDate'),
                'toDate' => form_error('toDate'),
            );

            $data['status'] = 'error';
        } else {
            if ($this->input->post('submit') == 'Submit') {

                $from_date = $this->input->post('fromDate');
                $to_date = $this->input->post('toDate');
                $id = active_user_data()['id'];

                $yearwiseReportDetailes = array(
                    'ExpenseDate>' => $from_date,
                    'ExpenseDate<' => $to_date,
                );
                // pre($daywiseReportDetailes);
                $result['yearwiseReport'] = $this->Reports_Model->yearwiseReport($id, $yearwiseReportDetailes);

                $result['totalCost'] = $this->Reports_Model->totalOfCost($id, $yearwiseReportDetailes);
                //pre($result);
                if ($result) {
                    // $this->session->set_flashdata('success_msg', 'Successfully Added New Expense');
                    $data['data'] = $result;
                    $data['status'] = 'success_msg';

                } else {
                    $data['message'] = 'There was some error while storing your expense data';
                    $data['status'] = 'DB_Error';

                }
            }
        }
        echo json_encode($data);
    }

}

?>