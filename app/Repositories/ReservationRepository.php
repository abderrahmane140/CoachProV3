<?php

require_once __DIR__ . "/../core/Database.php";

class ReservationRepository {
    private PDO $db;


    public function save(int $coachId, int $availabilityId, int $athleteId): bool {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare(
                "SELECT status 
                 FROM availabilities 
                 WHERE id = :id AND coach_id = :coach_id 
                 FOR UPDATE"
            );
            $stmt->execute([
                ':id' => $availabilityId,
                ':coach_id' => $coachId
            ]);

            $slot = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$slot || $slot['status'] !== 'available') {
                $this->db->rollBack();
                return false;
            }

            $stmt = $this->db->prepare(
                "INSERT INTO bookings (athlete_id, coach_id, availability_id)
                 VALUES (:athlete_id, :coach_id, :availability_id)"
            );
            $stmt->execute([
                ':athlete_id' => $athleteId,
                ':coach_id' => $coachId,
                ':availability_id' => $availabilityId
            ]);

            $stmt = $this->db->prepare(
                "UPDATE availabilities 
                 SET status = 'booked' 
                 WHERE id = :availability_id"
            );
            $stmt->execute([
                ':availability_id' => $availabilityId
            ]);

            $this->db->commit();
            return true;

        } catch (Throwable $e) {
            $this->db->rollBack();
            return false;
        }
    }


    public function getByAthlete(int $athleteId) {
        $stmt = $this->db->prepare("SELECT * FROM bookings where athlete_id = ? ");
        $stmt->execute([$athleteId]);
        return $stmt->fetchAll();
    }


    public function getByCoach(int $coachId) : array {
        $stmt = $this->db->prepare("    
            SELECT 
            u.username AS athlete_name,

            a.date_avb,
            a.start_time,
            a.end_time,

            b.id AS id,
            b.status,
            b.created_at
            FROM bookings b
            JOIN users u ON b.athlete_id = u.id
            JOIN availabilities a ON b.availability_id = a.id
            WHERE b.coach_id = :coachId");
        $stmt->execute([":coachId"=>$coachId]);
        return $stmt->fetchAll();
    }

    public function updateState($status, $booking_id, $coach_id){
        $stmt = $this->db->prepare("UPDATE bookings SET status = :status WHERE id = :id AND coach_id = :coach_id");
        $stmt->execute([
            ':status' => $status,
            ':id' => $booking_id,
            ':coach_id' => $coach_id
        ]);


        if($status === 'accepted'){
            $stmt = $this->db->prepare("
            UPDATE availabilities 
            SET status = 'booked'
            WHERE id = (
            SELECT availability_id FROM bookings WHERE id = :id
            )
            ");
            $stmt->execute([':id' => $booking_id]);
        }
    }


    public function getUserReservation($user_id) {
        $stmt = $this->db->prepare("
            SELECT 
                b.id as booking_id, 
                b.status as booking_status, 
                b.created_at as booking_created_at,
                
                a.id as availability_id,
                a.date_avb,
                a.start_time,
                a.end_time,

                u.username as coach_name, 
                cp.photo as coach_photo
                FROM bookings b
                JOIN availabilities a ON a.id = b.availability_id
                JOIN users u ON u.id = b.coach_id
                LEFT JOIN coach_profiles cp ON cp.user_id = u.id
                WHERE b.athlete_id = :id
                ORDER BY b.created_at DESC
        ");

        $stmt->execute([':id'=> $user_id]);
        return $stmt->fetchAll();
    }

    public function cancelBooking($booking_id) {
        $stmt = $this->db->prepare("
            UPDATE bookings 
            SET status = :status 
            WHERE id = :id
        ");

        return $stmt->execute([
            ':status' => 'canceled',
            ':id' => $booking_id,
        ]);
    }


    //coach dashboard
    public function getPendingBooking($coach_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM bookings WHERE coach_id = :coach_id AND status ='pending'");
        $stmt->execute([
        ':coach_id' => $coach_id,
        ]);
        return $stmt->fetchColumn();
    }

    public function getTodaySession ($coach_id){
        $stmt = $this->db->prepare("
            SELECT COUNT(*) 
            FROM bookings b
            JOIN  availabilities a ON  b.availability_id = a.id 
            WHERE b.coach_id = :coach_id
            AND b.status = 'accepted' 
            AND a.date_avb = CURDATE();
            ");

            $stmt->execute([':coach_id'=>$coach_id]);
            return $stmt->fetchColumn();
    }

    public function getTomorrowSession($coach_id){
        $stmt = $this->db->prepare("
            SELECT COUNT(*) 
            FROM bookings b
            JOIN  availabilities a ON  b.availability_id = a.id 
            WHERE b.coach_id = :coach_id
            AND b.status = 'accepted' 
            AND a.date_avb = CURDATE() + INTERVAL 1 DAY;
        ");

        $stmt->execute([':coach_id'=>$coach_id]);
        return $stmt->fetchColumn();
    }


    public function nextSession($coach_id){
        $stmt = $this->db->prepare("
                SELECT 
                    u.username AS athlete_name,
                    u.email AS athlete_email,
                    a.date_avb,
                    a.start_time,
                    a.end_time
                FROM bookings b
                JOIN users u ON b.athlete_id = u.id
                JOIN availabilities a ON b.availability_id = a.id
                WHERE b.coach_id = :coach_id
                AND b.status = 'accepted'
                AND a.date_avb >= CURDATE()
                ORDER BY a.date_avb ASC, a.start_time ASC
                LIMIT 1
            ");

            $stmt->execute([':coach_id' => $coach_id]);
            $nextSession = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}