<?php

require_once __DIR__ . "/../core/Controller.php";



class SeanceController extends Controller{


    public function saveAvailability() {


        $coach_id = $_SESSION['user_id'];
        $id = $_POST['id'] ?? 0;
        $date = $_POST['date'];
        $startTime = $_POST['startTime'];
        $endTime = $_POST['endTime'];
        $status = $_POST['status'];


        $seance = new Seance(
            $coach_id,
            $id,
            $date,
            $startTime,
            $endTime,
            $status
        );


        $repo = new SeanceRepository();
        if($id > 0){
            $repo->updateAvailability($seance);
        }else{
            $repo->save($seance);
        }

        $this->redirect('seances');
        exit();

    }


    public function getAllAvailability() {

        
        $coach_id = $_SESSION['user_id'];

        $repo = new SeanceRepository();

        $availabilities = $repo->getAllAvailabilityForCoach($coach_id);


        $this->view('seance', $availabilities);
    }


     public function updateAvailability() {



        session_start();
        $coach_id = $_SESSION['user_id'];

        $availability_id = $_POST['id'];
        $data = $_POST['date'];
        $startTime = $_POST['startTime'];
        $endTime = $_POST['endTime'];
        $status = $_POST['status'];

        $availability = new Seance(
            $availability_id,
            $coach_id,
            $data,
            $startTime,
            $endTime,
            $status
        );

        $repo = new SeanceRepository();



        if($repo->updateAvailability($availability)){
            $this->redirect('availability');
        }else{
            echo "Error updating availability";
        }
    }


    public function getCoachAvailabilityForUser() {

        if (!isset($_GET['coach_id'])) {
            die("Coach ID missing");
        }

        $coach_id = (int) $_GET['coach_id'];

        $repo = new SeanceRepository();

        $availability = $repo->getAllAvailabilityForCoach($coach_id);

        $this->view('athlete/coach_deance',$availability);
    } 




}