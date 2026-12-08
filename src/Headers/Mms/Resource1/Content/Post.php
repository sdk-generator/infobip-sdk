<?php

declare(strict_types=1);

namespace InfobipSDK\Headers\Mms\Resource1\Content;

final class Post extends \SDKGenerator\Runtime\Headers
{
    public const array REQUIRED_FIELDS = [
        'XContentId',
        'XMediaType',
    ];
    public const array OPERATION_FIELDS = [
        'header' => [
            'X-Content-Id' => 'XContentId',
            'X-Media-Type' => 'XMediaType',
            'X-Validity-Period-Minutes' => 'XValidityPeriodMinutes',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'X-Content-Id' => 'XContentId',
        'X-Media-Type' => 'XMediaType',
        'X-Validity-Period-Minutes' => 'XValidityPeriodMinutes',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'XContentId' => 'X-Content-Id',
        'XMediaType' => 'X-Media-Type',
        'XValidityPeriodMinutes' => 'X-Validity-Period-Minutes',
    ];

    protected const array VALIDATION = [
        'XContentId' => [
            'minLength' => 1,
            'maxLength' => 255,
        ],
    ];

    public string $XContentId {
        set {
            $this->assigning('XContentId', $value);
            $this->XContentId = $value;
        }
    }
    public string $XMediaType;
    public ?int $XValidityPeriodMinutes;

    public function __construct(string $XContentId, string $XMediaType, int|null|\SDKGenerator\Runtime\Omitted $XValidityPeriodMinutes = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->XContentId = $XContentId;
        $this->XMediaType = $XMediaType;
        if ($XValidityPeriodMinutes !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->XValidityPeriodMinutes = $XValidityPeriodMinutes;
        }
        $this->validateLevel('request');
    }
}
