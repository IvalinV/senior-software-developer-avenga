<?php

namespace Ivalin\DocumentValidation\ValidationRules;

use Ivalin\DocumentValidation\Document;
use Ivalin\DocumentValidation\Interfaces\ValidationRule;
use Ivalin\DocumentValidation\ValidationResult;

class RequiredMetadataRule implements ValidationRule
{
    function __construct(public readonly array $requiredFields){}

    public function validate(Document $document) : ValidationResult {
        $keys = array_diff($this->requiredFields, array_keys($document->getMetadata()));

        $hasEmptyValues = array_filter($document->getMetadata(), function($value, $key) {
            if(in_array($key, $this->requiredFields)){
                return is_null($value) || (is_string($value) && ($value === '' || ctype_space($value)));
            }
        }, ARRAY_FILTER_USE_BOTH);

        $isValid = count($keys) == 0 && count($hasEmptyValues) == 0 ? true : false;

        $emptyFields = implode(', ', array_keys($hasEmptyValues));
        $missingFields = implode(', ', $keys);

        $fieldsArray = [$emptyFields, $missingFields];
        $fieldsArray = array_filter($fieldsArray, function (string $value) {
            return $value !== '';
        });

        $fieldsResultString = implode(', ', $fieldsArray);

        $message = "The metadata has missing fields: $fieldsResultString";
        $errorMessages = ! $isValid ? [$message] : [];

        return new ValidationResult($errorMessages);
    }
}