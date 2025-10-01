<?php

namespace App\Service;

use Doctrine\DBAL\Connection;

class Student 
{
    private $personalInfo;
    private $notesEtudiant;

    public function setPersonalInfo($info): void {
        $this->personalInfo = $info;
    }
    public function getPersonalInfo(): PersonalInfo {
        return $this->personalInfo;
    }

    public function setNotesEtudiant($notes): void {
        $this->notesEtudiant = $notes;
    }
    public function getNotesEtudiant(): array {
        return $this->notesEtudiant;
    }
}
