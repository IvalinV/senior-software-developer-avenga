<?php

require_once __DIR__ . '/Interfaces/ValidationRule.php';

require_once __DIR__ . '/Document.php';

class Validator
{
    public function __construct(public Document $document, public array $rules)
    {}
}