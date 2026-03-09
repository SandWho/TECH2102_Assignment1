<?php

require_once '../app/models/Student.php';
require_once '../app/core/helpers.php';

class StudentController
{
    private $studentModel;

    public function __construct()
    {
        $this->studentModel = new Student();
    }

    public function index()
    {
        requireLogin();

        $students = $this->studentModel->getAll();

        require '../app/views/students/index.php';
    }

    public function create()
    {
        requireLogin();

        $name = $_POST['student_name'];
        $studentId = $_POST['student_id'];
        $email = $_POST['email'];

        $this->studentModel->create($name, $studentId, $email);

        redirect(BASE_URL . '?action=students');
    }

    public function delete()
    {
        requireLogin();

        $id = $_GET['id'];

        $this->studentModel->delete($id);

        redirect(BASE_URL . '?action=students');
    }
}