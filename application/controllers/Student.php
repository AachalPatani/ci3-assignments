<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student extends CI_Controller {

    public function index()
    {
        $data['name'] = "Rahul";
        $data['course'] = "CodeIgniter 3";

        $this->load->view('student_view', $data);
    }

}