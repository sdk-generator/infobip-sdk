<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11;

/**
 * Language
 *
 * By setting the `languageCode` parameter you can send your language specific characters
 */
final class Language extends \SDKGenerator\Runtime\DTO
{
    public \InfobipSDK\Enums\LanguageCode\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Enum $languageCode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'languageCode' => is_string($value) ? $this->languageCode = \InfobipSDK\Enums\LanguageCode\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Enum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
