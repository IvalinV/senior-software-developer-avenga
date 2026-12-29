<?php

namespace Ivalin\DocumentValidation\ValidationRules;

use Ivalin\DocumentValidation\Document;
use Ivalin\DocumentValidation\Interfaces\ValidationRule;
use Ivalin\DocumentValidation\ValidationResult;

class ProhibitedWordsRule implements ValidationRule
{
    public function __construct(public readonly array $prohibitedWords) {}

    public function validate(Document $document): ValidationResult
    {
        $content = preg_split('/[\s\p{P}]/u', $document->getContent(), -1, PREG_SPLIT_NO_EMPTY);
        $errorMessages = [];

        $prohibitedWordsLowerCased = array_map('mb_strtolower', $this->prohibitedWords);

        if ($content === false) {
            return new ValidationResult(['Invalid UTF-8 content']);
        }

        foreach ($content as $word) {
            $word = mb_strtolower($word, 'UTF-8');

            if (in_array($word, $prohibitedWordsLowerCased, true)) {
                $errorMessages = ['The document contains prohibited words'];
                break;
            };
        }

        return new ValidationResult($errorMessages);
    }
}
