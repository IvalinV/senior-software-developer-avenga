<?php

namespace Ivalin\DocumentValidation\ValidationRules;

use Ivalin\DocumentValidation\Document;
use Ivalin\DocumentValidation\Interfaces\ValidationRule;
use Ivalin\DocumentValidation\ValidationResult;

class RequiredContentRule implements ValidationRule
{
    public function validate(Document $document): ValidationResult
    {
        $content = $document->getContent();
        $match = preg_match('/\p{L}+/u', $content);

        $errorMessages = [];

        if ($match === 0) {
            $errorMessages[] = 'Document content should contain at least one word';
        }

        if ($match === false) {
            $errorMessages[] = 'Invalid UTF-8 content';
        }

        return new ValidationResult($errorMessages);
    }
}
