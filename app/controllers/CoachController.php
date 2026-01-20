<?php

require_once __DIR__ . "/../core/Controller.php";
require_once __DIR__ . "/../models/Coach.php";
require_once __DIR__ . "/../Repositories/CoachRepository.php";
require_once __DIR__ . '/../core/Twig.php';



class CoachController extends Controller{
    
    
    
    
    
    public function showProfile()
    {
        $user_id = (int) $_SESSION['user_id'];
        $repo = new CoachRepository();

        $profileData = $repo->getCoachById($user_id);

        TwigView::render('coach/profile.twig', [
            'profileData' => $profileData
        ]);


    }


    public function saveProfile() {

        $user_id = (int) $_SESSION['user_id'];

        $description = $_POST['description'];
        $experience_years = $_POST['experience_years'];
        $certifications = $_POST['certifications'];
        $photo = null;

        if (!empty($_FILES['photo']['name'])) {
            $uploadDir = __DIR__ . '/../uploads/';
            $fileName = time() . '_' . basename($_FILES['photo']['name']);
            move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $fileName);
            $photo = $fileName;
        }


        $coach = new Coach(
            $description,
            $user_id,
            $experience_years,
            $certifications,
            $photo
        );

        $repo = new CoachRepository();

        if($repo->exists($user_id)){
          $repo->update($coach);  
        }else{
            $repo->save($coach);
        }

        $this->view('coach/profile');
        exit;   
    }



    public function getAllCoaches() {

        $repo = new CoachRepository();

        $coachs = $repo->getAllCoaches();

        $this->view('client/coachs');

    }

}