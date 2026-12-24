<?php

require_once __DIR__ . '/../Interfaces/ValidationRule.php';

require_once __DIR__ . '/../Document.php';

class RequiredMetadataRule implements ValidationRule
{
    function __construct(public array $requiredFields){}

    public function validate(Document $document) : array {
        $result = array_diff($this->requiredFields, array_keys($document->metadata));

        $isValid = count($result) != 0 ? false : true;
        $message = 'The medata data has missing fields:'.' '.implode(', ', $result);
        $errorMessages = ! $isValid ? ['message' => $message] : [];

        return [
            'isValid' => $isValid,
            'errorMessages' => $errorMessages
        ];
    }
}