<?php

namespace Ivalin\DocumentValidation\Interfaces;

use Ivalin\DocumentValidation\Interfaces\ValidationRule;

interface TenantRuleProvider
{
    /** @return list<ValidationRule> */
    public function rulesForTenant(int $tenantId): array;
}