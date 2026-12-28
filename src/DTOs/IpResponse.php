<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class IpResponse extends DTO
{
    #[Required]
    public string $id;

    #[Required]
    public string $ip;

    #[Required, Length(min: 1)]
    public Strings $ipAddresses;
}
