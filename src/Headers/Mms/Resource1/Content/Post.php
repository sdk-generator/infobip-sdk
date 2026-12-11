<?php

declare(strict_types=1);

namespace InfobipSDK\Headers\Mms\Resource1\Content;

final class Post extends \SDKGenerator\Runtime\Headers
{
    public const array REQUIRED_FIELDS = [
        'XContentId',
        'XMediaType',
    ];

    protected const array VALIDATION = [
        'XContentId' => [
            'minLength' => 1,
            'maxLength' => 255,
        ],
    ];

    #[\SDKGenerator\Runtime\Wire('X-Content-Id')]
    public string $XContentId {
        set {
            $this->assigning('XContentId', $value);
            $this->XContentId = $value;
        }
    }
    #[\SDKGenerator\Runtime\Wire('X-Media-Type')]
    public string $XMediaType;
    #[\SDKGenerator\Runtime\Wire('X-Validity-Period-Minutes')]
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
