<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{Strings, UpdateApiKeyRequestPermissions, UpdateApiKeyRequestPlatform};
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"permissions":{"allOf":[{"enum":["2FA_CLIENT","PUBLIC_API","WEB_SDK"]}]},"scopeGuids":{"uniqueItems":true}}}')]
final class UpdateApiKeyRequest extends DTO
{
    public string $accountId;

    public Strings $allowedIPs;

    public bool $enabled;

    public string $name;

    public UpdateApiKeyRequestPermissions $permissions;

    public UpdateApiKeyRequestPlatform $platform;

    public Strings $scopeGuids;

    public string $validFrom;

    public string $validTo;
}
