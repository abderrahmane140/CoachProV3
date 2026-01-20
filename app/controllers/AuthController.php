<?php
require_once __DIR__ . "/../core/Controller.php";
require_once __DIR__ . "/../models/Sportif.php";
require_once __DIR__ . "/../Repositories/UserRepository.php";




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

            $user  = new Sportif($username, $email, $role, $hashedPassword);
            (new UserRepository)->create($user);

            $this->redirect('login');
        }

        $this->view('auth/register');
    }


    public function login(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $email = trim($_POST['email']);
            $password = $_POST['password'];

            $rep = new UserRepository();
            $user = $rep->findByEmail($email);

            var_dump($user);

            if (!$user || !password_verify($password, $user['password'])) {
                $_SESSION['errors'] = ['Invalid credentials'];
                $this->redirect('login');
                exit();
            }

            var_dump($email,$password);

            $_SESSION['user_id'] = $user['id'];

            $this->redirect('/CoachProV3');
            exit();
        }

        $this->view('auth/login');
    }


    public function logout(){
        session_destroy();
        $this->view('auth/login');
        exit();
    }
}