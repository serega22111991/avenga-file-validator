<?php

namespace App\FileValidator\Rules;

use App\FileValidator\Objects\RuleValidationResult;

abstract class BaseRule
{
    protected array $errors = [];

    protected function addError(string $error): void
    {
        $this->errors[] = $error;
    }

    protected function getRuleValidationResult(): RuleValidationResult
    {
        $isValid = count($this->errors) === 0;
        return (new RuleValidationResult(isValid: $isValid, errors: $this->errors));
    }
}