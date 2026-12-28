<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SipHeader;
use \TypedArray\TypedCollection;

final class SipHeaderArray extends TypedCollection
{
    protected SipHeader $type;
}
