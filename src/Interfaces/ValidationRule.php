<?php

namespace Ivalin\DocumentValidation\Interfaces;

use Ivalin\DocumentValidation\Document;
use Ivalin\DocumentValidation\ValidationResult;
interface ValidationRule
{
    public function validate(Document $document): ValidationResult;
}