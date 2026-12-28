<?php

namespace Ivalin\DocumentValidation;

require_once __DIR__ . '/../vendor/autoload.php';

use Ivalin\DocumentValidation\ValidationRules\MaxSizeRule;
use Ivalin\DocumentValidation\ValidationRules\ProhibitedWordsRule;
use Ivalin\DocumentValidation\ValidationRules\RequiredMetadataRule;
use Ivalin\DocumentValidation\ArrayTenantRuleProvider;
use Ivalin\DocumentValidation\Validator;
use Ivalin\DocumentValidation\Document;
use Ivalin\DocumentValidation\ValidationRules\RequiredContentRule;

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

    3 => [
        new RequiredMetadataRule(['author']),
        new MaxSizeRule(50),
        new ProhibitedWordsRule(['bad']),
    ],

    4 => [
        new RequiredContentRule,
        new RequiredMetadataRule(['author']),
        new MaxSizeRule(50)
    ]
];

$arrayTenantRuleProvider = new ArrayTenantRuleProvider($tenantRules);
$validator = new Validator($arrayTenantRuleProvider);

$documentFailing = new Document(1, 2, 'This is the content with bad! words for my file and I love it. PS something else', ['author' => '', 'date' => ' ', 'sign' => null]);
$documentSuccess = new Document(1, 3, 'This is a perfectly fine file content', ['author' => 'User']);

$documentRequriedContent = new Document(1, 4, 'This is a file content', ['author' => 'User']);

var_dump('Failing Document Validation');
var_dump($validator->validate($documentFailing));

var_dump('Successfull Document Validation');
var_dump($validator->validate($documentSuccess));

var_dump('Successfull Required Content validation');
var_dump($validator->validate($documentRequriedContent));