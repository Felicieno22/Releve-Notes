<?php

namespace App\Service;

use Doctrine\DBAL\Connection;
use Symfony\Component\Translation\Exception\NotFoundResourceException;

class PersonalInfo
{
    public $id;
    public $name;
    public $firstName;
    public $birthday;
    public $number; //ETU


    public function getETUFor(Connection $co, string $etu): string {
        if($etu == 0) return NULL;
        $sql = "SELECT etu from etudiants where etu like ? LIMIT 1";
        $results = $co->executeQuery($sql, ['%'.$etu])
            ->fetchAllAssociative();
        $realEtu = NULL;

        if(!$results) throw new NotFoundResourceException("There is not a student with this ETU!");
        foreach($results as $row) {
            $realEtu = (string)$row["etu"];
        }
        return $realEtu;
    }

    
    public function getStudentsWithETU(Connection $co, string $etu) {
        if($etu == 0) return NULL;
        $sql = "SELECT * from etudiants where etu like ? LIMIT 1";
        $query = $co->executeQuery($sql, ['%'.$etu]);
        $results = $query->fetchAllAssociative();
        if(!$results) throw new NotFoundResourceException("There is not a student with this ETU!");

        $persoInfo = new PersonalInfo();
        foreach($results as $row) {
            $persoInfo->id = $row["idetudiant"];
            $persoInfo->name = $row["nometudiant"];
            $persoInfo->firstName = $row["prenometudiant"];
            $persoInfo->birthday = $row["datenaissance"];
            $persoInfo->number = $row["etu"];
        }
        return $persoInfo;
    }
}
