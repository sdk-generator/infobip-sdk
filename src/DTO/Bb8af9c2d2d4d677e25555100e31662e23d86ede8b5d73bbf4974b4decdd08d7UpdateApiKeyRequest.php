<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7UpdateApiKeyRequestPermissions,
    Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7UpdateApiKeyRequestPlatform, Strings
};
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"permissions":{"allOf":[{"enum":["2FA_CLIENT","PUBLIC_API","WEB_SDK"]}]},"scopeGuids":{"uniqueItems":true}}}')]
final class Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7UpdateApiKeyRequest extends DTO
{
    public string $accountId;

    public Strings $allowedIPs;

    public bool $enabled;

    public string $name;

    public Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7UpdateApiKeyRequestPermissions $permissions;

    public Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7UpdateApiKeyRequestPlatform $platform;

    public Strings $scopeGuids;

    public string $validFrom;

    public string $validTo;
}
