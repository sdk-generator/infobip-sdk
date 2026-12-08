<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccaas\Voice\Resource2\HoldConfigsPerQueue;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'pageNumber' => 'pageNumber',
            'pageSize' => 'pageSize',
            'sortBy' => 'sortBy',
            'sortDirection' => 'sortDirection',
        ],
    ];

    protected const array VALIDATION = [
        'pageNumber' => [
            'format' => 'int32',
        ],
        'pageSize' => [
            'format' => 'int32',
        ],
    ];

    public ?int $pageNumber {
        set {
            $this->assigning('pageNumber', $value);
            $this->pageNumber = $value;
        }
    }
    public ?int $pageSize {
        set {
            $this->assigning('pageSize', $value);
            $this->pageSize = $value;
        }
    }
    public ?string $sortBy;
    public ?string $sortDirection;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $pageNumber = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $pageSize = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sortBy = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sortDirection = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($pageNumber !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->pageNumber = $pageNumber;
        }
        if ($pageSize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->pageSize = $pageSize;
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
