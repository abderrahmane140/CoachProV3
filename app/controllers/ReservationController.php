<?php

require_once __DIR__ . "/../core/Controller.php";


class ReservationController extends Controller{

    public function getAllReservation() {

        $coach_id = $_SESSION['user_id'];

        $repo = new ReservationRepository();

        $result = $repo->getByCoach($coach_id);
        

        $this->view('coach/booking',$result);
    }

    public function updateStatus(){

        $coach_id = $_SESSION['user_id'];

        $booking_id = $_POST['booking_id'];
        $status = in_array($_POST['status'], ['pending','accepted','rejected']) 
        ? $_POST['status'] 
        : 'pending';




        $reservation = new ReservationRepository();
        $reservation->updateState($status, $booking_id,$coach_id);

        $this->redirect('bookings');
    }

  
    public function BookACoach() {

        if (!isset($_POST['coach_id'], $_POST['availability_id'])) {
            die("Invalid request");
        }
        $athlete =(int) $_SESSION['user_id'];
        $coach_id =(int) $_POST['coach_id'];
        $availability_id =(int) $_POST['availability_id'];

        $reservation = new ReservationRepository();
        $reservation->save($coach_id, $availability_id,$athlete);

        $this->redirect('bookings');
    }



    public function getUserReservation() {

        $user_id = $_SESSION['user_id'];

        $repo = new ReservationRepository();
        $bookings =$repo->getUserReservation($user_id);

        $this->view('athlete/bookings',$bookings);

    }


    //dashboard 

    public function statisticsForDashboard (){

        $coach_id = $_SESSION['user_id'];

        $repo = new ReservationRepository();

        $pendingCount = $repo->getPendingBooking($coach_id);

        $todaysession = $repo->getTodaySession($coach_id);

        $tomorowsession = $repo->getTomorrowSession($coach_id);

        $nextSession = $repo->nextSession($coach_id);



        $this->view('coach',[
            'pendingCount' => $pendingCount,
            'todaysession' => $todaysession,
            'tomorowsession' => $tomorowsession,
            'nextSession' => $nextSession
        ]);
    }



   public function cancelBooking() {

        if (!isset($_POST['booking_id'])) {
            die("Booking ID missing");
        }

        $booking_id = (int) $_POST['booking_id'];
        $repo = new ReservationRepository();

        $result = $repo->cancelBooking($booking_id);

        if ($result) {
            $this->redirect('bookings');
            exit;
        } else {
            echo "Error cancelling booking";
        }
    }

    
}