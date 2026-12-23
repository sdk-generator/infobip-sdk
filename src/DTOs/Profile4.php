<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{Profile4EnabledSSLProtocols, StringMap};
use \SDKRuntime\Attributes\{Format, Length, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"enabledSSLProtocols":{"uniqueItems":true,"allOf":[{"enum":["TLSv1.2","TLSv1.3"]}]}}}')]
final class Profile4 extends DTO
{
    #[Pattern('^[a-zA-Z0-9._-]+$'), Length(min: 0, max: 255)]
    public string $clientCertificateId;

    #[Format('int32'), Range(min: 300, max: 30000)]
    public int $connectTimeout;

    public Profile4EnabledSSLProtocols $enabledSSLProtocols;

    public StringMap $headers;

    #[Format('int32'), Range(min: 1, max: 2000)]
    public int $maxBucketSize;

    #[Required, Length(min: 1, max: 255)]
    public string $profileId;

    #[Format('int32'), Range(min: 1, max: 5000)]
    public int $rateLimit;

    #[Format('int32'), Range(min: 1000, max: 90000)]
    public int $readTimeout;

    public string $responseBodyRegex;

    public string $responseRegex;

    public Security4 $security;

    public Webhook2 $webhook;

    #[Format('int32'), Range(min: 20, max: 10000)]
    public int $windowSize;
}
