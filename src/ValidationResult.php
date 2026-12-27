<?php

namespace Ivalin\DocumentValidation;
class ValidationResult
{
    private bool $isValid;

    public function __construct(public readonly array $errorMessages)
    {
        $this->isValid = $errorMessages === [];
    }

    public function isValid(): bool
    {
        return $this->isValid;
    }
}
