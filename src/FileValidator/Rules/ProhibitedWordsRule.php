<?php

namespace App\FileValidator\Rules;

use App\FileValidator\Objects\FileData;
use App\FileValidator\Objects\RuleValidationResult;
use App\FileValidator\RuleInterface;

class ProhibitedWordsRule extends BaseRule implements RuleInterface
{
    protected string $errorMessage = "File contains prohibited word '%s'";

    public function __construct(protected array $prohibitedWords)
    {
    }

    public function validate(FileData $fileData): RuleValidationResult
    {
        $this->errors = [];

        foreach ($this->prohibitedWords as $prohibitedWord) {
            if (mb_stripos($fileData->content, $prohibitedWord) !== false) {
                $message = sprintf($this->errorMessage, $prohibitedWord) ;
                $this->addError($message);
            }
        }

        return $this->getRuleValidationResult();
    }
}