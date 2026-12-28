<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class NetworkInformation extends DTO
{
    #[ResponseOnly]
    public string $countryName;

    #[ResponseOnly]
    public string $countryPrefix;

    #[ResponseOnly]
    public int $networkId;

    #[ResponseOnly]
    public string $networkName;

    #[ResponseOnly]
    public string $networkPrefix;
}
