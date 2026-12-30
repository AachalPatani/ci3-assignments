<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student_model extends CI_Model
{
    public function get_students()
    {
        $query = $this->db->get('students');

        //Returns records as an array of objects.
        return $query->result();
    }

    public function insert_student($data)
    {
        return $this->db->insert('students', $data);
    }

    public function get_student_by_id($id)
    {
        return $this->db
                    ->where('id', $id)
                    ->get('students')
                    ->row();
    }

    public function update_student($id, $data)
    {
        return $this->db
                    ->where('id', $id)
                    ->update('students', $data);
    }

    public function delete_student($id)
    {
        return $this->db
                    ->where('id', $id)
                    ->delete('students');
    }
}
