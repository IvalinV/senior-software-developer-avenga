<?php

require_once __DIR__ . '/Interfaces/ValidationRule.php';
require_once __DIR__ . '/ValidationRules/RequiredMetadataRule.php';

$rule = new RequiredMetadataRule([
        'author',
        'date',
        'sign',
        'title'
    ]);
$document = new Document(1, 2, 'This is the content for my file', ['author' => 'Test']);

var_dump($rule->validate($document));
