<?php

namespace Ivalin\DocumentValidation;

use Ivalin\DocumentValidation\Document;
use Ivalin\DocumentValidation\ValidationResult;
use Ivalin\DocumentValidation\Interfaces\ValidationRule;
use Ivalin\DocumentValidation\Interfaces\TenantRuleProvider;

class Validator
{
    public function __construct(private TenantRuleProvider $ruleProvider) {}

    public function validate(Document $document): ValidationResult
    {
        $errorMessages = [];
        $rules = $this->ruleProvider->rulesForTenant($document->getTenantId());

        foreach ($rules as $rule) {
            if ($rule instanceof ValidationRule) {
                $validationResult = $rule->validate($document);
                $errorMessages[] = $validationResult->errorMessages;
            } else {
                throw new \InvalidArgumentException('Invalid rule provided');
            }
        }

        return new ValidationResult(array_merge(...$errorMessages));
    }
}
