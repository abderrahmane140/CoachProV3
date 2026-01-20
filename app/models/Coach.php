<?php
include_once __DIR__ . "/User.php";

class Coach extends User{
    private int $user_id;
    private string $description;
    private int $experience_years;
    private string $certifications;
    private ?string $photo;


    public function __construct(
        string $description,
        int $user_id,
        int $experience_years,
        string $certifications,
        ?string $photo  
    ) {
        $this->description = $description;
        $this->user_id = $user_id;
        $this->experience_years = $experience_years;
        $this->certifications = $certifications;
        $this->photo = $photo;
    }



    public function getDescription(){
        return $this->description;
    }

    public function getUserId(){
        return $this->user_id;
    }

    public function getExperienceYear(){
        return $this->experience_years;
    }

    public function getCertifications(){
        return $this->certifications;
    }

    public function getPhoto(){
        return $this->photo;
    }
}