<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfileResponseEnabledSSLProtocols, StringMap
};
use \SDKRuntime\Attributes\{Format, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"enabledSSLProtocols":{"uniqueItems":true,"allOf":[{"enum":["TLSv1.2","TLSv1.3"]}]}}}')]
final class N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfileResponse extends DTO
{
    public string $clientCertificateId;

    #[Format('int32')]
    public int $connectTimeout;

    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fProfileResponseEnabledSSLProtocols $enabledSSLProtocols;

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

    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fIdOnlySecurityResponse $security;

    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fWebhook $webhook;

    #[Format('int32')]
    public int $windowSize;
}
