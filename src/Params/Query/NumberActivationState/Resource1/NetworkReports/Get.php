<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\NumberActivationState\Resource1\NetworkReports;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'dateFrom' => 'dateFrom',
            'dateTo' => 'dateTo',
            'generatedDateFrom' => 'generatedDateFrom',
            'generatedDateTo' => 'generatedDateTo',
            'networkId' => 'networkId',
            'networkName' => 'networkName',
            'page' => 'page',
            'reportId' => 'reportId',
            'size' => 'size',
        ],
    ];

    protected const array VALIDATION = [
        'networkId' => [
            'format' => 'int32',
        ],
        'page' => [
            'format' => 'int32',
        ],
        'size' => [
            'format' => 'int32',
        ],
    ];

    public ?string $dateFrom;
    public ?string $dateTo;
    public ?string $generatedDateFrom;
    public ?string $generatedDateTo;
    public ?int $networkId {
        set {
            $this->assigning('networkId', $value);
            $this->networkId = $value;
        }
    }
    public ?string $networkName;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?string $reportId;
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $dateFrom = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $dateTo = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $generatedDateFrom = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $generatedDateTo = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $networkId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $networkName = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $reportId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($dateFrom !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->dateFrom = $dateFrom;
        }
        if ($dateTo !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->dateTo = $dateTo;
        }
        if ($generatedDateFrom !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->generatedDateFrom = $generatedDateFrom;
        }
        if ($generatedDateTo !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->generatedDateTo = $generatedDateTo;
        }
        if ($networkId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->networkId = $networkId;
        }
        if ($networkName !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->networkName = $networkName;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($reportId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->reportId = $reportId;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        $this->validateLevel('request');
    }
}
