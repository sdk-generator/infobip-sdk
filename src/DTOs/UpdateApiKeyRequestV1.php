<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\UpdateApiKeyRequestV1\Permissions;
use \SDKRuntime\Models\DTO;

final class UpdateApiKeyRequestV1 extends DTO
{
    public Strings $allowedIPs;

    public bool $enabled;

    public string $name;

    public Permissions $permissions;

    public string $validFrom;

    public string $validTo;
}
