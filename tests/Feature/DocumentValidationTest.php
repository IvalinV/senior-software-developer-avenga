<?php

use Ivalin\DocumentValidation\Document;
use Ivalin\DocumentValidation\Validator;
use Ivalin\DocumentValidation\ArrayTenantRuleProvider;
use Ivalin\DocumentValidation\ValidationResult;
use Ivalin\DocumentValidation\ValidationRules\MaxSizeRule;
use Ivalin\DocumentValidation\ValidationRules\ProhibitedWordsRule;
use Ivalin\DocumentValidation\ValidationRules\RequiredContentRule;
use Ivalin\DocumentValidation\ValidationRules\RequiredMetadataRule;

it('can successfully validate document content size using MaxSizeRule validation rule', function () {
    $document = $document = new Document(1, 2, 'This is the content for my file', ['author' => 'Test']);

    $rule = new MaxSizeRule(31);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);

    expect($validationResult->isValid())->toBe(true);
    expect($validationResult->errorMessages)->toBeArray()->toBeEmpty();
});

it('can validate document content size when a UTF-8 characters are present in it', function () {
    $document = $document = new Document(1, 2, 'This is the content for my file éé', ['author' => 'Test']);

    $rule = new MaxSizeRule(34);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);

    expect($validationResult->isValid())->toBeTrue();
    expect($validationResult->errorMessages)->toBeArray()->toBeEmpty();
});

it('fails the validation when UTF-8 are more than the max size provided', function () {
    $document = $document = new Document(1, 2, 'ééx', ['author' => 'Test']);

    $rule = new MaxSizeRule(2);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);

    expect($validationResult->isValid())->toBeFalse();
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
    expect($validationResult->errorMessages)->toEqual([
        'Maximum size exceeded'
    ]);
});

it('counts UTF-8 characters rather than bytes at the limit', function () {
    // Counting the bytes for the following string will return lentgh of 4
    $document = new Document(1, 2, 'éé', ['author' => 'Test']);

    $rule = new MaxSizeRule(2);

    $result = $rule->validate($document);

    expect($result->isValid())->toBeTrue();
    expect($result->errorMessages)->toBeEmpty();
});

it('returns error messages when the validation fails for size validation rule', function () {
    $document = $document = new Document(1, 2, 'This is test content for my file', ['author' => 'Test']);

    $rule = new MaxSizeRule(10);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBe(false);
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
});

it('can successfully validate document content size using ProhibitedWordsRule validation rule', function () {
    $document = $document = new Document(1, 2, 'This is the content for my file', ['author' => 'Test']);

    $rule = new ProhibitedWordsRule(['forbidden', 'words']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBe(true);
    expect($validationResult->errorMessages)->toBeArray()->toBeEmpty();
});

it('returns error messages when the validation fails for size prohibited words rule', function () {
    $document = $document = new Document(1, 2, 'This is forbidden words content for my file', ['author' => 'Test']);

    $rule = new ProhibitedWordsRule(['forbidden', 'words']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBe(false);
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
});

it('can validate document content for prohibited words when the content contains prohibited words and tabs', function () {
    $document = $document = new Document(1, 2, "This is forbidden\twords content    for my  file", ['author' => 'Test']);

    $rule = new ProhibitedWordsRule(['forbidden', 'words']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBe(false);
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
});

it('can validate document content for prohibited words when the content contains prohibited words and new lines are present', function () {
    $document = $document = new Document(1, 2, "This\nis\nforbidden\nwordd\ncontent\nfor\nmy\nfile\ntest\nwords\nwords", ['author' => 'Test']);

    $rule = new ProhibitedWordsRule(['forbidden', 'words']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBe(false);
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
});

it('can validate document content for prohibited words when the content contains prohibited words are in uppercase', function () {
    $document = $document = new Document(1, 2, 'This is FORBIDDEN WORDS content for my file', ['author' => 'Test']);

    $rule = new ProhibitedWordsRule(['forbidden', 'words']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBe(false);
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
});

it('can validate document content for prohibited words when the content contains prohibited words are in mixed case', function () {
    $document = $document = new Document(1, 2, 'This is FoRbIdDeN wOrDs content for my file', ['author' => 'Test']);

    $rule = new ProhibitedWordsRule(['forbidden', 'words']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBe(false);
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
});

it('can validate document content for prohibited words when the content contains prohibited words to which separators are attached', function () {
    $document = $document = new Document(1, 2, 'This is forbidden, words. Content for my file', ['author' => 'Test']);

    $rule = new ProhibitedWordsRule(['forbidden', 'words']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBe(false);
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
});

it('it validates correctly when provided prohibited words are in uppercase', function () {
    $document = $document = new Document(1, 2, 'This is forbidden, words. Content for my file', ['author' => 'Test']);

    $rule = new ProhibitedWordsRule(['FORBIDDEN', 'WORDS']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBe(false);
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
});

it('it validates correctly when provided prohibited words are in mixed case', function () {
    $document = new Document(1, 2, 'This is forbidden words content for my file', ['author' => 'Test']);

    $rule = new ProhibitedWordsRule(['FoRbIdDeN', 'wOrDs']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBe(false);
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
});

it('can indetify prohibited words when punctuation is attached to them and validate accordingly', function () {
    $document = new Document(1, 2, 'This text contains bad! words, are those words really that bad? bad:', ['author' => 'User']);

    $rule = new ProhibitedWordsRule(['bad']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeFalse();
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
});

it('does not accept invalid UTF-8 texts and the validation message reflects it', function () {
    $document = new Document(1, 2, 'This text contains ÄPFEL bad! words, are those words really that bad? bad:' . chr(0xFF), ['author' => 'User']);

    $rule = new ProhibitedWordsRule(['bad']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeFalse();
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
    expect($validationResult->errorMessages)->toEqual([
        'Invalid UTF-8 content',
    ]);
});

it('does not change the array containing the prohibited words', function () {
    $document = new Document(1, 2, 'This text contains bad! words, are those words really that bad? bad:', ['author' => 'User']);

    $rule = new ProhibitedWordsRule(['BAD']);

    $validationResult = $rule->validate($document);

    expect($rule->prohibitedWords)->toEqual(['BAD']);
    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeFalse();
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
});

it('can properly convert to lowercase UTF-8 string', function() {
    $document = new Document(1, 2, 'Äpfel', ['author' => 'User']);

    $rule = new ProhibitedWordsRule(['ÄPFEL']);

    $validationResult = $rule->validate($document);

    expect($validationResult->isValid())->toBeFalse();
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
});

it('it treats empty field value as an error when validating document metadata using RequiredMetadataRule', function () {
    $document = new Document(1, 2, 'This is the content for my file', ['author' => ' ', 'date' => null, 'sign' => '']);

    $rule = new RequiredMetadataRule(['author', 'date', 'sign']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeFalse();
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
    expect($validationResult->errorMessages)->toEqual([
        'The metadata has missing fields: author, date, sign',
    ]);
});

it('validates a document with metadata fields which are not required', function () {
    $document = new Document(1, 2, 'This is the content for my file', ['name' => 'Test', 'published_at' => null, 'updated_at' => '']);

    $rule = new RequiredMetadataRule(['author', 'date', 'sign']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeFalse();
    expect($validationResult->errorMessages)->not()->toBeEmpty();
    expect($validationResult->errorMessages)->toEqual([
        'The metadata has missing fields: author, date, sign',
    ]);
});

it('succefully validates a document with metadata fields which are not required', function () {
    $document = new Document(1, 2, 'This is the content for my file', [
        'name' => '0',
        'published_at' => null,
        'updated_at' => '',
        'author' => 'User',
        'date' => '2026-12-27',
        'sign' => false,
        'pages' => "0"
    ]);

    $rule = new RequiredMetadataRule(['author', 'date', 'sign', 'pages']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeTrue();
    expect($validationResult->errorMessages)->toBeEmpty();
});

it('validates and properly list missing fields in error meesage array for a document which have missing and empty metadata fields', function () {
    $document = new Document(1, 2, 'This is the content for my file', [
        'name' => 'Test',
        'published_at' => null,
        'updated_at' => '',
        'author' => 'User',
        'date' => '2026-12-27',
    ]);

    $rule = new RequiredMetadataRule(['author', 'date', 'sign']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeFalse();
    expect($validationResult->errorMessages)->not()->toBeEmpty();
    expect($validationResult->errorMessages)->toEqual([
        'The metadata has missing fields: sign',
    ]);
});

it('verifies that there are no additional strings in the error message', function () {
    $document = new Document(1, 2, 'This is the content for my file', [
        'author' => '',
        'date' => ' ',
        'sign' => null
    ]);

    $rule = new RequiredMetadataRule(['author', 'date', 'sign']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeFalse();
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
    expect($validationResult->errorMessages)->toEqual([
        'The metadata has missing fields: author, date, sign',
    ]);
});

it('validates document metadata correctly using RequiredMetadataRule', function () {
    $document = new Document(1, 2, 'This is the content for my file', [
        'author' => 'Test',
        'date' => '2023-01-01',
        'sign' => 'User'
    ]);

    $rule = new RequiredMetadataRule(['author', 'date', 'sign']);

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeTrue();
    expect($validationResult->errorMessages)->toBeArray()->toBeEmpty();
});

it('throws an exception when an invalid rule is provided to the validator', function () {
    $document = new Document(1, 2, 'This is the content for my file', ['author' => 'Test']);

    $tenantRules = [
        1 => [
            new RequiredMetadataRule(['author', 'date', 'sign', 'title']),
            new MaxSizeRule(10),
        ],
        2 => [
            new RequiredMetadataRule(['author', 'date', 'sign']),
            new ProhibitedWordsRule(['words', 'FORBIDDEN']),
            new stdClass() // Invalid rule
        ],
    ];

    $arrayTenantRuleProvider = new ArrayTenantRuleProvider($tenantRules);

    $validator = new Validator($arrayTenantRuleProvider);

    $validator->validate($document);
})->throws(InvalidArgumentException::class, 'Invalid rule provided');

it('validates properly using the correct tennat rules', function () {
    $tennatId = 2;
    $document = new Document(
        1,
        $tennatId,
        'This is the content with forbidden, for my file and I love it. PS something else dssdad dsadadsad',
        [
            'author' => 'Test'
        ]
    );

    $tenantRules = [
        1 => [
            new RequiredMetadataRule(['author', 'date', 'sign', 'title']),
            new MaxSizeRule(10),
        ],
        2 => [
            new RequiredMetadataRule(['author', 'date', 'sign']),
            new ProhibitedWordsRule(['words', 'FORBIDDEN']),
        ],
    ];

    $arrayTenantRuleProvider = new ArrayTenantRuleProvider($tenantRules);

    $validator = new Validator($arrayTenantRuleProvider);
    $validationResult = $validator->validate($document);

    expect($tenantRules[$tennatId])->toBe($arrayTenantRuleProvider->rulesForTenant($document->getTenantId()));
    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeFalse();
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
    expect($validationResult->errorMessages)->toEqual([
        'The metadata has missing fields: date, sign',
        'The document contains prohibited words',
    ]);
});

it('aggregates errors from all rules for the document tenant', function () {
    $document = new Document(1, 2, 'This is the content of forbidden words for my file', ['field' => 'Test']);

    $tenantRules = [
        2 => [
            new RequiredMetadataRule(['author', 'date', 'sign']),
            new ProhibitedWordsRule(['words', 'FORBIDDEN']),
            new MaxSizeRule(10)
        ],
    ];

    $arrayTenantRuleProvider = new ArrayTenantRuleProvider($tenantRules);

    $validator = new Validator($arrayTenantRuleProvider);
    $validationResult = $validator->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeFalse();
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
    expect($validationResult->errorMessages)->toEqual([
        'The metadata has missing fields: author, date, sign',
        'The document contains prohibited words',
        'Maximum size exceeded',
    ]);
});

it('validate document using the rules for the given tenant', function () {
    $document = new Document(1, 2, 'This is the content for my file', ['author' => 'Test', 'date' => '2023-01-01', 'sign' => 'John Doe']);

    $tenantRules = [
        2 => [
            new RequiredMetadataRule(['author', 'date', 'sign']),
            new ProhibitedWordsRule(['words', 'FORBIDDEN']),
            new MaxSizeRule(100)
        ],
    ];

    $arrayTenantRuleProvider = new ArrayTenantRuleProvider($tenantRules);

    $validator = new Validator($arrayTenantRuleProvider);
    $validationResult = $validator->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeTrue();
    expect($validationResult->errorMessages)->toBeArray()->toBeEmpty();
});

it('return proper validation result when no tenant rules are defined for the document', function () {
    $document = new Document(1, 3, 'This is the content for my file', ['author' => 'Test']);

    $tenantRules = [
        2 => [
            new RequiredMetadataRule(['author', 'date', 'sign']),
            new ProhibitedWordsRule(['words', 'FORBIDDEN']),
            new MaxSizeRule(100)
        ],
    ];

    $arrayTenantRuleProvider = new ArrayTenantRuleProvider($tenantRules);

    $validator = new Validator($arrayTenantRuleProvider);
    $validationResult = $validator->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeTrue();
    expect($validationResult->errorMessages)->toBeArray()->toBeEmpty();
});

it('can validate successfuly the content size using the RequiredContentRule', function() {
    $document = new Document(1, 4, 'This is a file content', ['author' => 'User']);

    $rule = new RequiredContentRule;

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeTrue();
    expect($validationResult->errorMessages)->toBeArray()->toBeEmpty();
});

it('ensure that validation will fail and proper error message will be returned when an empty string is passed to the document', function () {
     $document = new Document(1, 4, '', ['author' => 'User']);

    $rule = new RequiredContentRule;

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeFalse();
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
    expect($validationResult->errorMessages)->toEqual([
        'Document content should contain at least one word'
    ]);
});

it('ensure that validation will fail and proper error message will be returned when an invalid UTF-8 string is passed to the document', function () {
     $document = new Document(1, 4, chr(0xFF), ['author' => 'User']);

    $rule = new RequiredContentRule;

    $validationResult = $rule->validate($document);

    expect($validationResult)->toBeInstanceOf(ValidationResult::class);
    expect($validationResult->isValid())->toBeFalse();
    expect($validationResult->errorMessages)->toBeArray()->not()->toBeEmpty();
    expect($validationResult->errorMessages)->toEqual([
        'Invalid UTF-8 content'
    ]);
});