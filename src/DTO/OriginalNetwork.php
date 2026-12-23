<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class OriginalNetwork extends DTO
{
    public ?string $countryName;

    public string $countryPrefix;

    public ?string $networkName;

    public string $networkPrefix;
}
