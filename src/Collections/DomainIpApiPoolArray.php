<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DomainIpApiPool;
use \TypedArray\TypedCollection;

final class DomainIpApiPoolArray extends TypedCollection
{
    protected DomainIpApiPool $type;
}
