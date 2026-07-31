<?php

namespace App\FileValidator\Rules;

use App\FileValidator\Objects\FileData;
use App\FileValidator\Objects\RuleValidationResult;
use App\FileValidator\RuleInterface;

class MaximumDocumentSizeRule extends BaseRule implements RuleInterface
{
    protected string $errorMessage = "File size %s is more than allowed %s";

    public function __construct(public int $maxBytes)
    {
    }

    public function validate(FileData $fileData): RuleValidationResult
    {
        $this->errors = [];

        $size = mb_strlen($fileData->content, '8bit');
        if ($size > $this->maxBytes) {
            $message = sprintf($this->errorMessage, $size, $this->maxBytes) ;
            $this->addError($message);
        }

        return $this->getRuleValidationResult();
    }
}