<?php

namespace App\FileValidator\Objects;

class FileData
{
    public function __construct(public int $id,  public int $tenantId, public string $content, public array $metadata)
    {
    }
}