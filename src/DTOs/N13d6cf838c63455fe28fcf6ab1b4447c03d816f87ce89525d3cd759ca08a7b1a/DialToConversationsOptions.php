<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a;

/**
 * DialToConversationsOptions
 */
final class DialToConversationsOptions extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'tags',
    ];

    public \InfobipSDK\Enums\TagIdentifierTypeEnum $tagIdentifierType;
    /**
     * An array of [conversation tag](https://www.infobip.com/docs/conversations/get-to-know-conversations#tags-templates-and-tags) names or ids that are assigned to this conversation for better categorization of the topics or customer intent. Value can be an array of tag names/ids, empty array, or null value.
     */
    public \TypedArray\StringArray $tags;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'tagIdentifierType' => is_string($value) ? $this->tagIdentifierType = \InfobipSDK\Enums\TagIdentifierTypeEnum::from($value) : parent::assignMember($name, $value),
            'tags' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->tags = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
