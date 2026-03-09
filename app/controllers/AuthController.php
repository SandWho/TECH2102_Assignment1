<?php

require_once '../app/models/User.php';
require_once '../app/core/helpers.php';

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showRegister()
    {
        require '../app/views/auth/register.php';
    }

    public function register()
    {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $this->userModel->register($username, $email, $password);

        redirect(BASE_URL . '?action=login');
    }

    public function showLogin()
    {
        require '../app/views/auth/login.php';
    }

    public function login()
    {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $user = $this->userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            redirect(BASE_URL . '?action=students');

        } else {

            echo "Login Failed";

        }
    }

    public function logout()
    {
        session_destroy();

        redirect(BASE_URL . '?action=login');
    }
}