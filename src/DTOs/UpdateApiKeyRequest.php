<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\Settings\Resource2\ApiKeys\Get\PlatformArray;
use \InfobipSDK\Collections\UpdateApiKeyRequest\Permissions;
use \SDKRuntime\Models\DTO;

final class UpdateApiKeyRequest extends DTO
{
    public string $accountId;

    public Strings $allowedIPs;

    public bool $enabled;

    public string $name;

    public Permissions $permissions;

    public PlatformArray $platform;

    public Strings $scopeGuids;

    public string $validFrom;

    public string $validTo;
}
