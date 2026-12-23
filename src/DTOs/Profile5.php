<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{Profile5EnabledSSLProtocols, StringMap};
use \SDKRuntime\Attributes\{Format, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"enabledSSLProtocols":{"uniqueItems":true,"allOf":[{"enum":["TLSv1.2","TLSv1.3"]}]}}}')]
final class Profile5 extends DTO
{
    public string $clientCertificateId;

    #[Format('int32')]
    public int $connectTimeout;

    public Profile5EnabledSSLProtocols $enabledSSLProtocols;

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

    public Security2 $security;

    public Webhook2 $webhook;

    #[Format('int32')]
    public int $windowSize;
}
