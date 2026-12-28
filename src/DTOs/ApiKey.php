<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\Settings\Resource2\ApiKeys\Get\PlatformArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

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

    public PlatformArray $platform;

    public Strings $scopeGuids;

    public string $validFrom;

    public string $validTo;
}
