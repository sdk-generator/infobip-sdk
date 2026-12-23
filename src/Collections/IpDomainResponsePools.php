<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DomainIpApiPool;
use \TypedArray\TypedCollection;

final class IpDomainResponsePools extends TypedCollection
{
    protected DomainIpApiPool $type;
}
