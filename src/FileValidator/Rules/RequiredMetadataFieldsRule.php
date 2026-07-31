<?php

namespace App\FileValidator\Rules;

use App\FileValidator\Objects\FileData;
use App\FileValidator\Objects\RuleValidationResult;
use App\FileValidator\RuleInterface;

class RequiredMetadataFieldsRule extends BaseRule implements RuleInterface
{
    protected string $errorMessage = "Metadata '%s' is required";

    public function __construct(public array $requiredFields)
    {
    }

    public function validate(FileData $fileData): RuleValidationResult
    {
        $this->errors = [];

        foreach ($this->requiredFields as $requiredField) {
            if(!isset($fileData->metadata[$requiredField]) || empty($fileData->metadata[$requiredField])) {
                $message = sprintf($this->errorMessage, $requiredField) ;
                $this->addError($message);
            }
        }

        return $this->getRuleValidationResult();
    }
}