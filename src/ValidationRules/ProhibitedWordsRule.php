<?php

namespace Ivalin\DocumentValidation\ValidationRules;

use Ivalin\DocumentValidation\Document;
use Ivalin\DocumentValidation\Interfaces\ValidationRule;
use Ivalin\DocumentValidation\ValidationResult;
class ProhibitedWordsRule implements ValidationRule
{
    public function __construct(public array $prohibitedWords) {}

    public function validate(Document $document): ValidationResult
    {
        $content = preg_split('/[\s\p{P}]/u', $document->getContent(), -1, PREG_SPLIT_NO_EMPTY);
        $errorMessages = [];

        $this->prohibitedWords = array_map('strtolower', $this->prohibitedWords);

        foreach ($content as $word) {
            $word = strtolower($word);

            if (in_array($word, $this->prohibitedWords)) {
                $errorMessages = ['The document contains prohibited words'];
                break;
            };
        }

        return new ValidationResult($errorMessages);
    }
}
