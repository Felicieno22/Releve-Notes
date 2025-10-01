<?php

namespace App\Service;

use Doctrine\DBAL\Connection;

class NoteMatiere
{
    public $code;
    public $semestre;
    public $matiere;
    public $credit;
    public $realCredit;
    public $note20;
    public $resultat;
    public $session;


    public function getResult(int $credit, float $note) {
        if($credit==0) return "AJ.";
        else {
            if($note<10) return "Comp.";
            else if($note>=10 && $note<12) return "P";
            else if($note>=12 && $note<14) return "AB";
            else if($note>=14 && $note<16) return "B";
            else return "TB";
        }
    }


    public function getNotes(Connection $co, int $idEtu, int $sem)
    : array {
        $notesParSemestre = array();
        $sql = "SELECT r.*, m.credit AS realcredit FROM releve_etudiant(?, ?) r 
            JOIN matieres m on r.codematiere=m.codematiere";
        $results = $co->executeQuery($sql, [$idEtu, $sem])
            ->fetchAllAssociative();
        
        foreach($results as $row) {
            $noteMatiere = new NoteMatiere();
            $noteMatiere->code = $row["codematiere"];
            $noteMatiere->semestre = $row["semestre"];
            $noteMatiere->matiere = $row["nommatiere"];
            $noteMatiere->credit = $row["credit"];
            $noteMatiere->realCredit = $row["realcredit"];
            $noteMatiere->note20 = $row["note"];
            $noteMatiere->resultat = $this->getResult($row["credit"], $row["note"]);
            $noteMatiere->session = $row["dateexam"];
            
            $notesParSemestre[] = $noteMatiere;
        }

        return $notesParSemestre;
    }
}
