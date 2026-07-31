<?php

namespace App\CliApp;

use App\FileValidator\FileValidator;
use App\FileValidator\Objects\FileData;
use App\FileValidator\Objects\ValidationResult;
use App\FileValidator\Rules\MaximumDocumentSizeRule;
use App\FileValidator\Rules\ProhibitedWordsRule;
use App\FileValidator\Rules\RequiredMetadataFieldsRule;
use App\StorageService\Storages\InMemoryStorage;
use App\StorageService\StorageServiceInterface;

class CliApp
{
    public FileValidator $fileValidator;
    public StorageServiceInterface $storage;

    protected int $tenantId;
    protected array $validationRules = [];

    protected array $filesData = [];

    public function run()
    {
        $this->tenantId = 25;

        $this->initStorage();
        $this->createValidationRules();
        $this->createValidator();
        $this->addValidationRulesForTenant();
        $this->createFilesData();
        $this->validate();
    }

    protected function initStorage()
    {
        $this->storage = new InMemoryStorage();

        $this->log("Storage has been initialized");
    }

    public function createValidationRules()
    {
        $this->validationRules[] = (new MaximumDocumentSizeRule(50));
        $this->validationRules[] = (new RequiredMetadataFieldsRule(['size', 'extension']));
        $this->validationRules[] = (new ProhibitedWordsRule(['bad', 'bad1', 'bad2', 'bad3', 'bad4', 'ProhibitedWordsRule']));

        $this->log("Validation rules has been created");
    }

    protected function createValidator()
    {
        $this->fileValidator = new FileValidator();

        $this->log("Validator has been created");
    }

    protected function addValidationRulesForTenant()
    {
        foreach ($this->validationRules as $rule) {
            $this->storage->addTenantRule($this->tenantId, $rule);
        }

        $this->log("Tenant rules has been added");
    }

    protected function createFilesData()
    {
        $this->filesData[] = new FileData(
            id: 1,
            tenantId: $this->tenantId,
            content: 'Here all okay',
            metadata: ['author' => 'Serhii', 'size' => 1024, 'extension' => 'pdf']
        );

        $this->filesData[] = new FileData(
            id: 2,
            tenantId: $this->tenantId,
            content: 'Here validation MaximumDocumentSizeRule will not pass',
            metadata: ['author' => 'Serhii', 'size' => 1024, 'extension' => 'pdf']
        );

        $this->filesData[] = new FileData(
            id: 3,
            tenantId: $this->tenantId,
            content: 'Here RequiredMetadataFieldsRule will not pass',
            metadata: ['author' => 'Serhii', 'size' => 1024, ]
        );

        $this->filesData[] = new FileData(
            id: 3,
            tenantId: $this->tenantId,
            content: 'Here validation ProhibitedWordsRule will not pass',
            metadata: ['author' => 'Serhii', 'size' => 1024, 'extension' => 'pdf']
        );

        $this->log("Example files data objects has been created");
    }

    protected function validate()
    {
        foreach ($this->filesData as $i => $fileData) {
            /** @var ValidationResult $validationResult**/
            $validationResult = $this->validateDocument($fileData);

            echo PHP_EOL . PHP_EOL;
            echo  sprintf("File #%d is %s", ($i + 1), ($validationResult->isValid ? 'valid' : 'invalid')) . PHP_EOL;
            if(!$validationResult->isValid && count($validationResult->errors) > 0) {
                echo "Error list:" . PHP_EOL;
                echo implode(PHP_EOL, $validationResult->errors);
            }
        }

        $this->log(PHP_EOL . "Validation has been ended");
    }

    protected function validateDocument($filesData)
    {
        $tenantId = $filesData->tenantId;
        $tenantRules = $this->storage->getTenantRules($tenantId);

        return $this->fileValidator->validate($filesData, $tenantRules);
    }

    protected function log(string $message)
    {
        echo PHP_EOL . $message . PHP_EOL;
    }

}