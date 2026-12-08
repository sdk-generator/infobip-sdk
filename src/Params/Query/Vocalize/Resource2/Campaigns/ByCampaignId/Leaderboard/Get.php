<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Vocalize\Resource2\Campaigns\ByCampaignId\Leaderboard;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'day' => 'day',
            'fromTime' => 'fromTime',
            'page' => 'page',
            'size' => 'size',
            'toTime' => 'toTime',
        ],
    ];

    protected const array VALIDATION = [
        'page' => [
            'minimum' => 0,
        ],
        'size' => [
            'maximum' => 100,
            'exclusiveMinimum' => 0,
        ],
    ];

    public ?int $day;
    public ?string $fromTime;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }
    public ?string $toTime;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $day = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $fromTime = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $toTime = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($day !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->day = $day;
        }
        if ($fromTime !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->fromTime = $fromTime;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($toTime !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->toTime = $toTime;
        }
        $this->validateLevel('request');
    }
}
