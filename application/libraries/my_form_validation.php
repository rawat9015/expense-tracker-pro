<?php

defined("BASEPATH") or exit("No direct script access allowed");

class my_form_validation extends CI_Form_validation
{
    public function __construct($rules = array())
    {
        parent::__construct($rules);
    }

    public function set_default_rules()
    {
        $config = array(
            array(
                'field' => 'fname',
                'label' => 'First Name',
                'rules' => 'required|alpha'
            ),
            array(
                'field' => 'lname',
                'label' => 'Last Name',
                'rules' => 'required|alpha'
            ),
            array(
                'field' => 'email',
                'label' => 'Email',
                'rules' => 'required|valid_email'
            ),
            array(
                'field' => 'mobile',
                'label' => 'Mobile Number',
                'rules' => 'required|numeric|min_length[10]|max_length[12]'
            ),
            array(
                'field' => 'password',
                'label' => 'Password',
                'rules' => 'required|min_length[5]|max_length[20]'
            ),

            array(
                'field' => 'role',
                'label' => 'Role',
                'rules' => 'required|in_list[1,2]'
            ),
        );

        $this->set_rules($config);
    }


    public function set_default_rules_login()
    {
        $config = array(
            array(
                'field' => 'email',
                'label' => 'Email',
                'rules' => 'required|valid_email'
            ),
            array(
                'field' => 'password',
                'label' => 'Password',
                'rules' => 'required|min_length[5]|max_length[20]'
            ),
        );

        $this->set_rules($config);
    }

    public function set_default_rules_update_user()
    {
        $config = array(
            array(
                'field' => 'fname',
                'label' => 'First Name',
                'rules' => 'required|alpha'
            ),
            array(
                'field' => 'lname',
                'label' => 'Last Name',
                'rules' => 'required|alpha'
            ),
            array(
                'field' => 'email',
                'label' => 'Email',
                'rules' => 'required|valid_email'
            ),
            array(
                'field' => 'mobile',
                'label' => 'Mobile Number',
                'rules' => 'required|numeric|min_length[10]|max_length[12]'
            ),
        );

        $this->set_rules($config);
    }

    public function set_default_rules_reset_password()
    {
        $config = array(
            array(
                'field' => 'currentPassword',
                'label' => 'Current Password',
                'rules' => 'required'
            ),
            array(
                'field' => 'newPassword',
                'label' => 'New Password',
                'rules' => 'required|min_length[5]|max_length[20]'
            ),
            array(
                'field' => 'confirmPassword',
                'label' => 'Confirm Password',
                'rules' => 'required|matches[newPassword]'
            )
        );
        $this->set_rules($config);
    }

    public function set_default_rules_add_expenses()
    {
        $config = array(
            array(
                'field' => 'expDate',
                'label' => 'Expense Date',
                'rules' => 'required'
            ),

            array(
                'field' => 'itemName',
                'label' => 'Item Name',
                'rules' => 'required|max_length[255]'
            ),

            array(
                'field' => 'expCost',
                'label' => 'Expense Cost',
                'rules' => 'required|numeric|greater_than[0]'
            ),

        );

        $this->set_rules($config);
    }

    public function set_default_rules_report()
    {
        $config = array(
            array(
                'field' => 'fromDate',
                'label' => 'From Date',
                'rules' => 'required'
            ),
            array(
                'field' => 'toDate',
                'label' => 'To Date',
                'rules' => 'required'
            )
        );
        $this->set_rules($config);
    }
}



?>