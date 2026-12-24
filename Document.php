<?php

class Document
{
    public function __construct(
            public int $id,
            public int $tenantId,
            public string $content,
            public array $metadata
        )
    {}
}