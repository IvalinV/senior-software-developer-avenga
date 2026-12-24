<?php

require_once __DIR__ . '/../Interfaces/ValidationRule.php';

require_once __DIR__ . '/../Document.php';

class MaxSizeRule implements ValidationRule
{
    public function __construct(public int $maxSize) {}

    public function validate(Document $document): array
    {
        $isValid = mb_strlen($document->content) <= $this->maxSize;
        $errorMessages = ! $isValid ? ['size' => 'Maximum size exceeded'] : [];

        return [
            'isValid' => $isValid,
            'errorMessages' => $errorMessages
        ];
    }
}
