<?php

require_once __DIR__ . "/../core/Database.php";

class CoachRepository {
    private PDO $db;


    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    
    public function save(Coach $coach) : bool {
        $stmt = $this->db->prepare("INSERT INTO coach_profiles (user_id, description, experience_years, certifications, photo) VALUES (?,?,?,?,?)");
        return $stmt->execute([
            $coach->getUserId(),
            $coach->getDescription(),
            $coach->getExperienceYear(),
            $coach->getCertifications(),
            $coach->getPhoto()
        ]);
    }



     public function update(Coach $coach): bool {
            $pdo = Database::getConnection();

            if ($coach->getPhoto() === null) {
                $stmt = $pdo->prepare("
                    UPDATE coach_profiles SET
                        description = ?,
                        experience_years = ?,
                        certifications = ?
                    WHERE user_id = ?
                ");

                return $stmt->execute([
                    $coach->getDescription(),
                    $coach->getExperienceYear(),
                    $coach->getCertifications(),
                    $coach->getUserId()
                ]);
            }

            $stmt = $pdo->prepare("
                UPDATE coach_profiles SET
                    description = ?,
                    experience_years = ?,
                    certifications = ?,
                    photo = ?
                WHERE user_id = ?
            ");

            return $stmt->execute([
                $coach->getDescription(),
                $coach->getExperienceYear(),
                $coach->getCertifications(),
                $coach->getPhoto(), 
                $coach->getUserId()
            ]);
        }




    public function getCoachById(int $user_id)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM coach_profiles WHERE user_id = ?"
        );
        $stmt->execute([$user_id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }



    public function exists($user_id) {
        $stmt = $this->db->prepare("SELECT * FROM coach_profiles WHERE user_id = :user_id LIMIT 1");
        $stmt->execute(['user_id'=> $user_id]);
        return $profile = $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function getAllCoaches(){
        $stmt = $this->db->prepare("
            SELECT 
                c.id AS coach_profile_id,
                c.user_id,
                u.username,
                c.description,
                c.experience_years,
                c.certifications,
                c.photo,
                string_agg(s.sport_name, ', ') AS sports
            FROM coach_profiles c
            INNER JOIN users u ON c.user_id = u.id
            LEFT JOIN coach_sports cs ON cs.coach_profile_id = c.id
            LEFT JOIN sports s ON s.id = cs.sport_id
            WHERE u.role = 'coach'
            GROUP BY 
                c.id, u.username
        ");

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function attach ($coachProfilId, $sportId)  {
        $stmt = $this->db->prepare("INSERT INTO (coach_profile_id, sport_id) VALUE (?, ?)");
        return $stmt->execute([
            $coachProfilId,$sportId
        ]);
    }


    public function getCoachSports ($coachProfilId){
        $stmt = $this->db->prepare("
        SELECT s.* FROM sports s
        JOIN coach_sports cs ON cs.sport_id = s.id
        WHERE cs.coach_profile_id = ?
        ");
        $stmt->execute([$coachProfilId]);
        return $stmt->fetchAll();
    }
}