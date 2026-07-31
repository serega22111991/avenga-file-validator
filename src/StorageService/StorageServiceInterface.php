<?php

namespace App\StorageService;

use App\FileValidator\RuleInterface;

interface StorageServiceInterface
{
    public function addTenantRule(int $tenantId, RuleInterface $rule);
    public function getTenantRules(int $tenantId);
}