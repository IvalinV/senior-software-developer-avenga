<?php

require_once __DIR__ . '/../Interfaces/ValidationRule.php';

require_once __DIR__ . '/../Document.php';

class ProhibitedWordsRule implements ValidationRule
{

    public function __construct(public array $prohibitedWords) {}

    public function validate(Document $document): array
    {
        $content = explode(' ', $document->content);

        $isValid = true;
        $errorMessages = [];

        foreach ($content as $word) {
            if (in_array($word, $this->prohibitedWords)) {
                $isValid = false;
                $errorMessages = ['message' => 'The document contains prohibited words'];
                break;
            };
        }

        return [
            'isValid' => $isValid,
            'errorMessages' => $errorMessages
        ];
    }
}
