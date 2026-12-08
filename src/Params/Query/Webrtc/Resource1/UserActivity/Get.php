<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Webrtc\Resource1\UserActivity;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'identity',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'endTime' => 'endTime',
            'identity' => 'identity',
            'page' => 'page',
            'sessionId' => 'sessionId',
            'size' => 'size',
            'startTime' => 'startTime',
        ],
    ];

    protected const array VALIDATION = [
        'page' => [
            'minimum' => 0,
            'format' => 'int32',
        ],
        'size' => [
            'minimum' => 0,
            'maximum' => 100,
            'format' => 'int32',
        ],
    ];

    public ?string $endTime;
    public string $identity;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?string $sessionId;
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }
    public ?string $startTime;

    public function __construct(string $identity, string|null|\SDKGenerator\Runtime\Omitted $endTime = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sessionId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startTime = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($endTime !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->endTime = $endTime;
        }
        $this->identity = $identity;
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($sessionId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sessionId = $sessionId;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($startTime !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->startTime = $startTime;
        }
        $this->validateLevel('request');
    }
}
