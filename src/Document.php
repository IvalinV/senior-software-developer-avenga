<?php

namespace Ivalin\DocumentValidation;

class Document
{
    public function __construct(
            private int $id,
            private int $tenantId,
            private string $content,
            private array $metadata
        )
    {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getTenantId(): int
    {
        return $this->tenantId;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getMetadata(): array
    {
        return $this->metadata;
    }
}