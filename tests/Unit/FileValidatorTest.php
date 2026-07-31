<?php

namespace tests\Unit;


use App\FileValidator\FileValidator;
use App\FileValidator\Objects\FileData;
use App\FileValidator\Rules\MaximumDocumentSizeRule;
use App\FileValidator\Rules\ProhibitedWordsRule;
use App\FileValidator\Rules\RequiredMetadataFieldsRule;
use PHPUnit\Framework\TestCase;

class FileValidatorTest extends TestCase
{
    /**
     * @dataProvider dataTestValidateIsOk
     */
    public function testValidateIsOk($fileData, $rules, $expectedResult): void
    {
        $validator = new FileValidator();
        $result = $validator->validate($fileData, $rules);
        $this->assertEquals($expectedResult['isValid'], $result->isValid);
        $this->assertEquals($expectedResult['errors'], $result->errors);
    }

    /**
     * @dataProvider dataTestValidateIsNotOk
     */
    public function testValidateIsNotOk($fileData, $rules, $expectedResult): void
    {
        $validator = new FileValidator();
        $result = $validator->validate($fileData, $rules);

        $this->assertEquals($expectedResult['isValid'], $result->isValid);
        $this->assertEquals($expectedResult['errors'], $result->errors);
    }

    public function dataTestValidateIsNotOk()
    {
        return [
            [
                'fileData' => new FileData(id: 1, tenantId: 1, content: 'Here validation MaximumDocumentSizeRule will not pass', metadata: ['author' => 'Serhii', 'size' => 1024, 'extension' => 'pdf']),
                'rules' => [(new MaximumDocumentSizeRule(50))],
                'expectedResult' => ['isValid' => false, 'errors' => ['File size 53 is more than allowed 50']],
            ],
            [
                'fileData' => new FileData(id: 1, tenantId: 1, content: 'Here all okay', metadata: ['author' => 'Serhii', 'size' => 1024, ]),
                'rules' => [(new RequiredMetadataFieldsRule(['size', 'extension']))],
                'expectedResult' => ['isValid' => false, 'errors' => ["Metadata 'extension' is required"]],
            ],
            [
                'fileData' => new FileData(id: 1, tenantId: 1, content: 'Here all okay ProhibitedWordsRule', metadata: ['author' => 'Serhii', 'size' => 1024, 'extension' => 'pdf']),
                'rules' => [(new ProhibitedWordsRule(['bad', 'bad1', 'bad2', 'bad3', 'bad4', 'ProhibitedWordsRule']))],
                'expectedResult' => ['isValid' => false, 'errors' => ["File contains prohibited word 'ProhibitedWordsRule'"]],
            ],
            [
                'fileData' => new FileData(id: 1, tenantId: 1, content: 'Here validation MaximumDocumentSizeRule and RequiredMetadataFieldsRule will not pass', metadata: ['author' => 'Serhii', 'size' => 1024, ]),
                'rules' => [(new MaximumDocumentSizeRule(50)), (new RequiredMetadataFieldsRule(['size', 'extension']))],
                'expectedResult' => ['isValid' => false, 'errors' => ["File size 84 is more than allowed 50", "Metadata 'extension' is required"]],
            ],
            [
                'fileData' => new FileData(id: 1, tenantId: 1, content: 'Here validation MaximumDocumentSizeRule and RequiredMetadataFieldsRule and ProhibitedWordsRule will not pass', metadata: ['author' => 'Serhii', 'size' => 1024, ]),
                'rules' => [(new MaximumDocumentSizeRule(50)), (new RequiredMetadataFieldsRule(['size', 'extension'])), (new ProhibitedWordsRule(['bad', 'bad1', 'bad2', 'bad3', 'bad4', 'ProhibitedWordsRule']))],
                'expectedResult' => ['isValid' => false, 'errors' => ["File size 108 is more than allowed 50", "Metadata 'extension' is required", "File contains prohibited word 'ProhibitedWordsRule'"]],
            ],
        ];
    }


    public function dataTestValidateIsOk()
    {
        return [
            [
                'fileData' => new FileData(id: 1, tenantId: 1, content: 'Here all okay', metadata: ['author' => 'Serhii', 'size' => 1024, 'extension' => 'pdf']),
                'rules' => [],
                'expectedResult' => ['isValid' => true, 'errors' => []],
            ],
            [
                'fileData' => new FileData(id: 1, tenantId: 1, content: 'Here all okay', metadata: ['author' => 'Serhii', 'size' => 1024, 'extension' => 'pdf']),
                'rules' => [(new MaximumDocumentSizeRule(50))],
                'expectedResult' => ['isValid' => true, 'errors' => []],
            ],
            [
                'fileData' => new FileData(id: 1, tenantId: 1, content: 'Here all okay', metadata: ['author' => 'Serhii', 'size' => 1024, 'extension' => 'pdf']),
                'rules' => [(new RequiredMetadataFieldsRule(['size', 'extension']))],
                'expectedResult' => ['isValid' => true, 'errors' => []],
            ],
            [
                'fileData' => new FileData(id: 1, tenantId: 1, content: 'Here all okay', metadata: ['author' => 'Serhii', 'size' => 1024, 'extension' => 'pdf']),
                'rules' => [(new ProhibitedWordsRule(['bad', 'bad1', 'bad2', 'bad3', 'bad4', 'ProhibitedWordsRule']))],
                'expectedResult' => ['isValid' => true, 'errors' => []],
            ],
            [
                'fileData' => new FileData(id: 1, tenantId: 1, content: 'Here all okay', metadata: ['author' => 'Serhii', 'size' => 1024, 'extension' => 'pdf']),
                'rules' => [(new MaximumDocumentSizeRule(50)), (new RequiredMetadataFieldsRule(['size', 'extension']))],
                'expectedResult' => ['isValid' => true, 'errors' => []],
            ],
            [
                'fileData' => new FileData(id: 1, tenantId: 1, content: 'Here all okay', metadata: ['author' => 'Serhii', 'size' => 1024, 'extension' => 'pdf']),
                'rules' => [(new MaximumDocumentSizeRule(50)), (new RequiredMetadataFieldsRule(['size', 'extension'])), (new ProhibitedWordsRule(['bad', 'bad1', 'bad2', 'bad3', 'bad4', 'ProhibitedWordsRule']))],
                'expectedResult' => ['isValid' => true, 'errors' => []],
            ],
        ];
    }
}

