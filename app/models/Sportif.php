<?php

class Sportif extends User{
    public function getRole(): string
    {
        return 'athlete';
    }
}