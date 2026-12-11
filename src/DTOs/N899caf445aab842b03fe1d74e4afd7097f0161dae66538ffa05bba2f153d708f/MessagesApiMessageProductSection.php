<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f;

/**
 * MessagesApiMessageProductSection
 *
 * An array of product sections. Header and title fields are required in case of multiple products.
 */
final class MessagesApiMessageProductSection extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'productRetailerIds',
    ];

    protected const array VALIDATION = [
        'productRetailerIds' => [
            'minItems' => 1,
        ],
    ];

    /**
     * Unique product identifier, as defined in catalog.
     */
    public \InfobipSDK\Collections\StringMinLength1Array $productRetailerIds {
        set {
            $this->assigning('productRetailerIds', $value);
            $this->productRetailerIds = $value;
        }
    }
    /**
     * The title of the section. Required, if the message has more than one section.
     */
    public string $title;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'productRetailerIds' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \InfobipSDK\Collections\StringMinLength1Array::class, 'string')) !== null ? $this->productRetailerIds = $list : parent::assignMember($name, $value),
            'title' => is_string($value) ? $this->title = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
