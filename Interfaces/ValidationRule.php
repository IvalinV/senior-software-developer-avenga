<?php

require_once __DIR__ . '/../Document.php';

interface ValidationRule
{
    /** @return string[] errors, empty if the rule passes */
    public function validate(Document $document): array;
}