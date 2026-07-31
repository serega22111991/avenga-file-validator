<?php

namespace App\FileValidator\Objects;

class ValidationResult
{
    public function __construct(public bool $isValid, public array $errors)
    {
    }
}