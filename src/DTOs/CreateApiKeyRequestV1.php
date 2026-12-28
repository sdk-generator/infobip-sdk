<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\CreateApiKeyRequestV1\Permissions;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateApiKeyRequestV1 extends DTO
{
    public Strings $allowedIPs;

    public bool $enabled;

    #[Required, Length(min: 1)]
    public string $name;

    public Permissions $permissions;

    public string $validFrom;

    public string $validTo;
}
