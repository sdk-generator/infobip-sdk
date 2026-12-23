<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{CreateApiKeyRequestPermissions, CreateApiKeyRequestPlatform, Strings};
use \SDKRuntime\Attributes\{Length, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"permissions":{"allOf":[{"enum":["2FA_CLIENT","PUBLIC_API","WEB_SDK"]}]},"scopeGuids":{"uniqueItems":true}}}')]
final class CreateApiKeyRequest extends DTO
{
    public string $accountId;

    public Strings $allowedIPs;

    #[Required, Length(min: 1)]
    public string $name;

    public CreateApiKeyRequestPermissions $permissions;

    public CreateApiKeyRequestPlatform $platform;

    public Strings $scopeGuids;

    public string $validFrom;

    public string $validTo;
}
