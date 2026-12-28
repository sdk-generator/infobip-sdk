<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\IpResponseArray;
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class DomainIpApiPool extends DTO
{
    #[Required]
    public string $id;

    #[Required, Length(min: 0)]
    public IpResponseArray $ips;

    #[Required]
    public string $name;

    #[Required, Format('int32'), Range(min: 0, max: 49)]
    public int $priority;
}
