<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Messenger\Resource1\Pages\ByPageId\Subscriptions;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'cursor' => 'cursor',
            'customAudienceIds' => 'customAudienceIds',
            'limit' => 'limit',
            'useCursor' => 'useCursor',
        ],
    ];

    protected const array SERIALIZATION = [
        'customAudienceIds' => 'multi',
    ];

    protected const array VALIDATION = [
        'customAudienceIds' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
        'limit' => [
            'minimum' => 1,
            'maximum' => 1000,
            'format' => 'int32',
        ],
    ];

    public ?string $cursor;
    /** @var list<string>|null */
    public ?array $customAudienceIds;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?bool $useCursor;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $customAudienceIds
     */
    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $cursor = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $customAudienceIds = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $useCursor = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($cursor !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->cursor = $cursor;
        }
        if ($customAudienceIds !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->customAudienceIds = $customAudienceIds;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($useCursor !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->useCursor = $useCursor;
        }
        $this->validateLevel('request');
    }
}
