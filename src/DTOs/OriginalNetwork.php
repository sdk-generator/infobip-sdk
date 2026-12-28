<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OriginalNetwork extends DTO
{
    public ?string $countryName;

    public string $countryPrefix;

    public ?string $networkName;

    public string $networkPrefix;
}
