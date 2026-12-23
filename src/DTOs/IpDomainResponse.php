<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\IpDomainResponsePools;
use \SDKRuntime\Attributes\{Items, Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"pools":{"uniqueItems":true}}}')]
final class IpDomainResponse extends DTO
{
    #[Required, Range(min: 1)]
    public int $id;

    #[Required]
    public string $name;

    #[Required, Items(min: 0)]
    public IpDomainResponsePools $pools;
}
