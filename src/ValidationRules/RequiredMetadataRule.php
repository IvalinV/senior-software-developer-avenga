<?php

namespace Ivalin\DocumentValidation\ValidationRules;

use Ivalin\DocumentValidation\Document;
use Ivalin\DocumentValidation\Interfaces\ValidationRule;
use Ivalin\DocumentValidation\ValidationResult;

class RequiredMetadataRule implements ValidationRule
{
    function __construct(public array $requiredFields){}

    public function validate(Document $document) : ValidationResult {
        $keys = array_diff($this->requiredFields, array_keys($document->getMetadata()));
        // TODO: Check only the required fields for emptynes
        $hasEmptyValues = array_filter($document->getMetadata(), function($value) {
            return is_null($value) || (is_string($value) && ($value === '' || ctype_space($value)));
        });

        $isValid = count($keys) == 0 && count($hasEmptyValues) == 0 ? true : false;
        $arrayKeys = $hasEmptyValues ? implode(', ', array_keys($hasEmptyValues)) : implode(', ', $keys);

        $message = "The metadata has missing fields: $arrayKeys";
        $errorMessages = ! $isValid ? [$message] : [];

        return new ValidationResult($errorMessages);
    }
}