<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7ApiKeyResponsePermissions, Strings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7ApiKeyResponse extends DTO
{
    public string $accountKey;

    public Strings $allowedIPs;

    public bool $enabled;

    public string $key;

    #[Required]
    public string $name;

    public Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7ApiKeyResponsePermissions $permissions;

    public string $publicApiKey;

    public string $validFrom;

    public string $validTo;
}
