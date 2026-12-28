<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\ByProfileId\Put;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Collections\Subscriptions\Resource1\Profiles\ByProfileId\Put\NoIdProfileRequest\EnabledSSLProtocols;
use \InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\Get\Webhook;
use \SDKRuntime\Attributes\{Format, Length, Pattern, Range};
use \SDKRuntime\Models\DTO;

final class NoIdProfileRequest extends DTO
{
    #[Pattern('^[a-zA-Z0-9._-]+$'), Length(min: 0, max: 255)]
    public string $clientCertificateId;

    #[Format('int32'), Range(min: 300, max: 30000)]
    public int $connectTimeout;

    public EnabledSSLProtocols $enabledSSLProtocols;

    public StringMap $headers;

    #[Format('int32'), Range(min: 1, max: 2000)]
    public int $maxBucketSize;

    #[Format('int32'), Range(min: 1, max: 5000)]
    public int $rateLimit;

    #[Format('int32'), Range(min: 1000, max: 90000)]
    public int $readTimeout;

    public string $responseBodyRegex;

    public string $responseRegex;

    public IdOnlySecurityRequest $security;

    public Webhook $webhook;

    #[Format('int32'), Range(min: 20, max: 10000)]
    public int $windowSize;
}
