<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1ed;

/**
 * ArticleListItemResponse
 *
 * The list of the results for this page.
 */
final class ArticleListItemResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'lastUpdatedAt',
        'name',
        'scope',
        'status',
        'tags',
        'visibility',
    ];

    /**
     * Navigation breadcrumb path from root to article.
     * Example: ["Documentation","API Guides"]
     */
    public \TypedArray\StringArray $breadcrumb;
    /**
     * Unique identifier of the article.
     * Example: "3fa85f64-5717-4562-b3fc-2c963f66afa6"
     * Format: uuid
     */
    public string $id;
    /**
     * Timestamp of when the article was last updated.
     * Example: "2025-06-15T14:20:00Z"
     * Format: date-time
     */
    public string $lastUpdatedAt;
    /**
     * Name of the article.
     * Example: "Getting Started with SMS API"
     */
    public string $name;
    public \InfobipSDK\Enums\ContentScopeEnum $scope;
    public \InfobipSDK\Enums\ContentSourceEnum $source;
    public \InfobipSDK\Enums\WorkflowStatusEnum $status;
    /**
     * Tag names assigned to the article.
     * Example: ["sms","api"]
     */
    public \TypedArray\StringArray $tags;
    public \InfobipSDK\Enums\ContentVisibilityEnum $visibility;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'breadcrumb' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->breadcrumb = $list : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'lastUpdatedAt' => is_string($value) ? $this->lastUpdatedAt = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'scope' => is_string($value) ? $this->scope = \InfobipSDK\Enums\ContentScopeEnum::from($value) : parent::assignMember($name, $value),
            'source' => is_string($value) ? $this->source = \InfobipSDK\Enums\ContentSourceEnum::from($value) : parent::assignMember($name, $value),
            'status' => is_string($value) ? $this->status = \InfobipSDK\Enums\WorkflowStatusEnum::from($value) : parent::assignMember($name, $value),
            'tags' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->tags = $list : parent::assignMember($name, $value),
            'visibility' => is_string($value) ? $this->visibility = \InfobipSDK\Enums\ContentVisibilityEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
