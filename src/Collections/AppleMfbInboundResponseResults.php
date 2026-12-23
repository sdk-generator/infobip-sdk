<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\InboundMessageAppleMfbInboundContent;
use \TypedArray\TypedCollection;

final class AppleMfbInboundResponseResults extends TypedCollection
{
    protected InboundMessageAppleMfbInboundContent $type;
}
