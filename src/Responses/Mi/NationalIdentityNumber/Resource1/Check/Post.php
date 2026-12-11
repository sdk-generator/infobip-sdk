<?php

declare(strict_types=1);

namespace InfobipSDK\Responses\Mi\NationalIdentityNumber\Resource1\Check;

final class Post extends \SDKGenerator\Runtime\DTO
{
    /**
     * Match result.
     */
    public \InfobipSDK\Enums\Match\Resource1CheckEnum $match;
    /**
     * Unique request identifier.
     * Format: uuid
     */
    public string $token;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'match' => is_string($value) ? $this->match = \InfobipSDK\Enums\Match\Resource1CheckEnum::from($value) : parent::assignMember($name, $value),
            'token' => is_string($value) ? $this->token = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
