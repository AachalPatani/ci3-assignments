<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student extends CI_Controller {

    public function index()
    {
        $data['name'] = "Rahul";
        $data['course'] = "CodeIgniter 3";

        $this->load->view('student_view', $data);
    }

    public function about()
    {
        echo "This is Student About Page";
    }
    public function contact()
    {
        echo "Welcome to Student Contact Page";
    }

    public function datas(){
        $this->load->model('Student_model');

        $data['students'] = $this->Student_model->get_students();

        $this->load->view('student_data', $data);
    }

    public function add()
    {
        $this->load->view('add_student');
    }

  public function save()
    {
        $this->load->library('form_validation');

        $this->form_validation->set_rules(
            'name', 'Name', 'required'
        );

        $this->form_validation->set_rules(
            'email', 'Email', 'required|valid_email'
        );

        $this->form_validation->set_rules(
            'course', 'Course', 'required'
        );

        if ($this->form_validation->run() == FALSE)
        {
            $this->load->view('add_student');
        }
        else
        {
            $data = array(
                'name'   => $this->input->post('name'),
                'email'  => $this->input->post('email'),
                'course' => $this->input->post('course')
            );

           $this->load->model('Student_model');

            $result = $this->Student_model->insert_student($data);

            if ($result) {
                $this->session->set_flashdata(
                    'success',
                    'Student inserted successfully!'
                );
            } else {
                $this->session->set_flashdata(
                    'error',
                    'Unable to insert student!'
                );
            }


            redirect('student/datas');
        }
    }

    public function edit($id)
    {
        $this->load->model('Student_model');

        $data['student'] = $this->Student_model->get_student_by_id($id);

        if (!$data['student']) {
            show_404();
        }

        $this->load->view('edit_student', $data);
    }

    public function update()
    {
        $id = $this->input->post('id');

        $data = array(
            'name'   => $this->input->post('name'),
            'email'  => $this->input->post('email'),
            'course' => $this->input->post('course')
        );

        $this->load->model('Student_model');

        $result = $this->Student_model->update_student($id, $data);

        if ($result) {
            $this->session->set_flashdata(
                'success',
                'Student updated successfully!'
            );
        } else {
            $this->session->set_flashdata(
                'error',
                'Unable to update student!'
            );
        }

        redirect('student/datas');
    }

    public function delete($id)
    {
        $id = (int) $id;

        if ($id <= 0) {
            show_404();
        }

        $this->load->model('Student_model');

        $result = $this->Student_model->delete_student($id);

        if ($result) {
            $this->session->set_flashdata(
                'success',
                'Student deleted successfully!'
            );
        } else {
            $this->session->set_flashdata(
                'error',
                'Unable to delete student!'
            );
        }

        redirect('student/datas');
    }
}
