<?php

namespace Ivalin\DocumentValidation;

use Ivalin\DocumentValidation\Interfaces\TenantRuleProvider;

final class ArrayTenantRuleProvider implements TenantRuleProvider
{
    public function __construct(private array $rules) {}

    public function rulesForTenant(int $tenantId): array
    {
        return $this->rules[$tenantId] ?? [];
    }
}
