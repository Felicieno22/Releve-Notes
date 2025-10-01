<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class Functions
{
    public function returnResult($data, $err): Response {
        $result = new JsonResponse([
            "status"=>"success",
            "data"=>$data,
            "error"=>null
        ]);
        if($err!==NULL && $data===NULL) {
            $result = new JsonResponse([
                "status"=>"error",
                "data"=>null,
                "error"=>[
                    "code"=>$err->getCode(),
                    "message"=>$err->getMessage(),
                    "details"=>($err->getErrorDetails()!==null) ? 
                        $err->getErrorDetails():null
                ]
            ]);
        }
        return $result;
    }
}