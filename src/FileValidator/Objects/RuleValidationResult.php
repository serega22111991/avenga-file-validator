<?php

namespace App\FileValidator\Objects;

class RuleValidationResult
{
    public function __construct(  public bool $isValid, public array $errors)
    {
    }
}