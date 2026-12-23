<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\IpResponse;
use \TypedArray\TypedCollection;

final class DomainIpApiPoolIps extends TypedCollection
{
    protected IpResponse $type;
}
