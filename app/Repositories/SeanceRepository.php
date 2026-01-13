<?php

require_once __DIR__ . "/../core/Database.php";

class SeanceRepository {
    private PDO $db;


    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function save(Seance $seance) : bool {
        $stmt = $this->db->prepare("INSERT INTO availabilities (coach_id, date_avb, start_time, end_time, status) VALUES (?,?,?,?,?)");
        return $stmt->execute([
            $seance->getCoachId(),
            $seance->getdate(),
            $seance->getStartTime(),
            $seance->getEndTime(),
            $seance->getStatus()
        ]);
    }

    public function markAsBooked(int $id) : bool{
        $stmt = $this->db->prepare("UPDATE availabilities SET status = 'booked' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function availabilitySession() : array {
        $stmt = $this->db->prepare("SELECT * FROM availabilities WHERE status = 'available'");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllAvailabilityForCoach($coach_id) {
        $stmt = $this->db->prepare("SELECT * FROM availabilities WHERE coach_id = ?");
        $stmt->execute([$coach_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    }


    public function updateAvailability(Seance $seance) : bool {
        $stmt = $this->db->prepare("UPDATE availabilities 
                               SET date_avb = :date_avb, start_time = :start_time, end_time = :end_time, status = :status
                               WHERE id = :id AND coach_id = :coach_id");
        
        return $stmt->execute([
            ':date_avb' => $seance->getdate(),
            ':start_time' => $seance->getStartTime(),
            ':end_time'=> $seance->getEndTime(),
            ':status' => $seance->getStatus(),
            ':id' => $seance->getId(),
            ':coach_id' => $seance->getCoachId()
        ]);
    }

}