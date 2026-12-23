<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\DomainIpApiPool;
use \TypedArray\TypedCollection;

final class IpDomainResponsePools extends TypedCollection
{
    protected DomainIpApiPool $type;
}
