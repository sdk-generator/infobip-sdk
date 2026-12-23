<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\IpResponse;
use \TypedArray\TypedCollection;

final class DomainIpApiPoolIps extends TypedCollection
{
    protected IpResponse $type;
}
