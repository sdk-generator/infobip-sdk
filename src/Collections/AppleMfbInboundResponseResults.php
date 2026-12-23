<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InboundMessageAppleMfbInboundContent;
use \TypedArray\TypedCollection;

final class AppleMfbInboundResponseResults extends TypedCollection
{
    protected InboundMessageAppleMfbInboundContent $type;
}
