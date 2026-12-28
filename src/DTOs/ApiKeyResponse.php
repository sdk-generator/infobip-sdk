<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\ApiKeyResponse\Permissions;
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

    public Permissions $permissions;

    public string $publicApiKey;

    public string $validFrom;

    public string $validTo;
}
