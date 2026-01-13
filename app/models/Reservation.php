<?php

class Reservation extends Model {
    private ?int $athleteId = null;
    private ?int $coachId = null;
    private ?int $availabilityId = null;
    private ?string $status = 'pending';


    public function __construct( $athleteId, $coachId,$availabilityId, $status)
    {

        $this->athleteId = $athleteId;
        $this->coachId = $coachId;
        $this->availabilityId = $availabilityId;
        $this->status = $status = 'pending';
    }


    public function getAthleteId(){
        return $this->athleteId;
    }

    public function getCoachId(){
        return $this->coachId;
    }


    public function getAvailabilityId(){
        return $this->availabilityId;
    }


    public function getStatus(){
        return $this->status;
    }













}