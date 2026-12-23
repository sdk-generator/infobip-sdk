<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7ApiKeyPlatform, Strings};
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"permissions":{"uniqueItems":true},"scopeGuids":{"uniqueItems":true}}}')]
final class Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7ApiKey extends DTO
{
    public string $accountId;

    public Strings $allowedIPs;

    public string $apiKeySecret;

    public bool $enabled;

    public string $id;

    #[Required]
    public string $name;

    public Strings $permissions;

    public Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7ApiKeyPlatform $platform;

    public Strings $scopeGuids;

    public string $validFrom;

    public string $validTo;
}
