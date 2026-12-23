<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ApiKeyPlatform, Strings};
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"permissions":{"uniqueItems":true},"scopeGuids":{"uniqueItems":true}}}')]
final class ApiKey extends DTO
{
    public string $accountId;

    public Strings $allowedIPs;

    public string $apiKeySecret;

    public bool $enabled;

    public string $id;

    #[Required]
    public string $name;

    public Strings $permissions;

    public ApiKeyPlatform $platform;

    public Strings $scopeGuids;

    public string $validFrom;

    public string $validTo;
}
