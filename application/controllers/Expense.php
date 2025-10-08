<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Expense extends CI_Controller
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


    public function add()
    {
        $this->load->view('expenses/addExpense');
    }

    public function manage()
    {
        $id = active_user_data()['id'];
        $result['data'] = $this->Expense_model->userExpList($id);
        $this->load->view('expenses/manageExpense', $result);
    }

    public function addUserExpense()
    {
        $this->form_validation->set_default_rules_add_expenses();
        if ($this->form_validation->run() == FALSE) {
            $data['errors'] = array(
                'expDate' => form_error('expDate'),
                'itemName' => form_error('itemName'),
                'expCost' => form_error('expCost'),
            );

            $data['status'] = 'error';
        } else {
            if ($this->input->post('submit') == 'Submit') {

                $exp_date = $this->input->post('expDate');
                $item_name = $this->input->post('itemName');
                $exp_cost = $this->input->post('expCost');
                $id = active_user_data()['id'];

                $expDetailes = array(
                    'UserId' => $id,
                    'ExpenseDate' => $exp_date,
                    'ExpenseItem' => $item_name,
                    'ExpenseCost' => $exp_cost
                );

                $result = $this->Expense_model->addExpData($expDetailes);

                if ($result) {
                    // $this->session->set_flashdata('success_msg', 'Successfully Added New Expense');
                    $data['message'] = 'Successfully Added New Expense';
                    $data['status'] = 'success_msg';
                } else {
                    $data['message'] = 'There was some error while storing your expense data';
                    $data['status'] = 'DB_Error';
                }
            }
        }

        echo json_encode($data);
    }

    public function editExp($id)
    {
        // pre($id);
        $result = $this->Expense_model->editExp($id);
        // pre($result);

        if ($result[0]['UserId'] == active_user_data()['id']) {
            $data['expdata'] = array(
                'Item' => $result[0]['ExpenseItem'],
                'Cost' => $result[0]['ExpenseCost'],
                'Date' => $result[0]['ExpenseDate'],
                'expId' => $result[0]['ID'],

            );
            $data['status'] = 'success';
            // pre('hello');
        } else {
            $data['message'] = 'Do not have access to edit this expense';
            $data['status'] = 'error';
        }

        echo json_encode($data);
        // $this->load->view('expenses/manageExpense', $result);

    }

    public function editUserExpenseData()
    {
        $id = $this->input->post('id');
        $result = $this->Expense_model->editExp($id);
        if ($result) {
            if ($result[0]['UserId'] == active_user_data()['id']) {

                $this->form_validation->set_default_rules_add_expenses();

                if ($this->form_validation->run() == FALSE) {
                    $data['errors'] = array(
                        'expDate' => form_error('expDate'),
                        'itemName' => form_error('itemName'),
                        'expCost' => form_error('expCost'),
                    );

                    $data['status'] = 'error';
                } else {
                    if ($this->input->post('submit') == 'Submit') {

                        $exp_date = $this->input->post('expDate');
                        $item_name = $this->input->post('itemName');
                        $exp_cost = $this->input->post('expCost');
                        $id = $this->input->post('id');

                        $expDetailes = array(
                            // 'ID' => $id,
                            'ExpenseDate' => $exp_date,
                            'ExpenseItem' => $item_name,
                            'ExpenseCost' => $exp_cost
                        );

                        $result = $this->Expense_model->editExpData($id, $expDetailes);

                        if ($result) {
                            // $this->session->set_flashdata('success_msg', 'Successfully Added New Expense');
                            $data['message'] = 'Successfully Added New Expense';
                            $data['status'] = 'success_msg';
                        } else {
                            $data['message'] = 'There was some error while storing your expense data';
                            $data['status'] = 'DB_Error';
                        }
                    }
                }
            } else {
                $data['message'] = 'Do not have access to edit this expense';
                $data['status'] = 'error';
            }
        } else {
            $data['message'] = 'Do not have access to edit this expense';
            $data['status'] = 'error';
        }

        echo json_encode($data);
    }

    public function delExp($id)
    {

        $result = $this->Expense_model->editExp($id);
        // pre($result);
        if ($result) {
            if ($result[0]['UserId'] == active_user_data()['id']) {
                $result = $this->Expense_model->delExp($id);
                if ($result) {
                    $data['message'] = 'Successfully Deleted Expense';
                    $data['status'] = 'success';
                } else {
                    $data['message'] = 'There was some error while Deleting your expense data';
                    $data['status'] = 'DB_Error';
                }
                // pre('hello');
            } else {
                $data['message'] = 'Do not have access to edit this expense';
                $data['status'] = 'Access_Error';
            }
        } else {
            $data['message'] = 'Do not have access to edit this expense';
            $data['status'] = 'Access_Error';
        }
        echo json_encode($data);


        // if()

    }

    // public function userExpList()
    // {

    // }
}
