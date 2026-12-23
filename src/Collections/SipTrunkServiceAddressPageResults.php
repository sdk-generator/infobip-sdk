<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PublicSipTrunkServiceAddress;
use \TypedArray\TypedCollection;

final class SipTrunkServiceAddressPageResults extends TypedCollection
{
    protected PublicSipTrunkServiceAddress $type;
}
