<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ApiKeyResponsePermissions, Strings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiKeyResponse extends DTO
{
    public string $accountKey;

    public Strings $allowedIPs;

    public bool $enabled;

    public string $key;

    #[Required]
    public string $name;

    public ApiKeyResponsePermissions $permissions;

    public string $publicApiKey;

    public string $validFrom;

    public string $validTo;
}
