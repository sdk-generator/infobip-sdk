<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Omni\Resource1\Reports;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'bulkId' => 'bulkId',
            'channel' => 'channel',
            'limit' => 'limit',
            'messageId' => 'messageId',
        ],
    ];

    protected const array VALIDATION = [
        'limit' => [
            'maximum' => 1000,
            'format' => 'int32',
        ],
    ];

    public ?string $bulkId;
    public ?\InfobipSDK\Enums\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11\OmniChannel $channel;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?string $messageId;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $bulkId = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11\OmniChannel|null|\SDKGenerator\Runtime\Omitted $channel = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $messageId = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($bulkId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->bulkId = $bulkId;
        }
        if ($channel !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->channel = $channel;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($messageId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->messageId = $messageId;
        }
        $this->validateLevel('request');
    }
}
