<?php

namespace Ivalin\DocumentValidation\ValidationRules;

use Ivalin\DocumentValidation\Document;
use Ivalin\DocumentValidation\Interfaces\ValidationRule;
use Ivalin\DocumentValidation\ValidationResult;

class MaxSizeRule implements ValidationRule
{
    public function __construct(public readonly int $maxSize) {}

     function validate(Document $document): ValidationResult
    {
        $documentContent = $document->getContent();
        $isValid = mb_strlen($documentContent) <= $this->maxSize;
        $errorMessages = ! $isValid ? ['Maximum size exceeded'] : [];

        return new ValidationResult($errorMessages);
    }
}
