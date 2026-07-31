<?php

namespace App\FileValidator;

use App\FileValidator\Objects\FileData;
use App\FileValidator\Objects\ValidationResult;

class FileValidator
{
    private bool $isValid;
    private array $errors;
    protected FileData $fileData;
    protected array $rules = [];

    public function __construct()
    {
    }

    public function validate(FileData $fileData, array $rules): ValidationResult
    {
        $this->isValid = true;
        $this->errors = [];
        $this->fileData = $fileData;
        $this->rules = $rules;

        /* @var RuleInterface $rule **/
        foreach ($this->rules as $rule) {
            $validateResult = $rule->validate($this->fileData);
            if ($validateResult->isValid !== true) {
                $this->isValid = false;
                $this->addError($validateResult->errors);
            }
        }

        return $this->getValidatedData();
    }

    private function addError(array $errors): void
    {
        $this->errors = array_merge($this->errors, $errors);
    }

    private function getValidatedData(): ValidationResult
    {
        return (new ValidationResult(isValid: $this->isValid, errors: $this->errors));
    }
}