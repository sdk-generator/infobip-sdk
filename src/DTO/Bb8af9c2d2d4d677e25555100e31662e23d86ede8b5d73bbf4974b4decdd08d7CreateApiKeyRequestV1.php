<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7CreateApiKeyRequestV1Permissions, Strings
};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7CreateApiKeyRequestV1 extends DTO
{
    public Strings $allowedIPs;

    public bool $enabled;

    #[Required, Length(min: 1)]
    public string $name;

    public Bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7CreateApiKeyRequestV1Permissions $permissions;

    public string $validFrom;

    public string $validTo;
}
