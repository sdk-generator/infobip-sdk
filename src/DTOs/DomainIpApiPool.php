<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DomainIpApiPoolIps;
use \SDKRuntime\Attributes\{Format, Items, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"ips":{"uniqueItems":true}}}')]
final class DomainIpApiPool extends DTO
{
    #[Required]
    public string $id;

    #[Required, Items(min: 0)]
    public DomainIpApiPoolIps $ips;

    #[Required]
    public string $name;

    #[Required, Format('int32'), Range(min: 0, max: 49)]
    public int $priority;
}
