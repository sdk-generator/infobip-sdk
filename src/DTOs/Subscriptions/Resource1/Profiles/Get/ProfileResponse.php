<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\Get;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Collections\Subscriptions\Resource1\Profiles\Get\ProfileResponse\EnabledSSLProtocols;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ProfileResponse extends DTO
{
    public string $clientCertificateId;

    #[Format('int32')]
    public int $connectTimeout;

    public EnabledSSLProtocols $enabledSSLProtocols;

    public StringMap $headers;

    #[Format('int32')]
    public int $maxBucketSize;

    public string $profileId;

    #[Format('int32')]
    public int $rateLimit;

    #[Format('int32')]
    public int $readTimeout;

    public string $responseBodyRegex;

    public string $responseRegex;

    public IdOnlySecurityResponse $security;

    public Webhook $webhook;

    #[Format('int32')]
    public int $windowSize;
}
