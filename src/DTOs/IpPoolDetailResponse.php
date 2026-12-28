<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\IpResponseArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class IpPoolDetailResponse extends DTO
{
    #[Required]
    public string $id;

    #[Required, Length(min: 0)]
    public IpResponseArray $ips;

    #[Required]
    public string $name;
}
