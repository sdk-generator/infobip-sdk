<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfileRequestEnabledSSLProtocols, StringMap
};
use \SDKRuntime\Attributes\{Format, Length, Pattern, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"enabledSSLProtocols":{"uniqueItems":true,"allOf":[{"enum":["TLSv1.2","TLSv1.3"]}]}}}')]
final class N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfileRequest extends DTO
{
    #[Pattern('^[a-zA-Z0-9._-]+$'), Length(min: 0, max: 255)]
    public string $clientCertificateId;

    #[Format('int32'), Range(min: 300, max: 30000)]
    public int $connectTimeout;

    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfileRequestEnabledSSLProtocols $enabledSSLProtocols;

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

    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSecurityRequest $security;

    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fWebhook $webhook;

    #[Format('int32'), Range(min: 20, max: 10000)]
    public int $windowSize;
}
