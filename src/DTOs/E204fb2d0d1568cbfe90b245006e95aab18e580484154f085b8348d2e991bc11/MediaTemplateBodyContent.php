<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11;

/**
 * MediaTemplateBodyContent
 *
 * Media template body
 */
final class MediaTemplateBodyContent extends \SDKGenerator\Runtime\DTO
{
    protected const array WRITE_ONLY_FIELDS = [
        'placeholders',
    ];

    /**
     * Media template body placeholders. The value must not be null, but can be an empty array. Values within the array must not be null or empty.
     */
    public \TypedArray\StringArray $placeholders;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'placeholders' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->placeholders = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
