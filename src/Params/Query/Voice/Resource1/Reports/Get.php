<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Voice\Resource1\Reports;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'bulkId' => 'bulkId',
            'limit' => 'limit',
            'messageId' => 'messageId',
        ],
    ];

    public ?string $bulkId;
    public ?int $limit;
    public ?string $messageId;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $bulkId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $messageId = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($bulkId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->bulkId = $bulkId;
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
