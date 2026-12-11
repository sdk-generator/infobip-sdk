<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2;

/**
 * TemplatePositionalBodyContent
 */
final class TemplatePositionalBodyContent extends \InfobipSDK\DTOs\F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2\TemplateBodyContent
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Template's parameter values submitted in the same order as in the registered template. The value must not be null, but it can be an empty array, if the template was registered without placeholders. Values within the array must not be null or empty.
     */
    public \InfobipSDK\Collections\StringMinLength1Array $placeholders;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'placeholders' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \InfobipSDK\Collections\StringMinLength1Array::class, 'string')) !== null ? $this->placeholders = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
