<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{Strings, UpdateApiKeyRequestV1Permissions};
use \SDKRuntime\Models\DTO;

final class UpdateApiKeyRequestV1 extends DTO
{
    public Strings $allowedIPs;

    public bool $enabled;

    public string $name;

    public UpdateApiKeyRequestV1Permissions $permissions;

    public string $validFrom;

    public string $validTo;
}
