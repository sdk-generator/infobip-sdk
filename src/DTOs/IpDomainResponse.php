<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DomainIpApiPoolArray;
use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class IpDomainResponse extends DTO
{
    #[Required, Range(min: 1)]
    public int $id;

    #[Required]
    public string $name;

    #[Required, Length(min: 0)]
    public DomainIpApiPoolArray $pools;
}
