<?php

declare(strict_types=1);

namespace InfobipSDK\Headers\Email\Resource1\Content;

final class Post extends \SDKGenerator\Runtime\Headers
{
    public const array REQUIRED_FIELDS = [
        'XContentId',
        'XMediaType',
    ];

    #[\SDKGenerator\Runtime\Wire('X-Content-Id')]
    public string $XContentId;
    #[\SDKGenerator\Runtime\Wire('X-Media-Type')]
    public string $XMediaType;
    #[\SDKGenerator\Runtime\Wire('X-Validity-Period-Minutes')]
    public ?string $XValidityPeriodMinutes;

    public function __construct(string $XContentId, string $XMediaType, string|null|\SDKGenerator\Runtime\Omitted $XValidityPeriodMinutes = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->XContentId = $XContentId;
        $this->XMediaType = $XMediaType;
        if ($XValidityPeriodMinutes !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->XValidityPeriodMinutes = $XValidityPeriodMinutes;
        }
        $this->validateLevel('request');
    }
}
