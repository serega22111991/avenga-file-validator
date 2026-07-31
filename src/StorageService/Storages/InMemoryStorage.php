<?php

namespace App\StorageService\Storages;

use App\FileValidator\RuleInterface;
use App\StorageService\StorageServiceInterface;

class InMemoryStorage implements StorageServiceInterface
{
    protected array $rules = [];

    public function addTenantRule(int $tenantId, RuleInterface $rule)
    {
        $this->rules[$tenantId][] = $rule;
    }

    public function getTenantRules(int $tenantId): array
    {
        return $this->rules[$tenantId] ?? [];
    }
}