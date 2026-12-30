<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function register()
	{
		$data['page_title'] = 'Register';

        $this->load->view('templates/header', $data);
        $this->load->view('auth/register');
        $this->load->view('templates/footer');
	}

	 public function login()
    {
        $data['page_title'] = 'Login';

        $this->load->view('templates/header', $data);
        $this->load->view('auth/login');
        $this->load->view('templates/footer');
    }

    public function forgot_password()
    {
        $data['page_title'] = 'Forgot Password';

        $this->load->view('templates/header', $data);
        $this->load->view('auth/forgot_password');
        $this->load->view('templates/footer');
    }
}
