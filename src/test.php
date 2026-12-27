<?php

namespace Ivalin\DocumentValidation;

require_once __DIR__ . '/../vendor/autoload.php';

use Ivalin\DocumentValidation\ValidationRules\MaxSizeRule;
use Ivalin\DocumentValidation\ValidationRules\ProhibitedWordsRule;
use Ivalin\DocumentValidation\ValidationRules\RequiredMetadataRule;
use Ivalin\DocumentValidation\ArrayTenantRuleProvider;
use Ivalin\DocumentValidation\Validator;
use Ivalin\DocumentValidation\Document;

$requiredMetaDataRule = new RequiredMetadataRule([
    'author',
    'date',
    'sign',
    'title'
]);

$maxSizeRule = new MaxSizeRule(10);

$prohibitedWordsRule = new ProhibitedWordsRule([
    'classifed',
    'confident',
    'test',
    'TODO'
]);

$tenantRules = [
    1 => [
        new RequiredMetadataRule(['author', 'date', 'sign', 'title']),
        new MaxSizeRule(10),
        new \stdClass() // Invalid rule
    ],
    2 => [
        new RequiredMetadataRule(['author', 'date', 'sign']),
        new ProhibitedWordsRule(['bad']),
    ],
];

$document = new Document(1, 2, 'This is the content with bad! for my file and I love it. PS something else 
dssdad dsadadsad', ['author' => '', 'date' => ' ', 'sign' => null]);

$arrayTenantRuleProvider = new ArrayTenantRuleProvider($tenantRules);

$validator = new Validator($arrayTenantRuleProvider);

$testRule = new \stdClass();

$hasEmptyValues = array_filter($document->getMetadata(), function ($value) {
    return is_null($value) || (is_string($value) && ($value === '' || ctype_space($value)));
});

var_dump($validator->validate($document));
