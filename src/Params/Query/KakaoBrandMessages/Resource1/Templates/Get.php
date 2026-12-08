<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\KakaoBrandMessages\Resource1\Templates;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'page' => 'page',
            'senderGroupKey' => 'senderGroupKey',
            'senderKey' => 'senderKey',
            'since' => 'since',
            'size' => 'size',
        ],
    ];

    protected const array VALIDATION = [
        'page' => [
            'format' => 'int32',
        ],
        'senderGroupKey' => [
            'minLength' => 0,
            'maxLength' => 40,
        ],
        'senderKey' => [
            'minLength' => 0,
            'maxLength' => 40,
        ],
        'size' => [
            'minimum' => 1,
            'format' => 'int32',
        ],
    ];

    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?string $senderGroupKey {
        set {
            $this->assigning('senderGroupKey', $value);
            $this->senderGroupKey = $value;
        }
    }
    public ?string $senderKey {
        set {
            $this->assigning('senderKey', $value);
            $this->senderKey = $value;
        }
    }
    public ?string $since;
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $senderGroupKey = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $senderKey = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $since = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($senderGroupKey !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->senderGroupKey = $senderGroupKey;
        }
        if ($senderKey !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->senderKey = $senderKey;
        }
        if ($since !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->since = $since;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        $this->validateLevel('request');
    }
}
