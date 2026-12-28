<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{IpPoolResponseArray, Strings};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class IpDetailResponse extends DTO
{
    #[Required]
    public string $id;

    #[Required]
    public string $ip;

    #[Required, Length(min: 1)]
    public Strings $ipAddresses;

    #[Required, Length(min: 0)]
    public IpPoolResponseArray $pools;
}
