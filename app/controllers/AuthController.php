<?php

class AuthController extends Controller {
    public function register() {
        
        if($_SERVER['REQUEST_METHOD'] === "POST"){
            
            $errors = [];
            $username = $_POST['username'];
            $email = $_POST['email'];
            $role = $_POST['role'];
            $password = $_POST['password'];

            if (empty($username) || empty($email) || empty($password) || empty($role)) {
                $errors[] = 'All fields are required!';
            }

            if (!in_array($role, ['athlete', 'coach'])) {
                $errors[] = 'Invalid role';
            }

            if (!empty($errors)) {
                $_SESSION['errors'] = $errors;

                $this->redirect('register');
                exit();
            }

            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        

            $user  = new User($username,$email,$role,$hashedPassword);
            (new UserRepository)->create($user);

            $this->redirect('login');
        }

        $this->view('auth/register');
    }


    public function login(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $errors = [];

            $email = trim($_POST['email']);
            $password = $_POST['password'];

            if (empty($email) || empty($password)) {
                $errors[] = 'Both fields are required!';
            }

            $rep = new UserRepository();
            $user = $rep->findByEmail($email);

            if (!$user || !password_verify($password, $user['password'])) {
                $errors[] = 'Invalid credentials!';
            }


            if (!empty($errors)) {
                $_SESSION['errors'] = $errors;
                $this->redirect('login');
                exit();
            }
        }

        $this->view('auth/login');
    }

    public function logout(){
        session_destroy();
        $this->view('auth/login');
        exit();
    }
}