<?php

namespace App\Service;

class ErrorService
{
    private $code;
    private $message;
    private $errorDetails;

    public function __construct($code, $mess) {
        $this->code = $code;
        $this->message= $mess;
    }
    public function setErrorDetails($details) {
        $this->errorDetails = $details;
    }

    public function getCode(): int {
        return (int)$this->code;
    }
    public function getMessage(): string {
        return (string)$this->message;
    }
    public function getErrorDetails() {
        return $this->errorDetails;
    }
}