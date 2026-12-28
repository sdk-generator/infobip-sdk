<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\CreateApiKeyRequest\Permissions;
use \InfobipSDK\Collections\Settings\Resource2\ApiKeys\Get\PlatformArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateApiKeyRequest extends DTO
{
    public string $accountId;

    public Strings $allowedIPs;

    #[Required, Length(min: 1)]
    public string $name;

    public Permissions $permissions;

    public PlatformArray $platform;

    public Strings $scopeGuids;

    public string $validFrom;

    public string $validTo;
}
