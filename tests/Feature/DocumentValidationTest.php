<?php

require_once __DIR__ . '/../../Document.php';
require_once __DIR__. '/../../ValidationRules/MaxSizeRule.php';

it('can successfully validate document content size', function(){
    $document = $document = new Document(1, 2, 'This is the content for my file', ['author' => 'Test']);

    $rule = new MaxSizeRule(100);

    $result = $rule->validate($document);

    expect($result)->toBeArray();

    expect($result)->toHaveKeys(['isValid', 'errorMessages']);

    $messages = $result['errorMessages'];
    
    expect($messages)->toBeArray()->toBeEmpty();
});

it('returns error messages when the validationfails', function(){
    $document = $document = new Document(1, 2, 'This is test content for my file', ['author' => 'Test']);

    $rule = new MaxSizeRule(10);

    $result = $rule->validate($document);

    expect($result)->toBeArray();

    expect($result)->toHaveKeys(['isValid', 'errorMessages']);

    $messages = $result['errorMessages'];
    
    expect($messages)->toBeArray()->not()->toBeEmpty();
});