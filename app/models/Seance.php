<?php


class Seance extends Model{
    private ?int $id = null;
    private int $coach_id;
    private ?string $date = null;
    private ?string $startTime = null;
    private ?string $endTime = null;
    private string $status = 'available';

    public function __construct(
        int $coach_id,
        string $date,
        string $startTime,
        string $endTime,
        string $status
    )
    {
        $this->coach_id = $coach_id;
        $this->date = $date;
        $this->startTime = $startTime;
        $this->endTime = $endTime;
        $this->status = $status;
    }


    public function getId(){
        return $this->id;
    }


    public function getCoachId(){
        return $this->coach_id;
    }
    
    public function getDate(){
        return $this->date;
    }

    public function getStartTime(){
        return $this->startTime;
    }


    public function getEndTime(){
        return $this->endTime;
    }


    public function getStatus(){
        return $this->status;
    }
}