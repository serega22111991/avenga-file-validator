<?php


namespace  App\FileValidator;

use App\FileValidator\Objects\FileData;
use App\FileValidator\Objects\RuleValidationResult;

interface RuleInterface
{
    public function validate(FileData $fileData): RuleValidationResult;
}