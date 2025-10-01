<?php

namespace App\Controller;

use App\Service\ErrorService;
use App\Service\NoteMatiere;
use App\Service\PersonalInfo;
use App\Service\Student;
use App\Service\Functions;
use ArgumentCountError;
use Doctrine\DBAL\Connection;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Translation\Exception\NotFoundResourceException;

class ResultController extends AbstractController
{
    protected $connection;

    public function __construct(Connection $co) {
        $this->connection = $co;
    }


    #[Route('/api/students', methods: ['POST'])]
    public function isCorresponding(Request $req): Response {
        $persoInfo = new PersonalInfo();
        $functions = new Functions();
        $data = null; $error = null;

        try {
            $requestBody = $req->toArray();
            $etuPart = $requestBody["etu"];
            if(empty($etuPart)) {
                throw new ArgumentCountError("The ETU is required to see the notes!");
            }
            $realETU = $persoInfo->getETUFor($this->connection, $etuPart);
            $data = ["etu"=>$realETU];
        } 
        catch(ArgumentCountError $e) {
            $error = new ErrorService("400", $e->getMessage());
        }
        catch(NotFoundResourceException $e) {
            $error = new ErrorService("404", $e->getMessage());
        }
        catch (Exception $th) {
            $error = new ErrorService("500", $th->getMessage());
        }

        return $functions->returnResult($data, $error);
    }


    #[Route('/api/students/{etu}/notes', methods: ['GET'])]
    public function getStudentWithETU(Request $req): Response {
        $functions = new Functions();
        $persoInfo = new PersonalInfo();
        $noteMatiere = new NoteMatiere();
        $data = null; $error = null;
        
        try {
            $notesEtudiant = array();
            $etuPart = $req->get('etu');
            if($etuPart==NULL || empty($etuPart)) {
                throw new ArgumentCountError("The ETU is required to see the notes!");
            }
            $info = $persoInfo->getStudentsWithETU($this->connection, $etuPart);

            $student = new Student();
            $student->setPersonalInfo($info);
            for($i=0; $i<2; $i++) {
                $notesEtudiant[$i] = $noteMatiere->getNotes(
                    $this->connection, $student->getPersonalInfo()->id, $i+1
                );
            }
            $student->setNotesEtudiant($notesEtudiant);
            $data = [
                "info"=>$student->getPersonalInfo(),
                "notes"=>$student->getNotesEtudiant()
            ];
        }
        catch(ArgumentCountError $e) {
            $error = new ErrorService("400", $e->getMessage());
        }
        catch(NotFoundResourceException $e) {
            $error = new ErrorService("404", $e->getMessage());
        }
        catch (Exception $th) {
            $error = new ErrorService("500", $th->getMessage());
        }

        return $functions->returnResult($data, $error);
    }
}
