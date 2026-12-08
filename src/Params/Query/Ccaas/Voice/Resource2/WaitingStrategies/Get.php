<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccaas\Voice\Resource2\WaitingStrategies;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'pageNumber' => 'pageNumber',
            'pageSize' => 'pageSize',
            'queueId' => 'queueId',
            'sortBy' => 'sortBy',
            'sortDirection' => 'sortDirection',
        ],
    ];

    public ?int $pageNumber;
    public ?int $pageSize;
    public ?string $queueId;
    public ?string $sortBy;
    public ?string $sortDirection;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $pageNumber = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $pageSize = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $queueId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sortBy = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sortDirection = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($pageNumber !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->pageNumber = $pageNumber;
        }
        if ($pageSize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->pageSize = $pageSize;
        }
        if ($queueId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->queueId = $queueId;
        }
        if ($sortBy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sortBy = $sortBy;
        }
        if ($sortDirection !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sortDirection = $sortDirection;
        }
        $this->validateLevel('request');
    }
}
