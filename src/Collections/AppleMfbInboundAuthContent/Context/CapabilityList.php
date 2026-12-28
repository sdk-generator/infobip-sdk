<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\AppleMfbInboundAuthContent\Context;

use \InfobipSDK\Enums\Capability;
use \TypedArray\TypedCollection;

final class CapabilityList extends TypedCollection
{
    protected Capability $type;
}
