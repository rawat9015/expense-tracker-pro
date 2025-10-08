<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profile extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (empty($this->session->userdata('email'))) {
            redirect('Login/index');
        }
        if (active_user_data()['status'] == '0') {
            $this->session->set_flashdata('deactiveUser', 'Currently you do not have any active account');
            redirect('Login/index');
        }
    }

    public function index()
    {
        $this->load->view('profile');

    }

    public function updateUserData()
    {

        $this->form_validation->set_default_rules_update_user();

        if ($this->form_validation->run() == false) {
            $data['errors'] = array(
                'fname' => form_error('fname'),
                'lname' => form_error('lname'),
                'email' => form_error('email'),
                'mobile' => form_error('mobile'),
            );
            $data['status'] = 'error';
        } else {
            // if ($this->input->post('submit') == 'Submit') {
            if (isset($_FILES['file_img']['name'])) {
                $config['upload_path'] = './assets/uploads';
                $config['allowed_types'] = 'png|jpg';

                $this->load->library('upload', $config);
                $this->upload->do_upload('file_img');
                // if ($this->upload->do_upload('file')) {

                // $data = array('upload_data' => $this->upload->data());

                $upload_data = $this->upload->data();

                $image_path = $upload_data['file_name'];

                $fname = $this->input->post('fname');
                $lname = $this->input->post('lname');
                $email = $this->input->post('email');
                $mobile = $this->input->post('mobile');


                $userDetailes = array(
                    'fname' => $fname,
                    'lname' => $lname,
                    'email' => $email,
                    'mobile' => $mobile,
                    'image' => $image_path
                );
                $id = active_user_data()['id'];

                // pre($userDetailes);

                $result = $this->User_model->editUserData($id, $userDetailes);

                if ($result) {
                    $data['success_message'] = 'Profile Updated Successfully';
                    $data['status'] = 'success';
                } else {
                    $data['message'] = 'There is a Error for Updating your information';
                    $data['status'] = 'error';
                }
                // }
                // }
            }
        }

        echo json_encode($data);
    }

    public function passwordReset()
    {
        // pre($_POST);
        $this->form_validation->set_default_rules_reset_password();
        if ($this->form_validation->run() == FALSE) {

            $data['errors'] = array(
                'currentPassword' => form_error('currentPassword'),
                'newPassword' => form_error('newPassword'),
                'confirmPassword' => form_error('confirmPassword')
            );

            $data['status'] = 'error';
            echo json_encode($data);

        } else {
            if ($this->input->post('submit') == 'Submit') {

                $currentPassword = $this->input->post('currentPassword');
                $newPassword = $this->input->post('newPassword');

                $userCurrentPassword = md5($currentPassword);

                if ($userCurrentPassword == active_user_data()['password']) {
                    $finalPassword = array(
                        'password' => md5($newPassword)
                    );
                    $id = active_user_data()['id'];

                    $result = $this->User_model->passwordReset($id, $finalPassword);

                    if ($result) {
                        $data['message'] = 'Password updated successfully';
                        $data['status'] = 'success';
                    } else {
                        $data['message'] = 'Password update failed';
                        $data['status'] = 'updateFailed';
                    }
                } else {
                    $data['message'] = 'User Current Password not Macthed';
                    $data['status'] = 'currentPasswordNotMacthed';
                }
                echo json_encode($data);
            }
        }


    }

    public function deactiveAccount()
    {
        // pre($_POST);
        if ($this->input->post('id') == active_user_data()['id']) {

            $id = $this->input->post('id');
            $status = array(
                'status' => '0'
            );
            $result = $this->User_model->deactiveAccount($id, $status);

            if ($result) {
                $this->session->set_flashdata('successDeactivetedUser', 'Successfully Deactived User Account');
                $data['message'] = 'Successfully deactived';
                $data['status'] = 'success';
            } else {
                $data['message'] = 'There was some error for deactiving your account';
                $data['status'] = 'dberror';
            }

        } else {
            $data['message'] = 'Access Denied';
            $data['status'] = 'idNotMatched';
        }

        echo json_encode($data);
    }
}
